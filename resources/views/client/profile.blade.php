@extends('client.layouts.app')

@section('title', 'Profil')

@section('content')
<div class="page-header">
    <h1 class="page-title">Mon Profil</h1>
    <p class="page-subtitle">Gérez vos informations personnelles.</p>
</div>

<div class="grid-2">
    <!-- Profile Form -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Informations personnelles</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('client.profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label class="form-label">Nom complet</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $client->name) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-input" value="{{ $client->email }}" disabled style="opacity: 0.6;">
                    <small style="color: var(--text-muted); font-size: 0.75rem;">L'email ne peut pas être modifié.</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Entreprise (optionnel)</label>
                    <input type="text" name="company" class="form-input" value="{{ old('company', $client->company) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Téléphone (optionnel)</label>
                    <input type="tel" name="phone" class="form-input" value="{{ old('phone', $client->phone) }}">
                </div>

                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </form>
        </div>
    </div>

    <!-- Account Stats -->
    <div>
        <div class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header">
                <h2 class="card-title">Résumé du compte</h2>
            </div>
            <div class="card-body">
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
                        <span style="color: var(--text-muted);">Membre depuis</span>
                        <span style="font-weight: 600;">{{ $client->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
                        <span style="color: var(--text-muted);">Dernière connexion</span>
                        <span style="font-weight: 600;">{{ $client->last_login_at?->format('d/m/Y H:i') ?? 'N/A' }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
                        <span style="color: var(--text-muted);">Total payé</span>
                        <span style="font-weight: 600; color: var(--success);">{{ number_format($client->getTotalPaid(), 0, ',', ' ') }}€</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-muted);">En attente</span>
                        <span style="font-weight: 600; color: var(--warning);">{{ number_format($client->getTotalPending(), 0, ',', ' ') }}€</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Besoin d'aide ?</h2>
            </div>
            <div class="card-body">
                <p style="color: var(--text-muted); margin-bottom: 1rem; font-size: 0.9rem;">
                    Pour toute question concernant vos projets ou paiements, n'hésitez pas à me contacter.
                </p>
                <a href="{{ route('contact') }}" class="btn btn-secondary" style="width: 100%;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Contacter le support
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
