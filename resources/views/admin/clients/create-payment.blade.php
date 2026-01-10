@extends('admin.layouts.app')

@section('title', 'Nouvelle Demande de Paiement')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.clients.index') }}">Clients</a>
    <span>›</span>
    <a href="{{ route('admin.clients.show', $client) }}">{{ $client->name }}</a>
    <span>›</span>
    <span>Nouvelle demande de paiement</span>
</div>

<div class="page-header">
    <h1 class="page-title">Demander un paiement à {{ $client->name }}</h1>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h2 class="card-title">Détails du paiement</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.clients.store-payment', $client) }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Titre *</label>
                <input type="text" name="title" class="form-input" value="{{ old('title') }}" placeholder="ex: Acompte 50% - Site vitrine" required>
                @error('title')<small style="color: var(--danger);">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Description (visible par le client)</label>
                <textarea name="description" class="form-textarea" placeholder="Détails supplémentaires...">{{ old('description') }}</textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Montant (€) *</label>
                    <input type="number" name="amount" class="form-input" value="{{ old('amount') }}" step="0.01" min="1" required>
                    @error('amount')<small style="color: var(--danger);">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select" required>
                        <option value="deposit" {{ old('type') === 'deposit' ? 'selected' : '' }}>Acompte (50%)</option>
                        <option value="milestone" {{ old('type') === 'milestone' ? 'selected' : '' }}>Étape</option>
                        <option value="final" {{ old('type') === 'final' ? 'selected' : '' }}>Solde final (50%)</option>
                        <option value="maintenance" {{ old('type') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        <option value="other" {{ old('type') === 'other' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Projet associé</label>
                    <select name="project_id" class="form-select">
                        <option value="">Aucun projet</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->name }} ({{ number_format($project->total_amount, 0, ',', ' ') }}€)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Date d'échéance</label>
                    <input type="date" name="due_date" class="form-input" value="{{ old('due_date') }}">
                </div>
            </div>

            <div style="background: rgba(255, 77, 0, 0.1); border: 1px solid rgba(255, 77, 0, 0.3); border-radius: 8px; padding: 1rem; margin: 1.5rem 0;">
                <p style="color: var(--accent); font-size: 0.9rem;">
                    <strong>Note:</strong> Une fois créée, cette demande de paiement sera visible dans l'espace client de {{ $client->name }}.
                    Le client pourra payer directement par carte bancaire via Stripe.
                </p>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">Envoyer la demande</button>
                <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
