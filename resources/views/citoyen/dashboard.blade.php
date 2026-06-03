@extends('layouts.app')

@section('page-title', 'Mon tableau de bord')

@section('content')

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small mb-1">Total réclamations</div>
                <div class="fs-3 fw-bold text-primary">{{ $reclamations->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small mb-1">En cours</div>
                <div class="fs-3 fw-bold text-warning">{{ $reclamations->where('statut', 'en_cours')->count() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small mb-1">Résolues</div>
                <div class="fs-3 fw-bold text-success">{{ $reclamations->where('statut', 'resolue')->count() }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Réclamations récentes</span>
        <a href="{{ route('citoyen.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Nouvelle réclamation
        </a>
    </div>
    <div class="card-body p-0">
        @if($reclamations->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">Aucune réclamation pour le moment</p>
                <a href="{{ route('citoyen.create') }}" class="btn btn-primary btn-sm">Soumettre une réclamation</a>
            </div>
        @else
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reclamations as $r)
                    <tr>
                        <td>{{ $r->titre }}</td>
                        <td>{{ $r->categorie->nom ?? '-' }}</td>
                        <td>
                            <span class="badge badge-{{ $r->statut }}">
                                {{ ucfirst(str_replace('_', ' ', $r->statut)) }}
                            </span>
                        </td>
                        <td>{{ $r->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('citoyen.show', $r->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

@endsection