@extends('layouts.app')

@section('page-title', 'Tableau de bord — Admin')

@section('content')

<div class="row g-3 mb-4">
    <div class="col-md-2">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small mb-1">Utilisateurs</div>
                <div class="fs-3 fw-bold text-primary">{{ $totalUsers }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small mb-1">Réclamations</div>
                <div class="fs-3 fw-bold text-dark">{{ $totalReclamations }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small mb-1">En cours</div>
                <div class="fs-3 fw-bold text-warning">{{ $enCours }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small mb-1">Résolues</div>
                <div class="fs-3 fw-bold text-success">{{ $resolues }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small mb-1">Rejetées</div>
                <div class="fs-3 fw-bold text-danger">{{ $rejetees }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small mb-1">Catégories</div>
                <div class="fs-3 fw-bold text-info">{{ $totalCategories }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">

    <!-- Réclamations récentes -->
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-clipboard-data me-2"></i>Réclamations récentes</span>
                <a href="{{ route('admin.reclamations') }}" class="btn btn-outline-primary btn-sm">Voir tout</a>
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
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reclamations as $r)
                            <tr>
                                <td class="text-muted">{{ $r->id }}</td>
                                <td>{{ $r->user->name ?? '-' }}</td>
                                <td>{{ $r->titre }}</td>
                                <td>
                                    <span class="badge badge-{{ $r->statut }}">
                                        {{ ucfirst(str_replace('_', ' ', $r->statut)) }}
                                    </span>
                                </td>
                                <td>{{ $r->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <!-- Carte globale -->
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white">
                <span class="fw-semibold"><i class="bi bi-map me-2"></i>Carte des réclamations — Fès</span>
                <span class="badge bg-primary ms-2">{{ $reclamationsMap->count() }} géolocalisées</span>
            </div>
            <div class="card-body p-2">
                <div id="mapAdmin" style="height:350px; border-radius:8px;"></div>
                <div class="d-flex flex-wrap gap-2 mt-2">
                    <small><span class="badge" style="background:#6b7280;">●</span> Soumise</small>
                    <small><span class="badge" style="background:#3b82f6;">●</span> Reçue</small>
                    <small><span class="badge" style="background:#f59e0b;">●</span> En cours</small>
                    <small><span class="badge" style="background:#10b981;">●</span> Résolue</small>
                    <small><span class="badge" style="background:#ef4444;">●</span> Rejetée</small>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var map = L.map('mapAdmin').setView([34.0372, -4.9998], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var colors = {
        'soumise':    '#6b7280',
        'recue':      '#3b82f6',
        'en_cours':   '#f59e0b',
        'en_attente': '#8b5cf6',
        'resolue':    '#10b981',
        'rejetee':    '#ef4444'
    };

    var reclamations = @json($reclamationsMap);

    reclamations.forEach(function(r) {
        if (r.latitude && r.longitude) {
            var color = colors[r.statut] || '#6b7280';

            var icon = L.divIcon({
                className: '',
                html: '<div style="width:14px;height:14px;background:' + color + ';border-radius:50%;border:2px solid white;box-shadow:0 1px 4px rgba(0,0,0,0.4);"></div>',
                iconSize: [14, 14],
                iconAnchor: [7, 7]
            });

            L.marker([r.latitude, r.longitude], {icon: icon})
                .addTo(map)
                .bindPopup(
                    '<strong>' + r.titre + '</strong><br>' +
                    'Citoyen: ' + (r.user ? r.user.name : '-') + '<br>' +
                    'Statut: <span style="color:' + color + ';">' + r.statut + '</span><br>' +
                    'Date: ' + new Date(r.created_at).toLocaleDateString('fr-FR')
                );
        }
    });
</script>
@endpush