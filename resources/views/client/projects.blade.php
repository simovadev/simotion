@extends('client.layouts.app')

@section('title', 'Mes Projets')

@section('content')
<div class="page-header">
    <h1 class="page-title">Mes Projets</h1>
    <p class="page-subtitle">Suivez l'avancement de vos projets et leurs paiements.</p>
</div>

@forelse($projects as $project)
    <div class="card" style="margin-bottom: 1.5rem;">
        <div class="card-header">
            <div>
                <h2 class="card-title" style="margin-bottom: 0.25rem;">{{ $project->name }}</h2>
                <span style="color: var(--text-muted); font-size: 0.85rem;">{{ \App\Models\Project::getTypeLabel($project->type) }}</span>
            </div>
            <span class="badge badge-{{ \App\Models\Project::getStatusColor($project->status) }}">
                {{ \App\Models\Project::getStatusLabel($project->status) }}
            </span>
        </div>
        <div class="card-body">
            @if($project->description)
                <p style="color: var(--text-muted); margin-bottom: 1.5rem;">{{ $project->description }}</p>
            @endif

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <div style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.25rem;">Montant total</div>
                    <div style="font-size: 1.25rem; font-weight: 700;">{{ number_format($project->total_amount, 0, ',', ' ') }}€</div>
                </div>
                <div>
                    <div style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.25rem;">Montant payé</div>
                    <div style="font-size: 1.25rem; font-weight: 700; color: var(--success);">{{ number_format($project->paid_amount, 0, ',', ' ') }}€</div>
                </div>
                <div>
                    <div style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.25rem;">Reste à payer</div>
                    <div style="font-size: 1.25rem; font-weight: 700; color: var(--accent);">{{ number_format($project->getRemainingAmount(), 0, ',', ' ') }}€</div>
                </div>
                @if($project->deadline)
                    <div>
                        <div style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.25rem;">Deadline</div>
                        <div style="font-size: 1.1rem; font-weight: 600;">{{ $project->deadline->format('d/m/Y') }}</div>
                    </div>
                @endif
            </div>

            <!-- Payment Progress -->
            <div style="margin-bottom: 1rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span style="color: var(--text-muted); font-size: 0.85rem;">Progression des paiements</span>
                    <span style="font-weight: 600;">{{ $project->getProgressPercentage() }}%</span>
                </div>
                <div class="progress-bar" style="height: 10px;">
                    <div class="progress-bar-fill" style="width: {{ $project->getProgressPercentage() }}%"></div>
                </div>
            </div>

            @php
                $projectPendingPayments = $project->paymentRequests()->where('status', 'pending')->get();
            @endphp

            @if($projectPendingPayments->count() > 0)
                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                    <h4 style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1rem;">Paiements en attente pour ce projet</h4>
                    @foreach($projectPendingPayments as $payment)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: var(--bg); border-radius: 8px; margin-bottom: 0.5rem;">
                            <div>
                                <div style="font-weight: 600;">{{ $payment->title }}</div>
                                <span class="badge badge-yellow" style="margin-top: 0.25rem;">{{ \App\Models\PaymentRequest::getTypeLabel($payment->type) }}</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <span style="font-weight: 700; color: var(--accent);">{{ number_format($payment->amount, 0, ',', ' ') }}€</span>
                                <a href="{{ route('client.payment.checkout', $payment) }}" class="btn btn-sm btn-primary">Payer</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@empty
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <div class="empty-state-icon">📁</div>
                <p>Aucun projet pour le moment</p>
                <p style="font-size: 0.85rem; margin-top: 0.5rem; color: var(--text-muted);">
                    Vos projets apparaîtront ici une fois créés par l'administrateur.
                </p>
            </div>
        </div>
    </div>
@endforelse
@endsection
