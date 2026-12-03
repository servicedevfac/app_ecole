@extends('layouts.app')
@section('title', 'Mon Abonnement')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Mon Abonnement</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Abonnement de l'établissement</li>
        </ul>
    </div>

    <div class="row gutters-20">
        <div class="col-xl-5 col-12 mg-b-20">
            <div class="card height-auto sa-table-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 style="font-weight: 800; color: #1e293b; margin: 0;">{{ $ecole->nom }}</h4>
                        @if($subscription)
                            @php
                                $badgeClass = match(true) {
                                    $subscription->isBlocked() => 'sa-badge-danger',
                                    $subscription->isInGracePeriod() => 'sa-badge-warning',
                                    $subscription->statut === 'trial' => 'sa-badge-info',
                                    default => 'sa-badge-success',
                                };
                            @endphp
                            <span class="sa-badge {{ $badgeClass }}">{{ $subscription->statusLabel() }}</span>
                        @else
                            <span class="sa-badge sa-badge-muted">Sans abonnement</span>
                        @endif
                    </div>

                    @if($subscription)
                        @if($subscription->isBlocked())
                            <div class="alert alert-danger" style="border-radius: 10px;">
                                <strong><i class="fas fa-lock mr-1"></i> Abonnement expiré :</strong>
                                La période de grâce de 10 jours est terminée. Contactez l'administrateur de la plateforme pour renouveler votre abonnement et rétablir l'accès à vos équipes.
                            </div>
                        @elseif($subscription->isInGracePeriod())
                            <div class="alert alert-warning" style="border-radius: 10px;">
                                <strong><i class="fas fa-exclamation-triangle mr-1"></i> Période de grâce en cours :</strong>
                                Votre abonnement est arrivé à échéance le {{ $subscription->ends_at->format('d/m/Y') }}. Il vous reste <strong>{{ $subscription->graceDaysRemaining() }} jour(s)</strong> avant le blocage de l'accès.
                            </div>
                        @endif

                        <div class="p-3 mb-4" style="background: #f8fafc; border-radius: 12px; border: 1px solid #edf2f7;">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Formule</span>
                                <strong style="color: #4f46e5;">{{ $subscription->plan?->nom ?? 'Standard' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Cycle</span>
                                <strong style="text-transform: capitalize;">{{ $subscription->cycle_facturation }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Date d'échéance</span>
                                <strong>{{ $subscription->ends_at?->format('d/m/Y') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Date limite (avec grâce 10j)</span>
                                <strong>{{ $subscription->grace_ends_at?->format('d/m/Y') ?? '—' }}</strong>
                            </div>
                        </div>
                    @else
                        <p class="text-muted">Aucun abonnement formalisé n'est encore associé à cet établissement. Plan actuel : <strong>{{ $ecole->plan ?? 'Standard' }}</strong>.</p>
                    @endif

                    @php
                        $limit = $ecole->effectiveStudentLimit();
                        $percent = $limit ? min(100, ($ecole->etudiants_count / $limit) * 100) : 0;
                    @endphp
                    <div class="mb-2">
                        <div class="d-flex justify-content-between mb-1" style="font-size: 13px;">
                            <span class="text-muted">Utilisation du quota élèves</span>
                            <strong>{{ $ecole->etudiants_count }} / {{ $limit ?? 'Illimité' }}</strong>
                        </div>
                        @if($limit)
                            <div class="progress" style="height: 8px; border-radius: 10px; background: #edf2f7;">
                                <div class="progress-bar" style="width: {{ $percent }}%; background: {{ $percent >= 90 ? '#e53e3e' : '#667eea' }}; border-radius: 10px;"></div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-7 col-12 mg-b-20">
            <div class="card height-auto sa-table-card">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h3>Historique des règlements</h3>
                            <p class="sa-subtitle">Téléchargez vos reçus de paiement d'abonnement.</p>
                        </div>
                    </div>

                    <div class="sa-table-wrap">
                        <table class="table sa-table">
                            <thead>
                                <tr>
                                    <th>N° Facture</th>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Mode</th>
                                    <th class="text-right">Reçu PDF</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ecole->ecolePayments as $payment)
                                    <tr>
                                        <td style="font-family: monospace; font-weight: 700;">{{ $payment->facture_numero ?? 'FAC-' . $payment->id }}</td>
                                        <td style="color: #64748b;">{{ $payment->date_paiement->format('d/m/Y') }}</td>
                                        <td style="font-weight: 700;">{{ number_format($payment->montant, 0, ',', ' ') }} FCFA</td>
                                        <td><span class="sa-badge sa-badge-info">{{ $payment->mode_paiement }}</span></td>
                                        <td class="text-right">
                                            <a href="{{ route('school.subscription.receipt', $payment) }}" target="_blank" class="sa-action-btn sa-action-view" title="Télécharger le reçu PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="sa-empty">
                                            <i class="fas fa-receipt"></i>
                                            Aucun paiement enregistré pour le moment.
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

@endsection
