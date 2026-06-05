@extends('layouts.app')

@section('page-title', 'Nouvelle réclamation')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <span class="fw-semibold"><i class="bi bi-plus-circle me-2"></i>Soumettre une réclamation</span>
    </div>
    <div class="card-body">
        <form action="{{ route('citoyen.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror"
                    value="{{ old('titre') }}" placeholder="Ex: Problème d'éclairage rue Hassan II">
                @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Catégorie <span class="text-danger">*</span></label>
                <select name="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror">
                    <option value="">-- Choisir une catégorie --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }}
                        </option>
                    @endforeach
                </select>
                @error('categorie_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                    placeholder="Décrivez le problème en détail...">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Photo / Document (optionnel)</label>
                <input type="file" name="fichier" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                <div class="form-text">Formats acceptés: JPG, PNG, PDF — Max 2MB</div>
            </div>

            <!-- Carte Leaflet -->
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-geo-alt me-1"></i> Localisation du problème
                </label>
                <button type="button" class="btn btn-outline-primary btn-sm mb-2" onclick="detecterPosition()">
                    <i class="bi bi-crosshair me-1"></i> Détecter ma position automatiquement
                </button>
                <div class="d-block">
                    <span class="text-muted small">(ou cliquez sur la carte pour marquer l'emplacement)</span>
                </div>
                <div id="map" style="height: 350px; border-radius: 10px; border: 1px solid #dee2e6; margin-top: 8px;"></div>
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
                <input type="text" name="adresse" id="adresse" class="form-control mt-2"
                    placeholder="Adresse détectée automatiquement..." readonly>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send me-1"></i> Soumettre
                </button>
                <a href="{{ route('citoyen.dashboard') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var map = L.map('map').setView([34.0372, -4.9998], 14);

    // Limiter la carte à Fès uniquement
    map.setMaxBounds([
        [33.85, -5.25],
        [34.20, -4.75]
    ]);
    map.setMinZoom(12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var marker;

    map.on('click', function(e) {
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;

        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        if (marker) {
            marker.setLatLng(e.latlng);
        } else {
            marker = L.marker(e.latlng).addTo(map);
        }

        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
            .then(r => r.json())
            .then(data => {
                document.getElementById('adresse').value = data.display_name || '';
            });
    });

    function detecterPosition() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;

                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;

                var latlng = L.latLng(lat, lng);
                map.setView(latlng, 16);

                if (marker) {
                    marker.setLatLng(latlng);
                } else {
                    marker = L.marker(latlng).addTo(map);
                }

                fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
                    .then(r => r.json())
                    .then(data => {
                        document.getElementById('adresse').value = data.display_name || '';
                    });
            }, function() {
                alert('Impossible de détecter votre position. Cliquez sur la carte manuellement.');
            });
        } else {
            alert('La géolocalisation n\'est pas supportée par votre navigateur.');
        }
    }
</script>
@endpush