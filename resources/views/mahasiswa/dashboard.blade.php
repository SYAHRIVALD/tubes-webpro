@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="container-fluid page-enter">
    <!-- Header Section -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center">
                <div class="mb-3 mb-sm-0">
                    <h1 class="h3 mb-1 dashboard-heading">
                        <img src="{{ asset('images/logo-mahasiswa.svg') }}" alt="Ikon Mahasiswa" class="dashboard-logo-img">
                        <span>Dashboard Mahasiswa</span>
                    </h1>
                    <p class="mb-0 text-muted small">Selamat datang, {{ $mahasiswa->user->name }}</p>
                </div>
                <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-sm-auto">
                    <a href="{{ route('mahasiswa.izin.create') }}" class="btn btn-primary btn-md text-white fw-semibold">
                        <i class="fas fa-paper-plane me-2"></i>Ajukan
                    </a>
                    <a href="{{ route('mahasiswa.scan.index') }}" class="btn btn-success btn-md text-white fw-semibold">
                        <i class="fas fa-qrcode me-2"></i>Scan QR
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
                    <p class="mb-0 opacity-75">Mata Kuliah Diambil</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
            <div class="card text-white border-0" style="background: linear-gradient(135deg, var(--success), #059669);border-radius:15px;">
                <div class="card-body text-center py-4">
                    <div class="mb-2" style="font-size:2rem;">🎓</div>
                    <h3 class="mb-1">{{ $matkuls->sum('sks') ?? 24 }}</h3>
                    <p class="mb-0 opacity-75">Total SKS</p>
                </div>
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
                        <div class="row g-2 mb-3">
                            <div class="col-6 col-md-3">
                                <div class="card text-center border-0" style="background: linear-gradient(135deg, #d4edda, #c3e6cb);border-radius:10px;">
                                    <div class="card-body py-2">
                                        <div class="attendance-number">{{ $selectedData['hadir'] }}</div>
                                        <small class="text-muted small">Hadir</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="card text-center border-0" style="background: linear-gradient(135deg, #fff3cd, #ffeaa7);border-radius:10px;">
                                    <div class="card-body py-2">
                                        <div class="attendance-number">{{ $selectedData['izin'] }}</div>
                                        <small class="text-muted small">Izin</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="card text-center border-0" style="background: linear-gradient(135deg, #d1ecf1, #bee5eb);border-radius:10px;">
                                    <div class="card-body py-2">
                                        <div class="attendance-number">{{ $selectedData['sakit'] }}</div>
                                        <small class="text-muted small">Sakit</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="card text-center border-0" style="background: linear-gradient(135deg, #f8d7da, #f5c6cb);border-radius:10px;">
                                    <div class="card-body py-2">
                                        <div class="attendance-number">{{ $selectedData['alpha'] }}</div>
                                        <small class="text-muted small">Alpha</small>
                                    </div>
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
