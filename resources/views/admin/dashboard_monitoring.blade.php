@extends('layouts.app')
@section('title', 'Tableau de Bord Superadmin')
@section('content')

    <!-- Breadcrumbs Area Start Here -->
    <div class="breadcrumbs-area">
        <h3 style="font-weight: 800; color: #2d3748;">Tableau de bord</h3>
        <ul>
            <li><a href="{{ route('dashboard') }}">Accueil</a></li>
            <li>Tableau de bord</li>
        </ul>
    </div>

    <!-- Global Key Metrics : Ligne 1 (3 cartes) -->
    <div class="row gutters-20">
        <!-- Nombre d'écoles inscrites -->
        <div class="col-xl-4 col-lg-4 col-md-6 col-12 mg-b-20">
            <div class="dashboard-summery-one h-100 mb-0 d-flex align-items-center" style="border-top: 4px solid #667eea; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: #fff; padding: 24px;">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="item-icon d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #667eea, #764ba2); width: 65px; height: 65px; border-radius: 12px;">
                        <i class="fas fa-school text-white" style="font-size: 26px;"></i>
                    </div>
                    <div class="item-content text-right ml-3" style="min-width: 0;">
                        <h6 class="text-uppercase mb-1" style="font-size: 11px; color: #777; letter-spacing: 1px;">Écoles inscrites</h6>
                        <h2 class="font-weight-bold mb-1" style="font-size: 28px; color: #2d3748; line-height: 1.2;">{{ number_format($totalSchools, 0, ',', ' ') }}</h2>
                        <small class="text-success d-block"><i class="fas fa-arrow-up"></i> {{ $newSchoolsCount }} ce mois</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nombre d'écoles actives -->
        <div class="col-xl-4 col-lg-4 col-md-6 col-12 mg-b-20">
            <div class="dashboard-summery-one h-100 mb-0 d-flex align-items-center" style="border-top: 4px solid #38b2ac; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: #fff; padding: 24px;">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="item-icon d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #38b2ac, #319795); width: 65px; height: 65px; border-radius: 12px;">
                        <i class="fas fa-check-circle text-white" style="font-size: 26px;"></i>
                    </div>
                    <div class="item-content text-right ml-3" style="min-width: 0;">
                        <h6 class="text-uppercase mb-1" style="font-size: 11px; color: #777; letter-spacing: 1px;">Écoles actives</h6>
                        <h2 class="font-weight-bold mb-1" style="font-size: 28px; color: #2d3748; line-height: 1.2;">{{ number_format($activeSchoolsCount, 0, ',', ' ') }}</h2>
                        <small class="text-muted d-block">Sur {{ number_format($totalSchools, 0, ',', ' ') }} établissements</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total d'élèves sur toute la plateforme -->
        <div class="col-xl-4 col-lg-4 col-md-12 col-12 mg-b-20">
            <div class="dashboard-summery-one h-100 mb-0 d-flex align-items-center" style="border-top: 4px solid #4facfe; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: #fff; padding: 24px;">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="item-icon d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #4facfe, #00f2fe); width: 65px; height: 65px; border-radius: 12px;">
                        <i class="fas fa-user-graduate text-white" style="font-size: 26px;"></i>
                    </div>
                    <div class="item-content text-right ml-3" style="min-width: 0;">
                        <h6 class="text-uppercase mb-1" style="font-size: 11px; color: #777; letter-spacing: 1px;">Total Élèves</h6>
                        <h2 class="font-weight-bold mb-1" style="font-size: 28px; color: #2d3748; line-height: 1.2;">{{ number_format($totalStudentsCount, 0, ',', ' ') }}</h2>
                        <small class="text-muted d-block">Global plateforme</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Key Metrics : Ligne 2 (2 cartes) -->
    <div class="row gutters-20">
        <!-- Abonnements expirant bientôt -->
        <div class="col-xl-6 col-lg-6 col-md-6 col-12 mg-b-20">
            <div class="dashboard-summery-one h-100 mb-0 d-flex align-items-center" style="border-top: 4px solid #f6ad55; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: #fff; padding: 24px;">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="item-icon d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #f6ad55, #ed8936); width: 65px; height: 65px; border-radius: 12px;">
                        <i class="fas fa-hourglass-half text-white" style="font-size: 26px;"></i>
                    </div>
                    <div class="item-content text-right ml-3" style="min-width: 0;">
                        <h6 class="text-uppercase mb-1" style="font-size: 11px; color: #777; letter-spacing: 1px;">Abonnements expirant bientôt</h6>
                        <h2 class="font-weight-bold mb-1" style="font-size: 28px; color: #2d3748; line-height: 1.2;">{{ number_format($expiringSubscriptionsCount, 0, ',', ' ') }}</h2>
                        <small class="d-block" style="color: #dd6b20;"><i class="fas fa-clock mr-1"></i>Dans les 30 prochains jours</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenus de la plateforme -->
        <div class="col-xl-6 col-lg-6 col-md-6 col-12 mg-b-20">
            <div class="dashboard-summery-one h-100 mb-0 d-flex align-items-center" style="border-top: 4px solid #43e97b; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); background: #fff; padding: 24px;">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <div class="item-icon d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #43e97b, #38f9d7); width: 65px; height: 65px; border-radius: 12px;">
                        <i class="fas fa-file-invoice-dollar text-white" style="font-size: 26px;"></i>
                    </div>
                    <div class="item-content text-right ml-3" style="min-width: 0;">
                        <h6 class="text-uppercase mb-1" style="font-size: 11px; color: #777; letter-spacing: 1px;">Revenus de la plateforme</h6>
                        <h2 class="font-weight-bold mb-1" style="font-size: 28px; color: #2d3748; line-height: 1.2;">{{ number_format($platformRevenue, 0, ',', ' ') }} <small style="font-size: 14px; font-weight: 600;">FCFA</small></h2>
                        <small class="text-muted d-block"><a href="{{ route('admin.ecole_payments.index') }}" style="color: #38a169;">Voir les abonnements & règlements</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique + Top 5 Établissements -->
    <div class="row gutters-20">
        <!-- Graphique d'écoles inscrites par mois (en bande / barres) -->
        <div class="col-xl-6 col-12 mg-b-20">
            <div class="card height-auto h-100" style="border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.05);">
                <div class="card-body">
                    <div class="heading-layout1 mg-b-25">
                        <div class="item-title">
                            <h3 style="font-weight: 700; color: #2d3748;">Écoles inscrites par mois ({{ now()->year }})</h3>
                        </div>
                    </div>
                    <div style="position: relative; height: 320px;">
                        <canvas id="schoolsByMonthChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top 5 Établissements (Par Effectif) -->
        <div class="col-xl-6 col-12 mg-b-20">
            <div class="card height-auto h-100" style="border-radius: 20px; border: none; box-shadow: 0 15px 35px rgba(0,0,0,0.05);">
                <div class="card-body">
                    <div class="heading-layout1 mg-b-25">
                        <div class="item-title">
                            <h3 style="font-weight: 700; color: #2d3748;">Top 5 Établissements (Par Effectif)</h3>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table display text-nowrap">
                            <thead>
                                <tr style="background: #f7fafc;">
                                    <th style="border: none; padding: 14px;">École</th>
                                    <th style="border: none; padding: 14px;">Plan</th>
                                    <th style="border: none; padding: 14px;">Effectif</th>
                                    <th style="border: none; padding: 14px;">Usage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topSchools as $school)
                                    <tr>
                                        <td style="padding: 14px;">
                                            <a href="{{ route('admin.ecole.show', $school->slug) }}" class="d-flex align-items-center">
                                                @if($school->logo)
                                                    <img src="{{ Storage::disk('public')->url($school->logo) }}" alt="" style="width: 35px; height: 35px; border-radius: 8px; margin-right: 12px; object-fit: cover;">
                                                @else
                                                    <div style="width: 35px; height: 35px; border-radius: 8px; background: #edf2f7; margin-right: 12px; display: flex; align-items: center; justify-content: center; color: #a0aec0;">
                                                        <i class="fas fa-school"></i>
                                                    </div>
                                                @endif
                                                <span style="font-weight: 700; color: #2d3748;">{{ $school->nom }}</span>
                                            </a>
                                        </td>
                                        <td style="padding: 14px;">
                                            <span class="badge" style="background: #ebf8ff; color: #2b6cb0; border-radius: 6px; padding: 5px 10px;">{{ $school->plan ?? 'Standard' }}</span>
                                        </td>
                                        <td style="padding: 14px;"><strong>{{ $school->etudiants_count }}</strong> <small>élèves</small></td>
                                        <td style="padding: 14px; min-width: 110px;">
                                            @php
                                                $percent = $school->limite_etudiants ? min(100, ($school->etudiants_count / $school->limite_etudiants) * 100) : 0;
                                            @endphp
                                            <div class="progress" style="height: 6px; border-radius: 10px; background: #edf2f7;">
                                                <div class="progress-bar" style="width: {{ $percent }}%; background: #667eea; border-radius: 10px;"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Aucun établissement enregistré.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var ctx = document.getElementById('schoolsByMonthChart');
        if (!ctx || typeof Chart === 'undefined') return;

        new Chart(ctx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json($schoolsPerMonthLabels),
                datasets: [{
                    label: 'Écoles inscrites',
                    data: @json($schoolsPerMonthData),
                    backgroundColor: 'rgba(102, 126, 234, 0.85)',
                    hoverBackgroundColor: '#5a67d8',
                    borderColor: '#667eea',
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            precision: 0,
                            stepSize: 1,
                            fontColor: '#718096'
                        },
                        gridLines: {
                            color: '#edf2f7',
                            drawBorder: false
                        }
                    }],
                    xAxes: [{
                        ticks: {
                            fontColor: '#718096'
                        },
                        gridLines: {
                            display: false
                        }
                    }]
                }
            }
        });
    });
</script>
@endpush
