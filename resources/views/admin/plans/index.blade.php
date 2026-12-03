@extends('layouts.app')
@section('title', 'Plans Tarifaires')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Plans Tarifaires</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.subscriptions.index') }}">Abonnements</a></li>
            <li>Plans</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Offres & Plans d'abonnement</h3>
                    <p class="sa-subtitle">{{ $plans->count() }} plan(s) configuré(s)</p>
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-light" style="border-radius: 10px; font-weight: 600; padding: 10px 18px; display: inline-flex; align-items: center;">
                        <i class="fas fa-arrow-left mr-2"></i> Abonnements
                    </a>
                    <a href="{{ route('admin.plans.create') }}" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark shadow-sm" style="border-radius: 10px; font-weight: 600; padding: 10px 20px;">
                        <i class="fas fa-plus mr-2"></i> Nouveau plan
                    </a>
                </div>
            </div>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Plan</th>
                            <th>Mensuel</th>
                            <th>Trimestriel</th>
                            <th>Annuel</th>
                            <th>Essai</th>
                            <th>Quotas</th>
                            <th>Abonnements</th>
                            <th>Statut</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plans as $plan)
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #1e293b;">{{ $plan->nom }}</div>
                                    @if($plan->description)
                                        <div style="font-size: 12px; color: #64748b; max-width: 240px; white-space: normal;">{{ $plan->description }}</div>
                                    @endif
                                </td>
                                <td style="font-weight: 700; color: #1e293b;">{{ number_format($plan->prix_mensuel, 0, ',', ' ') }} {{ $plan->devise }}</td>
                                <td>{{ number_format($plan->prix_trimestriel, 0, ',', ' ') }} {{ $plan->devise }}</td>
                                <td>{{ number_format($plan->prix_annuel, 0, ',', ' ') }} {{ $plan->devise }}</td>
                                <td><span class="sa-badge sa-badge-info">{{ $plan->duree_essai_jours }} j</span></td>
                                <td style="font-size: 12.5px; color: #475569;">
                                    <div><strong>{{ $plan->limite_etudiants ?? 'Illimité' }}</strong> élèves</div>
                                    <div class="text-muted">{{ $plan->limite_enseignants ?? '∞' }} profs &bull; {{ $plan->limite_utilisateurs ?? '∞' }} comptes</div>
                                </td>
                                <td><span class="sa-badge sa-badge-primary">{{ $plan->subscriptions_count }}</span></td>
                                <td>
                                    @if($plan->is_active)
                                        <span class="sa-badge sa-badge-success"><i class="fas fa-circle" style="font-size: 7px;"></i> Actif</span>
                                    @else
                                        <span class="sa-badge sa-badge-danger"><i class="fas fa-circle" style="font-size: 7px;"></i> Inactif</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.plans.edit', $plan) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.plans.toggle_status', $plan) }}" method="POST" style="margin: 0; display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="sa-action-btn {{ $plan->is_active ? 'sa-action-delete' : 'sa-action-view' }}" title="{{ $plan->is_active ? 'Désactiver' : 'Activer' }}">
                                                <i class="fas {{ $plan->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="sa-empty">
                                    <i class="fas fa-tags"></i>
                                    Aucun plan tarifaire configuré.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
