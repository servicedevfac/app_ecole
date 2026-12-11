@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<main class="school-dashboard">
    <header class="dashboard-hero">
        <div>
            <p class="dashboard-eyebrow">Espace administration</p>
            <h1>Bonjour, bienvenue sur votre tableau de bord</h1>
            <p class="dashboard-intro">Gardez un œil sur la vie scolaire et les encaissements de votre établissement.</p>
        </div>
        <div class="dashboard-actions">
            @if($anneeActive)
                <span class="academic-year"><i class="fas fa-calendar-check"></i> Année {{ $anneeActive->annee }}</span>
            @endif
            <a href="{{ route('admin.etudiant.index') }}" class="dashboard-primary-action">
                <i class="fas fa-user-plus"></i> Gérer les élèves
            </a>
        </div>
    </header>

    <section class="metric-grid" aria-label="Indicateurs clés">
        <article class="metric-card metric-blue">
            <span class="metric-icon"><i class="flaticon-classmates"></i></span>
            <div><span class="metric-label">Élèves inscrits</span><strong>{{ number_format($students, 0, ',', ' ') }}</strong><small>dans l'établissement</small></div>
        </article>
        <article class="metric-card metric-green">
            <span class="metric-icon"><i class="flaticon-multiple-users-silhouette"></i></span>
            <div><span class="metric-label">Enseignants</span><strong>{{ number_format($teachers, 0, ',', ' ') }}</strong><small>membres de l'équipe</small></div>
        </article>
        <article class="metric-card metric-amber">
            <span class="metric-icon"><i class="flaticon-books"></i></span>
            <div><span class="metric-label">Classes</span><strong>{{ number_format($dashboardClasses, 0, ',', ' ') }}</strong><small>classes configurées</small></div>
        </article>
        <article class="metric-card metric-violet">
            <span class="metric-icon"><i class="flaticon-shopping-list"></i></span>
            <div><span class="metric-label">Inscriptions</span><strong>{{ number_format($inscriptionsCount, 0, ',', ' ') }}</strong><small>pour l'année active</small></div>
        </article>
    </section>

    <section class="dashboard-grid dashboard-grid-main">
        <article class="dashboard-card finance-overview">
            <div class="card-heading">
                <div><p class="section-kicker">Finances</p><h2>Suivi des paiements</h2></div>
                <a href="{{ route('frais_scolaires.index') }}" class="text-action">Voir la configuration <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="finance-metrics">
                <div class="finance-metric collected"><span>Montant encaissé</span><strong>{{ number_format($totalEncasse, 0, ',', ' ') }}</strong><small>FCFA</small></div>
                <div class="finance-metric pending"><span>Reste à percevoir</span><strong>{{ number_format($resteAPercevoir, 0, ',', ' ') }}</strong><small>FCFA</small></div>
            </div>
            @if($overdueInvoices->count() > 0)
                <button type="button" class="overdue-alert" data-toggle="modal" data-target="#overdueModal">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><strong>{{ $overdueInvoices->count() }} facture(s) en retard</strong><small>Consulter les paiements à relancer</small></span>
                    <i class="fas fa-chevron-right"></i>
                </button>
            @else
                <div class="payment-clear"><i class="fas fa-check-circle"></i> Aucune facture en retard de paiement.</div>
            @endif
        </article>

        <article class="dashboard-card academic-overview">
            <div class="card-heading"><div><p class="section-kicker">Pédagogie</p><h2>Vue académique</h2></div><i class="fas fa-graduation-cap heading-icon"></i></div>
            <div class="academic-stats">
                <div><strong>{{ $evaluationsCount }}</strong><span>Évaluations</span><small>{{ $evaluationsEnAttente }} en attente</small></div>
                <div><strong>{{ $matieresCount }}</strong><span>Matières</span><small>{{ $niveauxCount }} niveau(x)</small></div>
            </div>
            <a href="{{ route('parametres_scolaires') }}" class="settings-action"><i class="fas fa-cog"></i> Paramètres scolaires <i class="fas fa-arrow-right"></i></a>
        </article>
    </section>

    <section class="dashboard-grid dashboard-grid-charts">
        <article class="dashboard-card chart-card">
            <div class="card-heading"><div><p class="section-kicker">Élèves</p><h2>Répartition par sexe</h2></div></div>
            <div class="chart-box chart-box-doughnut"><canvas id="student-doughnut-chart" aria-label="Répartition des élèves par sexe"></canvas></div>
            <div class="gender-summary">
                <div><span class="gender-dot dot-blue"></span><strong>{{ $femaleStudents }}</strong><small>Filles</small></div>
                <div><span class="gender-dot dot-amber"></span><strong>{{ $maleStudents }}</strong><small>Garçons</small></div>
            </div>
        </article>
        <article class="dashboard-card chart-card">
            <div class="card-heading"><div><p class="section-kicker">Inscriptions</p><h2>Répartition par cycle</h2></div></div>
            <div class="chart-box"><canvas id="inscriptions-cycle-chart" aria-label="Inscriptions par cycle"></canvas></div>
        </article>
    </section>

    <section class="dashboard-card classes-card">
        <div class="card-heading">
            <div><p class="section-kicker">Organisation</p><h2>Vue d'ensemble des classes</h2></div>
            <a href="{{ route('admin.classe.index') }}" class="dashboard-secondary-action">Gérer les classes <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="table-responsive">
            <table class="dashboard-table">
                <thead><tr><th>Classe</th><th>Niveau</th><th>Effectif</th><th>Garçons</th><th>Filles</th><th>Matières</th><th>Occupation</th></tr></thead>
                <tbody>
                    @forelse($classesOverview as $classe)
                        @php
                            $capacity = 50;
                            $percent = $capacity > 0 ? min(round(($classe->students_count / $capacity) * 100), 100) : 0;
                            $capacityState = $percent > 85 ? 'critical' : ($percent > 60 ? 'moderate' : 'normal');
                        @endphp
                        <tr>
                            <td class="class-name">{{ $classe->nom }}</td>
                            <td>{{ $classe->niveau->nom ?? '—' }}</td>
                            <td><span class="count-pill">{{ $classe->students_count }}</span></td>
                            <td>{{ $classe->male_count }}</td>
                            <td>{{ $classe->female_count }}</td>
                            <td>{{ $classe->matieres_count }}</td>
                            <td><div class="capacity"><div class="capacity-track"><span class="{{ $capacityState }}" style="width: {{ $percent }}%"></span></div><small>{{ $percent }}%</small></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">Aucune donnée disponible pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="dashboard-card occupancy-card">
        <div class="card-heading"><div><p class="section-kicker">Capacité</p><h2>Effectif par classe</h2></div></div>
        <div class="occupancy-chart"><canvas id="students-per-class-chart" aria-label="Effectif par classe"></canvas></div>
    </section>
