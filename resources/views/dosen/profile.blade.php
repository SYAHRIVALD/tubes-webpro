@extends('layouts.app')

@section('title', 'Profil Dosen')

@section('content')
<div class="mb-4">
    <h1 class="display-5 fw-bold text-primary">
        <i class="fas fa-user-tie me-2"></i>Profil Dosen
    </h1>
</div>

<div class="row g-4">
    <!-- Info Profil -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-id-card me-2 text-primary"></i>Informasi Akun
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold text-muted small">Nama Lengkap</label>
                    <p class="form-control-plaintext fs-5 fw-semibold">{{ $user->name }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-muted small">Email</label>
                    <p class="form-control-plaintext">
                        <i class="fas fa-envelope me-2 text-primary"></i>{{ $user->email }}
                    </p>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-muted small">Role</label>
                    <p class="form-control-plaintext">
                        <span class="badge bg-primary px-3 py-2">
                            <i class="fas fa-chalkboard-teacher me-1"></i>Dosen
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-light py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>Statistik Mengajar
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center g-3">
                    <div class="col-6">
                        <div class="p-3 bg-primary bg-opacity-10 rounded-3">
                            <i class="fas fa-book fa-2x text-primary mb-2"></i>
                            <h3 class="fw-bold mb-0">{{ $matkuls->count() }}</h3>
                            <small class="text-muted">Mata Kuliah</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-success bg-opacity-10 rounded-3">
                            <i class="fas fa-users fa-2x text-success mb-2"></i>
                            <h3 class="fw-bold mb-0">{{ $totalMahasiswa }}</h3>
                            <small class="text-muted">Total Mahasiswa</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Mata Kuliah -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-book-open me-2 text-primary"></i>Mata Kuliah yang Diampu
                </h5>
            </div>
            <div class="card-body p-0">
                @if($matkuls->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Jadwal</th>
                                <th>Mahasiswa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matkuls as $matkul)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $matkul->kode }}</span></td>
                                <td class="fw-bold">{{ $matkul->nama }}</td>
                                <td>{{ $matkul->credits }} SKS</td>
                                <td>
                                    @if($matkul->hari && $matkul->jam)
                                        <i class="fas fa-clock text-muted me-1"></i>
                                        {{ ucfirst($matkul->hari) }}, {{ $matkul->jam }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $matkul->enrollments->where('status', 'approved')->count() }} mahasiswa
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>Belum ada mata kuliah yang diampu</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
