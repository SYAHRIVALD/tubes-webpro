@extends('layouts.app')

@section('title', 'Dashboard Dosen')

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

    .course-item {
        background: #f8fafc;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 10px;
        border: 1px solid #e2e8f0;
    }

    .course-item-title {
        font-weight: 600;
        color: #1d4ed8;
        font-size: 0.95rem;
        margin-bottom: 4px;
    }

    .course-item-meta {
        font-size: 0.8rem;
        color: #64748b;
    }

    .course-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-top: 12px;
    }

    .course-actions .btn {
        padding: 10px 12px;
        font-size: 0.8rem;
        text-align: center;
    }

    .course-actions .btn-icon-only {
        grid-column: auto;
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

        /* Hide table on mobile, show cards */
        .table-responsive-mobile {
            display: none !important;
        }

        .card-view-mobile {
            display: block !important;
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

        .course-item {
            padding: 12px;
        }

        .course-item-title {
            font-size: 0.9rem;
        }

        .course-actions {
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 6px;
        }

        .course-actions .btn {
            padding: 8px 6px;
            font-size: 0.7rem;
        }

        .course-actions .btn span {
            display: none;
        }
    }

    @media (min-width: 769px) {
        .card-view-mobile {
            display: none !important;
        }

        .table-responsive-mobile {
            display: block !important;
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
                            <img src="{{ asset('images/logo-dosen.svg') }}" alt="Ikon Dosen" class="dashboard-logo-img">
                            <span>Dashboard Dosen</span>
                        </h1>
                        <p class="mb-0 text-muted dashboard-welcome">Selamat datang, {{ auth()->user()->name }}</p>
                    </div>
                    <div class="action-buttons-row">
                        <a href="{{ route('dosen.matkuls.create') }}" class="btn btn-primary text-white fw-semibold">
                            <i class="fas fa-plus me-1"></i>Tambah Matkul
                        </a>
                        <a href="{{ route('dosen.izin.index') }}" class="btn btn-warning text-white fw-semibold">
                            <i class="fas fa-check-circle me-1"></i>Validasi Izin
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
                <div class="stat-label">Total Mata Kuliah</div>
            </div>
        </div>
        <div class="card stat-card-mobile text-white border-0" style="background: linear-gradient(135deg, var(--success), #059669);">
            <div class="card-body text-center">
                <div class="stat-icon">👥</div>
                <div class="stat-value">{{ $totalMahasiswa }}</div>
                <div class="stat-label">Total Mahasiswa</div>
            </div>
        </div>
    </div>

    <!-- Today's Courses -->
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
                            <div class="d-flex justify-content-between align-items-center p-2 border rounded bg-light" style="border-radius:10px;">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold text-primary small">{{ $m->kode }} - {{ $m->nama }}</div>
                                    <small class="text-muted">{{ ucfirst($m->hari) }} @if($m->jam) | {{ $m->jam }} @endif</small>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('presences.index', ['matkul_id' => $m->id]) }}" class="btn btn-sm btn-outline-primary" title="Lihat Kehadiran">
                                        <i class="fas fa-chart-bar"></i>
                                    </a>
                                    <a href="{{ route('dosen.qr-code', ['matkul_id' => $m->id]) }}" class="btn btn-sm btn-success" title="Generate QR Code">
                                        <i class="fas fa-qrcode"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Courses Table (Desktop) -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0" style="border-radius:12px;">
                <div class="card-header bg-light border-0" style="border-radius:12px 12px 0 0;">
                    <h6 class="mb-0 text-primary">📚 Mata Kuliah</h6>
                </div>
                <div class="card-body p-3">
                    <!-- Desktop Table View -->
                    <div class="table-responsive table-responsive-mobile">
                        <table class="table table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th class="small">📚 Kode</th>
                                    <th class="small">📖 Nama</th>
                                    <th class="small">👥 Mhs</th>
                                    <th class="small">📊 %</th>
                                    <th class="small">⚙️ Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($matkuls as $matkul)
                                <tr>
                                    <td class="fw-semibold small">{{ $matkul->kode }}</td>
                                    <td class="small text-truncate-mobile">{{ $matkul->nama }}</td>
                                    <td class="small">{{ $mahasiswaCounts[$matkul->id] ?? 0 }}</td>
                                    <td class="fw-semibold small">{{ $attendanceStats[$matkul->id] ?? 0 }}%</td>
                                    <td>
                                        <div class="d-flex gap-1 flex-wrap">
                                            <a href="{{ route('presences.index', ['matkul_id' => $matkul->id]) }}" class="btn btn-sm btn-outline-primary btn-xs" title="Lihat Kehadiran">
                                                <i class="fas fa-chart-bar"></i>
                                            </a>
                                            <a href="{{ route('dosen.qr-code', ['matkul_id' => $matkul->id]) }}" class="btn btn-sm btn-success btn-xs" title="Generate QR Code">
                                                <i class="fas fa-qrcode"></i>
                                            </a>
                                            <a href="{{ route('dosen.matkuls.edit', $matkul->id) }}" class="btn btn-sm btn-warning btn-xs" title="Edit">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <form action="{{ route('dosen.matkuls.destroy', $matkul->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger btn-xs" title="Hapus" onclick="return confirm('Hapus mata kuliah ini?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">
                                        <div style="font-size:1.5rem;margin-bottom:0.5rem;">📚</div>
                                        <p class="mb-0 small">Tidak ada mata kuliah</p>
                                        <small>Silakan tambah mata kuliah baru</small>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Card View -->
                    <div class="card-view-mobile">
                        @forelse($matkuls as $matkul)
                        <div class="course-item">
                            <div class="course-item-title">{{ $matkul->kode }} - {{ $matkul->nama }}</div>
                            <div class="course-item-meta">
                                <span><i class="fas fa-users me-1"></i>{{ $mahasiswaCounts[$matkul->id] ?? 0 }} Mahasiswa</span>
                                <span class="ms-2"><i class="fas fa-chart-pie me-1"></i>{{ $attendanceStats[$matkul->id] ?? 0 }}%</span>
                            </div>
                            <div class="course-actions">
                                <a href="{{ route('dosen.qr-code', ['matkul_id' => $matkul->id]) }}" class="btn btn-sm btn-success">
                                    <i class="fas fa-qrcode"></i><span class="ms-1">QR</span>
                                </a>
                                <a href="{{ route('presences.index', ['matkul_id' => $matkul->id]) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-list"></i><span class="ms-1">Presensi</span>
                                </a>
                                <a href="{{ route('dosen.matkuls.edit', $matkul->id) }}" class="btn btn-sm btn-warning btn-icon-only">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('dosen.matkuls.destroy', $matkul->id) }}" method="POST" style="display:contents;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger btn-icon-only" onclick="return confirm('Hapus mata kuliah ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-4">
                            <div style="font-size:2rem;margin-bottom:0.5rem;">📚</div>
                            <p class="text-muted mb-0">Tidak ada mata kuliah</p>
                            <small class="text-muted">Silakan tambah mata kuliah baru</small>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    @if(count($chartLabels) > 0)
    <div class="row mt-3">
        <div class="col-12">
            <div class="card border-0" style="border-radius:12px;">
                <div class="card-header bg-light border-0" style="border-radius:12px 12px 0 0;">
                    <h6 class="mb-0 text-primary">📈 Grafik Kehadiran</h6>
                </div>
                <div class="card-body p-3">
                    <canvas id="attendanceChart" style="max-height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@if(count($chartLabels) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('attendanceChart'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: "Persentase Kehadiran (%)",
                data: @json($chartData),
                backgroundColor: "rgba(10,116,255,0.7)",
                borderColor: "rgba(10,116,255,1)",
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, max: 100 }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endif
@endsection