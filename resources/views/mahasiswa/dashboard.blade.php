@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<style>
    /* Mobile Dashboard Styles */
    .dashboard-header {
        margin-bottom: 16px;
    }

    .dashboard-header h1 {
        font-size: 1.25rem;
    }

    .dashboard-welcome {
        font-size: 0.85rem;
    }

    .action-buttons-row {
        display: flex;
        gap: 10px;
        flex-wrap: nowrap;
        width: 100%;
    }

    .action-buttons-row .btn {
        flex: 1;
        padding: 12px 16px;
        font-size: 0.85rem;
        white-space: nowrap;
    }

    /* Stats Grid - Force 2 columns */
    .stats-grid {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 12px !important;
        margin-bottom: 20px;
    }

    .stat-card-mobile {
        border-radius: 14px !important;
        overflow: hidden;
        height: 100%;
    }

    .stat-card-mobile .card-body {
        padding: 20px 16px;
    }

    .stat-icon {
        font-size: 1.75rem;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 0.8rem;
        opacity: 0.9;
    }

    /* Attendance stats grid */
    .attendance-grid {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        gap: 8px !important;
    }

    .attendance-stat-card {
        border-radius: 10px !important;
        overflow: hidden;
    }

    .attendance-stat-card .card-body {
        padding: 12px 8px;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .dashboard-header h1 {
            font-size: 1.1rem;
        }

        .action-buttons-row {
            margin-top: 12px;
        }

        .action-buttons-row .btn {
            padding: 10px 12px;
            font-size: 0.75rem;
        }

        .stat-value {
            font-size: 1.5rem;
        }

        .stat-card-mobile .card-body {
            padding: 16px 12px;
        }
    }

    @media (max-width: 576px) {
        .dashboard-header h1 {
            font-size: 1rem;
        }

        .action-buttons-row .btn {
            font-size: 0.7rem;
            padding: 10px 8px;
        }

        .stats-grid {
            gap: 10px !important;
        }

        .stat-icon {
            font-size: 1.5rem;
        }

        .stat-value {
            font-size: 1.25rem;
        }

        .stat-label {
            font-size: 0.7rem;
        }

        .stat-card-mobile .card-body {
            padding: 14px 10px;
        }

        .attendance-grid {
            gap: 6px !important;
        }

        .attendance-stat-card .card-body {
            padding: 10px 6px;
        }

        .attendance-number {
            font-size: 1rem !important;
        }
    }
</style>

