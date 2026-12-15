@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')

@section('content')
<div class="em-breadcrumb">ADMINISTRATION / UTILISATEURS</div>
<div class="em-title">Gestion des utilisateurs</div>

@if(session('succes'))
    <div class="alert alert-success">{{ session('succes') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
    </div>
@endif

<div class="em-card">
    <form method="GET" class="d-flex gap-2 flex-wrap mb-3">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="max-width:260px" placeholder="Nom, prénom ou email">
        <select name="role" class="form-select" style="max-width:180px">
            <option value="">Tous les rôles</option>
            @foreach(['CLIENT' => 'Client', 'PARTENAIRE' => 'Partenaire', 'ADMIN' => 'Admin'] as $val => $lib)
                <option value="{{ $val }}" @selected(request('role') === $val)>{{ $lib }}</option>
            @endforeach
        </select>
        <button class="em-btn em-btn-yellow">Filtrer</button>
    </form>

    <div class="table-responsive">
        <table class="table align-middle" style="font-size:13px">
            <thead>
                <tr>
                    <th>Nom</th><th>Email</th><th>Ville</th><th>Rôle</th><th>Inscrit le</th><th>Statut</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($utilisateurs as $u)
                <tr>
                    <td>
                    @if($u->role === 'ADMIN')
                    {{ $u->prenom }} {{ $u->nom }}
                   @else
               <a href="{{ route('admin.utilisateurs.show', $u->id_utilisateur) }}" style="color:inherit;font-weight:600">{{ $u->prenom }} {{ $u->nom }}</a>
                  @endif
               </td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->ville ?: '-' }}</td>
                    <td><span class="em-pill">{{ ucfirst(strtolower($u->role)) }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($u->date_inscription)->format('d/m/Y') }}</td>
                    <td>
                        <span class="em-status {{ $u->compte_actif ? '' : 'ko' }}">{{ $u->compte_actif ? 'Actif' : 'Bloqué' }}</span>
                    </td>
                    <td class="text-end">
                        @if($u->id_utilisateur !== auth()->id())
                            <form method="POST" action="{{ route('admin.utilisateurs.statut', $u->id_utilisateur) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="em-btn em-btn-yellow" style="padding:4px 12px">{{ $u->compte_actif ? 'Bloquer' : 'Débloquer' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.utilisateurs.destroy', $u->id_utilisateur) }}" class="d-inline"
                                  onsubmit="return confirm('Supprimer ce compte ?')">
                                @csrf @method('DELETE')
                                <button class="em-btn em-btn-dark" style="padding:4px 12px">Supprimer</button>
                            </form>
                        @else
                            <small class="text-muted">Vous</small>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="em-empty">Aucun utilisateur trouvé.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $utilisateurs->links() }}
</div>
@endsection