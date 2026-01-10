@extends('client.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1 class="page-title">Bonjour, {{ $client->name }} !</h1>
    <p class="page-subtitle">Bienvenue dans votre espace client. Voici un aperçu de vos projets et paiements.</p>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
        </div>
        <div class="stat-value">{{ $stats['total_projects'] }}</div>
        <div class="stat-label">Projets totaux</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </div>
        <div class="stat-value">{{ $stats['active_projects'] }}</div>
        <div class="stat-label">Projets en cours</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon yellow">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div class="stat-value">{{ $stats['pending_payments'] }}</div>
        <div class="stat-label">Paiements en attente</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
        <div class="stat-value">{{ number_format($stats['total_pending'], 0, ',', ' ') }}€</div>
        <div class="stat-label">Montant à payer</div>
    </div>
</div>

<div class="grid-2">
    <!-- Pending Payments -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Paiements en attente</h2>
            @if($pendingPayments->count() > 0)
                <a href="{{ route('client.payments') }}" class="btn btn-sm btn-secondary">Voir tout</a>
            @endif
        </div>
        <div class="card-body">
            @forelse($pendingPayments->take(3) as $payment)
                <div class="payment-card pending">
                    <div class="payment-card-header">
                        <div>
                            <div class="payment-card-title">{{ $payment->title }}</div>
                            @if($payment->project)
                                <div class="payment-card-project">{{ $payment->project->name }}</div>
                            @endif
                        </div>
                        <div class="payment-card-amount">{{ number_format($payment->amount, 0, ',', ' ') }}€</div>
                    </div>
                    <div class="payment-card-footer">
                        <div class="payment-card-date">
                            <span class="badge badge-yellow">{{ \App\Models\PaymentRequest::getTypeLabel($payment->type) }}</span>
                        </div>
                        <a href="{{ route('client.payment.checkout', $payment) }}" class="btn btn-sm btn-primary">Payer maintenant</a>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-state-icon">✅</div>
                    <p>Aucun paiement en attente</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Active Subscription -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Abonnement Maintenance</h2>
            <a href="{{ route('client.subscription') }}" class="btn btn-sm btn-secondary">Gérer</a>
        </div>
        <div class="card-body">
            @if($activeSubscription)
                <div style="text-align: center; padding: 1rem 0;">
                    <span class="badge badge-green" style="font-size: 0.9rem; padding: 0.5rem 1rem;">Actif</span>
                    <div style="margin-top: 1rem;">
                        <div style="font-size: 1.5rem; font-weight: 700;">{{ \App\Models\Subscription::getPlanLabel($activeSubscription->plan) }}</div>
                        <div style="color: var(--accent); font-size: 2rem; font-weight: 800; margin: 0.5rem 0;">
                            {{ \App\Models\Subscription::getPlanPrice($activeSubscription->plan) }}€<span style="font-size: 1rem; color: var(--text-muted);">/mois</span>
                        </div>
                    </div>
                    <div style="color: var(--text-muted); font-size: 0.85rem; margin-top: 1rem;">
                        Prochain renouvellement: {{ $activeSubscription->current_period_end?->format('d/m/Y') ?? 'N/A' }}
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">🔧</div>
                    <p>Aucun abonnement actif</p>
                    <a href="{{ route('client.subscription') }}" class="btn btn-primary" style="margin-top: 1rem;">Souscrire</a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Projects -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Mes Projets</h2>
        <a href="{{ route('client.projects') }}" class="btn btn-sm btn-secondary">Voir tout</a>
    </div>
    <div class="table-wrapper">
        @if($projects->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Projet</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Progression paiement</th>
                        <th>Montant</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projects->take(5) as $project)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $project->name }}</div>
                                @if($project->deadline)
                                    <div style="color: var(--text-muted); font-size: 0.8rem;">Deadline: {{ $project->deadline->format('d/m/Y') }}</div>
                                @endif
                            </td>
                            <td>{{ \App\Models\Project::getTypeLabel($project->type) }}</td>
                            <td>
                                <span class="badge badge-{{ \App\Models\Project::getStatusColor($project->status) }}">
                                    {{ \App\Models\Project::getStatusLabel($project->status) }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <div class="progress-bar" style="flex: 1; max-width: 100px;">
                                        <div class="progress-bar-fill" style="width: {{ $project->getProgressPercentage() }}%"></div>
                                    </div>
                                    <span style="color: var(--text-muted); font-size: 0.85rem;">{{ $project->getProgressPercentage() }}%</span>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">{{ number_format($project->total_amount, 0, ',', ' ') }}€</div>
                                <div style="color: var(--text-muted); font-size: 0.8rem;">
                                    Payé: {{ number_format($project->paid_amount, 0, ',', ' ') }}€
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">📁</div>
                <p>Aucun projet pour le moment</p>
            </div>
        @endif
    </div>
</div>
@endsection
