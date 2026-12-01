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

    <div class="card height-auto" style="border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.05);">
        <div class="card-body">
            <div class="heading-layout1 mg-b-20">
                <div class="item-title">
                    <h3 style="font-weight: 700; color: #2d3748;">Historique des activités de la plateforme</h3>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.audit_logs.index') }}" class="mg-b-20">
                <div class="row gutters-8 align-items-center">
                    <div class="col-xl-5 col-lg-5 col-12 form-group">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher (utilisateur, description, module)..." class="form-control" style="border-radius: 10px;">
                    </div>
                    <div class="col-xl-4 col-lg-4 col-12 form-group">
                        <select name="action" class="form-control" style="border-radius: 10px;">
                            <option value="">Toutes les actions</option>
                            @foreach($actions as $action)
                                <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>{{ $action }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-12 form-group d-flex" style="gap: 8px;">
                        <button type="submit" class="fw-btn-fill btn-gradient-yellow">Filtrer</button>
                        @if(request()->hasAny(['search', 'action']))
                            <a href="{{ route('admin.audit_logs.index') }}" class="btn btn-light d-flex align-items-center justify-content-center" style="border-radius: 4px; padding: 0 14px;">Réinitialiser</a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr style="background: #f7fafc;">
                            <th style="border: none; padding: 14px;">Date</th>
                            <th style="border: none; padding: 14px;">Utilisateur</th>
                            <th style="border: none; padding: 14px;">Action</th>
                            <th style="border: none; padding: 14px;">Module</th>
                            <th style="border: none; padding: 14px;">Description</th>
                            <th style="border: none; padding: 14px;">Adresse IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td style="padding: 14px; font-size: 13px; color: #718096;">
                                    {{ $log->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td style="padding: 14px;">
                                    @if($log->user)
                                        <div style="font-weight: 700; color: #2d3748;">{{ $log->user->name }}</div>
                                        <small class="text-muted">{{ $log->user->email }}</small>
                                    @else
                                        <span class="text-muted">Système</span>
                                    @endif
                                </td>
                                <td style="padding: 14px;">
                                    @php
                                        $badgeStyle = match(true) {
                                            str_contains($log->action, 'delete') || str_contains($log->action, 'logout') => 'background: #fff5f5; color: #c53030;',
                                            str_contains($log->action, 'create') || str_contains($log->action, 'login') => 'background: #f0fff4; color: #2f855a;',
                                            default => 'background: #ebf8ff; color: #2b6cb0;',
                                        };
                                    @endphp
                                    <span class="badge" style="{{ $badgeStyle }} padding: 5px 10px; border-radius: 6px; font-size: 11px; text-transform: uppercase;">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td style="padding: 14px; font-size: 13px; color: #4a5568;">
                                    {{ $log->model_type ?? '-' }}
                                    @if($log->model_id)
                                        <small class="text-muted">#{{ $log->model_id }}</small>
                                    @endif
                                </td>
                                <td style="padding: 14px; white-space: normal; max-width: 360px; color: #2d3748;">
                                    {{ $log->description }}
                                </td>
                                <td style="padding: 14px; font-family: monospace; font-size: 12px; color: #718096;">
                                    {{ $log->ip_address ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-clipboard-list d-block mb-2" style="font-size: 28px; color: #cbd5e0;"></i>
                                    Aucune activité enregistrée pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        </div>
    </div>

@endsection
