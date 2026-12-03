@extends('layouts.app')
@section('title', 'Détails Abonnement')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Abonnement — {{ $subscription->ecole->nom }}</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.subscriptions.index') }}">Abonnements</a></li>
            <li>{{ $subscription->ecole->nom }}</li>
        </ul>
    </div>

    <div class="row gutters-20">
        <!-- Left column: Subscription details & actions -->
        <div class="col-xl-5 col-12 mg-b-20">
            <div class="card height-auto sa-table-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h4 style="font-weight: 800; color: #1e293b; margin: 0;">{{ $subscription->ecole->nom }}</h4>
                            <small class="text-muted">{{ $subscription->ecole->email ?? $subscription->ecole->slug }}</small>
                        </div>
                        @php
                            $badgeClass = match(true) {
                                $subscription->isBlocked() => 'sa-badge-danger',
                                $subscription->isInGracePeriod() => 'sa-badge-warning',
                                $subscription->statut === 'trial' => 'sa-badge-info',
                                default => 'sa-badge-success',
                            };
                        @endphp
                        <span class="sa-badge {{ $badgeClass }}">{{ $subscription->statusLabel() }}</span>
                    </div>

                    <div class="p-3 mb-4" style="background: #f8fafc; border-radius: 12px; border: 1px solid #edf2f7;">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Plan actuel</span>
                            <strong style="color: #4f46e5;">{{ $subscription->plan?->nom }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Cycle</span>
                            <strong style="text-transform: capitalize;">{{ $subscription->cycle_facturation }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Montant</span>
                            <strong>{{ number_format($subscription->montant, 0, ',', ' ') }} FCFA</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Début</span>
                            <span>{{ $subscription->starts_at?->format('d/m/Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Échéance</span>
                            <strong>{{ $subscription->ends_at?->format('d/m/Y') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Fin de grâce (+10j avant blocage)</span>
                            <strong style="color: {{ $subscription->isInGracePeriod() ? '#d97706' : '#1e293b' }};">
                                {{ $subscription->grace_ends_at?->format('d/m/Y') ?? '—' }}
                            </strong>
                        </div>
                    </div>

                    <!-- Quota élèves -->
                    @php
                        $studentsCount = $subscription->ecole->etudiants_count ?? 0;
                        $limit = $subscription->plan?->limite_etudiants;
                        $percent = $limit ? min(100, ($studentsCount / $limit) * 100) : 0;
                    @endphp
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1" style="font-size: 13px;">
                            <span class="text-muted">Effectif élèves</span>
                            <strong>{{ $studentsCount }} / {{ $limit ?? 'Illimité' }}</strong>
                        </div>
                        @if($limit)
                            <div class="progress" style="height: 8px; border-radius: 10px; background: #edf2f7;">
                                <div class="progress-bar" style="width: {{ $percent }}%; background: {{ $percent >= 90 ? '#e53e3e' : '#667eea' }}; border-radius: 10px;"></div>
                            </div>
                        @endif
                    </div>

                    @if($subscription->notes)
                        <div class="p-3 mb-4" style="background: #fffbeb; border-radius: 10px; font-size: 13px; color: #92400e;">
                            <strong>Notes :</strong> {{ $subscription->notes }}
                        </div>
                    @endif

                    <!-- Actions manuelles Super Admin -->
                    <div class="d-flex flex-wrap" style="gap: 10px;">
                        <button type="button" class="btn-fill-sm btn-gradient-yellow btn-hover-bluedark" style="border-radius: 9px; border: none;" data-toggle="modal" data-target="#renewModal">
                            <i class="fas fa-sync-alt mr-1"></i> Renouveler
                        </button>
                        <button type="button" class="btn btn-light" style="border-radius: 9px; font-weight: 600;" data-toggle="modal" data-target="#changePlanModal">
                            <i class="fas fa-exchange-alt mr-1"></i> Changer de plan
                        </button>
                        <button type="button" class="btn btn-light" style="border-radius: 9px; font-weight: 600;" data-toggle="modal" data-target="#extendModal">
                            <i class="fas fa-calendar-plus mr-1"></i> Prolonger
                        </button>
                        @if($subscription->statut !== 'cancelled')
                            <form action="{{ route('admin.subscriptions.cancel', $subscription) }}" method="POST" onsubmit="return confirm('Annuler cet abonnement ? L\'accès des utilisateurs de l\'école sera bloqué.')" style="margin: 0;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-danger" style="border-radius: 9px; font-weight: 600;">
                                    <i class="fas fa-ban mr-1"></i> Annuler
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right column: Payment history -->
        <div class="col-xl-7 col-12 mg-b-20">
            <div class="card height-auto sa-table-card">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h3>Paiements de cet abonnement</h3>
                            <p class="sa-subtitle">{{ $subscription->payments->count() }} règlement(s) enregistré(s)</p>
                        </div>
                        <a href="{{ route('admin.ecole.show', $subscription->ecole->slug) }}" style="font-size: 13px; font-weight: 600; color: #4f46e5;">
                            Fiche école &rarr;
                        </a>
                    </div>

                    <div class="sa-table-wrap">
                        <table class="table sa-table">
                            <thead>
                                <tr>
                                    <th>N° Facture</th>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Mode</th>
                                    <th>Référence</th>
                                    <th class="text-right">Reçu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subscription->payments as $payment)
                                    <tr>
                                        <td style="font-family: monospace; font-weight: 700; color: #1e293b;">
                                            {{ $payment->facture_numero ?? 'FAC-' . $payment->id }}
                                        </td>
                                        <td style="color: #64748b; font-size: 13px;">{{ $payment->date_paiement->format('d/m/Y') }}</td>
                                        <td style="font-weight: 700; color: #1e293b;">{{ number_format($payment->montant, 0, ',', ' ') }} FCFA</td>
                                        <td><span class="sa-badge sa-badge-info">{{ $payment->mode_paiement }}</span></td>
                                        <td style="font-family: monospace; font-size: 12px; color: #64748b;">{{ $payment->reference ?? '—' }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.ecole_payments.receipt', $payment) }}" target="_blank" class="sa-action-btn sa-action-view" title="Télécharger le reçu PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="sa-empty">
                                            <i class="fas fa-receipt"></i>
                                            Aucun paiement enregistré pour cet abonnement.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Renouveler -->
    <div class="modal fade" id="renewModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 16px; border: none;">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">Renouveler l'abonnement</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <form action="{{ route('admin.subscriptions.renew', $subscription) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Cycle de renouvellement *</label>
                            <select name="cycle_facturation" id="renew_cycle" class="form-control" required onchange="updateRenewAmount()">
                                <option value="mensuel" data-price="{{ $subscription->plan->prix_mensuel }}">Mensuel ({{ number_format($subscription->plan->prix_mensuel, 0, ',', ' ') }} FCFA)</option>
                                <option value="trimestriel" data-price="{{ $subscription->plan->prix_trimestriel }}">Trimestriel ({{ number_format($subscription->plan->prix_trimestriel, 0, ',', ' ') }} FCFA)</option>
                                <option value="annuel" data-price="{{ $subscription->plan->prix_annuel }}">Annuel ({{ number_format($subscription->plan->prix_annuel, 0, ',', ' ') }} FCFA)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Montant encaissé (FCFA) *</label>
                            <input type="number" step="0.01" name="montant" id="renew_montant" value="{{ $subscription->plan->prix_mensuel }}" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-6 form-group">
                                <label>Date de paiement *</label>
                                <input type="date" name="date_paiement" value="{{ date('Y-m-d') }}" class="form-control" required>
                            </div>
                            <div class="col-6 form-group">
                                <label>Mode *</label>
                                <select name="mode_paiement" class="form-control" required>
                                    <option value="Virement">Virement</option>
                                    <option value="Espèces">Espèces</option>
                                    <option value="Mobile Money">Mobile Money</option>
                                    <option value="Chèque">Chèque</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Référence</label>
                            <input type="text" name="reference" class="form-control" placeholder="N° reçu, bordereau...">
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <textarea name="notes" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn-fill-sm btn-gradient-yellow text-white" style="border:none;">Confirmer le renouvellement</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Changer de plan -->
    <div class="modal fade" id="changePlanModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 16px; border: none;">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">Changer de plan</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <form action="{{ route('admin.subscriptions.change_plan', $subscription) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nouveau plan *</label>
                            <select name="plan_id" class="form-control" required>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" {{ $plan->id === $subscription->plan_id ? 'selected' : '' }}>
                                        {{ $plan->nom }} ({{ $plan->limite_etudiants ?? 'Illimité' }} élèves — {{ number_format($plan->prix_mensuel, 0, ',', ' ') }} FCFA/mois)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Cycle *</label>
                            <select name="cycle_facturation" class="form-control" required>
                                <option value="mensuel">Mensuel</option>
                                <option value="trimestriel">Trimestriel</option>
                                <option value="annuel">Annuel</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Montant encaissé (optionnel — laisser vide si sans règlement)</label>
                            <input type="number" step="0.01" name="montant" class="form-control" placeholder="0">
                        </div>
                        <div class="row">
                            <div class="col-6 form-group">
                                <label>Mode</label>
                                <select name="mode_paiement" class="form-control">
                                    <option value="Virement">Virement</option>
                                    <option value="Espèces">Espèces</option>
                                    <option value="Mobile Money">Mobile Money</option>
                                    <option value="Chèque">Chèque</option>
                                </select>
                            </div>
                            <div class="col-6 form-group">
                                <label>Référence</label>
                                <input type="text" name="reference" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn-fill-sm btn-gradient-yellow text-white" style="border:none;">Appliquer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Prolonger -->
    <div class="modal fade" id="extendModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 16px; border: none;">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">Prolonger l'échéance</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <form action="{{ route('admin.subscriptions.extend', $subscription) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nombre de jours à ajouter *</label>
                            <input type="number" name="days" value="15" min="1" max="365" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Motif / Note</label>
                            <textarea name="notes" rows="2" class="form-control" placeholder="Ex: Prolongation exceptionnelle..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn-fill-sm btn-gradient-yellow text-white" style="border:none;">Prolonger</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function updateRenewAmount() {
            const sel = document.getElementById('renew_cycle');
            const opt = sel.options[sel.selectedIndex];
            const price = opt.getAttribute('data-price');
            if (price !== null) {
                document.getElementById('renew_montant').value = price;
            }
        }
    </script>
    @endpush

@endsection
