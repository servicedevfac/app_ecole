@extends('layouts.app')
@section('title', 'Emploi du temps — ' . $enseignant->prenom . ' ' . $enseignant->nom)
@section('content')

    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Emploi du temps (Enseignant)</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.emploi_du_temps.index') }}">Emploi du temps</a></li>
            <li>{{ $enseignant->prenom }} {{ $enseignant->nom }}</li>
        </ul>
    </div>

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
        $classesCount = $schedules->pluck('classe_id')->unique()->filter()->count();

        $subjectPalettes = [
            ['bg' => '#eef2ff', 'border' => '#4f46e5', 'text' => '#3730a3'],
            ['bg' => '#ecfdf5', 'border' => '#10b981', 'text' => '#065f46'],
            ['bg' => '#eff6ff', 'border' => '#3b82f6', 'text' => '#1e40af'],
            ['bg' => '#fffbeb', 'border' => '#f59e0b', 'text' => '#92400e'],
            ['bg' => '#fdf2f8', 'border' => '#ec4899', 'text' => '#9d174d'],
            ['bg' => '#f5f3ff', 'border' => '#8b5cf6', 'text' => '#5b21b6'],
        ];
    @endphp

    <!-- Hero Banner -->
    <div class="edt-hero mb-4">
        <div class="edt-hero-circle edt-hero-circle-1"></div>
        <div class="edt-hero-circle edt-hero-circle-2"></div>

        <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-content-between position-relative" style="z-index: 2; gap: 18px;">
            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center" style="gap: 18px;">
                <div style="width: 68px; height: 68px; border-radius: 16px; background: rgba(255,255,255,0.16); border: 2px solid rgba(255,255,255,0.3); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 800; font-size: 24px; flex-shrink: 0;">
                    {{ strtoupper(substr($enseignant->prenom, 0, 1)) }}{{ strtoupper(substr($enseignant->nom, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-white mb-0" style="font-size: 22px; font-weight: 800;">
                        {{ $enseignant->prenom }} {{ $enseignant->nom }}
                    </h2>
                    <div class="d-flex flex-wrap mt-2" style="gap: 8px;">
                        <span class="edt-meta-pill">
                            <i class="fas fa-graduation-cap"></i> {{ $enseignant->specialite ?? 'Enseignant' }}
                        </span>
                        <span class="edt-meta-pill">
                            <i class="fas fa-calendar-check"></i> {{ $schedules->count() }} séance(s) / semaine
                        </span>
                        <span class="edt-meta-pill">
                            <i class="fas fa-clock"></i> {{ $totalHours }}h hebdo
                        </span>
                        <span class="edt-meta-pill">
                            <i class="fas fa-chalkboard"></i> {{ $classesCount }} classe(s)
                        </span>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap no-print" style="gap: 10px;">
                <a href="{{ route('admin.enseignant.show', $enseignant->id) }}" class="edt-hero-btn edt-hero-btn-glass">
                    <i class="fas fa-user"></i> Profil
                </a>
                <a href="{{ route('admin.emploi_du_temps.create') }}" class="edt-hero-btn edt-hero-btn-glass">
                    <i class="fas fa-plus"></i> Créneau
                </a>
                <button type="button" onclick="window.print()" class="edt-hero-btn edt-hero-btn-light" style="border: none; cursor: pointer;">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <a href="{{ route('admin.emploi_du_temps.teacher_pdf', $enseignant->id) }}" target="_blank" class="edt-hero-btn edt-hero-btn-accent">
                    <i class="fas fa-file-pdf"></i> Télécharger PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Weekly Timetable Card -->
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h3>Grille Hebdomadaire</h3>
                    <p class="sa-subtitle">Répartition des cours de l'enseignant par jour et créneau horaire</p>
                </div>
            </div>

            @if($horaires->isEmpty() || $jours->isEmpty())
                <div class="sa-empty">
                    <i class="fas fa-calendar-times"></i>
                    Aucun horaire ou jour configuré pour afficher la grille.
                </div>
            @else
                <div class="edt-grid-wrap">
                    <table class="table edt-grid">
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
                                <tr>
                                    <td class="edt-time-cell">
                                        <div class="edt-time-start">{{ \Carbon\Carbon::parse($horaire->heure_debut)->format('H:i') }}</div>
                                        <div class="edt-time-divider"></div>
                                        <div class="edt-time-end">{{ \Carbon\Carbon::parse($horaire->heure_fin)->format('H:i') }}</div>
                                    </td>
                                    @foreach($jours as $jour)
                                        <td class="edt-slot-cell">
                                            @if(isset($grid[$horaire->id][$jour->id]))
                                                @php
                                                    $s = $grid[$horaire->id][$jour->id];
                                                    $matiereNom = $s->matiere->nom ?? 'Matière';
                                                    $palette = $subjectPalettes[abs(crc32($matiereNom)) % count($subjectPalettes)];
                                                @endphp
                                                <div class="edt-course-card"
                                                    style="background-color: {{ $palette['bg'] }}; border-left: 4px solid {{ $palette['border'] }};">
                                                    <div class="edt-course-title" style="color: {{ $palette['text'] }};">
                                                        {{ $matiereNom }}
                                                    </div>
                                                    <div class="edt-course-meta">
                                                        <i class="fas fa-chalkboard"></i>
                                                        <span>{{ $s->classe->nom ?? '—' }}</span>
                                                    </div>
                                                    @if($s->salle)
                                                        <div class="edt-course-room" style="color: {{ $palette['border'] }};">
                                                            <i class="fas fa-door-open"></i>
                                                            <span>{{ $s->salle }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="edt-empty-slot">—</div>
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
        .edt-hero {
            background: linear-gradient(135deg, #042954 0%, #1e40af 58%, #4f46e5 100%);
            border-radius: 18px;
            padding: 24px 28px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 14px 30px rgba(4, 41, 84, 0.16);
        }
        .edt-hero-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            pointer-events: none;
        }
        .edt-hero-circle-1 { width: 210px; height: 210px; top: -70px; right: -40px; }
        .edt-hero-circle-2 { width: 130px; height: 130px; bottom: -50px; right: 170px; }

        .edt-meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #fff;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
        }

        .edt-hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 15px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none !important;
            transition: transform 0.15s ease, opacity 0.15s ease;
        }
        .edt-hero-btn:hover { transform: translateY(-1px); opacity: 0.95; }
        .edt-hero-btn-light { background: #fff; color: #1e3a8a !important; }
        .edt-hero-btn-glass { background: rgba(255,255,255,0.16); color: #fff !important; border: 1px solid rgba(255,255,255,0.3); }
        .edt-hero-btn-accent { background: #ffae01; color: #fff !important; }

        .edt-grid-wrap {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow-x: auto;
        }
        .edt-grid {
            width: 100%;
            margin-bottom: 0 !important;
            border-collapse: collapse !important;
            min-width: 780px;
        }
        .edt-grid thead th {
            background: #f8fafc !important;
            color: #475569 !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            text-align: center;
            padding: 14px 12px !important;
            border: 1px solid #e2e8f0 !important;
        }
        .edt-time-cell {
            background: #f8fafc;
            text-align: center;
            vertical-align: middle !important;
            padding: 14px 10px !important;
            border: 1px solid #e2e8f0 !important;
            width: 120px;
        }
        .edt-time-start {
            font-size: 14px;
            font-weight: 800;
            color: #1e293b;
        }
        .edt-time-divider {
            width: 18px;
            height: 2px;
            background: #cbd5e1;
            margin: 4px auto;
            border-radius: 2px;
        }
        .edt-time-end {
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
        }
        .edt-slot-cell {
            padding: 8px !important;
            vertical-align: middle !important;
            border: 1px solid #e2e8f0 !important;
            background: #ffffff;
            min-width: 140px;
            height: 102px;
        }
        .edt-course-card {
            border-radius: 10px;
            padding: 10px 12px;
            min-height: 82px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: left;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .edt-course-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(15, 23, 42, 0.08);
        }
        .edt-course-title {
            font-size: 13.5px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 5px;
        }
        .edt-course-meta {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: #475569;
        }
        .edt-course-room {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 3px;
        }
        .edt-empty-slot {
            text-align: center;
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 600;
        }
        @media print {
            .no-print, .breadcrumbs-area, .sidebar-main, .header-menu-one, .footer-wrap-layout1 {
                display: none !important;
            }
            .edt-hero {
                background: #042954 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>

@endsection
