@extends('layouts.app')

@section('title', 'Dashboard Dosen')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-1" style="font-weight:700;color:var(--primary);">👨‍🏫 Dashboard Dosen</h1>
                    <p class="mb-0 text-muted">Selamat datang, {{ auth()->user()->name }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('dosen.matkuls.create') }}" class="btn btn-primary shadow-sm">
                        ➕ Tambah Mata Kuliah
                    </a>
                    <a href="{{ route('dosen.izin.index') }}" class="btn btn-secondary shadow-sm">
                        ✅ Validasi Izin
                    </a>
                    <a href="{{ route('dosen.qr-code') }}" class="btn btn-success shadow-sm">
                        📱 QR Code
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card text-white shadow-sm border-0" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));border-radius:15px;">
                <div class="card-body text-center py-4">
                    <div class="mb-2" style="font-size:2rem;">📚</div>
                    <h3 class="mb-1">{{ $matkuls->count() }}</h3>
                    <p class="mb-0 opacity-75">Total Mata Kuliah</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card text-white shadow-sm border-0" style="background: linear-gradient(135deg, var(--success), #059669);border-radius:15px;">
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
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius:15px;">
                <div class="card-header bg-light border-0" style="border-radius:15px 15px 0 0;">
                    <h5 class="mb-0 text-primary">📅 Mata Kuliah Hari Ini</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($todaysMatkuls as $m)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex justify-content-between align-items-center p-3 border rounded shadow-sm bg-light" style="border-radius:12px;">
                                <div>
                                    <div class="fw-semibold text-primary">{{ $m->kode }} - {{ $m->nama }}</div>
                                    <small class="text-muted">{{ ucfirst($m->hari) }} @if($m->jam) | {{ $m->jam }} @endif</small>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('presences.index', ['matkul_id' => $m->id]) }}" class="btn btn-sm btn-outline-primary">📊 Presensi</a>
                                    <a href="{{ route('dosen.qr-code', ['matkul_id' => $m->id]) }}" class="btn btn-sm btn-success">📱 QR</a>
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
            <div class="card shadow-sm border-0" style="border-radius:15px;">
                <div class="card-header bg-light border-0" style="border-radius:15px 15px 0 0;">
                    <h5 class="mb-0 text-primary">📚 Mata Kuliah</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>📚 Kode</th>
                                    <th>📖 Nama</th>
                                    <th>👥 Mahasiswa</th>
                                    <th>📊 Kehadiran</th>
                                    <th>⚙️ Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($matkuls as $matkul)
                                <tr>
                                    <td class="fw-semibold">{{ $matkul->kode }}</td>
                                    <td>{{ $matkul->nama }}</td>
                                    <td>{{ $mahasiswaCounts[$matkul->id] ?? 0 }}</td>
                                    <td class="fw-semibold">{{ $attendanceStats[$matkul->id] ?? 0 }}%</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('presences.index', ['matkul_id' => $matkul->id]) }}" class="btn btn-sm btn-outline-primary">📊 Presensi</a>
                                            <a href="{{ route('dosen.matkuls.edit', $matkul->id) }}" class="btn btn-sm btn-warning">✏️ Edit</a>
                                            <form action="{{ route('dosen.matkuls.destroy', $matkul->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus mata kuliah ini?')">🗑️ Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <div style="font-size:2rem;margin-bottom:1rem;">📚</div>
                                        <p class="mb-0">Tidak ada mata kuliah</p>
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
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius:15px;">
                <div class="card-header bg-light border-0" style="border-radius:15px 15px 0 0;">
                    <h5 class="mb-0 text-primary">📈 Grafik Kehadiran</h5>
                </div>
                <div class="card-body">
                    <canvas id="attendanceChart" style="max-height: 300px;"></canvas>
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