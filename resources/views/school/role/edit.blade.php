@extends('layouts.app')
@section('title', 'Modifier le rôle')
@section('content')

    <div class="breadcrumbs-area">
        <h3>Modifier le rôle</h3>
        <ul>
            <li><a href="{{ route('school.role.index') }}">Rôles &amp; Permissions</a></li>
            <li>Modifier</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Modifier : {{ $role->name }}</h4>
                    <p class="sa-subtitle mb-0">Renommer ce rôle conserve toutes les permissions qui lui sont associées.</p>
                </div>
            </div>

            <form action="{{ route('school.role.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8 form-group">
                        <label for="name" style="font-weight: 600; color: #334155;">Nom du rôle <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end pt-3" style="gap: 10px; border-top: 1px solid #e2e8f0;">
                    <a href="{{ route('school.role.index') }}" class="btn btn-light" style="border-radius: 10px; font-weight: 600; padding: 10px 20px;">Annuler</a>
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark" style="border-radius: 10px; font-weight: 600;">
                        <i class="fas fa-save mr-2"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
