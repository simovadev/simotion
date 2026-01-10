@extends('client.layouts.app')

@section('title', 'Paiements')

@section('content')
<div class="page-header">
    <h1 class="page-title">Paiements</h1>
    <p class="page-subtitle">Gérez vos paiements en attente et consultez votre historique.</p>
</div>

<!-- Pending Payments -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Paiements en attente</h2>
        @if($pendingPayments->count() > 0)
            <span class="badge badge-yellow">{{ $pendingPayments->count() }} en attente</span>
        @endif
    </div>
    <div class="card-body">
        @forelse($pendingPayments as $payment)
            <div class="payment-card pending">
                <div class="payment-card-header">
                    <div>
                        <div class="payment-card-title">{{ $payment->title }}</div>
                        @if($payment->project)
                            <div class="payment-card-project">Projet: {{ $payment->project->name }}</div>
                        @endif
                        @if($payment->description)
                            <div class="payment-card-project" style="margin-top: 0.5rem;">{{ $payment->description }}</div>
                        @endif
                    </div>
                    <div class="payment-card-amount">{{ number_format($payment->amount, 0, ',', ' ') }}€</div>
                </div>
                <div class="payment-card-footer">
                    <div>
                        <span class="badge badge-yellow">{{ \App\Models\PaymentRequest::getTypeLabel($payment->type) }}</span>
                        @if($payment->due_date)
                            <span class="payment-card-date" style="margin-left: 1rem;">
                                Échéance: {{ $payment->due_date->format('d/m/Y') }}
                            </span>
                        @endif
                    </div>
                    <a href="{{ route('client.payment.checkout', $payment) }}" class="btn btn-primary">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        Payer par carte
                    </a>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-state-icon">✅</div>
                <p>Aucun paiement en attente</p>
                <p style="font-size: 0.85rem; margin-top: 0.5rem;">Vous êtes à jour dans vos paiements !</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Payment History -->
<div class="card">
    <div class="card-header">
        <h2 class="card-title">Historique des paiements</h2>
    </div>
    <div class="table-wrapper">
        @if($paidPayments->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Projet</th>
                        <th>Type</th>
                        <th>Montant</th>
                        <th>Date</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paidPayments as $payment)
                        <tr>
                            <td>{{ $payment->title }}</td>
                            <td>{{ $payment->project?->name ?? '-' }}</td>
                            <td>{{ \App\Models\PaymentRequest::getTypeLabel($payment->type) }}</td>
                            <td style="font-weight: 600;">{{ number_format($payment->amount, 0, ',', ' ') }}€</td>
                            <td>{{ $payment->paid_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td>
                                <span class="badge badge-{{ \App\Models\PaymentRequest::getStatusColor($payment->status) }}">
                                    {{ \App\Models\PaymentRequest::getStatusLabel($payment->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">📄</div>
                <p>Aucun paiement effectué pour le moment</p>
            </div>
        @endif
    </div>
</div>
@endsection