<div class="container-fluid page-enter">
    <!-- Header Section -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="dashboard-header">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                    <div class="mb-3 mb-md-0">
                        <h1 class="h3 mb-1 dashboard-heading">
                            <img src="{{ asset('images/logo-mahasiswa.svg') }}" alt="Ikon Mahasiswa" class="dashboard-logo-img">
                            <span>Dashboard Mahasiswa</span>
                        </h1>
                        <p class="mb-0 text-muted dashboard-welcome">Selamat datang, {{ $mahasiswa->user->name }}</p>
                    </div>
                    <div class="action-buttons-row">
                        <a href="{{ route('mahasiswa.izin.create') }}" class="btn btn-primary text-white fw-semibold">
                            <i class="fas fa-paper-plane me-1"></i>Ajukan Izin
                        </a>
                        <a href="{{ route('mahasiswa.scan.index') }}" class="btn btn-success text-white fw-semibold">
                            <i class="fas fa-qrcode me-1"></i>Scan QR
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="card stat-card-mobile text-white border-0" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
            <div class="card-body text-center">
                <div class="stat-icon">📚</div>
                <div class="stat-value">{{ $matkuls->count() }}</div>
                <div class="stat-label">Mata Kuliah</div>
            </div>
        </div>
        <div class="card stat-card-mobile text-white border-0" style="background: linear-gradient(135deg, var(--success), #059669);">
            <div class="card-body text-center">
                <div class="stat-icon">🎓</div>
                <div class="stat-value">{{ $matkuls->sum('sks') ?? 24 }}</div>
                <div class="stat-label">Total SKS</div>
            </div>
        </div>
    </div>

    <!-- Today's Courses Section -->
    @if(isset($todaysMatkuls) && $todaysMatkuls->count() > 0)
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0" style="border-radius:12px;">
                <div class="card-header bg-light border-0" style="border-radius:12px 12px 0 0;">
                    <h6 class="mb-0 text-primary">📅 Mata Kuliah Hari Ini</h6>
                </div>
                <div class="card-body p-3">
                    <div class="row g-2">
                        @foreach($todaysMatkuls as $m)
                        <div class="col-12 col-md-6 mb-2">
                            <div class="p-2 border rounded bg-light" style="border-radius:10px;">
                                <div class="fw-semibold text-primary small">{{ $m->kode }} - {{ $m->nama }}</div>
                                <small class="text-muted">{{ ucfirst($m->hari) }} @if($m->jam) | {{ $m->jam }} @endif</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Attendance Summary Section -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0" style="border-radius:12px;">
                <div class="card-header bg-light border-0" style="border-radius:12px 12px 0 0;">
                    <h6 class="mb-0 text-primary">📈 Ringkasan Kehadiran</h6>
                </div>
                <div class="card-body p-3">
                    @if($matkuls->count() > 0)
                    <div class="mb-3">
                        <label for="matkulSelect" class="form-label fw-semibold small">🎯 Pilih Mata Kuliah:</label>
                        <form method="GET" action="{{ route('mahasiswa.dashboard') }}" id="matkulForm">
                            <select name="matkul_id" id="matkulSelect" class="form-select form-select-sm" onchange="document.getElementById('matkulForm').submit();">
                                @foreach($matkuls as $matkul)
                                <option value="{{ $matkul->id }}" {{ $selectedMatkulId == $matkul->id ? 'selected' : '' }}>
                                    {{ $matkul->kode }} - {{ $matkul->nama }}
                                </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    @if($selectedData)
                    <div>
                        <h6 class="mb-2 text-primary fw-semibold small">{{ $selectedData['matkul']->kode }} - {{ $selectedData['matkul']->nama }}</h6>
                        <div class="attendance-grid mb-3">
                            <div class="card attendance-stat-card text-center border-0" style="background: linear-gradient(135deg, #d4edda, #c3e6cb);">
                                <div class="card-body">
                                    <div class="attendance-number">{{ $selectedData['hadir'] }}</div>
                                    <small class="text-muted" style="font-size:0.65rem;">Hadir</small>
                                </div>
                            </div>
                            <div class="card attendance-stat-card text-center border-0" style="background: linear-gradient(135deg, #fff3cd, #ffeaa7);">
                                <div class="card-body">
                                    <div class="attendance-number">{{ $selectedData['izin'] }}</div>
                                    <small class="text-muted" style="font-size:0.65rem;">Izin</small>
                                </div>
                            </div>
                            <div class="card attendance-stat-card text-center border-0" style="background: linear-gradient(135deg, #d1ecf1, #bee5eb);">
                                <div class="card-body">
                                    <div class="attendance-number">{{ $selectedData['sakit'] }}</div>
                                    <small class="text-muted" style="font-size:0.65rem;">Sakit</small>
                                </div>
                            </div>
                            <div class="card attendance-stat-card text-center border-0" style="background: linear-gradient(135deg, #f8d7da, #f5c6cb);">
                                <div class="card-body">
                                    <div class="attendance-number">{{ $selectedData['alpha'] }}</div>
                                    <small class="text-muted" style="font-size:0.65rem;">Alpha</small>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mb-3">
                            <div class="card border-0 d-inline-block" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));border-radius:12px;">
                                <div class="card-body py-2 px-3">
                                    <div class="display-6 fw-bold text-white">{{ $selectedData['percentage'] }}%</div>
                                    <small class="text-white opacity-75 small">Persentase Kehadiran</small>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th class="small">📅 Tanggal</th>
                                        <th class="small">📊 Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($selectedData['presences'] as $presence)
                                    <tr>
                                        <td class="small">{{ $presence->tanggal->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge
                                                {{ $presence->status == 'hadir' ? 'bg-success' : '' }}
                                                {{ $presence->status == 'izin' ? 'bg-warning' : '' }}
                                                {{ $presence->status == 'sakit' ? 'bg-info' : '' }}
                                                {{ $presence->status == 'alpha' ? 'bg-danger' : '' }} small">
                                                {{ ucfirst($presence->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted small">📭 Belum ada data presensi</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                    @else
                    <div class="text-center py-4">
                        <div style="font-size:2rem;margin-bottom:1rem;">📚</div>
                        <p class="text-muted h6 mb-0">Anda belum terdaftar pada mata kuliah apapun.</p>
                        <small class="text-muted">Silakan hubungi dosen untuk enrollment</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
