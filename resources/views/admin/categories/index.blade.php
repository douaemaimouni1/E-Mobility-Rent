@extends('layouts.app')

@section('title', 'Gestion des catégories')

@section('content')
<div class="em-breadcrumb">ADMINISTRATION / CATÉGORIES</div>
<div class="em-title">Gestion des catégories</div>

@if(session('succes'))
    <div class="alert alert-success">{{ session('succes') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-8">
        <div class="em-card">
            <h2>Catégories ({{ $categories->count() }})</h2>

            @foreach($categories as $c)
                <div class="em-hist" style="align-items:flex-start;gap:12px">
                    <form method="POST" action="{{ route('admin.categories.update', $c->id_categorie) }}"
                          class="d-flex gap-2 flex-grow-1 flex-wrap">
                        @csrf @method('PUT')
                        <input type="text" name="nom" value="{{ $c->nom }}" class="form-control" style="max-width:220px">
                        <input type="text" name="description" value="{{ $c->description }}" class="form-control" style="flex:1;min-width:160px">
                        <button class="em-btn em-btn-yellow">Enregistrer</button>
                    </form>

                    <div class="d-flex align-items-center gap-2">
                        <small>{{ $compteurs[$c->id_categorie] ?? 0 }} objet(s)</small>
                        <form method="POST" action="{{ route('admin.categories.destroy', $c->id_categorie) }}"
                              onsubmit="return confirm('Supprimer cette catégorie ?')">
                            @csrf @method('DELETE')
                            <button class="em-btn em-btn-dark">Supprimer</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-4">
        <div class="em-card">
            <h2>Ajouter une catégorie</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" value="{{ old('description') }}" class="form-control">
                </div>
                <button class="em-btn em-btn-yellow">Ajouter</button>
            </form>
        </div>
    </div>
</div>
@endsection