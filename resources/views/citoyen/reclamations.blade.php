@extends('layouts.app')

@section('page-title', 'Mes réclamations')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="bi bi-list-ul me-2"></i>Mes réclamations</span>
        <a href="{{ route('citoyen.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Nouvelle
        </a>
    </div>
    <div class="card-body p-0">
        @if($reclamations->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">Aucune réclamation</p>
                <a href="{{ route('citoyen.create') }}" class="btn btn-primary btn-sm">Soumettre</a>
            </div>
        @else
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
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
                        <td class="text-muted">{{ $r->id }}</td>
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
                                <i class="bi bi-eye"></i> Voir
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