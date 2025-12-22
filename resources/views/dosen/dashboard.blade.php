@extends('layouts.app')

@section('title', 'Dashboard Dosen')

@section('content')
<div class="container-fluid page-enter">
    <!-- Header Section -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                <div class="mb-3 mb-sm-0">
                    <h1 class="h3 mb-1 dashboard-heading">
                        <img src="{{ asset('images/logo-dosen.svg') }}" alt="Ikon Dosen" class="dashboard-logo-img">
                        <span>Dashboard Dosen</span>
                    </h1>
                    <p class="mb-0 text-muted small">Selamat datang, {{ auth()->user()->name }}</p>
                </div>
                <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-sm-auto">
                    <a href="{{ route('dosen.matkuls.create') }}" class="btn btn-primary btn-md text-white fw-semibold">
                        <i class="fas fa-plus me-2"></i>Tambah
                    </a>
                    <a href="{{ route('dosen.izin.index') }}" class="btn btn-warning btn-md text-white fw-semibold">
                        <i class="fas fa-check-circle me-2"></i>Validasi
                    </a>
                    <a href="{{ route('dosen.qr-code') }}" class="btn btn-success btn-md text-white fw-semibold">
                        <i class="fas fa-qrcode me-2"></i>QR Code
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-12 col-md-6 mb-3">
            <div class="card text-white border-0" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));border-radius:15px;">
                <div class="card-body text-center py-4">
                    <div class="mb-2" style="font-size:2rem;">📚</div>
                    <h3 class="mb-1">{{ $matkuls->count() }}</h3>
                    <p class="mb-0 opacity-75">Total Mata Kuliah</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
            <div class="card text-white border-0" style="background: linear-gradient(135deg, var(--success), #059669);border-radius:15px;">
                <div class="card-body text-center py-4">
                    <div class="mb-2" style="font-size:2rem;">👥</div>
                    <h3 class="mb-1">{{ $totalMahasiswa }}</h3>
                    <p class="mb-0 opacity-75">Total Mahasiswa</p>
                </div>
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

    <!-- Courses Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0" style="border-radius:12px;">
                <div class="card-header bg-light border-0" style="border-radius:12px 12px 0 0;">
                    <h6 class="mb-0 text-primary">📚 Mata Kuliah</h6>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th class="small">📚 Kode</th>
                                    <th class="small">📖 Nama</th>
                                    <th class="small">👥 Mahasiswa</th>
                                    <th class="small">📊 Kehadiran</th>
                                    <th class="small">⚙️ Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($matkuls as $matkul)
                                <tr>
                                    <td class="fw-semibold small">{{ $matkul->kode }}</td>
                                    <td class="small">{{ $matkul->nama }}</td>
                                    <td class="small">{{ $mahasiswaCounts[$matkul->id] ?? 0 }}</td>
                                    <td class="fw-semibold small">{{ $attendanceStats[$matkul->id] ?? 0 }}%</td>
                                    <td>
                                        <div class="d-flex gap-1">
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