</main>

<div class="modal fade" id="overdueModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"><div class="modal-content overdue-modal">
        <div class="modal-header"><div><p class="section-kicker">Suivi des paiements</p><h5>Factures en retard</h5></div><button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span>&times;</span></button></div>
        <div class="modal-body p-0"><div class="table-responsive"><table class="dashboard-table modal-table">
            <thead><tr><th>Élève / famille</th><th>Classe</th><th>Échéance</th><th>Reste dû</th><th></th></tr></thead>
            <tbody>@foreach($overdueInvoices as $invoice)<tr>
                <td><strong class="d-block">{{ $invoice->inscription->student->nom }} {{ $invoice->inscription->student->prenom }}</strong><small class="muted">Facture #{{ $invoice->id }}</small></td>
                <td>{{ $invoice->inscription->classe->nom ?? '—' }}</td><td class="overdue-date">{{ \Carbon\Carbon::parse($invoice->date_echeance)->format('d/m/Y') }}</td>
                <td class="amount-due">{{ number_format($invoice->reste, 0, ',', ' ') }} FCFA</td>
                <td><a href="{{ route('admin.inscription.show', $invoice->inscription_id) }}" class="invoice-link" aria-label="Voir la facture"><i class="fas fa-arrow-right"></i></a></td>
            </tr>@endforeach</tbody>
        </table></div></div>
    </div></div>
</div>
@endsection

