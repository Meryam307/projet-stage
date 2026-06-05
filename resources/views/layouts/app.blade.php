<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ReclaFlow</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root { --sidebar-width: 250px; }
        body { background-color: #f1f5f9; }
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3a8a 0%, #2563eb 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
        }
        .sidebar .brand {
            padding: 20px;
            color: white;
            font-size: 1.4rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        .sidebar .nav-link i { margin-right: 10px; font-size: 1.1rem; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar {
            background: white;
            padding: 15px 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar .page-title { font-size: 1.2rem; font-weight: 600; color: #1e3a8a; margin: 0; }
        .content-area { padding: 25px; }
        .badge-soumise    { background-color: #6b7280 !important; }
        .badge-recue      { background-color: #3b82f6 !important; }
        .badge-en_cours   { background-color: #f59e0b !important; }
        .badge-en_attente { background-color: #8b5cf6 !important; }
        .badge-resolue    { background-color: #10b981 !important; }
        .badge-rejetee    { background-color: #ef4444 !important; }
    </style>

    @stack('styles')
</head>
<body>

<div class="sidebar">
    <div class="brand">
        <i class="bi bi-patch-check-fill"></i> ReclaFlow
    </div>
    <nav class="nav flex-column mt-3">
        @if(auth()->user()->role === 'citoyen')
            <a href="{{ route('citoyen.dashboard') }}" class="nav-link {{ request()->routeIs('citoyen.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house"></i> Tableau de bord
            </a>
            <a href="{{ route('citoyen.reclamations') }}" class="nav-link {{ request()->routeIs('citoyen.reclamations') ? 'active' : '' }}">
                <i class="bi bi-list-ul"></i> Mes réclamations
            </a>
            <a href="{{ route('citoyen.create') }}" class="nav-link {{ request()->routeIs('citoyen.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Nouvelle réclamation
            </a>
        @elseif(auth()->user()->role === 'responsable')
            <a href="{{ route('responsable.dashboard') }}" class="nav-link {{ request()->routeIs('responsable.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house"></i> Tableau de bord
            </a>
            <a href="{{ route('responsable.reclamations') }}" class="nav-link {{ request()->routeIs('responsable.reclamations') ? 'active' : '' }}">
                <i class="bi bi-inbox"></i> Réclamations
            </a>
        @elseif(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house"></i> Tableau de bord
            </a>
            <a href="{{ route('admin.index') }}" class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Utilisateurs
            </a>
            <a href="{{ route('admin.categories') }}" class="nav-link {{ request()->routeIs('admin.categories') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Catégories
            </a>
            <a href="{{ route('admin.reclamations') }}" class="nav-link {{ request()->routeIs('admin.reclamations') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data"></i> Réclamations
            </a>
        @endif
    </nav>

    <div style="position:absolute; bottom:0; width:100%; padding:15px; border-top:1px solid rgba(255,255,255,0.2);">
        <div style="color:rgba(255,255,255,0.9); font-size:0.85rem; margin-bottom:8px;">
            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
            <span class="badge bg-light text-dark ms-1" style="font-size:0.7rem;">{{ auth()->user()->role }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100">
                <i class="bi bi-box-arrow-left"></i> Déconnexion
            </button>
        </form>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <h5 class="page-title">@yield('page-title', 'ReclaFlow')</h5>
        <div class="d-flex align-items-center gap-3">

            <!-- Notifications -->
            @php
                $notifCount = auth()->user()->notifications()->where('lu', false)->count();
                $role = auth()->user()->role;
            @endphp
            <div class="position-relative dropdown">
                <i class="bi bi-bell text-muted" style="font-size:1.2rem; cursor:pointer;"
                   data-bs-toggle="dropdown" aria-expanded="false"></i>
                @if($notifCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:9px;">
                        {{ $notifCount }}
                    </span>
                @endif
                <ul class="dropdown-menu dropdown-menu-end shadow" style="width:320px; max-height:400px; overflow-y:auto;">
                    <li class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">Notifications
                            @if($notifCount > 0)
                                <span class="badge bg-danger ms-1">{{ $notifCount }}</span>
                            @endif
                        </span>
                    </li>
                    @forelse(auth()->user()->notifications()->latest()->take(5)->get() as $notif)
                    <li>
                        <form method="POST" action="{{ route($role . '.notifications.lu', $notif->id) }}">
                            @csrf
                            <button type="submit" class="dropdown-item {{ $notif->lu ? '' : 'bg-light fw-semibold' }} py-2 text-start w-100 border-0" style="background:none;">
                                <div class="small text-dark">{{ $notif->message }}</div>
                                <div class="text-muted" style="font-size:11px;">
                                    {{ $notif->created_at->diffForHumans() }}
                                    @if(!$notif->lu)
                                        <span class="badge bg-danger ms-1" style="font-size:9px;">Nouveau</span>
                                    @endif
                                </div>
                            </button>
                        </form>
                    </li>
                    @empty
                    <li><div class="dropdown-item text-muted small py-3 text-center">Aucune notification</div></li>
                    @endforelse
                </ul>
            </div>

            <span class="text-muted" style="font-size:0.9rem;">{{ now()->format('d/m/Y') }}</span>
        </div>
    </div>

    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>