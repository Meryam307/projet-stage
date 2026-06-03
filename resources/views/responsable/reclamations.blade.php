@extends('layouts.app')

@section('page-title', 'Gestion des réclamations')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <span class="fw-semibold"><i class="bi bi-inbox me-2"></i>Toutes les réclamations</span>
    </div>
    <div class="card-body p-0">
        @if($reclamations->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">Aucune réclamation</p>
            </div>
        @else
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Citoyen</th>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Statut</th>
                        <th>Localisation</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reclamations as $r)
                    <tr>
                        <td class="text-muted">{{ $r->id }}</td>
                        <td>{{ $r->user->name ?? '-' }}</td>
                        <td>{{ $r->titre }}</td>
                        <td>{{ $r->categorie->nom ?? '-' }}</td>
                        <td>
                            <span class="badge badge-{{ $r->statut }}">
                                {{ ucfirst(str_replace('_', ' ', $r->statut)) }}
                            </span>
                        </td>
                        <td>
                            @if($r->latitude)
                                <span class="text-success"><i class="bi bi-geo-alt-fill"></i> Oui</span>
                            @else
                                <span class="text-muted"><i class="bi bi-geo-alt"></i> Non</span>
                            @endif
                        </td>
                        <td>{{ $r->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('responsable.show', $r->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Traiter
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