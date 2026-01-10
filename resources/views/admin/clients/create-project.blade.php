@extends('admin.layouts.app')

@section('title', 'Nouveau Projet')

@section('content')
<div class="breadcrumb">
    <a href="{{ route('admin.clients.index') }}">Clients</a>
    <span>›</span>
    <a href="{{ route('admin.clients.show', $client) }}">{{ $client->name }}</a>
    <span>›</span>
    <span>Nouveau projet</span>
</div>

<div class="page-header">
    <h1 class="page-title">Créer un projet pour {{ $client->name }}</h1>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h2 class="card-title">Détails du projet</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.clients.store-project', $client) }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Nom du projet *</label>
                <input type="text" name="name" class="form-input" value="{{ old('name') }}" required>
                @error('name')<small style="color: var(--danger);">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-textarea">{{ old('description') }}</textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Type de projet *</label>
                    <select name="type" class="form-select" required>
                        <option value="vitrine" {{ old('type') === 'vitrine' ? 'selected' : '' }}>Site Vitrine (400€)</option>
                        <option value="ecommerce" {{ old('type') === 'ecommerce' ? 'selected' : '' }}>E-commerce (2000€+)</option>
                        <option value="saas" {{ old('type') === 'saas' ? 'selected' : '' }}>SaaS / App Web</option>
                        <option value="automation" {{ old('type') === 'automation' ? 'selected' : '' }}>Automatisation (350€)</option>
                        <option value="custom" {{ old('type') === 'custom' ? 'selected' : '' }}>Projet sur mesure</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Montant total (€) *</label>
                    <input type="number" name="total_amount" class="form-input" value="{{ old('total_amount') }}" step="0.01" min="0" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deadline</label>
                <input type="date" name="deadline" class="form-input" value="{{ old('deadline') }}">
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Créer le projet</button>
                <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