@push('styles')
<style>
    .school-dashboard{--ink:#17233b;--muted:#6f7c91;--line:#e8edf4;--blue:#4263eb;--green:#109b72;--amber:#ef9f28;width:100%;max-width:none;margin:0;padding:32px 28px 48px;color:var(--ink)}
    .dashboard-hero{display:flex;justify-content:space-between;gap:24px;align-items:flex-start;margin:8px 0 30px}.dashboard-eyebrow,.section-kicker{margin:0 0 6px;font-size:11px;font-weight:800;letter-spacing:.11em;text-transform:uppercase;color:#7180a1}.dashboard-hero h1{margin:0;font-size:29px;font-weight:750;letter-spacing:-.035em;color:var(--ink)}.dashboard-intro{margin:8px 0 0;color:var(--muted);font-size:14px}.dashboard-actions{display:flex;align-items:center;flex-wrap:wrap;justify-content:flex-end;gap:10px}.academic-year{display:inline-flex;align-items:center;gap:8px;padding:11px 14px;border-radius:9px;background:#edf8f3;color:#137a5b;font-size:12px;font-weight:700}.dashboard-primary-action,.dashboard-secondary-action{display:inline-flex;align-items:center;gap:8px;border-radius:9px;padding:12px 15px;font-size:12px;font-weight:700;text-decoration:none}.dashboard-primary-action{background:var(--blue);color:#fff}.dashboard-primary-action:hover{color:#fff;background:#3451d1}.dashboard-secondary-action{border:1px solid #dce4f1;color:#40516c}.dashboard-secondary-action:hover{color:var(--blue);border-color:var(--blue)}
    .metric-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px}.metric-card,.dashboard-card{background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 5px 18px rgba(36,53,84,.045)}.metric-card{display:flex;gap:14px;align-items:center;padding:20px}.metric-icon{height:46px;width:46px;flex:0 0 46px;display:flex;align-items:center;justify-content:center;border-radius:12px;font-size:20px;line-height:1}.metric-icon>i{display:block;line-height:1}.metric-label,.metric-card small{display:block;color:var(--muted);font-size:12px}.metric-card strong{display:block;margin:1px 0;font-size:25px;line-height:1.15}.metric-blue .metric-icon{color:#4263eb;background:#edf1ff}.metric-green .metric-icon{color:#109b72;background:#e9f8f2}.metric-amber .metric-icon{color:#de8b0e;background:#fff6e7}.metric-violet .metric-icon{color:#7a54cc;background:#f3edff}
    .dashboard-grid{display:grid;gap:20px;margin-bottom:20px}.dashboard-grid-main{grid-template-columns:1.55fr 1fr}.dashboard-grid-charts{grid-template-columns:1fr 1fr}.dashboard-card{padding:24px}.card-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:16px}.card-heading h2{margin:0;font-size:17px;font-weight:750;letter-spacing:-.02em}.text-action{font-size:12px;font-weight:700;color:var(--blue);text-decoration:none;white-space:nowrap}.text-action i{margin-left:5px}.finance-metrics{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:23px}.finance-metric{padding:18px;border-radius:11px}.finance-metric span,.finance-metric small{display:block;font-size:12px}.finance-metric strong{display:block;margin:4px 0 1px;font-size:21px}.collected{background:#eef9f4;color:#107554}.pending{background:#fff6ea;color:#b96c09}.overdue-alert{width:100%;display:flex;align-items:center;gap:12px;margin-top:16px;padding:12px 14px;border:1px solid #fde0df;border-radius:10px;background:#fff7f6;color:#b9433c;text-align:left;cursor:pointer}.overdue-alert>i:first-child{font-size:18px}.overdue-alert span{flex:1}.overdue-alert strong,.overdue-alert small{display:block;font-size:12px}.overdue-alert small{margin-top:2px;color:#bd7873}.payment-clear{margin-top:16px;padding:13px 14px;border-radius:10px;background:#f0faf5;color:#19805f;font-size:12px;font-weight:700}.payment-clear i{margin-right:7px}.heading-icon{color:#8e9bb1;font-size:21px}.academic-stats{display:grid;grid-template-columns:1fr 1fr;margin:26px 0 18px}.academic-stats>div{padding:0 16px;border-left:1px solid var(--line)}.academic-stats>div:first-child{padding-left:0;border:0}.academic-stats strong,.academic-stats span,.academic-stats small{display:block}.academic-stats strong{font-size:27px}.academic-stats span{margin-top:2px;font-size:12px;font-weight:700}.academic-stats small{margin-top:5px;color:var(--muted);font-size:11px}.settings-action{display:flex;justify-content:space-between;align-items:center;padding:12px 0 0;border-top:1px solid var(--line);color:var(--ink);font-size:12px;font-weight:700;text-decoration:none}.settings-action i:first-child{margin-right:8px;color:var(--blue)}
    .chart-card{min-height:370px}.chart-box{height:265px;margin-top:10px;position:relative}.chart-box-doughnut{height:210px}.gender-summary{display:grid;grid-template-columns:1fr 1fr;border-top:1px solid var(--line);margin-top:8px;padding-top:15px}.gender-summary>div{position:relative;padding-left:16px}.gender-summary strong,.gender-summary small{display:block}.gender-summary strong{font-size:18px}.gender-summary small{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.05em}.gender-dot{position:absolute;left:0;top:7px;width:8px;height:8px;border-radius:50%}.dot-blue{background:#4263eb}.dot-amber{background:#efa32d}
    .classes-card,.occupancy-card{margin-bottom:20px}.classes-card .card-heading{margin-bottom:20px}.dashboard-table{width:100%;border-collapse:collapse;font-size:13px}.dashboard-table th{padding:11px 12px;background:#f7f9fc;color:#78859a;text-align:left;font-size:10px;letter-spacing:.07em;text-transform:uppercase;white-space:nowrap}.dashboard-table td{padding:15px 12px;border-bottom:1px solid #edf0f5;color:#56647a;vertical-align:middle}.dashboard-table tbody tr:last-child td{border-bottom:0}.class-name{color:var(--ink)!important;font-weight:750}.count-pill{display:inline-flex;min-width:29px;justify-content:center;padding:3px 8px;border-radius:999px;background:#edf1ff;color:#4263eb;font-weight:700}.capacity{display:flex;align-items:center;gap:9px;min-width:150px}.capacity-track{height:6px;flex:1;overflow:hidden;border-radius:999px;background:#eaf0f5}.capacity-track span{display:block;height:100%;border-radius:inherit;background:#1ca477}.capacity-track .moderate{background:#eca32d}.capacity-track .critical{background:#d9534f}.capacity small{font-size:11px;color:#7b879b}.empty-state{text-align:center;padding:36px!important;color:var(--muted)!important}.occupancy-chart{position:relative;height:320px;margin-top:12px}
    .overdue-modal{border:0;border-radius:14px;overflow:hidden}.overdue-modal .modal-header{align-items:flex-start;padding:21px 24px;border:0;background:#fff7f6}.overdue-modal h5{margin:0;color:#952f2b;font-weight:750}.overdue-modal .close{font-size:25px;color:#a24a46;opacity:.7}.modal-table th{background:#fafbfc}.muted{color:var(--muted);font-size:11px}.overdue-date{color:#c54d45!important;font-weight:700}.amount-due{color:#a84740!important;font-weight:750}.invoice-link{display:grid;place-items:center;width:30px;height:30px;border-radius:8px;background:#edf1ff;color:var(--blue);text-decoration:none}
    @media(max-width:1100px){.metric-grid{grid-template-columns:repeat(2,1fr)}.dashboard-grid-main{grid-template-columns:1fr}.academic-overview{min-height:0}}@media(max-width:700px){.school-dashboard{padding:22px 15px 36px}.dashboard-hero{display:block}.dashboard-hero h1{font-size:24px}.dashboard-actions{justify-content:flex-start;margin-top:18px}.metric-grid,.dashboard-grid-charts,.finance-metrics{grid-template-columns:1fr}.dashboard-card{padding:18px}.metric-card{padding:16px}.chart-card{min-height:350px}.dashboard-secondary-action{padding:9px 10px;font-size:11px}.text-action{display:none}.dashboard-table th,.dashboard-table td{padding:12px 9px}.dashboard-table th:nth-child(2),.dashboard-table td:nth-child(2),.dashboard-table th:nth-child(5),.dashboard-table td:nth-child(5),.dashboard-table th:nth-child(6),.dashboard-table td:nth-child(6){display:none}}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var stats = { female: {{ $femaleStudents }}, male: {{ $maleStudents }} };
    var cycles = @json($inscriptionsByCycle);
    var perClass = @json($studentsPerClass);
    var font = { family: 'Arial, sans-serif' };

    function chart(id, config) { var element = document.getElementById(id); return element && new Chart(element.getContext('2d'), config); }
    chart('student-doughnut-chart', { type: 'doughnut', data: { labels: ['Filles', 'Garçons'], datasets: [{ data: [stats.female, stats.male], backgroundColor: ['#4263eb', '#efa32d'], borderWidth: 0 }] }, options: { responsive: true, maintainAspectRatio: false, cutoutPercentage: 74, legend: { display: false }, tooltips: { titleFontFamily: font.family, bodyFontFamily: font.family } } });
    chart('inscriptions-cycle-chart', { type: 'doughnut', data: { labels: cycles.map(function (item) { return item.label; }), datasets: [{ data: cycles.map(function (item) { return item.count; }), backgroundColor: ['#4263eb','#1ca477','#efa32d','#8b5cf6','#e05d5d','#33a8d8'], borderWidth: 3, borderColor: '#fff' }] }, options: { responsive: true, maintainAspectRatio: false, cutoutPercentage: 62, legend: { position: 'bottom', labels: { padding: 16, fontSize: 11, fontFamily: font.family, usePointStyle: true } } } });
    chart('students-per-class-chart', { type: 'bar', data: { labels: perClass.map(function (item) { return item.label; }), datasets: [{ label: 'Élèves', data: perClass.map(function (item) { return item.count; }), backgroundColor: '#6279e8', hoverBackgroundColor: '#4263eb', borderRadius: 6, barThickness: 24 }] }, options: { responsive: true, maintainAspectRatio: false, legend: { display: false }, scales: { yAxes: [{ ticks: { beginAtZero: true, fontFamily: font.family, fontColor: '#8491a5', padding: 8 }, gridLines: { color: '#edf0f5', drawBorder: false } }], xAxes: [{ ticks: { fontFamily: font.family, fontColor: '#68768d' }, gridLines: { display: false, drawBorder: false } }] } } });
});
</script>
@endpush
