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

  
    <!-- Payments Table -->
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Historique Global des Règlements</h3>
                    <p class="sa-subtitle">{{ $payments->total() }} règlement(s) enregistré(s)</p>
                </div>
                <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-light" style="border-radius: 10px; font-weight: 600; padding: 10px 16px; display: inline-flex; align-items: center;">
                    <i class="fas fa-arrow-left mr-2"></i> Abonnements
                </a>
            </div>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>N° Facture</th>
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
                                <td style="font-family: monospace; font-weight: 700; color: #1e293b;">{{ $payment->facture_numero ?? 'FAC-' . $payment->id }}</td>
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
                                        <a href="{{ route('admin.ecole_payments.receipt', $payment) }}" target="_blank" class="sa-action-btn sa-action-key" title="Reçu PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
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
                                <td colspan="7" class="sa-empty">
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
