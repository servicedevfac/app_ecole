<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Emploi du temps — {{ $title }}</title>
    <style>
        @page { margin: 1.1cm; }
        body {
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #1e293b;
            margin: 0;
        }
        .header {
            background-color: #042954;
            color: #ffffff;
            padding: 14px 18px;
            border-bottom: 4px solid #ffae01;
            margin-bottom: 12px;
        }
        .header h1 {
            margin: 0;
            font-size: 17px;
            letter-spacing: 0.6px;
            color: #ffffff;
        }
        .header p {
            margin: 4px 0 0 0;
            font-size: 12px;
            color: #ffae01;
            font-weight: bold;
        }
        .meta-bar {
            width: 100%;
            margin-bottom: 12px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
        }
        .meta-bar td {
            padding: 6px 12px;
            font-size: 9.5px;
            color: #334155;
        }
        table.grid {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        table.grid th, table.grid td {
            border: 1px solid #cbd5e1;
            padding: 5px;
            text-align: center;
            vertical-align: middle;
        }
        table.grid th {
            background-color: #042954;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
            padding: 7px 5px;
        }
        .time-col {
            background-color: #f1f5f9;
            font-weight: bold;
            width: 82px;
            color: #042954;
        }
        .course-box {
            padding: 5px 6px;
            background-color: #f8fafc;
            border-left: 3px solid #042954;
            text-align: left;
        }
        .course-name {
            font-weight: bold;
            font-size: 9.5px;
            color: #042954;
            margin-bottom: 2px;
        }
        .course-detail {
            font-size: 8px;
            color: #475569;
            line-height: 1.35;
        }
        .pause-box {
            background-color: #fef3c7;
            font-style: italic;
            color: #92400e;
            font-size: 8.5px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #64748b;
            border-top: 1px solid #cbd5e1;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>EMPLOI DU TEMPS HEBDOMADAIRE</h1>
        <p>{{ $title }}</p>
    </div>

    <table class="meta-bar">
        <tr>
            <td><strong>Année scolaire :</strong> {{ $annee->annee ?? 'N/A' }}</td>
            <td style="text-align: right;"><strong>Édité le :</strong> {{ date('d/m/Y à H:i') }}</td>
        </tr>
    </table>

    <table class="grid">
        <thead>
            <tr>
                <th class="time-col">Horaire</th>
                @foreach($jours as $jour)
                    <th>{{ ucfirst($jour->jours) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($horaires as $horaire)
                <tr>
                    <td class="time-col">
                        {{ \Carbon\Carbon::parse($horaire->heure_debut)->format('H:i') }}<br>
                        {{ \Carbon\Carbon::parse($horaire->heure_fin)->format('H:i') }}
                        @if($horaire->type == 'pause')
                            <br><small>(PAUSE)</small>
                        @endif
                    </td>
                    @foreach($jours as $jour)
                        <td @if($horaire->type == 'pause') class="pause-box" @endif>
                            @if(isset($grid[$horaire->id][$jour->id]))
                                @php $s = $grid[$horaire->id][$jour->id]; @endphp
                                <div class="course-box">
                                    <div class="course-name">{{ $s->matiere->nom ?? '—' }}</div>
                                    <div class="course-detail">
                                        @if($type == 'classe')
                                            Prof : {{ $s->enseignant->nom ?? '' }} {{ $s->enseignant->prenom ?? '' }}
                                        @else
                                            Classe : {{ $s->classe->nom ?? '' }}
                                        @endif
                                        @if($s->salle)
                                            <br>Salle : {{ $s->salle }}
                                        @endif
                                    </div>
                                </div>
                            @elseif($horaire->type == 'pause')
                                Pause
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Document généré automatiquement — LESKOOL &copy; {{ date('Y') }}
    </div>
</body>
</html>
