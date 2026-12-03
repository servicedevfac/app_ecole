@extends('layouts.app')
@section('title', 'Gestion des Abonnements')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Abonnements</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Abonnements des établissements</li>
        </ul>
    </div>

  

    <!-- Main Table -->
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Abonnements des Établissements</h3>
                   
                </div>
                <div class="d-flex flex-wrap" style="gap: 10px;">
                    <a href="{{ route('admin.plans.index') }}" class="btn btn-light" style="border-radius: 10px; font-weight: 600; padding: 10px 16px; display: inline-flex; align-items: center;">
                        <i class="fas fa-tags mr-2"></i> Gérer les plans
                    </a>
                    <a href="{{ route('admin.ecole_payments.index') }}" class="btn btn-light" style="border-radius: 10px; font-weight: 600; padding: 10px 16px; display: inline-flex; align-items: center;">
                        <i class="fas fa-receipt mr-2"></i> Historique paiements
                    </a>
                    <a href="{{ route('admin.subscriptions.create') }}" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark shadow-sm" style="border-radius: 10px; font-weight: 600; padding: 10px 20px;">
                        <i class="fas fa-plus mr-2"></i> Nouvel abonnement
                    </a>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="sa-filter-bar">
                <div style="flex: 1 1 240px;">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher une école..." class="form-control">
                </div>
                <div style="flex: 0 1 220px;">
                    <select name="statut" class="form-control" onchange="this.form.submit()">
                        <option value="all" {{ $statut === 'all' ? 'selected' : '' }}>Tous les statuts</option>
                        <option value="active" {{ $statut === 'active' ? 'selected' : '' }}>Actifs</option>
                        <option value="trial" {{ $statut === 'trial' ? 'selected' : '' }}>En essai</option>
                        <option value="expiring" {{ $statut === 'expiring' ? 'selected' : '' }}>Expirent bientôt (30j)</option>
                        <option value="grace" {{ $statut === 'grace' ? 'selected' : '' }}>En période de grâce (10j)</option>
                        <option value="expired" {{ $statut === 'expired' ? 'selected' : '' }}>Expirés (bloqués)</option>
                        <option value="cancelled" {{ $statut === 'cancelled' ? 'selected' : '' }}>Annulés</option>
                    </select>
                </div>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <button type="submit" class="btn-fill-sm btn-gradient-yellow btn-hover-bluedark" style="border-radius: 9px; height: 40px; padding: 0 18px; border: none; font-weight: 600;">
                        <i class="fas fa-filter mr-1"></i> Filtrer
                    </button>
                    @if(request('search') || ($statut && $statut !== 'all'))
                        <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-light" style="border-radius: 9px; height: 40px; display: inline-flex; align-items: center; padding: 0 14px; font-size: 13px;">
                            Réinitialiser
                        </a>
                    @endif
                </div>
            </form>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>École</th>
                            <th>Plan & Cycle</th>
                            <th>Période & Échéance</th>
                            <th>Statut</th>
                            <th>Montant</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscriptions as $sub)
                            <tr>
                                <td>
                                    @if($sub->ecole)
                                        <a href="{{ route('admin.ecole.show', $sub->ecole->slug) }}" style="font-weight: 700; color: #1e293b;">
                                            {{ $sub->ecole->nom }}
                                        </a>
                                        <div style="font-size: 12px; color: #64748b;">{{ $sub->ecole->email ?? $sub->ecole->slug }}</div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="sa-badge sa-badge-primary">{{ $sub->plan?->nom ?? '—' }}</span>
                                    <div style="font-size: 12px; color: #64748b; margin-top: 3px; text-transform: capitalize;">{{ $sub->cycle_facturation }}</div>
                                </td>
                                <td style="font-size: 13px;">
                                    <div style="color: #1e293b; font-weight: 600;">
                                        {{ $sub->starts_at?->format('d/m/Y') }} &rarr; {{ $sub->ends_at?->format('d/m/Y') }}
                                    </div>
                                    @if($sub->isInGracePeriod())
                                        <small style="color: #d97706; font-weight: 600;">
                                            <i class="fas fa-clock mr-1"></i> Grâce : {{ $sub->graceDaysRemaining() }} jour(s) restant(s)
                                        </small>
                                    @elseif($sub->isBlocked())
                                        <small style="color: #dc2626; font-weight: 600;">
                                            <i class="fas fa-lock mr-1"></i> Accès bloqué
                                        </small>
                                    @else
                                        <small class="text-muted">{{ $sub->daysRemaining() }} jour(s) restant(s)</small>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match(true) {
                                            $sub->isBlocked() => 'sa-badge-danger',
                                            $sub->isInGracePeriod() => 'sa-badge-warning',
                                            $sub->statut === 'trial' => 'sa-badge-info',
                                            default => 'sa-badge-success',
                                        };
                                    @endphp
                                    <span class="sa-badge {{ $badgeClass }}">{{ $sub->statusLabel() }}</span>
                                </td>
                                <td style="font-weight: 700; color: #1e293b;">
                                    {{ number_format($sub->montant, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.subscriptions.show', $sub) }}" class="sa-action-btn sa-action-view" title="Gérer l'abonnement">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($sub->statut !== 'cancelled')
                                            <form action="{{ route('admin.subscriptions.cancel', $sub) }}" method="POST" onsubmit="return confirm('Annuler cet abonnement et bloquer l\'accès de cette école ?')" style="margin: 0; display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="sa-action-btn sa-action-delete" title="Annuler l'abonnement">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="sa-empty">
                                    <i class="fas fa-file-signature"></i>
                                    Aucun abonnement trouvé.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="sa-pagination">
                {{ $subscriptions->links() }}
            </div>
        </div>
    </div>

@endsection
