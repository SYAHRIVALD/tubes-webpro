@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-1" style="font-weight:700;color:var(--primary);">📊 Dashboard Mahasiswa</h1>
                    <p class="mb-0 text-muted">Selamat datang, {{ $mahasiswa->user->name }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('mahasiswa.izin.create') }}" class="btn btn-primary shadow-sm">
                        📝 Ajukan Izin
                    </a>
                    <a href="{{ route('mahasiswa.scan.index') }}" class="btn btn-success shadow-sm">
                        📷 Scan QR
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Courses Section -->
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
                            <div class="p-3 border rounded shadow-sm bg-light" style="border-radius:12px;">
                                <div class="fw-semibold text-primary">{{ $m->kode }} - {{ $m->nama }}</div>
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
            <div class="card shadow-sm border-0" style="border-radius:15px;">
                <div class="card-header bg-light border-0" style="border-radius:15px 15px 0 0;">
                    <h5 class="mb-0 text-primary">📈 Ringkasan Kehadiran</h5>
                </div>
                <div class="card-body">
                    @if($matkuls->count() > 0)
                    <div class="mb-4">
                        <label for="matkulSelect" class="form-label fw-semibold">🎯 Pilih Mata Kuliah:</label>
                        <form method="GET" action="{{ route('mahasiswa.dashboard') }}" id="matkulForm">
                            <select name="matkul_id" id="matkulSelect" class="form-select shadow-sm" onchange="document.getElementById('matkulForm').submit();">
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
                        <h6 class="mb-3 text-primary fw-semibold">{{ $selectedData['matkul']->kode }} - {{ $selectedData['matkul']->nama }}</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-6 col-md-3">
                                <div class="card text-center shadow-sm border-0" style="background: linear-gradient(135deg, #d4edda, #c3e6cb);border-radius:12px;">
                                    <div class="card-body py-3">
                                        <div class="mb-1" style="font-size:1.2rem;">✅</div>
                                        <div class="text-success fw-bold fs-4">{{ $selectedData['hadir'] }}</div>
                                        <small class="text-muted">Hadir</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="card text-center shadow-sm border-0" style="background: linear-gradient(135deg, #fff3cd, #ffeaa7);border-radius:12px;">
                                    <div class="card-body py-3">
                                        <div class="mb-1" style="font-size:1.2rem;">📝</div>
                                        <div class="text-warning fw-bold fs-4">{{ $selectedData['izin'] }}</div>
                                        <small class="text-muted">Izin</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="card text-center shadow-sm border-0" style="background: linear-gradient(135deg, #d1ecf1, #bee5eb);border-radius:12px;">
                                    <div class="card-body py-3">
                                        <div class="mb-1" style="font-size:1.2rem;">🤒</div>
                                        <div class="text-info fw-bold fs-4">{{ $selectedData['sakit'] }}</div>
                                        <small class="text-muted">Sakit</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="card text-center shadow-sm border-0" style="background: linear-gradient(135deg, #f8d7da, #f5c6cb);border-radius:12px;">
                                    <div class="card-body py-3">
                                        <div class="mb-1" style="font-size:1.2rem;">❌</div>
                                        <div class="text-danger fw-bold fs-4">{{ $selectedData['alpha'] }}</div>
                                        <small class="text-muted">Alpha</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mb-4">
                            <div class="card shadow-sm border-0 d-inline-block" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));border-radius:15px;">
                                <div class="card-body py-3 px-4">
                                    <div class="display-6 fw-bold text-white">{{ $selectedData['percentage'] }}%</div>
                                    <small class="text-white opacity-75">Persentase Kehadiran</small>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>📅 Tanggal</th>
                                        <th>📊 Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($selectedData['presences'] as $presence)
                                    <tr>
                                        <td>{{ $presence->tanggal->format('d/m/Y') }}</td>
                                        <td>
                                            <span class="badge
                                                {{ $presence->status == 'hadir' ? 'bg-success' : '' }}
                                                {{ $presence->status == 'izin' ? 'bg-warning' : '' }}
                                                {{ $presence->status == 'sakit' ? 'bg-info' : '' }}
                                                {{ $presence->status == 'alpha' ? 'bg-danger' : '' }}">
                                                {{ ucfirst($presence->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">📭 Belum ada data presensi</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                    @else
                    <div class="text-center py-5">
                        <div style="font-size:3rem;margin-bottom:1rem;">📚</div>
                        <p class="text-muted h5 mb-0">Anda belum terdaftar pada mata kuliah apapun.</p>
                        <small class="text-muted">Silakan hubungi dosen untuk enrollment</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
