@extends('admin.layouts.app')

@section('title', 'Clients')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Gestion des Clients</h1>
        <p class="page-subtitle">{{ $clients->count() }} clients enregistrés</p>
    </div>
    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nouveau client
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Liste des clients</h2>
    </div>
    @if($clients->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Entreprise</th>
                    <th>Projets</th>
                    <th>Paiements</th>
                    <th>Statut</th>
                    <th>Inscrit le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clients as $client)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $client->name }}</div>
                            <div style="color: var(--text-muted); font-size: 0.85rem;">{{ $client->email }}</div>
                            @if($client->phone)
                                <div style="color: var(--text-muted); font-size: 0.8rem;">{{ $client->phone }}</div>
                            @endif
                        </td>
                        <td>{{ $client->company ?? '-' }}</td>
                        <td>
                            <span class="badge badge-blue">{{ $client->projects_count }} projet(s)</span>
                        </td>
                        <td>
                            @php
                                $pending = $client->paymentRequests->where('status', 'pending')->sum('amount');
                            @endphp
                            @if($pending > 0)
                                <span class="badge badge-yellow">{{ number_format($pending, 0, ',', ' ') }}€ en attente</span>
                            @else
                                <span class="badge badge-green">À jour</span>
                            @endif
                        </td>
                        <td>
                            @if($client->is_active)
                                <span class="badge badge-green">Actif</span>
                            @else
                                <span class="badge badge-red">Désactivé</span>
                            @endif
                        </td>
                        <td>{{ $client->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-sm btn-secondary">Voir</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">👥</div>
            <p>Aucun client pour le moment</p>
            <a href="{{ route('admin.clients.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Créer le premier client</a>
        </div>
    @endif
</div>
@endsection
