@extends('layouts.app')
@section('title', 'Dossier Élève — ' . $etudiant->prenom . ' ' . $etudiant->nom)
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Dossier Individuel</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.etudiant.index') }}">Élèves</a></li>
            <li>{{ $etudiant->prenom }} {{ $etudiant->nom }}</li>
        </ul>
    </div>

    <!-- Hero Profile Header -->
    <div class="student-hero mb-4">
        <div class="student-hero-circle student-hero-circle-1"></div>
        <div class="student-hero-circle student-hero-circle-2"></div>

        <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between position-relative" style="z-index: 2; gap: 20px;">
            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center" style="gap: 20px;">
                @if($etudiant->photo)
                    <img src="{{ Storage::disk('public')->url($etudiant->photo) }}" alt="{{ $etudiant->prenom }}"
                        style="width: 108px; height: 108px; object-fit: cover; border-radius: 16px; border: 4px solid rgba(255,255,255,0.28); box-shadow: 0 12px 24px rgba(0,0,0,0.22); flex-shrink: 0;">
                @else
                    <div style="width: 108px; height: 108px; border-radius: 16px; background: rgba(255,255,255,0.16); border: 4px solid rgba(255,255,255,0.28); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 36px; flex-shrink: 0;">
                        {{ strtoupper(substr($etudiant->prenom, 0, 1)) }}{{ strtoupper(substr($etudiant->nom, 0, 1)) }}
                    </div>
                @endif

                <div>
                    <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                        <h2 class="text-white mb-0" style="font-size: 26px; font-weight: 800; letter-spacing: -0.3px;">
                            {{ $etudiant->prenom }} {{ $etudiant->nom }}
                        </h2>
                        <span class="student-status-pill {{ $etudiant->status === 'actif' ? 'is-active' : 'is-inactive' }}">
                            <i class="fas fa-circle" style="font-size: 7px;"></i> {{ ucfirst($etudiant->status ?? 'Actif') }}
                        </span>
                    </div>

                    <div class="d-flex flex-wrap mt-3" style="gap: 10px;">
                        <span class="student-meta-pill">
                            <i class="fas fa-fingerprint"></i> Matricule : <strong>{{ $etudiant->matricule ?? '—' }}</strong>
                        </span>
                        <span class="student-meta-pill">
                            <i class="fas fa-chalkboard-teacher"></i>
                            {{ $activeInscription?->classe?->nom ?? 'Non assigné' }}
                            @if($activeInscription?->niveau?->nom)
                                &bull; {{ $activeInscription->niveau->nom }}
                            @endif
                        </span>
                        @if($activeInscription?->anneeScolaire?->annee)
                            <span class="student-meta-pill">
                                <i class="fas fa-calendar-alt"></i> {{ $activeInscription->anneeScolaire->annee }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap" style="gap: 10px;">
                <a href="{{ route('admin.etudiant.edit', $etudiant->id) }}" class="student-hero-btn student-hero-btn-light">
                    <i class="far fa-edit"></i> Modifier
                </a>
                <a href="{{ route('admin.etudiant.documents.index', $etudiant->id) }}" class="student-hero-btn student-hero-btn-glass">
                    <i class="fas fa-folder-open"></i> Documents
                    @if($documentsCount > 0)
                        <span class="badge badge-light ml-1" style="font-size: 11px; border-radius: 999px;">{{ $documentsCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.etudiant.fiche', $etudiant->id) }}" target="_blank" class="student-hero-btn student-hero-btn-accent">
                    <i class="fas fa-print"></i> Fiche PDF
                </a>
            </div>
        </div>
    </div>

    <!-- 4 Uniform KPI Cards -->
    <div class="row gutters-20">
        <div class="col-xl-3 col-md-6 col-12 mg-b-20">
            <div class="student-kpi-card" style="border-top-color: #667eea;">
                <div class="student-kpi-icon" style="background: #eef2ff; color: #4f46e5;">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="text-right">
                    <div class="student-kpi-label">Moyenne Générale</div>
                    <div class="student-kpi-value" style="color: #1e293b;">
                        {{ $moyenneGenerale !== null ? number_format($moyenneGenerale, 2, ',', ' ') . ' / 20' : '—' }}
                    </div>
                    <div class="student-kpi-sub">{{ $etudiant->notes->count() }} note(s) enregistrée(s)</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12 mg-b-20">
            <div class="student-kpi-card" style="border-top-color: {{ $soldeRestant > 0 ? '#ef4444' : '#10b981' }};">
                <div class="student-kpi-icon" style="background: {{ $soldeRestant > 0 ? '#fef2f2' : '#ecfdf5' }}; color: {{ $soldeRestant > 0 ? '#dc2626' : '#059669' }};">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="text-right">
                    <div class="student-kpi-label">Solde Restant</div>
                    <div class="student-kpi-value" style="color: {{ $soldeRestant > 0 ? '#dc2626' : '#059669' }};">
                        {{ number_format($soldeRestant, 0, ',', ' ') }} <small style="font-size: 13px;">FCFA</small>
                    </div>
                    <div class="student-kpi-sub" style="color: {{ $soldeRestant > 0 ? '#dc2626' : '#059669' }};">
                        {{ $totalDu == 0 ? 'Aucune facture' : ($soldeRestant > 0 ? 'Reste à régler' : 'Scolarité à jour') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12 mg-b-20">
            <div class="student-kpi-card" style="border-top-color: #f59e0b;">
                <div class="student-kpi-icon" style="background: #fffbeb; color: #d97706;">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="text-right">
                    <div class="student-kpi-label">Absences</div>
                    <div class="student-kpi-value" style="color: #1e293b;">{{ $absencesCount }}</div>
                    <div class="student-kpi-sub">Total enregistrées</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12 mg-b-20">
            <div class="student-kpi-card" style="border-top-color: #3b82f6;">
                <div class="student-kpi-icon" style="background: #eff6ff; color: #2563eb;">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="text-right">
                    <div class="student-kpi-label">Documents</div>
                    <div class="student-kpi-value" style="color: #1e293b;">{{ $documentsCount }}</div>
                    <div class="student-kpi-sub">
                        <a href="{{ route('admin.etudiant.documents.index', $etudiant->id) }}" style="color: #2563eb; font-weight: 600;">Gérer les pièces &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row gutters-20">
        <!-- Main Left Column -->
        <div class="col-12 col-xl-8">
            <!-- Detailed Info Tabs -->
            <div class="card height-auto sa-table-card mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3" style="gap: 12px;">
                        <h3 style="font-size: 18px; font-weight: 700; color: #1e293b; margin: 0;">Informations du Dossier</h3>
                        <ul class="nav student-tabs" id="profileTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="personal-tab" data-toggle="tab" href="#personal-info" role="tab">
                                    <i class="fas fa-id-card mr-1"></i> Identité
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="academic-tab" data-toggle="tab" href="#academic-info" role="tab">
                                    <i class="fas fa-school mr-1"></i> Scolarité
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="medical-tab" data-toggle="tab" href="#medical-info" role="tab">
                                    <i class="fas fa-heartbeat mr-1"></i> Santé
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="history-tab" data-toggle="tab" href="#history" role="tab">
                                    <i class="fas fa-history mr-1"></i> Parcours
                                </a>
                            </li>
                        </ul>
                    </div>

                    <hr class="mt-0 mb-4" style="border-color: #f1f5f9;">

                    <div class="tab-content" id="profileTabContent">
                        <!-- Tab: Identité -->
                        <div class="tab-pane fade show active" id="personal-info" role="tabpanel">
                            <div class="row gutters-20">
                                <div class="col-md-6 mb-3">
                                    <div class="student-field-box">
                                        <span class="student-field-label">Nom & Prénoms</span>
                                        <span class="student-field-val">{{ $etudiant->nom }} {{ $etudiant->prenom }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="student-field-box">
                                        <span class="student-field-label">Genre</span>
                                        <span class="student-field-val">{{ $etudiant->sexe === 'F' ? 'Féminin' : ($etudiant->sexe === 'M' ? 'Masculin' : ($etudiant->sexe ?? '—')) }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="student-field-box">
                                        <span class="student-field-label">Date & Lieu de naissance</span>
                                        <span class="student-field-val">
                                            {{ $etudiant->date_naissance ? \Carbon\Carbon::parse($etudiant->date_naissance)->format('d/m/Y') : '—' }}
                                            @if($etudiant->lieu_naissance) à {{ $etudiant->lieu_naissance }} @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="student-field-box">
                                        <span class="student-field-label">Nationalité</span>
                                        <span class="student-field-val">{{ $etudiant->nationalite ?? 'Ivoirienne' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="student-field-box">
                                        <span class="student-field-label">N° CNI / Extrait</span>
                                        <span class="student-field-val">{{ $etudiant->cni_extrait_numero ?? '—' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="student-field-box">
                                        <span class="student-field-label">Téléphone</span>
                                        <span class="student-field-val">{{ $etudiant->phone ?? '—' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <div class="student-field-box">
                                        <span class="student-field-label">E-mail</span>
                                        <span class="student-field-val">{{ $etudiant->email ?? '—' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="student-field-box">
                                        <span class="student-field-label">Adresse de résidence</span>
                                        <span class="student-field-val">{{ $etudiant->address ?? '—' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab: Scolarité -->
                        <div class="tab-pane fade" id="academic-info" role="tabpanel">
                            <div class="row gutters-20">
                                <div class="col-md-6 mb-3">
                                    <div class="student-field-box">
                                        <span class="student-field-label">Filière / Série</span>
                                        <span class="sa-badge sa-badge-info mt-1">{{ $etudiant->filiere_serie ?? 'Général' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="student-field-box">
                                        <span class="student-field-label">Statut Inscription</span>
                                        <span class="student-field-val">{{ $etudiant->statut_inscription ? str_replace('_', ' ', ucfirst($etudiant->statut_inscription)) : 'Nouvel élève' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="student-field-box">
                                        <span class="student-field-label">Établissement précédent</span>
                                        <span class="student-field-val">{{ $etudiant->etablissement_precedent ?? '—' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="student-field-box">
                                        <span class="student-field-label">Promotion / Groupe</span>
                                        <span class="student-field-val">{{ $etudiant->groupe_promotion ?? '—' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="student-field-box">
                                        <span class="student-field-label">Affecté par l'État</span>
                                        <span class="sa-badge {{ $etudiant->est_affecte ? 'sa-badge-success' : 'sa-badge-muted' }} mt-1">
                                            {{ $etudiant->est_affecte ? 'Oui (Affecté)' : 'Non' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab: Santé -->
                        <div class="tab-pane fade" id="medical-info" role="tabpanel">
                            <div class="row gutters-20">
                                <div class="col-md-4 mb-3">
                                    <div class="p-3 text-center h-100 d-flex flex-column justify-content-center" style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 12px;">
                                        <span style="font-size: 12px; font-weight: 700; color: #b91c1c; text-transform: uppercase;">Groupe Sanguin</span>
                                        <div style="font-size: 28px; font-weight: 800; color: #dc2626; margin-top: 4px;">{{ $etudiant->groupe_sanguin ?? '?' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-8 mb-3">
                                    <div class="student-field-box h-100">
                                        <span class="student-field-label">Contact d'urgence</span>
                                        <span class="student-field-val mb-2"><i class="fas fa-phone-alt mr-2 text-danger"></i>{{ $etudiant->contact_urgence ?? 'Non renseigné' }}</span>
                                        <span class="student-field-label mt-1">Médecin traitant</span>
                                        <span class="student-field-val">{{ $etudiant->medecin_traitant ?? '—' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <div class="student-field-box">
                                        <span class="student-field-label"><i class="fas fa-exclamation-triangle text-warning mr-1"></i> Allergies</span>
                                        <span class="student-field-val">{{ $etudiant->allergies ?? 'Aucune' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <div class="student-field-box">
                                        <span class="student-field-label"><i class="fas fa-notes-medical text-primary mr-1"></i> Maladies</span>
                                        <span class="student-field-val">{{ $etudiant->maladies ?? 'Aucune' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="student-field-box">
                                        <span class="student-field-label"><i class="fas fa-wheelchair text-info mr-1"></i> Handicap</span>
                                        <span class="student-field-val">{{ $etudiant->handicap ?? 'Aucun' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab: Parcours -->
                        <div class="tab-pane fade" id="history" role="tabpanel">
                            <div class="sa-table-wrap">
                                <table class="table sa-table">
                                    <thead>
                                        <tr>
                                            <th>Année scolaire</th>
                                            <th>Classe</th>
                                            <th>Niveau</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($etudiant->inscriptions as $ins)
                                            <tr>
                                                <td style="font-weight: 700; color: #1e293b;">{{ $ins->anneeScolaire->annee ?? '—' }}</td>
                                                <td>{{ $ins->classe->nom ?? '—' }}</td>
                                                <td>{{ $ins->niveau->nom ?? '—' }}</td>
                                                <td>
                                                    <span class="sa-badge {{ $ins->status === 'inscrite' ? 'sa-badge-success' : 'sa-badge-muted' }}">
                                                        {{ ucfirst($ins->status ?? 'Inscrit') }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="sa-empty">
                                                    <i class="fas fa-history"></i>
                                                    Aucune inscription enregistrée.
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

            <!-- Grades & Performance -->
            <div class="card height-auto sa-table-card mb-4">
                <div class="card-body">
                    <div class="sa-table-header">
                        <div>
                            <h3><i class="fas fa-chart-line text-primary mr-2"></i>Notes Récentes</h3>
                            <p class="sa-subtitle">Dernières évaluations enregistrées pour cet élève</p>
                        </div>
                    </div>

                    <div class="sa-table-wrap">
                        <table class="table sa-table">
                            <thead>
                                <tr>
                                    <th>Matière</th>
                                    <th>Évaluation</th>
                                    <th class="text-center">Note</th>
                                    <th>Appréciation</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($etudiant->notes->take(8) as $note)
                                    @php
                                        $max = (float) ($note->evaluation->note_max ?? 20);
                                        $passed = $max > 0 ? ($note->note >= ($max / 2)) : ($note->note >= 10);
                                    @endphp
                                    <tr>
                                        <td style="font-weight: 700; color: #1e293b;">{{ $note->evaluation->matiere->nom ?? '—' }}</td>
                                        <td style="color: #64748b;">{{ $note->evaluation->libelle ?? '—' }}</td>
                                        <td class="text-center">
                                            <span class="sa-badge {{ $passed ? 'sa-badge-success' : 'sa-badge-danger' }}" style="font-weight: 700;">
                                                {{ $note->note }} / {{ $note->evaluation->note_max ?? 20 }}
                                            </span>
                                        </td>
                                        <td style="color: #475569;">{{ $note->appreciation ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="sa-empty">
                                            <i class="fas fa-clipboard-check"></i>
                                            Aucune note disponible pour le moment.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar Column -->
        <div class="col-12 col-xl-4">
            <!-- Parents Card -->
            <div class="card height-auto sa-table-card mb-4">
                <div class="card-body">
                    <div class="sa-table-header mb-3">
                        <div>
                            <h3><i class="fas fa-users text-warning mr-2"></i>Famille / Tuteurs</h3>
                        </div>
                    </div>

                    @forelse($etudiant->parents as $parent)
                        <div class="p-3 mb-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #edf2f7;">
                            <div class="d-flex align-items-center mb-2">
                                <div style="width: 42px; height: 42px; background: linear-gradient(135deg, #4f46e5, #6366f1); color: #fff; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; margin-right: 12px; flex-shrink: 0;">
                                    {{ strtoupper(substr($parent->prenom ?? $parent->nom ?? 'P', 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-size: 15px; font-weight: 700; color: #1e293b;">{{ $parent->nom }} {{ $parent->prenom }}</div>
                                    <span class="sa-badge sa-badge-primary mt-1">{{ $parent->pivot->relation ?? 'Parent' }}</span>
                                </div>
                            </div>
                            <div class="mt-3" style="font-size: 13.5px; color: #475569;">
                                <div class="mb-1"><i class="fas fa-briefcase mr-2 text-muted"></i>{{ $parent->profession ?? 'Profession non renseignée' }}</div>
                                <div class="mb-1 font-weight-bold">
                                    <i class="fas fa-phone-alt mr-2 text-muted"></i>
                                    @if($parent->telephone)
                                        <a href="tel:{{ $parent->telephone }}" style="color: #1e293b;">{{ $parent->telephone }}</a>
                                    @else
                                        —
                                    @endif
                                </div>
                                <div><i class="fas fa-envelope mr-2 text-muted"></i>{{ $parent->email ?? '—' }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="sa-empty" style="padding: 28px 16px !important;">
                            <i class="fas fa-user-friends"></i>
                            Aucun parent lié à cet élève.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Financial Card -->
            <div class="card height-auto sa-table-card mb-4">
                <div class="card-body">
                    <div class="sa-table-header mb-3">
                        <div>
                            <h3><i class="fas fa-wallet text-success mr-2"></i>Comptabilité</h3>
                        </div>
                    </div>

                    @if($totalDu > 0)
                        @php $paidPercent = min(100, round(($totalPaye / $totalDu) * 100)); @endphp
                        <div class="p-3 mb-3" style="background: #f8fafc; border-radius: 12px; border: 1px solid #edf2f7;">
                            <div class="d-flex justify-content-between mb-1" style="font-size: 13px;">
                                <span class="text-muted">Payé : <strong>{{ number_format($totalPaye, 0, ',', ' ') }} FCFA</strong></span>
                                <span class="text-muted">Total : <strong>{{ number_format($totalDu, 0, ',', ' ') }} FCFA</strong></span>
                            </div>
                            <div class="progress" style="height: 8px; border-radius: 10px; background: #e2e8f0;">
                                <div class="progress-bar" style="width: {{ $paidPercent }}%; background: {{ $paidPercent >= 100 ? '#10b981' : '#3b82f6' }}; border-radius: 10px;"></div>
                            </div>
                        </div>
                    @endif

                    @forelse($factures->take(4) as $facture)
                        @php
                            $st = strtolower((string) $facture->statut);
                            $fBadge = str_contains($st, 'sold') || $st === 'paye' ? 'sa-badge-success' : (str_contains($st, 'partiel') ? 'sa-badge-warning' : 'sa-badge-danger');
                        @endphp
                        <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #f1f5f9;">
                            <div>
                                <div style="font-weight: 700; font-size: 14px; color: #1e293b;">Facture #{{ $facture->id }}</div>
                                <div style="font-size: 12px; color: #64748b;">{{ $facture->created_at?->format('d/m/Y') }}</div>
                            </div>
                            <div class="text-right">
                                <div style="font-weight: 700; font-size: 14px; color: #1e293b;">{{ number_format($facture->montant_total, 0, ',', ' ') }} FCFA</div>
                                <span class="sa-badge {{ $fBadge }}">{{ ucfirst($facture->statut) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="sa-empty" style="padding: 24px 16px !important;">
                            <i class="fas fa-receipt"></i>
                            Aucune facture enregistrée.
                        </div>
                    @endforelse

                    @can('paiements.view')
                        <a href="{{ route('admin.factures.index') }}" class="btn btn-light btn-block mt-3" style="border-radius: 10px; font-weight: 600; font-size: 13.5px; border: 1px solid #e2e8f0;">
                            Voir toutes les factures &rarr;
                        </a>
                    @endcan
                </div>
            </div>

            <!-- Observations Card -->
            <div class="card height-auto sa-table-card mb-4">
                <div class="card-body">
                    <div class="sa-table-header mb-3">
                        <div>
                            <h3><i class="fas fa-comment-dots mr-2" style="color: #7c3aed;"></i>Observations</h3>
                        </div>
                    </div>
                    <div class="p-3" style="background: #faf5ff; border-left: 4px solid #7c3aed; border-radius: 10px; font-size: 14px; color: #334155; line-height: 1.5;">
                        {{ $etudiant->observations ?? 'Aucune observation particulière enregistrée pour cet élève.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .student-hero {
            background: linear-gradient(135deg, #042954 0%, #1e40af 58%, #4f46e5 100%);
            border-radius: 18px;
            padding: 28px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 14px 30px rgba(4, 41, 84, 0.16);
        }
        .student-hero-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            pointer-events: none;
        }
        .student-hero-circle-1 { width: 220px; height: 220px; top: -70px; right: -40px; }
        .student-hero-circle-2 { width: 140px; height: 140px; bottom: -50px; right: 160px; }

        .student-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            color: #fff;
        }
        .student-status-pill.is-active { background: #10b981; }
        .student-status-pill.is-inactive { background: #ef4444; }

        .student-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #fff;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
        }

        .student-hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none !important;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }
        .student-hero-btn:hover { transform: translateY(-1px); opacity: 0.95; }
        .student-hero-btn-light { background: #fff; color: #1e3a8a !important; }
        .student-hero-btn-glass { background: rgba(255,255,255,0.16); color: #fff !important; border: 1px solid rgba(255,255,255,0.3); }
        .student-hero-btn-accent { background: #ffae01; color: #fff !important; }

        .student-kpi-card {
            background: #fff;
            border-radius: 15px;
            border-top: 4px solid #667eea;
            padding: 20px 22px;
            height: 118px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
        }
        .student-kpi-icon {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .student-kpi-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            margin-bottom: 4px;
        }
        .student-kpi-value {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.2;
        }
        .student-kpi-sub {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 3px;
        }

        .student-tabs {
            gap: 6px;
            background: #f8fafc;
            padding: 4px;
            border-radius: 10px;
            border: 1px solid #edf2f7;
        }
        .student-tabs .nav-link {
            border: none;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            transition: all 0.15s ease;
        }
        .student-tabs .nav-link.active {
            background: #4f46e5;
            color: #fff !important;
        }

        .student-field-box {
            background: #f8fafc;
            border: 1px solid #edf2f7;
            border-radius: 11px;
            padding: 12px 15px;
        }
        .student-field-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 3px;
        }
        .student-field-val {
            display: block;
            font-size: 14.5px;
            font-weight: 600;
            color: #1e293b;
            word-break: break-word;
        }
    </style>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tabLinks = document.querySelectorAll('#profileTab .nav-link');
            tabLinks.forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    var targetSelector = this.getAttribute('href');
                    tabLinks.forEach(function (el) { el.classList.remove('active'); });
                    this.classList.add('active');

                    document.querySelectorAll('#profileTabContent .tab-pane').forEach(function (pane) {
                        pane.classList.remove('show', 'active');
                    });
                    var targetPane = document.querySelector(targetSelector);
                    if (targetPane) {
                        targetPane.classList.add('show', 'active');
                    }
                });
            });
        });
    </script>
    @endpush

@endsection
