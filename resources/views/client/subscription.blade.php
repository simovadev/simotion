@extends('client.layouts.app')

@section('title', 'Abonnement')

@section('content')
<div class="page-header">
    <h1 class="page-title">Abonnement Maintenance</h1>
    <p class="page-subtitle">Gardez votre site à jour et performant avec nos plans de maintenance.</p>
</div>

@if($activeSubscription)
    <!-- Current Subscription -->
    <div class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h2 class="card-title">Votre abonnement actuel</h2>
            <span class="badge badge-{{ \App\Models\Subscription::getStatusColor($activeSubscription->status) }}">
                {{ \App\Models\Subscription::getStatusLabel($activeSubscription->status) }}
            </span>
        </div>
        <div class="card-body">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 2rem;">
                <div>
                    <div style="color: var(--text-muted); font-size: 0.85rem;">Plan actuel</div>
                    <div style="font-size: 1.5rem; font-weight: 700;">{{ \App\Models\Subscription::getPlanLabel($activeSubscription->plan) }}</div>
                </div>
                <div>
                    <div style="color: var(--text-muted); font-size: 0.85rem;">Tarif mensuel</div>
                    <div style="font-size: 1.5rem; font-weight: 700; color: var(--accent);">
                        {{ \App\Models\Subscription::getPlanPrice($activeSubscription->plan) }}€<span style="font-size: 0.9rem; color: var(--text-muted);">/mois</span>
                    </div>
                </div>
                <div>
                    <div style="color: var(--text-muted); font-size: 0.85rem;">
                        {{ $activeSubscription->status === 'cancelled' ? 'Actif jusqu\'au' : 'Prochain renouvellement' }}
                    </div>
                    <div style="font-size: 1.25rem; font-weight: 600;">{{ $activeSubscription->current_period_end?->format('d/m/Y') ?? 'N/A' }}</div>
                </div>
            </div>

            <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                <h4 style="margin-bottom: 1rem; color: var(--text-muted); font-size: 0.9rem;">Services inclus</h4>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem;">
                    @foreach(\App\Models\Subscription::getPlanFeatures($activeSubscription->plan) as $feature)
                        <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.9rem;">
                            <svg width="16" height="16" fill="none" stroke="var(--success)" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ $feature }}
                        </div>
                    @endforeach
                </div>
            </div>

            @if($activeSubscription->status === 'active')
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                    <form action="{{ route('client.subscription.cancel') }}" method="POST" onsubmit="return confirm(&quot;Êtes-vous sûr de vouloir résilier votre abonnement ? Vous pourrez continuer à l'utiliser jusqu'au {{ $activeSubscription->current_period_end?->format('d/m/Y') }}.&quot;)">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-secondary" style="width: 100%;">
                            Résilier mon abonnement
                        </button>
                        <p style="color: var(--text-muted); font-size: 0.8rem; text-align: center; margin-top: 0.75rem;">
                            Votre abonnement restera actif jusqu'à la fin de votre période de facturation actuelle.
                        </p>
                    </form>
                </div>
            @elseif($activeSubscription->status === 'cancelled')
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border); text-align: center;">
                    <p style="color: var(--text-muted); font-size: 0.9rem;">
                        Votre abonnement a été résilié et prendra fin le {{ $activeSubscription->current_period_end?->format('d/m/Y') }}.
                    </p>
                </div>
            @endif
        </div>
    </div>
@endif

<!-- Plans -->
<h2 style="font-size: 1.25rem; margin-bottom: 1.5rem;">{{ $activeSubscription ? 'Changer de plan' : 'Choisir un plan' }}</h2>

<div class="plans-grid">
    @foreach($plans as $key => $plan)
        <div class="plan-card {{ isset($plan['popular']) ? 'popular' : '' }} {{ $activeSubscription && $activeSubscription->plan === $key ? 'current' : '' }}">
            @if($activeSubscription && $activeSubscription->plan === $key)
                <span class="badge badge-green" style="position: absolute; top: 1rem; right: 1rem;">Actuel</span>
            @endif

            <div class="plan-name">{{ $plan['name'] }}</div>
            <div class="plan-price">{{ $plan['price'] }}€<span>/mois</span></div>

            <ul class="plan-features">
                @foreach($plan['features'] as $feature)
                    <li class="{{ $feature['highlight'] ? 'highlight' : '' }}">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ $feature['text'] }}
                    </li>
                @endforeach
            </ul>

            @if($activeSubscription && $activeSubscription->plan === $key)
                <button class="btn btn-secondary" style="width: 100%;" disabled>Plan actuel</button>
            @else
                <form action="{{ route('client.subscription.checkout') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan" value="{{ $key }}">
                    <button type="submit" class="btn {{ isset($plan['popular']) ? 'btn-primary' : 'btn-secondary' }}" style="width: 100%;">
                        {{ $activeSubscription ? 'Changer pour ce plan' : 'Souscrire' }}
                    </button>
                </form>
            @endif
        </div>
    @endforeach
</div>

@if($subscriptionHistory->count() > 0)
    <!-- Subscription History -->
    <div class="card" style="margin-top: 2rem;">
        <div class="card-header">
            <h2 class="card-title">Historique des abonnements</h2>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Plan</th>
                        <th>Période</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subscriptionHistory as $sub)
                        <tr>
                            <td>{{ \App\Models\Subscription::getPlanLabel($sub->plan) }}</td>
                            <td>
                                {{ $sub->current_period_start?->format('d/m/Y') ?? '-' }}
                                -
                                {{ $sub->current_period_end?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td>
                                <span class="badge badge-{{ \App\Models\Subscription::getStatusColor($sub->status) }}">
                                    {{ \App\Models\Subscription::getStatusLabel($sub->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
