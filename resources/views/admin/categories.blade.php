@extends('layouts.app')

@section('page-title', 'Gestion des catégories')

@section('content')

<div class="row g-3">

    <!-- Formulaire ajout -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <span class="fw-semibold"><i class="bi bi-plus-circle me-2"></i>Nouvelle catégorie</span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                            value="{{ old('nom') }}" placeholder="Ex: Voirie, Eau, Propreté...">
                        @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="3" class="form-control"
                            placeholder="Description optionnelle...">{{ old('description') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus-circle me-1"></i> Ajouter
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Liste catégories -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <span class="fw-semibold"><i class="bi bi-tags me-2"></i>Catégories ({{ $categories->count() }})</span>
            </div>
            <div class="card-body p-0">
                @if($categories->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-tags fs-1"></i>
                        <p class="mt-2">Aucune catégorie</p>
                    </div>
                @else
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>Réclamations</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $cat)
                            <tr>
                                <td class="fw-semibold">{{ $cat->nom }}</td>
                                <td class="text-muted">{{ $cat->description ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $cat->reclamations_count }}</span>
                                </td>
                                <td>
                                    <form action="{{ route('admin.categories.delete', $cat->id) }}" method="POST"
                                        onsubmit="return confirm('Supprimer cette catégorie?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection