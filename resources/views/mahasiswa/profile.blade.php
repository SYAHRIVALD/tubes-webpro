@extends('layouts.app')

@section('title', 'Profil Mahasiswa')

@section('content')
<div class="mb-4">
    <h1 class="display-5 fw-bold text-primary">
        <i class="fas fa-user-graduate me-2"></i>Profil Mahasiswa
    </h1>
</div>

<div class="row g-4">
    <!-- Form Edit Profil -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-edit me-2 text-primary"></i>Edit Profil
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('mahasiswa.profile.update') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" value="{{ $mahasiswa->user->name }}" disabled 
                               class="form-control bg-light">
                        <small class="text-muted">Nama tidak dapat diubah</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" value="{{ $mahasiswa->user->email }}" disabled 
                               class="form-control bg-light">
                        <small class="text-muted">Email tidak dapat diubah</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">NIM</label>
                        <input type="text" value="{{ $mahasiswa->nim }}" disabled 
                               class="form-control bg-light">
                        <small class="text-muted">NIM tidak dapat diubah</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jurusan</label>
                        <input type="text" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}" 
                               class="form-control @error('jurusan') is-invalid @enderror" 
                               placeholder="Masukkan jurusan">
                        @error('jurusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Angkatan</label>
                        <input type="text" name="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan) }}" 
                               class="form-control @error('angkatan') is-invalid @enderror" 
                               placeholder="Contoh: 2024">
                        @error('angkatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $mahasiswa->phone) }}" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               placeholder="08xxxxxxxxxx">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">URL Foto Profil</label>
                        <input type="url" name="photo" value="{{ old('photo', $mahasiswa->photo) }}" 
                               class="form-control @error('photo') is-invalid @enderror" 
                               placeholder="https://example.com/photo.jpg">
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Masukkan URL gambar untuk foto profil</small>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-light py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>Statistik Akademik
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center g-3">
                    <div class="col-12">
                        <div class="p-3 bg-primary bg-opacity-10 rounded-3">
                            <i class="fas fa-book fa-2x text-primary mb-2"></i>
                            <h3 class="fw-bold mb-0">{{ $matkuls->count() }}</h3>
                            <small class="text-muted">Mata Kuliah</small>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-info bg-opacity-10 rounded-3">
                            <i class="fas fa-calendar-check fa-2x text-info mb-2"></i>
                            <h3 class="fw-bold mb-0">{{ $totalPresensi }}</h3>
                            <small class="text-muted">Total Presensi</small>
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
                    <i class="fas fa-book-open me-2 text-primary"></i>Mata Kuliah yang Diikuti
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
                                <th>Dosen</th>
                                <th>Status</th>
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
                                <td>{{ $matkul->dosen->name ?? '-' }}</td>
                                <td>
                                    @php
                                        $enrollment = $mahasiswa->enrollments->where('matkul_id', $matkul->id)->first();
                                    @endphp
                                    @if($enrollment)
                                        @if($enrollment->status == 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($enrollment->status == 'pending')
                                            <span class="badge bg-warning">Menunggu</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>Belum ada mata kuliah yang diikuti</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
