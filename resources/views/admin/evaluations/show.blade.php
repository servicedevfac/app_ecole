@extends('layouts.app')

@section('title', "Détails de l'évaluation")

@section('content')
    @php
        $noteMax = ($evaluation->note_max ?? 20) > 0 ? (float) $evaluation->note_max : 20;
        $halfNote = $noteMax / 2;
        $isValidated = $evaluation->statut === 'validee';

        $notesCollection = $students
            ->map(fn ($s) => $s->notes->first())
            ->filter(fn ($n) => $n !== null && is_numeric($n->note));

        $totalStudents = $students->count();
        $gradedCount = $notesCollection->count();
        $average = $gradedCount > 0 ? number_format((float) $notesCollection->avg('note'), 2, ',', ' ') : '—';
        $minNote = $gradedCount > 0 ? rtrim(rtrim(number_format((float) $notesCollection->min('note'), 2, '.', ''), '0'), '.') : '—';
        $maxNote = $gradedCount > 0 ? rtrim(rtrim(number_format((float) $notesCollection->max('note'), 2, '.', ''), '0'), '.') : '—';
        $passedCount = $notesCollection->filter(fn ($n) => (float) $n->note >= $halfNote)->count();
        $passRate = $gradedCount > 0 ? round(($passedCount / $gradedCount) * 100) : 0;
    @endphp

    <div class="breadcrumbs-area d-print-none">
        <h3>Détails de l'évaluation</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.evaluations.index') }}">Évaluations</a></li>
            <li>Détails</li>
        </ul>
    </div>

    {{-- Bannière Hero --}}
    <div class="evals-hero mb-4">
        <div class="evals-hero__left">
            <div class="evals-hero__icon">
                <i class="fas fa-clipboard-check"></i>
            </div>
            <div>
                <h2 class="evals-hero__title">
                    {{ $evaluation->libelle ?: ($evaluation->matiere->nom ?? 'Évaluation #' . $evaluation->id) }}
                </h2>
                <div class="evals-hero__badges">
                    <span class="evals-hero-badge">
                        <i class="fas fa-book mr-1"></i>{{ $evaluation->matiere->nom ?? '—' }}
                    </span>
                    <span class="evals-hero-badge">
                        <i class="fas fa-school mr-1"></i>{{ $evaluation->classe->nom ?? '—' }}
                    </span>
                    <span class="evals-hero-badge">
                        <i class="fas fa-tag mr-1"></i>{{ $evaluation->type }}
                    </span>
                    <span class="evals-hero-badge {{ $isValidated ? 'evals-hero-badge--success' : 'evals-hero-badge--warning' }}">
                        <i class="fas fa-circle mr-1" style="font-size: 7px;"></i>{{ $isValidated ? 'Validée' : 'Brouillon' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="evals-hero__actions d-print-none">
            @if(!$isValidated)
                <a href="{{ route('admin.evaluations.notes.create', $evaluation->id) }}" class="btn-evals-hero btn-evals-hero--primary">
                    <i class="fas fa-pen mr-2"></i>Saisir notes
                </a>
                <form action="{{ route('admin.evaluations.valider', $evaluation->id) }}" method="POST"
                    onsubmit="return confirm('Voulez-vous vraiment valider cette évaluation ? Cette action est irréversible.');"
                    style="margin: 0; display: inline;">
                    @csrf
                    <button type="submit" class="btn-evals-hero btn-evals-hero--success">
                        <i class="fas fa-check mr-2"></i>Valider
                    </button>
                </form>
                <a href="{{ route('admin.evaluations.edit', $evaluation->id) }}" class="btn-evals-hero btn-evals-hero--ghost">
                    <i class="fas fa-edit mr-2"></i>Modifier
                </a>
            @endif
            <button type="button" onclick="window.print()" class="btn-evals-hero btn-evals-hero--ghost">
                <i class="fas fa-print mr-2"></i>Imprimer
            </button>
            <a href="{{ route('admin.evaluations.index') }}" class="btn-evals-hero btn-evals-hero--ghost">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </div>

    {{-- 4 Cartes KPI statiques --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="evals-kpi-card">
                <div class="evals-kpi-card__icon evals-kpi-icon--blue">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="evals-kpi-card__label">Notes saisies</div>
                    <div class="evals-kpi-card__value">{{ $gradedCount }} <span class="evals-kpi-sub">/ {{ $totalStudents }}</span></div>
                    <div class="evals-kpi-card__meta">Élèves inscrits dans la classe</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="evals-kpi-card">
                <div class="evals-kpi-card__icon evals-kpi-icon--indigo">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <div class="evals-kpi-card__label">Moyenne de la classe</div>
                    <div class="evals-kpi-card__value">{{ $average }} <span class="evals-kpi-sub">/ {{ $evaluation->note_max }}</span></div>
                    <div class="evals-kpi-card__meta">Sur les notes enregistrées</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="evals-kpi-card">
                <div class="evals-kpi-card__icon evals-kpi-icon--green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="evals-kpi-card__label">Taux de réussite</div>
                    <div class="evals-kpi-card__value">{{ $gradedCount > 0 ? $passRate . '%' : '—' }}</div>
                    <div class="evals-kpi-card__meta">{{ $passedCount }} élève(s) &ge; {{ rtrim(rtrim(number_format($halfNote, 2, '.', ''), '0'), '.') }}/{{ $evaluation->note_max }}</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="evals-kpi-card">
                <div class="evals-kpi-card__icon evals-kpi-icon--amber">
                    <i class="fas fa-arrows-alt-v"></i>
                </div>
                <div>
                    <div class="evals-kpi-card__label">Min / Max</div>
                    <div class="evals-kpi-card__value">{{ $minNote }} <span class="evals-kpi-sub">—</span> {{ $maxNote }}</div>
                    <div class="evals-kpi-card__meta">Étendue des notes (/{{ $evaluation->note_max }})</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Informations de l'évaluation --}}
    <div class="card height-auto sa-table-card mb-4">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Informations de l'évaluation</h4>
                    <p class="sa-subtitle mb-0">Paramètres académiques et barème de notation.</p>
                </div>
            </div>

            <div class="evals-meta-grid">
                <div class="evals-meta-item">
                    <span class="evals-meta-label">Matière</span>
                    <span class="evals-meta-value">{{ $evaluation->matiere->nom ?? '—' }}</span>
                </div>
                <div class="evals-meta-item">
                    <span class="evals-meta-label">Classe</span>
                    <span class="evals-meta-value">{{ $evaluation->classe->nom ?? '—' }}</span>
                </div>
                <div class="evals-meta-item">
                    <span class="evals-meta-label">Enseignant</span>
                    <span class="evals-meta-value">
                        {{ trim(($evaluation->enseignant->nom ?? '') . ' ' . ($evaluation->enseignant->prenom ?? '')) ?: '—' }}
                    </span>
                </div>
                <div class="evals-meta-item">
                    <span class="evals-meta-label">Période</span>
                    <span class="evals-meta-value">{{ $evaluation->periode->nom ?? 'N/A' }}</span>
                </div>
                <div class="evals-meta-item">
                    <span class="evals-meta-label">Date</span>
                    <span class="evals-meta-value">{{ \Carbon\Carbon::parse($evaluation->date_evaluation)->format('d/m/Y') }}</span>
                </div>
                <div class="evals-meta-item">
                    <span class="evals-meta-label">Type</span>
                    <span class="evals-meta-value">{{ $evaluation->type }}</span>
                </div>
                <div class="evals-meta-item">
                    <span class="evals-meta-label">Coefficient</span>
                    <span class="evals-meta-value">{{ $evaluation->coefficient }}</span>
                </div>
                <div class="evals-meta-item">
                    <span class="evals-meta-label">Note maximale</span>
                    <span class="evals-meta-value">/ {{ $evaluation->note_max }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des notes --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Liste des notes</h4>
                    <p class="sa-subtitle mb-0">
                        <span id="eval-notes-visible-count">{{ $totalStudents }}</span> élève(s) affiché(s)
                    </p>
                </div>
            </div>

            {{-- Barre de filtrage instantané --}}
            <div class="sa-filter-bar d-print-none">
                <div style="flex: 1 1 240px;">
                    <input
                        type="text"
                        id="evalNotesSearch"
                        class="form-control"
                        placeholder="Rechercher un élève (nom, prénom ou matricule)..."
                    >
                </div>
                <div style="flex: 0 1 210px;">
                    <select id="evalNotesStatusFilter" class="form-control">
                        <option value="">Tous les résultats</option>
                        <option value="passed">Admis (&ge; {{ rtrim(rtrim(number_format($halfNote, 2, '.', ''), '0'), '.') }})</option>
                        <option value="failed">En difficulté (&lt; {{ rtrim(rtrim(number_format($halfNote, 2, '.', ''), '0'), '.') }})</option>
                        <option value="ungraded">Non notés</option>
                    </select>
                </div>
            </div>

            <div class="sa-table-wrap">
                <table class="table sa-table" id="evalNotesTable">
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Élève</th>
                            <th>Note (/{{ $evaluation->note_max }})</th>
                            <th>Appréciation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            @php
                                $note = $student->notes->first();
                                $hasNote = $note !== null && is_numeric($note->note);
                                $isPassed = $hasNote && (float) $note->note >= $halfNote;
                                $noteStatus = !$hasNote ? 'ungraded' : ($isPassed ? 'passed' : 'failed');
                                $pct = $hasNote ? min(100, max(0, round(((float) $note->note / $noteMax) * 100))) : 0;
                            @endphp
                            <tr
                                class="eval-note-row"
                                data-search="{{ mb_strtolower(trim(($student->matricule ?? '') . ' ' . ($student->nom ?? '') . ' ' . ($student->prenom ?? '')), 'UTF-8') }}"
                                data-status="{{ $noteStatus }}"
                            >
                                <td>
                                    <span class="evals-matricule">{{ $student->matricule ?? '—' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center" style="gap: 12px;">
                                        @if($student->photo)
                                            <img src="{{ Storage::disk('public')->url($student->photo) }}" alt="{{ $student->nom }}"
                                                class="evals-student-avatar-img">
                                        @else
                                            <div class="evals-student-avatar">
                                                {{ strtoupper(substr($student->prenom ?? '', 0, 1)) }}{{ strtoupper(substr($student->nom ?? '', 0, 1)) }}
                                            </div>
                                        @endif
                                        <span class="evals-student-name">{{ $student->nom }} {{ $student->prenom }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($hasNote)
                                        <div class="evals-note-cell">
                                            <span class="sa-badge {{ $isPassed ? 'sa-badge-success' : 'sa-badge-danger' }}">
                                                {{ $note->note }} / {{ $evaluation->note_max }}
                                            </span>
                                            <div class="evals-mini-bar d-print-none">
                                                <div class="evals-mini-bar__fill {{ $isPassed ? 'is-pass' : 'is-fail' }}" style="width: {{ $pct }}%;"></div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="sa-badge sa-badge-secondary">Non noté</span>
                                    @endif
                                </td>
                                <td class="evals-appreciation">
                                    {{ ($note && !empty($note->appreciation)) ? $note->appreciation : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="sa-empty">
                                    <i class="fas fa-user-graduate"></i>
                                    Aucun élève inscrit dans cette classe.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="evalNotesEmptyRow" style="display: none;">
                            <td colspan="4" class="sa-empty">
                                <i class="fas fa-search"></i>
                                Aucun élève ne correspond à votre recherche.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .evals-hero {
            background: linear-gradient(135deg, #042954 0%, #1e40af 58%, #4f46e5 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 12px 28px rgba(4, 41, 84, 0.16);
        }

        .evals-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 320px;
        }

        .evals-hero__icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .evals-hero__title {
            margin: 0 0 8px 0;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .evals-hero__badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .evals-hero-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
        }

        .evals-hero-badge--success {
            background: rgba(16, 185, 129, 0.26);
            border-color: rgba(110, 231, 183, 0.45);
        }

        .evals-hero-badge--warning {
            background: rgba(245, 158, 11, 0.26);
            border-color: rgba(253, 230, 138, 0.45);
        }

        .evals-hero__actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-evals-hero {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            text-decoration: none !important;
            transition: transform 0.15s ease, background 0.2s ease;
        }

        .btn-evals-hero--primary {
            background: #f59e0b;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
        }

        .btn-evals-hero--primary:hover {
            background: #d97706;
            transform: translateY(-1px);
        }

        .btn-evals-hero--success {
            background: #10b981;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-evals-hero--success:hover {
            background: #059669;
            transform: translateY(-1px);
        }

        .btn-evals-hero--ghost {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff !important;
        }

        .btn-evals-hero--ghost:hover {
            background: rgba(255, 255, 255, 0.26);
            transform: translateY(-1px);
        }

        .evals-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            height: 100%;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }

        .evals-kpi-card__icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .evals-kpi-icon--blue { background: #eff6ff; color: #1d4ed8; }
        .evals-kpi-icon--indigo { background: #eef2ff; color: #4338ca; }
        .evals-kpi-icon--green { background: #ecfdf5; color: #059669; }
        .evals-kpi-icon--amber { background: #fffbeb; color: #d97706; }

        .evals-kpi-card__label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .evals-kpi-card__value {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .evals-kpi-sub {
            font-size: 14px;
            font-weight: 600;
            color: #64748b;
        }

        .evals-kpi-card__meta {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 3px;
        }

        .evals-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
        }

        .evals-meta-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
        }

        .evals-meta-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .evals-meta-value {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .evals-matricule {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            background: #f1f5f9;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .evals-student-avatar-img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e2e8f0;
            flex-shrink: 0;
        }

        .evals-student-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #042954, #1e40af);
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .evals-student-name {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .evals-note-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .evals-mini-bar {
            width: 68px;
            height: 6px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
            flex-shrink: 0;
        }

        .evals-mini-bar__fill {
            height: 100%;
            border-radius: 999px;
        }

        .evals-mini-bar__fill.is-pass {
            background: #10b981;
        }

        .evals-mini-bar__fill.is-fail {
            background: #ef4444;
        }

        .evals-appreciation {
            font-size: 13.5px;
            color: #475569;
        }

        @media (max-width: 767px) {
            .evals-hero {
                padding: 20px;
            }

            .evals-hero__title {
                font-size: 18px;
            }
        }

        @media print {
            .sidebar-main,
            .header-main-menu,
            .footer-wrap-layout1 {
                display: none !important;
            }

            .evals-hero {
                background: #042954 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                box-shadow: none;
            }

            .sa-table-card,
            .evals-kpi-card {
                box-shadow: none !important;
            }
        }
    </style>

    @push('scripts')
    <script>
        (function () {
            var searchInput = document.getElementById('evalNotesSearch');
            var statusFilter = document.getElementById('evalNotesStatusFilter');
            var rows = document.querySelectorAll('#evalNotesTable tbody tr.eval-note-row');
            var visibleCountEl = document.getElementById('eval-notes-visible-count');
            var emptyRow = document.getElementById('evalNotesEmptyRow');

            function filterStudentNotes() {
                var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
                var selectedStatus = statusFilter ? statusFilter.value : '';
                var visibleCount = 0;

                rows.forEach(function (row) {
                    var text = row.getAttribute('data-search') || '';
                    var status = row.getAttribute('data-status') || '';
                    var matchesSearch = !query || text.indexOf(query) !== -1;
                    var matchesStatus = !selectedStatus || status === selectedStatus;
                    var visible = matchesSearch && matchesStatus;

                    row.style.display = visible ? '' : 'none';
                    if (visible) visibleCount++;
                });

                if (visibleCountEl) {
                    visibleCountEl.textContent = visibleCount;
                }
                if (emptyRow) {
                    emptyRow.style.display = (rows.length > 0 && visibleCount === 0) ? '' : 'none';
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterStudentNotes);
            }
            if (statusFilter) {
                statusFilter.addEventListener('change', filterStudentNotes);
            }
        })();
    </script>
    @endpush
@endsection
