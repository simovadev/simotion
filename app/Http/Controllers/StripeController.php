<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\PaymentRequest;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Webhook;

class StripeController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function createCheckoutSession(PaymentRequest $paymentRequest)
    {
        $client = Client::findOrFail(session('client_id'));

        // Verify payment belongs to client
        if ($paymentRequest->client_id !== $client->id) {
            abort(403);
        }

        if (!$paymentRequest->isPending()) {
            return back()->withErrors(['error' => 'Ce paiement a déjà été traité.']);
        }

        try {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => $paymentRequest->title,
                            'description' => $paymentRequest->description ?? 'Paiement pour ' . ($paymentRequest->project?->name ?? 'services'),
                        ],
                        'unit_amount' => (int) ($paymentRequest->amount * 100), // Convert to cents
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('client.payment.success', ['paymentRequest' => $paymentRequest->id]) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('client.payment.cancel', ['paymentRequest' => $paymentRequest->id]),
                'customer_email' => $client->email,
                'metadata' => [
                    'payment_request_id' => $paymentRequest->id,
                    'client_id' => $client->id,
                ],
            ]);

            $paymentRequest->update(['stripe_checkout_session_id' => $session->id]);

            return redirect($session->url);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la création du paiement: ' . $e->getMessage()]);
        }
    }

    public function paymentSuccess(PaymentRequest $paymentRequest, Request $request)
    {
        $client = Client::findOrFail(session('client_id'));

        if ($paymentRequest->client_id !== $client->id) {
            abort(403);
        }

        // Verify the session
        if ($request->has('session_id')) {
            try {
                $session = Session::retrieve($request->session_id);

                if ($session->payment_status === 'paid' && $paymentRequest->isPending()) {
                    $paymentRequest->markAsPaid($session->payment_intent);
                }
            } catch (\Exception $e) {
                // Log error but don't fail - webhook will handle it
            }
        }

        return redirect()->route('client.payments')->with('success', 'Paiement effectué avec succès !');
    }

    public function paymentCancel(PaymentRequest $paymentRequest)
    {
        return redirect()->route('client.payments')->with('info', 'Paiement annulé.');
    }

    public function createSubscriptionCheckout(Request $request)
    {
        $client = Client::findOrFail(session('client_id'));
        $plan = $request->input('plan');

        if (!in_array($plan, ['basique', 'premium'])) {
            return back()->withErrors(['error' => 'Plan invalide.']);
        }

        $priceId = config("services.stripe.prices.{$plan}");

        if (!$priceId) {
            return back()->withErrors(['error' => 'Configuration du plan manquante.']);
        }

        try {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price' => $priceId,
                    'quantity' => 1,
                ]],
                'mode' => 'subscription',
                'success_url' => route('client.subscription.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('client.subscription'),
                'customer_email' => $client->email,
                'metadata' => [
                    'client_id' => $client->id,
                    'plan' => $plan,
                ],
            ]);

            return redirect($session->url);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la création de l\'abonnement: ' . $e->getMessage()]);
        }
    }

    public function subscriptionSuccess(Request $request)
    {
        $client = Client::findOrFail(session('client_id'));

        if ($request->has('session_id')) {
            try {
                $session = Session::retrieve($request->session_id);

                if ($session->subscription) {
                    $stripeSubscription = \Stripe\Subscription::retrieve($session->subscription);

                    Subscription::create([
                        'client_id' => $client->id,
                        'plan' => $session->metadata->plan,
                        'stripe_subscription_id' => $session->subscription,
                        'stripe_price_id' => $stripeSubscription->items->data[0]->price->id,
                        'status' => 'active',
                        'current_period_start' => date('Y-m-d H:i:s', $stripeSubscription->current_period_start),
                        'current_period_end' => date('Y-m-d H:i:s', $stripeSubscription->current_period_end),
                    ]);

                    // Update client Stripe customer ID
                    if (!$client->stripe_customer_id) {
                        $client->update(['stripe_customer_id' => $session->customer]);
                    }
                }
            } catch (\Exception $e) {
                // Log error
            }
        }

        return redirect()->route('client.subscription')->with('success', 'Abonnement activé avec succès !');
    }

    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Webhook signature verification failed'], 400);
        }

        switch ($event->type) {
            case 'checkout.session.completed':
                $this->handleCheckoutCompleted($event->data->object);
                break;

            case 'invoice.paid':
                $this->handleInvoicePaid($event->data->object);
                break;

            case 'invoice.payment_failed':
                $this->handlePaymentFailed($event->data->object);
                break;

            case 'customer.subscription.updated':
                $this->handleSubscriptionUpdated($event->data->object);
                break;

            case 'customer.subscription.deleted':
                $this->handleSubscriptionDeleted($event->data->object);
                break;
        }

        return response()->json(['status' => 'success']);
    }

    protected function handleCheckoutCompleted($session)
    {
        if ($session->mode === 'payment') {
            $paymentRequest = PaymentRequest::where('stripe_checkout_session_id', $session->id)->first();
            if ($paymentRequest && $paymentRequest->isPending()) {
                $paymentRequest->markAsPaid($session->payment_intent);
            }
        }
    }

    protected function handleInvoicePaid($invoice)
    {
        $subscription = Subscription::where('stripe_subscription_id', $invoice->subscription)->first();
        if ($subscription) {
            $subscription->update([
                'status' => 'active',
                'current_period_end' => date('Y-m-d H:i:s', $invoice->lines->data[0]->period->end ?? time()),
            ]);
        }
    }

    protected function handlePaymentFailed($invoice)
    {
        $subscription = Subscription::where('stripe_subscription_id', $invoice->subscription)->first();
        if ($subscription) {
            $subscription->update(['status' => 'past_due']);
        }
    }

    protected function handleSubscriptionUpdated($stripeSubscription)
    {
        $subscription = Subscription::where('stripe_subscription_id', $stripeSubscription->id)->first();
        if ($subscription) {
            $subscription->update([
                'status' => $stripeSubscription->status === 'active' ? 'active' : ($stripeSubscription->status === 'past_due' ? 'past_due' : $subscription->status),
                'current_period_end' => date('Y-m-d H:i:s', $stripeSubscription->current_period_end),
            ]);
        }
    }

    protected function handleSubscriptionDeleted($stripeSubscription)
    {
        $subscription = Subscription::where('stripe_subscription_id', $stripeSubscription->id)->first();
        if ($subscription) {
            $subscription->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);
        }
    }
}
