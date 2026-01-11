<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\PaymentRequest;
use App\Models\Project;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Stripe\Stripe;
use Stripe\Subscription as StripeSubscription;

class AdminClientController extends Controller
{
    public function index()
    {
        $clients = Client::withCount(['projects', 'paymentRequests'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'company' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|min:8',
        ]);

        $client = Client::create([
            'name' => $request->name,
            'email' => $request->email,
            'company' => $request->company,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'access_token' => Client::generateAccessToken(),
        ]);

        return redirect()->route('admin.clients.show', $client)->with('success', 'Client créé avec succès.');
    }

    public function show(Client $client)
    {
        $client->load(['projects', 'paymentRequests', 'subscriptions']);

        return view('admin.clients.show', compact('client'));
    }

    public function createProject(Client $client)
    {
        return view('admin.clients.create-project', compact('client'));
    }

    public function storeProject(Request $request, Client $client)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:vitrine,ecommerce,saas,automation,custom',
            'total_amount' => 'required|numeric|min:0',
            'deadline' => 'nullable|date',
        ]);

        $client->projects()->create([
            'name' => $request->name,
            'description' => $request->description,
            'type' => $request->type,
            'total_amount' => $request->total_amount,
            'deadline' => $request->deadline,
            'status' => 'pending',
        ]);

        return redirect()->route('admin.clients.show', $client)->with('success', 'Projet créé avec succès.');
    }

    public function updateProjectStatus(Request $request, Project $project)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,review,completed,cancelled',
        ]);

        $project->update(['status' => $request->status]);

        if ($request->status === 'completed') {
            $project->update(['completed_at' => now()]);
        }

        return back()->with('success', 'Statut du projet mis à jour.');
    }

    public function createPaymentRequest(Client $client)
    {
        $projects = $client->projects;
        return view('admin.clients.create-payment', compact('client', 'projects'));
    }

    public function storePaymentRequest(Request $request, Client $client)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:deposit,milestone,final,maintenance,other',
            'project_id' => 'nullable|exists:projects,id',
            'due_date' => 'nullable|date',
        ]);

        $client->paymentRequests()->create([
            'title' => $request->title,
            'description' => $request->description,
            'amount' => $request->amount,
            'type' => $request->type,
            'project_id' => $request->project_id,
            'due_date' => $request->due_date,
            'status' => 'pending',
        ]);

        return redirect()->route('admin.clients.show', $client)->with('success', 'Demande de paiement créée. Le client peut maintenant la payer depuis son dashboard.');
    }

    public function cancelPaymentRequest(PaymentRequest $paymentRequest)
    {
        $paymentRequest->update(['status' => 'cancelled']);
        return back()->with('success', 'Demande de paiement annulée.');
    }

    public function markPaymentAsPaid(PaymentRequest $paymentRequest)
    {
        $paymentRequest->markAsPaid();
        return back()->with('success', 'Paiement marqué comme payé.');
    }

    public function toggleClientStatus(Client $client)
    {
        $client->update(['is_active' => !$client->is_active]);
        $status = $client->is_active ? 'activé' : 'désactivé';
        return back()->with('success', "Client {$status}.");
    }

    public function resetPassword(Request $request, Client $client)
    {
        $request->validate([
            'password' => 'required|min:8',
        ]);

        $client->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Mot de passe réinitialisé.');
    }

    public function cancelSubscription(Subscription $subscription)
    {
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

            return back()->with('success', 'Abonnement résilié avec succès. Il restera actif jusqu\'à la fin de la période payée.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de la résiliation: ' . $e->getMessage()]);
        }
    }
}
