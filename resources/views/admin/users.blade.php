@extends('layouts.app')

@section('page-title', 'Gestion des utilisateurs')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <span class="fw-semibold"><i class="bi bi-people me-2"></i>Utilisateurs</span>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Réclamations</th>
                    <th>Inscrit le</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td class="text-muted">{{ $u->id }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @if($u->role === 'admin')
                            <span class="badge bg-danger">Admin</span>
                        @elseif($u->role === 'responsable')
                            <span class="badge bg-warning text-dark">Responsable</span>
                        @else
                            <span class="badge bg-primary">Citoyen</span>
                        @endif
                    </td>
                    <td>{{ $u->reclamations->count() }}</td>
                    <td>{{ $u->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('admin.edit', $u->id) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @if(auth()->id() !== $u->id)
                        <form action="{{ route('admin.destroy', $u->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Supprimer cet utilisateur?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection