@extends('admin.layouts.app')

@section('title', $client->name)

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.clients.index') }}">Clients</a>
    <span>›</span>
    <span>{{ $client->name }}</span>
</div>

<div class="page-header">
    <div>
        <h1 class="page-title">{{ $client->name }}</h1>
        <p class="page-subtitle">{{ $client->email }} @if($client->company)• {{ $client->company }}@endif</p>
    </div>
    <div class="actions">
        <form action="{{ route('admin.clients.toggle-status', $client) }}" method="POST" style="display: inline;">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-sm {{ $client->is_active ? 'btn-warning' : 'btn-success' }}">
                {{ $client->is_active ? 'Désactiver' : 'Activer' }}
            </button>
        </form>
    </div>
</div>

<!-- Stats -->
<div class="stat-grid">
    <div class="stat-item">
        <div class="stat-value">{{ $client->projects->count() }}</div>
        <div class="stat-label">Projets</div>
    </div>
    <div class="stat-item">
        <div class="stat-value" style="color: var(--success);">{{ number_format($client->getTotalPaid(), 0, ',', ' ') }}€</div>
        <div class="stat-label">Total payé</div>
    </div>
    <div class="stat-item">
        <div class="stat-value" style="color: var(--warning);">{{ number_format($client->getTotalPending(), 0, ',', ' ') }}€</div>
        <div class="stat-label">En attente</div>
    </div>
    <div class="stat-item">
        <div class="stat-value">{{ $client->last_login_at?->format('d/m') ?? '-' }}</div>
        <div class="stat-label">Dernière connexion</div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <div>
        <!-- Projets -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Projets</h2>
                <a href="{{ route('admin.clients.create-project', $client) }}" class="btn btn-sm btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nouveau projet
                </a>
            </div>
            @if($client->projects->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Projet</th>
                            <th>Montant</th>
                            <th>Payé</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($client->projects as $project)
                            <tr>
                                <td>
                                    <div style="font-weight: 600;">{{ $project->name }}</div>
                                    <div style="color: var(--text-muted); font-size: 0.8rem;">{{ \App\Models\Project::getTypeLabel($project->type) }}</div>
                                </td>
                                <td>{{ number_format($project->total_amount, 0, ',', ' ') }}€</td>
                                <td>
                                    <div style="color: var(--success);">{{ number_format($project->paid_amount, 0, ',', ' ') }}€</div>
                                    <div style="color: var(--text-muted); font-size: 0.8rem;">{{ $project->getProgressPercentage() }}%</div>
                                </td>
                                <td>
                                    <form action="{{ route('admin.projects.update-status', $project) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" style="padding: 0.25rem 0.5rem; border-radius: 4px; background: var(--bg); border: 1px solid var(--border); color: var(--text); font-size: 0.8rem;">
                                            <option value="pending" {{ $project->status === 'pending' ? 'selected' : '' }}>En attente</option>
                                            <option value="in_progress" {{ $project->status === 'in_progress' ? 'selected' : '' }}>En cours</option>
                                            <option value="review" {{ $project->status === 'review' ? 'selected' : '' }}>En révision</option>
                                            <option value="completed" {{ $project->status === 'completed' ? 'selected' : '' }}>Terminé</option>
                                            <option value="cancelled" {{ $project->status === 'cancelled' ? 'selected' : '' }}>Annulé</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    @if($project->deadline)
                                        <div style="color: var(--text-muted); font-size: 0.8rem;">{{ $project->deadline->format('d/m/Y') }}</div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <p>Aucun projet</p>
                </div>
            @endif
        </div>

        <!-- Paiements -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Demandes de paiement</h2>
                <a href="{{ route('admin.clients.create-payment', $client) }}" class="btn btn-sm btn-primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nouvelle demande
                </a>
            </div>
            @if($client->paymentRequests->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Montant</th>
                            <th>Type</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($client->paymentRequests->sortByDesc('created_at') as $payment)
                            <tr>
                                <td>
                                    <div style="font-weight: 600;">{{ $payment->title }}</div>
                                    @if($payment->project)
                                        <div style="color: var(--text-muted); font-size: 0.8rem;">{{ $payment->project->name }}</div>
                                    @endif
                                </td>
                                <td style="font-weight: 600;">{{ number_format($payment->amount, 0, ',', ' ') }}€</td>
                                <td>
                                    <span class="badge badge-gray">{{ \App\Models\PaymentRequest::getTypeLabel($payment->type) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ \App\Models\PaymentRequest::getStatusColor($payment->status) }}">
                                        {{ \App\Models\PaymentRequest::getStatusLabel($payment->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        @if($payment->isPending())
                                            <form action="{{ route('admin.payments.mark-paid', $payment) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success" title="Marquer comme payé">✓</button>
                                            </form>
                                            <form action="{{ route('admin.payments.cancel', $payment) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Annuler">✕</button>
                                            </form>
                                        @elseif($payment->isPaid())
                                            <span style="color: var(--text-muted); font-size: 0.8rem;">{{ $payment->paid_at?->format('d/m/Y') }}</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <p>Aucune demande de paiement</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Sidebar -->
    <div>
        <!-- Infos client -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Informations</h2>
            </div>
            <div class="card-body">
                <div style="margin-bottom: 1rem;">
                    <div style="color: var(--text-muted); font-size: 0.8rem;">Email</div>
                    <div>{{ $client->email }}</div>
                </div>
                @if($client->phone)
                    <div style="margin-bottom: 1rem;">
                        <div style="color: var(--text-muted); font-size: 0.8rem;">Téléphone</div>
                        <div>{{ $client->phone }}</div>
                    </div>
                @endif
                @if($client->company)
                    <div style="margin-bottom: 1rem;">
                        <div style="color: var(--text-muted); font-size: 0.8rem;">Entreprise</div>
                        <div>{{ $client->company }}</div>
                    </div>
                @endif
                <div style="margin-bottom: 1rem;">
                    <div style="color: var(--text-muted); font-size: 0.8rem;">Client depuis</div>
                    <div>{{ $client->created_at->format('d/m/Y') }}</div>
                </div>
                <div>
                    <div style="color: var(--text-muted); font-size: 0.8rem;">Statut</div>
                    <span class="badge badge-{{ $client->is_active ? 'green' : 'red' }}">
                        {{ $client->is_active ? 'Actif' : 'Désactivé' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Réinitialiser mot de passe -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Mot de passe</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.clients.reset-password', $client) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="form-group">
                        <label class="form-label">Nouveau mot de passe</label>
                        <input type="text" name="password" class="form-input" value="{{ \Illuminate\Support\Str::random(12) }}">
                    </div>
                    <button type="submit" class="btn btn-sm btn-secondary" style="width: 100%;">Réinitialiser</button>
                </form>
            </div>
        </div>

        <!-- Abonnement -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Abonnement</h2>
            </div>
            <div class="card-body">
                @if($client->activeSubscription)
                    <div style="text-align: center;">
                        <span class="badge badge-green">{{ \App\Models\Subscription::getPlanLabel($client->activeSubscription->plan) }}</span>
                        <div style="margin-top: 0.5rem; color: var(--accent); font-weight: 700;">
                            {{ \App\Models\Subscription::getPlanPrice($client->activeSubscription->plan) }}€/mois
                        </div>
                        <div style="color: var(--text-muted); font-size: 0.8rem; margin-top: 0.5rem;">
                            Expire le {{ $client->activeSubscription->current_period_end?->format('d/m/Y') }}
                        </div>

                        @if($client->activeSubscription->status === 'active')
                            <form action="{{ route('admin.subscriptions.cancel', $client->activeSubscription) }}" method="POST" style="margin-top: 1rem;" onsubmit="return confirm('Êtes-vous sûr de vouloir résilier cet abonnement ? Il restera actif jusqu\'à la fin de la période payée.')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-secondary" style="width: 100%;">
                                    Résilier l'abonnement
                                </button>
                            </form>
                        @elseif($client->activeSubscription->status === 'cancelled')
                            <div style="margin-top: 1rem;">
                                <span class="badge badge-red">Résilié</span>
                                <p style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.5rem;">
                                    Actif jusqu'au {{ $client->activeSubscription->current_period_end?->format('d/m/Y') }}
                                </p>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="empty-state" style="padding: 1rem;">
                        <p>Pas d'abonnement actif</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Lien espace client -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Accès client</h2>
            </div>
            <div class="card-body">
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1rem;">
                    Le client peut accéder à son espace via:
                </p>
                <code style="display: block; background: var(--bg); padding: 0.5rem; border-radius: 4px; font-size: 0.75rem; word-break: break-all;">
                    {{ url('/espace-client/login') }}
                </code>
            </div>
        </div>
    </div>
</div>
@endsection
