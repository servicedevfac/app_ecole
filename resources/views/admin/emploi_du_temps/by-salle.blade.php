@extends('layouts.app')

@section('title', 'Emploi du temps — Salle ' . $salle)

@section('content')
    <div class="breadcrumbs-area d-print-none">
        <h3>Emploi du temps par salle</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li><a href="{{ route('admin.emploi_du_temps.index') }}">Emploi du temps</a></li>
            <li>Salle {{ $salle }}</li>
        </ul>
    </div>

    {{-- Bannière Hero (couleur unie) --}}
    <div class="edtsl-hero mb-4">
        <div class="edtsl-hero__left">
            <div class="edtsl-hero__icon">
                <i class="fas fa-door-open"></i>
            </div>
            <div>
                <h2 class="edtsl-hero__title">Occupation — {{ $salle }}</h2>
                <div class="edtsl-hero__badges">
                    <span class="edtsl-hero-badge">
                        <i class="fas fa-calendar-check mr-1"></i>{{ $schedules->count() }} créneau(x) planifié(s)
                    </span>
                </div>
            </div>
        </div>

        <div class="edtsl-hero__actions d-print-none">
            <button type="button" onclick="window.print()" class="btn-edtsl-hero btn-edtsl-hero--ghost">
                <i class="fas fa-print mr-2"></i>Imprimer
            </button>
            <a href="{{ route('admin.emploi_du_temps.index') }}" class="btn-edtsl-hero btn-edtsl-hero--ghost">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </div>

    {{-- Tableau des créneaux de la salle --}}
    <div class="card height-auto sa-table-card">
        <div class="card-body">
            <div class="sa-table-header">
                <div>
                    <h4 class="mb-1">Planning de la salle</h4>
                    <p class="sa-subtitle mb-0">{{ $schedules->count() }} séance(s) attribuée(s) à « {{ $salle }} »</p>
                </div>
            </div>

            <div class="sa-table-wrap">
                <table class="table sa-table">
                    <thead>
                        <tr>
                            <th>Jour</th>
                            <th>Horaire</th>
                            <th>Classe</th>
                            <th>Matière</th>
                            <th>Enseignant</th>
                            <th class="text-right d-print-none">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $schedule)
                            @php
                                $debut = $schedule->horaire?->heure_debut ? \Carbon\Carbon::parse($schedule->horaire->heure_debut)->format('H:i') : '—';
                                $fin = $schedule->horaire?->heure_fin ? \Carbon\Carbon::parse($schedule->horaire->heure_fin)->format('H:i') : '—';
                            @endphp
                            <tr>
                                <td>
                                    <span class="sa-badge sa-badge-primary">{{ ucfirst($schedule->jour->jours ?? '—') }}</span>
                                </td>
                                <td style="font-weight: 700; color: #0f172a; white-space: nowrap;">
                                    {{ $debut }} - {{ $fin }}
                                </td>
                                <td>
                                    @if($schedule->classe)
                                        <a href="{{ route('admin.emploi_du_temps.by_classe', $schedule->classe->id) }}" style="font-weight: 700; color: #1e40af; text-decoration: none;">
                                            {{ $schedule->classe->nom }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td style="font-weight: 600; color: #334155;">{{ $schedule->matiere->nom ?? '—' }}</td>
                                <td>
                                    @if($schedule->enseignant)
                                        <a href="{{ route('admin.emploi_du_temps.by_teacher', $schedule->enseignant->id) }}" style="font-weight: 600; color: #334155; text-decoration: none;">
                                            {{ $schedule->enseignant->nom }} {{ $schedule->enseignant->prenom }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-right d-print-none">
                                    <div class="sa-actions">
                                        <a href="{{ route('admin.emploi_du_temps.show', $schedule->id) }}" class="sa-action-btn sa-action-view" title="Voir">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.emploi_du_temps.edit', $schedule->id) }}" class="sa-action-btn sa-action-edit" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.emploi_du_temps.destroy', $schedule->id) }}" method="POST"
                                            onsubmit="return confirm('Supprimer ce créneau ?');"
                                            style="margin: 0; display: inline;">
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
                                    <i class="fas fa-door-closed"></i>
                                    Aucun emploi du temps trouvé pour cette salle.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .edtsl-hero {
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

        .edtsl-hero__left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .edtsl-hero__icon {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .edtsl-hero__title {
            margin: 0 0 6px 0;
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.25;
        }

        .edtsl-hero__badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .edtsl-hero-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
        }

        .edtsl-hero__actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn-edtsl-hero {
            display: inline-flex;
            align-items: center;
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

        .btn-edtsl-hero--ghost {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.26);
            color: #ffffff !important;
        }

        .btn-edtsl-hero--ghost:hover {
            background: rgba(255, 255, 255, 0.24);
            transform: translateY(-1px);
        }

        @media print {
            .sidebar-main,
            .header-main-menu,
            .footer-wrap-layout1 {
                display: none !important;
            }

            .edtsl-hero {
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
