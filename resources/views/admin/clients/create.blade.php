@extends('admin.layouts.app')

@section('title', 'Nouveau Client')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.clients.index') }}">Clients</a>
    <span>›</span>
    <span>Nouveau client</span>
</div>

<div class="page-header">
    <h1 class="page-title">Créer un nouveau client</h1>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h2 class="card-title">Informations du client</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.clients.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Nom complet *</label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" required>
                @error('name')<small style="color: var(--danger);">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
                @error('email')<small style="color: var(--danger);">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Entreprise</label>
                <input type="text" name="company" class="form-input" value="{{ old('company') }}">
            </div>

            <div class="form-group">
                <label class="form-label">Téléphone</label>
                <input type="tel" name="phone" class="form-input" value="{{ old('phone') }}">
            </div>

            <div class="form-group">
                <label class="form-label">Mot de passe *</label>
                <input type="text" name="password" class="form-input" value="{{ old('password', \Illuminate\Support\Str::random(12)) }}" required>
                <small style="color: var(--text-muted);">Le client utilisera ce mot de passe pour se connecter à son espace client.</small>
                @error('password')<small style="color: var(--danger);">{{ $message }}</small>@enderror
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Créer le client</button>
                <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
