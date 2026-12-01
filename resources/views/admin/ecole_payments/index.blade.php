@extends('layouts.app')
@section('title', 'Abonnements & Paiements Plateforme')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Abonnements</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Abonnements & Règlements</li>
        </ul>
    </div>

    <!-- Summary Card -->
    <div class="row gutters-20">
        <div class="col-xl-4 col-lg-5 col-md-6 col-12 mg-b-20">
            <div class="dashboard-summery-one h-100 mb-0 d-flex align-items-center" style="border-radius: 15px; border-top: 4px solid #48bb78; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: #fff; padding: 22px;">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="item-icon d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #43e97b, #38f9d7); width: 60px; height: 60px; border-radius: 12px;">
                        <i class="fas fa-hand-holding-usd text-white" style="font-size: 24px;"></i>
                    </div>
                    <div class="item-content text-right ml-3">
                        <h6 class="text-uppercase mb-1" style="font-size: 11px; letter-spacing: 1px; color: #777;">Revenu Total Plateforme</h6>
                        <h2 class="font-weight-bold mb-0" style="font-size: 26px; color: #2d3748;">{{ number_format($totalRevenue, 0, ',', ' ') }} <small style="font-size: 13px;">FCFA</small></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Historique Global des Règlements</h3>
                    <p class="sa-subtitle">{{ $payments->total() }} règlement(s) enregistré(s)</p>
                </div>
            </div>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>École</th>
                            <th>Montant</th>
                            <th>Mode</th>
                            <th>Référence</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td style="color: #64748b; font-size: 13px;">{{ $payment->date_paiement->format('d/m/Y') }}</td>
                                <td>
                                    @if($payment->ecole)
                                        <a href="{{ route('admin.ecole.show', $payment->ecole->slug) }}" style="font-weight: 700; color: #4f46e5;">
                                            {{ $payment->ecole->nom }}
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td style="font-weight: 700; color: #1e293b;">{{ number_format($payment->montant, 0, ',', ' ') }} FCFA</td>
                                <td><span class="sa-badge sa-badge-info">{{ $payment->mode_paiement }}</span></td>
                                <td style="font-family: monospace; font-size: 12.5px; color: #64748b;">{{ $payment->reference ?? '—' }}</td>
                                <td class="text-right">
                                    <div class="sa-actions">
                                        @if($payment->ecole)
                                            <a href="{{ route('admin.ecole.show', $payment->ecole->slug) }}" class="sa-action-btn sa-action-view" title="Voir l'école">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('admin.ecole_payments.destroy', $payment->id) }}" method="POST" onsubmit="return confirm('Supprimer ce règlement ?')" style="margin: 0; display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="sa-action-btn sa-action-delete" title="Supprimer">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="sa-empty">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                    Aucun paiement enregistré sur la plateforme.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="sa-pagination">
                {{ $payments->links() }}
            </div>
        </div>
    </div>

@endsection
