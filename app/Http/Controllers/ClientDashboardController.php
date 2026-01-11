<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\PaymentRequest;
use App\Models\Project;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Subscription as StripeSubscription;

class ClientDashboardController extends Controller
{
    protected function getClient()
    {
        return Client::findOrFail(session('client_id'));
    }

    public function dashboard()
    {
        $client = $this->getClient();

        $projects = $client->projects()->orderByDesc('created_at')->get();
        $pendingPayments = $client->paymentRequests()->where('status', 'pending')->orderByDesc('created_at')->get();
        $recentPayments = $client->paymentRequests()->where('status', 'paid')->orderByDesc('paid_at')->limit(5)->get();
        $activeSubscription = $client->activeSubscription;

        $stats = [
            'total_projects' => $projects->count(),
            'active_projects' => $projects->where('status', 'in_progress')->count(),
            'pending_payments' => $pendingPayments->count(),
            'total_pending' => $pendingPayments->sum('amount'),
        ];

        return view('client.dashboard', compact('client', 'projects', 'pendingPayments', 'recentPayments', 'activeSubscription', 'stats'));
    }

    public function projects()
    {
        $client = $this->getClient();
        $projects = $client->projects()->orderByDesc('created_at')->get();

        return view('client.projects', compact('client', 'projects'));
    }

    public function payments()
    {
        $client = $this->getClient();
        $pendingPayments = $client->paymentRequests()->where('status', 'pending')->orderByDesc('created_at')->get();
        $paidPayments = $client->paymentRequests()->where('status', 'paid')->orderByDesc('paid_at')->get();

        return view('client.payments', compact('client', 'pendingPayments', 'paidPayments'));
    }

    public function subscription()
    {
        $client = $this->getClient();
        $activeSubscription = $client->activeSubscription;
        $subscriptionHistory = $client->subscriptions()->where('status', '!=', 'active')->orderByDesc('created_at')->get();

        $plans = [
            'basique' => [
                'name' => 'Maintenance Basique',
                'price' => 15,
                'features' => Subscription::getPlanFeaturesWithHighlight('basique'),
            ],
            'premium' => [
                'name' => 'Maintenance Premium',
                'price' => 39,
                'features' => Subscription::getPlanFeaturesWithHighlight('premium'),
                'popular' => true,
            ],
        ];

        return view('client.subscription', compact('client', 'activeSubscription', 'subscriptionHistory', 'plans'));
    }

    public function profile()
    {
        $client = $this->getClient();
        return view('client.profile', compact('client'));
    }

    public function updateProfile(Request $request)
    {
        $client = $this->getClient();

        $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $client->update($request->only(['name', 'company', 'phone']));

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    public function cancelSubscription()
    {
        $client = $this->getClient();
        $subscription = $client->activeSubscription;

        if (!$subscription) {
            return back()->withErrors(['error' => 'Aucun abonnement actif trouvé.']);
        }

        if ($subscription->status !== 'active') {
            return back()->withErrors(['error' => 'Cet abonnement ne peut pas être résilié.']);
        }

        try {
            // Initialize Stripe
            Stripe::setApiKey(config('services.stripe.secret'));

            // Cancel subscription on Stripe if it has a Stripe ID
            if ($subscription->stripe_subscription_id) {
                StripeSubscription::update(
                    $subscription->stripe_subscription_id,
                    ['cancel_at_period_end' => true]
                );
            }

            // Update local subscription status
            $subscription->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);

            return back()->with('success', 'Votre abonnement a été résilié. Vous pourrez continuer à en profiter jusqu\'à la fin de votre période de facturation actuelle.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la résiliation: ' . $e->getMessage()]);
        }
    }
}
