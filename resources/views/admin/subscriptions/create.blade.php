@extends('layouts.app')
@section('title', 'Nouvel Abonnement')
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Nouvel Abonnement</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.subscriptions.index') }}">Abonnements</a></li>
            <li>Créer</li>
        </ul>
    </div>

    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Souscrire un établissement à un plan</h3>
                    <p class="sa-subtitle">Les paiements sont gérés manuellement. Une période de grâce de 10 jours est appliquée après l'échéance.</p>
                </div>
            </div>

            <form action="{{ route('admin.subscriptions.store') }}" method="POST" class="new-added-form">
                @csrf
                <div class="row gutters-20">
                    <div class="col-md-6 col-12 form-group">
                        <label>Établissement <span class="text-danger">*</span></label>
                        <select name="ecole_id" class="form-control" required>
                            <option value="">— Choisir une école —</option>
                            @foreach($ecoles as $ecole)
                                <option value="{{ $ecole->id }}" {{ old('ecole_id', $selectedEcoleId) == $ecole->id ? 'selected' : '' }}>
                                    {{ $ecole->nom }} ({{ $ecole->email ?? $ecole->slug }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-12 form-group">
                        <label>Plan tarifaire <span class="text-danger">*</span></label>
                        <select name="plan_id" id="plan_id" class="form-control" required onchange="updateSubscriptionAmount()">
                            <option value="">— Choisir un plan —</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}"
                                    data-mensuel="{{ $plan->prix_mensuel }}"
                                    data-trimestriel="{{ $plan->prix_trimestriel }}"
                                    data-annuel="{{ $plan->prix_annuel }}"
                                    {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->nom }} — {{ number_format($plan->prix_mensuel, 0, ',', ' ') }} FCFA/mois ({{ $plan->limite_etudiants ?? 'Illimité' }} élèves)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-12 form-group">
                        <label>Cycle de facturation <span class="text-danger">*</span></label>
                        <select name="cycle_facturation" id="cycle_facturation" class="form-control" required onchange="updateSubscriptionAmount()">
                            <option value="mensuel" {{ old('cycle_facturation') === 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                            <option value="trimestriel" {{ old('cycle_facturation') === 'trimestriel' ? 'selected' : '' }}>Trimestriel</option>
                            <option value="annuel" {{ old('cycle_facturation') === 'annuel' ? 'selected' : '' }}>Annuel</option>
                            <option value="essai" {{ old('cycle_facturation') === 'essai' ? 'selected' : '' }}>Période d'essai gratuite</option>
                        </select>
                    </div>

                    <div class="col-md-6 col-12 form-group">
                        <label>Date de début</label>
                        <input type="date" name="starts_at" value="{{ old('starts_at', date('Y-m-d')) }}" class="form-control">
                    </div>

                    <!-- Section paiement manuel -->
                    <div class="col-12" id="payment_fields">
                        <div class="p-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
                            <h5 style="font-weight: 700; color: #1e293b; margin-bottom: 15px;">
                                <i class="fas fa-money-check-alt mr-2 text-success"></i> Détails du règlement manuel
                            </h5>
                            <div class="row gutters-20">
                                <div class="col-md-3 col-12 form-group">
                                    <label>Montant encaissé (FCFA)</label>
                                    <input type="number" step="0.01" name="montant" id="montant" value="{{ old('montant') }}" class="form-control" placeholder="0">
                                </div>
                                <div class="col-md-3 col-12 form-group">
                                    <label>Mode de paiement</label>
                                    <select name="mode_paiement" class="form-control">
                                        <option value="Virement">Virement bancaire</option>
                                        <option value="Espèces">Espèces</option>
                                        <option value="Mobile Money">Mobile Money / Wave / OM</option>
                                        <option value="Chèque">Chèque</option>
                                    </select>
                                </div>
                                <div class="col-md-3 col-12 form-group">
                                    <label>Date de paiement</label>
                                    <input type="date" name="date_paiement" value="{{ old('date_paiement', date('Y-m-d')) }}" class="form-control">
                                </div>
                                <div class="col-md-3 col-12 form-group">
                                    <label>Référence</label>
                                    <input type="text" name="reference" value="{{ old('reference') }}" class="form-control" placeholder="N° reçu, virement...">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 form-group">
                        <label>Notes internes</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="Remarques éventuelles...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="col-12 d-flex justify-content-end" style="gap: 12px;">
                        <a href="{{ route('admin.subscriptions.index') }}" class="btn-fill-lg bg-blue-dark btn-hover-yellow" style="border-radius: 10px;">Annuler</a>
                        <button type="submit" class="btn-fill-lg btn-gradient-yellow btn-hover-bluedark" style="border-radius: 10px;">Activer l'abonnement</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function updateSubscriptionAmount() {
            const planSelect = document.getElementById('plan_id');
            const cycleSelect = document.getElementById('cycle_facturation');
            const montantInput = document.getElementById('montant');
            const paymentFields = document.getElementById('payment_fields');

            const cycle = cycleSelect.value;
            if (cycle === 'essai') {
                paymentFields.style.display = 'none';
                montantInput.value = 0;
                return;
            }

            paymentFields.style.display = 'block';
            const option = planSelect.options[planSelect.selectedIndex];
            if (option && option.value) {
                const price = option.getAttribute('data-' + cycle);
                if (price !== null) {
                    montantInput.value = price;
                }
            }
        }
        document.addEventListener('DOMContentLoaded', updateSubscriptionAmount);
    </script>
    @endpush

@endsection
