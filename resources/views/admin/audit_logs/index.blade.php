@extends('layouts.app')
@section('title', "Journal d'audits")
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Journal d'audits</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Journal d'audits</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Historique des activités de la plateforme</h3>
                    <p class="sa-subtitle">{{ $logs->total() }} événement(s) enregistré(s)</p>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.audit_logs.index') }}" class="sa-filter-bar">
                <div style="flex: 1 1 240px;">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher (utilisateur, description, module)..." class="form-control">
                </div>
                <div style="flex: 0 1 220px;">
                    <select name="action" class="form-control">
                        <option value="">Toutes les actions</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>{{ $action }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <button type="submit" class="btn-fill-sm btn-gradient-yellow btn-hover-bluedark" style="border-radius: 9px; height: 40px; padding: 0 18px; border: none; font-weight: 600;">
                        <i class="fas fa-filter mr-1"></i> Filtrer
                    </button>
                    @if(request()->hasAny(['search', 'action']))
                        <a href="{{ route('admin.audit_logs.index') }}" class="btn btn-light" style="border-radius: 9px; height: 40px; display: inline-flex; align-items: center; padding: 0 14px; font-size: 13px;">
                            <i class="fas fa-times mr-1"></i> Réinitialiser
                        </a>
                    @endif
                </div>
            </form>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Utilisateur</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Description</th>
                            <th>Adresse IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td style="font-size: 13px; color: #64748b; white-space: nowrap;">
                                    {{ $log->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    @if($log->user)
                                        <div style="font-weight: 700; color: #1e293b;">{{ $log->user->name }}</div>
                                        <small class="text-muted">{{ $log->user->email }}</small>
                                    @else
                                        <span class="sa-badge sa-badge-muted">Système</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match(true) {
                                            str_contains($log->action, 'delete') || str_contains($log->action, 'logout') => 'sa-badge-danger',
                                            str_contains($log->action, 'create') || str_contains($log->action, 'login') => 'sa-badge-success',
                                            default => 'sa-badge-info',
                                        };
                                    @endphp
                                    <span class="sa-badge {{ $badgeClass }}" style="text-transform: uppercase;">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td style="font-size: 13px; color: #475569; white-space: nowrap;">
                                    {{ $log->model_type ?? '—' }}
                                    @if($log->model_id)
                                        <small class="text-muted">#{{ $log->model_id }}</small>
                                    @endif
                                </td>
                                <td style="white-space: normal; max-width: 360px; color: #1e293b;">
                                    {{ $log->description }}
                                </td>
                                <td style="font-family: monospace; font-size: 12.5px; color: #64748b; white-space: nowrap;">
                                    {{ $log->ip_address ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="sa-empty">
                                    <i class="fas fa-clipboard-list"></i>
                                    Aucune activité enregistrée pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="sa-pagination">
                {{ $logs->links() }}
            </div>
        </div>
    </div>

@endsection
