@extends('layouts.app')

@section('page-title', 'Traiter la réclamation')

@section('content')

<div class="row g-3">

    <!-- Détails + Actions -->
    <div class="col-md-8">

        <!-- Info réclamation -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-file-text me-2"></i>{{ $reclamation->titre }}</span>
                <span class="badge badge-{{ $reclamation->statut }}">
                    {{ ucfirst(str_replace('_', ' ', $reclamation->statut)) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <small class="text-muted">Citoyen</small>
                        <p class="fw-semibold mb-0">{{ $reclamation->user->name ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Catégorie</small>
                        <p class="fw-semibold mb-0">{{ $reclamation->categorie->nom ?? '-' }}</p>
                    </div>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Description</small>
                    <p class="mb-0">{{ $reclamation->description }}</p>
                </div>
                @if($reclamation->fichier)
                <div class="mb-3">
                    <small class="text-muted">Fichier joint</small><br>
                    <a href="{{ Storage::url($reclamation->fichier) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-1">
                        <i class="bi bi-paperclip me-1"></i> Voir le fichier
                    </a>
                </div>
                @endif
                @if($reclamation->reponse)
                <div class="alert alert-info">
                    <strong><i class="bi bi-chat-dots me-1"></i> Réponse actuelle:</strong>
                    <p class="mb-0 mt-1">{{ $reclamation->reponse }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Changer statut -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white">
                <span class="fw-semibold"><i class="bi bi-arrow-repeat me-2"></i>Changer le statut</span>
            </div>
            <div class="card-body">
                <form action="{{ route('responsable.updateStatut', $reclamation->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-2">
                        <div class="col-md-6">
                            <select name="statut" class="form-select">
                                @foreach(['recue', 'en_cours', 'en_attente', 'resolue', 'rejetee'] as $s)
                                    <option value="{{ $s }}" {{ $reclamation->statut === $s ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="commentaire" class="form-control" placeholder="Commentaire (optionnel)">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-arrow-repeat me-1"></i> Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Répondre -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white">
                <span class="fw-semibold"><i class="bi bi-chat-dots me-2"></i>Envoyer une réponse</span>
            </div>
            <div class="card-body">
                <form action="{{ route('responsable.repondre', $reclamation->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <textarea name="reponse" rows="3" class="form-control @error('reponse') is-invalid @enderror"
                            placeholder="Écrivez votre réponse au citoyen...">{{ old('reponse', $reclamation->reponse) }}</textarea>
                        @error('reponse') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-send me-1"></i> Envoyer la réponse
                    </button>
                </form>
            </div>
        </div>

        <!-- Historique -->
        @if($reclamation->historiques->count() > 0)
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <span class="fw-semibold"><i class="bi bi-clock-history me-2"></i>Historique</span>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($reclamation->historiques as $h)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <span>
                                <span class="badge badge-{{ $h->ancien_statut }}">{{ ucfirst(str_replace('_', ' ', $h->ancien_statut)) }}</span>
                                <i class="bi bi-arrow-right mx-2"></i>
                                <span class="badge badge-{{ $h->nouveau_statut }}">{{ ucfirst(str_replace('_', ' ', $h->nouveau_statut)) }}</span>
                            </span>
                            <small class="text-muted">{{ $h->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        @if($h->commentaire)
                            <small class="text-muted mt-1 d-block">{{ $h->commentaire }}</small>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

    </div>

    <!-- Carte -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <span class="fw-semibold"><i class="bi bi-geo-alt me-2"></i>Localisation</span>
            </div>
            <div class="card-body p-2">
                @if($reclamation->latitude && $reclamation->longitude)
                    <div id="map" style="height:300px; border-radius:8px;"></div>
                    @if($reclamation->adresse)
                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-pin-map me-1"></i>{{ $reclamation->adresse }}
                        </small>
                    @endif
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-geo-alt fs-2"></i>
                        <p class="small mt-2">Aucune localisation</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

<div class="mt-3">
    <a href="{{ route('responsable.reclamations') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Retour
    </a>
</div>

@endsection

@if($reclamation->latitude && $reclamation->longitude)
@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var map = L.map('map').setView([{{ $reclamation->latitude }}, {{ $reclamation->longitude }}], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    L.marker([{{ $reclamation->latitude }}, {{ $reclamation->longitude }}])
        .addTo(map)
        .bindPopup("{{ $reclamation->titre }}")
        .openPopup();
</script>
@endpush
@endif