@extends('layouts.app')
@section('title', 'Permissions du rôle')
@section('content')

    <div class="breadcrumbs-area">
        <h3>Permissions de l'établissement</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('school.role.index') }}">Rôles &amp; Permissions</a></li>
            <li>{{ $role->name }}</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3 class="mb-1">Assigner des permissions à : <span style="color: #042954;">{{ $role->name }}</span></h3>
                    <p class="sa-subtitle mb-0">Seules les permissions de gestion de votre établissement sont disponibles.</p>
                </div>
                <div class="d-flex" style="gap: 8px;">
                    <button type="button" class="btn btn-light btn-sm" onclick="toggleAllPermissions(true)" style="border-radius: 8px; font-weight: 600;">Tout cocher</button>
                    <button type="button" class="btn btn-light btn-sm" onclick="toggleAllPermissions(false)" style="border-radius: 8px; font-weight: 600;">Tout décocher</button>
                </div>
            </div>

            <form action="{{ route('school.role.update_permissions', $role->id) }}" method="POST">
                @csrf

                <div class="row">
                    @foreach($groupedCatalog as $moduleKey => $module)
                        <div class="col-12 col-md-6 col-xl-4 mb-4">
                            <div style="border: 1px solid #e2e8f0; border-radius: 12px; background: #ffffff; height: 100%; overflow: hidden;">
                                <div class="d-flex align-items-center justify-content-between px-3 py-2" style="background: #042954; color: #ffffff;">
                                    <span style="font-weight: 700; font-size: 13.5px;">
                                        <i class="fas fa-folder-open mr-2" style="color: #ffae01;"></i>{{ $module['label'] }}
                                    </span>
                                    <button type="button" class="btn btn-sm p-0 text-white" style="font-size: 11px; text-decoration: underline;" onclick="toggleModulePermissions('{{ $moduleKey }}')">
                                        Basculer
                                    </button>
                                </div>
                                <div class="p-3">
                                    @foreach($module['permissions'] as $permName => $permLabel)
                                        @if(isset($permissionsByName[$permName]))
                                            <label class="d-flex align-items-start mb-2" style="gap: 8px; cursor: pointer; font-size: 13px; color: #1e293b; font-weight: 500;">
                                                <input
                                                    type="checkbox"
                                                    name="permissions[]"
                                                    value="{{ $permName }}"
                                                    class="perm-checkbox perm-module-{{ $moduleKey }}"
                                                    style="margin-top: 3px;"
                                                    {{ in_array($permName, old('permissions', $rolePermissionNames), true) ? 'checked' : '' }}
                                                >
                                                <span>
                                                    <span style="display: block;">{{ $permLabel }}</span>
                                                    <small style="color: #64748b; font-size: 11px;"><code>{{ $permName }}</code></small>
                                                </span>
                                            </label>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-end pt-3" style="gap: 10px; border-top: 1px solid #e2e8f0;">
                    <a href="{{ route('school.role.index') }}" class="btn btn-light" style="border-radius: 10px; font-weight: 600; padding: 10px 20px;">Annuler</a>
                    <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark" style="border-radius: 10px; font-weight: 600;">
                        <i class="fas fa-save mr-2"></i> Enregistrer les permissions
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleAllPermissions(checked) {
            document.querySelectorAll('.perm-checkbox').forEach(function (cb) {
                cb.checked = checked;
            });
        }

        function toggleModulePermissions(moduleKey) {
            var boxes = Array.from(document.querySelectorAll('.perm-module-' + moduleKey));
            var allChecked = boxes.length > 0 && boxes.every(function (cb) { return cb.checked; });
            boxes.forEach(function (cb) { cb.checked = !allChecked; });
        }
    </script>
    @endpush

@endsection
