<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu d'abonnement {{ $payment->facture_numero ?? '#' . $payment->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; margin: 24px; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 14px; margin-bottom: 24px; }
        .header table { width: 100%; border-collapse: collapse; }
        .brand { font-size: 20px; font-weight: bold; color: #4f46e5; }
        .doc-title { text-align: right; }
        .doc-title h2 { margin: 0; font-size: 18px; text-transform: uppercase; color: #1e293b; }
        .box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 14px; margin-bottom: 20px; }
        .details-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .details-table th, .details-table td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; }
        .details-table th { background: #f1f5f9; font-size: 11px; text-transform: uppercase; color: #475569; }
        .total-row td { font-weight: bold; font-size: 14px; background: #eef2ff; }
        .footer { margin-top: 40px; text-align: center; font-size: 10px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="brand">SGS — Plateforme Scolaire</div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 4px;">Gestion des abonnements & licences</div>
                </td>
                <td class="doc-title">
                    <h2>Reçu de Paiement</h2>
                    <div style="font-size: 12px; color: #475569;">N° {{ $payment->facture_numero ?? 'FAC-' . $payment->id }}</div>
                    <div style="font-size: 11px; color: #64748b;">Date : {{ $payment->date_paiement->format('d/m/Y') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="box">
        <div style="font-size: 11px; text-transform: uppercase; color: #64748b; margin-bottom: 6px;">Établissement client</div>
        <div style="font-size: 15px; font-weight: bold;">{{ $payment->ecole->nom ?? '—' }}</div>
        @if($payment->ecole?->code_etablissement)<div style="font-size: 11px; color: #475569;">Identifiant : <strong>{{ $payment->ecole->code_etablissement }}</strong></div>@endif
        @if($payment->ecole?->adresse)<div>{{ $payment->ecole->adresse }}</div>@endif
        @if($payment->ecole?->email)<div>Email : {{ $payment->ecole->email }}</div>@endif
        @if($payment->ecole?->telephone)<div>Tél : {{ $payment->ecole->telephone }}</div>@endif
    </div>

    <table class="details-table">
        <thead>
            <tr>
                <th>Désignation</th>
                <th>Cycle</th>
                <th>Période couverte</th>
                <th>Mode / Réf.</th>
                <th style="text-align: right;">Montant</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    Abonnement Plan <strong>{{ $payment->subscription?->plan?->nom ?? ($payment->ecole?->plan ?? 'Standard') }}</strong>
                </td>
                <td style="text-transform: capitalize;">{{ $payment->subscription?->cycle_facturation ?? '—' }}</td>
                <td>
                    @if($payment->subscription)
                        {{ $payment->subscription->starts_at?->format('d/m/Y') }} au {{ $payment->subscription->ends_at?->format('d/m/Y') }}
                    @else
                        —
                    @endif
                </td>
                <td>
                    {{ $payment->mode_paiement }}
                    @if($payment->reference)<br><small>Réf: {{ $payment->reference }}</small>@endif
                </td>
                <td style="text-align: right;">{{ number_format($payment->montant, 0, ',', ' ') }} FCFA</td>
            </tr>
            <tr class="total-row">
                <td colspan="4" style="text-align: right;">TOTAL PAYÉ</td>
                <td style="text-align: right;">{{ number_format($payment->montant, 0, ',', ' ') }} FCFA</td>
            </tr>
        </tbody>
    </table>

    @if($payment->notes)
        <div style="margin-top: 16px; font-size: 11px; color: #475569;">
            <strong>Note :</strong> {{ $payment->notes }}
        </div>
    @endif

    <div class="footer">
        Document généré automatiquement par la plateforme — {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
