@extends('layouts.app')

@section('title', 'Emploi du temps — ' . $classe->nom)

@section('content')
    @php
        $totalMinutes = 0;
        foreach ($schedules as $item) {
            if ($item->horaire && $item->horaire->heure_debut && $item->horaire->heure_fin) {
                $start = \Carbon\Carbon::parse($item->horaire->heure_debut);
                $end = \Carbon\Carbon::parse($item->horaire->heure_fin);
                $totalMinutes += max(0, $start->diffInMinutes($end, false));
            }
        }
        $totalHours = round($totalMinutes / 60, 1);
        $matieresCount = $schedules->pluck('matiere_id')->unique()->filter()->count();

        $subjectPalettes = [
            ['bg' => '#eef2ff', 'border' => '#4f46e5', 'text' => '#3730a3'],
            ['bg' => '#ecfdf5', 'border' => '#10b981', 'text' => '#065f46'],
            ['bg' => '#eff6ff', 'border' => '#3b82f6', 'text' => '#1e40af'],
            ['bg' => '#fffbeb', 'border' => '#f59e0b', 'text' => '#92400e'],
            ['bg' => '#fdf2f8', 'border' => '#ec4899', 'text' => '#9d174d'],
            ['bg' => '#f5f3ff', 'border' => '#8b5cf6', 'text' => '#5b21b6'],
        ];
    @endphp

    <div class="breadcrumbs-area d-print-none">
        <h3>Emploi du temps : {{ $classe->nom }}</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.emploi_du_temps.index') }}">Emploi du temps</a></li>
            <li>{{ $classe->nom }}</li>
        </ul>
    </div>

    {{-- Bannière Hero (couleur unie) --}}
    <div class="edtc-hero mb-4">
        <div class="edtc-hero__left">
            <div class="edtc-hero__icon">
                <i class="fas fa-school"></i>
            </div>
            <div>
                <h2 class="edtc-hero__title">Emploi du temps — {{ $classe->nom }}</h2>
                <div class="edtc-hero__badges">
                    @if($classe->niveau)
                        <span class="edtc-meta-pill">
                            <i class="fas fa-layer-group"></i> {{ $classe->niveau->nom }}
                        </span>
                    @endif
                    <span class="edtc-meta-pill">
                        <i class="fas fa-calendar-check"></i> {{ $schedules->count() }} séance(s) / semaine
                    </span>
                    <span class="edtc-meta-pill">
                        <i class="fas fa-clock"></i> {{ $totalHours }}h hebdo
                    </span>
                    <span class="edtc-meta-pill">
                        <i class="fas fa-book"></i> {{ $matieresCount }} matière(s)
                    </span>
                </div>
            </div>
        </div>

        <div class="edtc-hero__actions d-print-none">
            <a href="{{ route('admin.emploi_du_temps.create', ['classe_id' => $classe->id]) }}" class="btn-edtc-hero btn-edtc-hero--accent">
                <i class="fas fa-plus mr-2"></i>Ajouter un cours
            </a>
            <button type="button" onclick="window.print()" class="btn-edtc-hero btn-edtc-hero--ghost">
                <i class="fas fa-print mr-2"></i>Imprimer
            </button>
            <a href="{{ route('admin.emploi_du_temps.classe_pdf', $classe->id) }}" target="_blank" class="btn-edtc-hero btn-edtc-hero--ghost">
                <i class="fas fa-file-pdf mr-2"></i>Télécharger PDF
            </a>
            <a href="{{ route('admin.emploi_du_temps.index') }}" class="btn-edtc-hero btn-edtc-hero--ghost">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </div>

    {{-- Grille Hebdomadaire --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Grille Hebdomadaire</h4>
                    <p class="sa-subtitle mb-0">Répartition des enseignements par jour et créneau horaire</p>
                </div>
            </div>

            @if($horaires->isEmpty() || $jours->isEmpty())
                <div class="sa-empty">
                    <i class="fas fa-calendar-times"></i>
                    Aucun horaire ou jour configuré pour afficher la grille.
                </div>
            @else
                <div class="edtc-grid-wrap">
                    <table class="table edtc-grid">
                        <thead>
                            <tr>
                                <th style="width: 130px;">Horaire</th>
                                @foreach($jours as $jour)
                                    <th>{{ ucfirst($jour->jours) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($horaires as $horaire)
                                @php
                                    $isPause = $horaire->type === 'pause';
                                @endphp
                                <tr class="{{ $isPause ? 'edtc-row-pause' : '' }}">
                                    <td class="edtc-time-cell">
                                        <div class="edtc-time-start">{{ \Carbon\Carbon::parse($horaire->heure_debut)->format('H:i') }}</div>
                                        <div class="edtc-time-divider"></div>
                                        <div class="edtc-time-end">{{ \Carbon\Carbon::parse($horaire->heure_fin)->format('H:i') }}</div>
                                        @if($isPause)
                                            <span class="edtc-pause-tag">PAUSE</span>
                                        @endif
                                    </td>
                                    @foreach($jours as $jour)
                                        <td class="edtc-slot-cell">
                                            @if(isset($grid[$horaire->id][$jour->id]))
                                                @php
                                                    $s = $grid[$horaire->id][$jour->id];
                                                    $palette = $subjectPalettes[($s->matiere_id ?? 0) % count($subjectPalettes)];
                                                @endphp
                                                <div class="edtc-course-card" style="background: {{ $palette['bg'] }}; border-left-color: {{ $palette['border'] }};">
                                                    <div class="edtc-course-subject" style="color: {{ $palette['text'] }};">
                                                        {{ $s->matiere->nom ?? '—' }}
                                                    </div>
                                                    @if($s->enseignant)
                                                        <div class="edtc-course-teacher">
                                                            <i class="fas fa-user-tie mr-1"></i>{{ $s->enseignant->prenom }} {{ $s->enseignant->nom }}
                                                        </div>
                                                    @endif
                                                    @if($s->salle)
                                                        <div class="edtc-course-room">
                                                            <i class="fas fa-door-open mr-1"></i>{{ $s->salle }}
                                                        </div>
                                                    @endif
                                                    <div class="edtc-course-actions d-print-none">
                                                        <a href="{{ route('admin.emploi_du_temps.show', $s->id) }}" title="Détails">
                                                            <i class="fas fa-eye text-primary"></i>
                                                        </a>
                                                        <a href="{{ route('admin.emploi_du_temps.edit', $s->id) }}" title="Modifier">
                                                            <i class="fas fa-edit text-success"></i>
                                                        </a>
                                                        <form action="{{ route('admin.emploi_du_temps.destroy', $s->id) }}" method="POST"
                                                            onsubmit="return confirm('Supprimer ce cours ?');"
                                                            style="margin: 0; display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" title="Supprimer">
                                                                <i class="fas fa-trash-alt text-danger"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @elseif($isPause)
                                                <span class="edtc-empty-slot">Pause</span>
                                            @else
                                                <span class="edtc-empty-slot">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <style>
        .edtc-hero {
            background: #042954;
            border-radius: 16px;
            padding: 24px 28px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 10px 24px rgba(4, 41, 84, 0.14);
        }

        .edtc-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 320px;
        }

        .edtc-hero__icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .edtc-hero__title {
            margin: 0 0 8px 0;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .edtc-hero__badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .edtc-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
        }

        .edtc-hero__actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-edtc-hero {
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
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .btn-edtc-hero--accent {
            background: #ffae01;
            color: #042954 !important;
            font-weight: 700;
        }

        .btn-edtc-hero--accent:hover {
            background: #f59e0b;
            transform: translateY(-1px);
        }

        .btn-edtc-hero--ghost {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.26);
            color: #ffffff !important;
        }

        .btn-edtc-hero--ghost:hover {
            background: rgba(255, 255, 255, 0.24);
            transform: translateY(-1px);
        }

        .edtc-grid-wrap {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow-x: auto;
        }

        .edtc-grid {
            width: 100%;
            margin-bottom: 0 !important;
            border-collapse: collapse;
        }

        .edtc-grid thead th {
            background: #f8fafc;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: center;
            padding: 14px 12px;
            border-bottom: 2px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
        }

        .edtc-grid thead th:last-child {
            border-right: none;
        }

        .edtc-time-cell {
            background: #f8fafc;
            text-align: center;
            vertical-align: middle !important;
            padding: 12px 10px !important;
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            min-width: 110px;
        }

        .edtc-time-start {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .edtc-time-divider {
            width: 16px;
            height: 2px;
            background: #cbd5e1;
            margin: 3px auto;
        }

        .edtc-time-end {
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
        }

        .edtc-pause-tag {
            display: inline-block;
            margin-top: 6px;
            padding: 2px 8px;
            border-radius: 999px;
            background: #fef3c7;
            color: #92400e;
            font-size: 10.5px;
            font-weight: 700;
        }

        .edtc-slot-cell {
            vertical-align: middle !important;
            padding: 8px !important;
            min-width: 150px;
            height: 105px;
            border-right: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
        }

        .edtc-slot-cell:last-child {
            border-right: none;
        }

        .edtc-row-pause .edtc-slot-cell {
            background: #f8fafc;
            height: 60px;
        }

        .edtc-course-card {
            border-left: 4px solid #4f46e5;
            border-radius: 10px;
            padding: 10px 12px;
            text-align: left;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 4px;
        }

        .edtc-course-subject {
            font-size: 13.5px;
            font-weight: 700;
            line-height: 1.3;
        }

        .edtc-course-teacher,
        .edtc-course-room {
            font-size: 12px;
            color: #475569;
        }

        .edtc-course-room a {
            color: #1e40af;
            font-weight: 600;
            text-decoration: none;
        }

        .edtc-course-room a:hover {
            text-decoration: underline;
        }

        .edtc-course-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 4px;
            padding-top: 6px;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            font-size: 13px;
        }

        .edtc-course-actions button {
            background: transparent;
            border: none;
            padding: 0;
            cursor: pointer;
        }

        .edtc-empty-slot {
            color: #cbd5e1;
            font-size: 12.5px;
            font-weight: 600;
        }

        @media (max-width: 767px) {
            .edtc-hero {
                padding: 20px;
            }

            .edtc-hero__title {
                font-size: 18px;
            }
        }

        @media print {
            .sidebar-main,
            .header-main-menu,
            .footer-wrap-layout1 {
                display: none !important;
            }

            .edtc-hero {
                background: #042954 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                box-shadow: none;
            }

            .sa-table-card {
                box-shadow: none !important;
            }
        }
    </style>
@endsection
