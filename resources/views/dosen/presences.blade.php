@extends('layouts.app')

@section('title', 'Tabel Presensi')

@section('content')
<style>
    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
    }

    .filter-card {
        border-radius: 14px;
        margin-bottom: 20px;
    }

    .filter-card .card-body {
        padding: 20px;
    }

    .presence-card {
        border-radius: 14px;
    }

    .presence-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1d4ed8;
        margin-bottom: 16px;
    }

    /* Mobile student card */
    .student-presence-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
    }

    .student-info {
        margin-bottom: 12px;
    }

    .student-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 0.95rem;
    }

    .student-nim {
        font-size: 0.8rem;
        color: #64748b;
    }

    .status-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .status-btn {
        flex: 1;
        min-width: 60px;
        padding: 10px 8px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-btn:hover {
        border-color: #3b82f6;
    }

    .status-btn.active-hadir {
        background: #d1fae5;
        border-color: #10b981;
        color: #065f46;
    }

    .status-btn.active-izin {
        background: #fef3c7;
        border-color: #f59e0b;
        color: #92400e;
    }

    .status-btn.active-sakit {
        background: #dbeafe;
        border-color: #3b82f6;
        color: #1e40af;
    }

    .status-btn.active-alpha {
        background: #fee2e2;
        border-color: #ef4444;
        color: #991b1b;
    }

    .status-btn input[type="radio"] {
        display: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-title {
            font-size: 1.25rem;
        }

        .filter-card .card-body {
            padding: 16px;
        }

        .presence-title {
            font-size: 1rem;
        }

        /* Hide table on mobile */
        .presence-table-desktop {
            display: none;
        }

        .presence-cards-mobile {
            display: block !important;
        }
    }

    @media (min-width: 769px) {
        .presence-cards-mobile {
            display: none !important;
        }
    }

    @media (max-width: 576px) {
        .page-title {
            font-size: 1.1rem;
        }

        .student-presence-card {
            padding: 12px;
        }

        .status-btn {
            padding: 8px 6px;
            font-size: 0.7rem;
        }
    }
</style>

<div class="page-title">
    <i class="fas fa-clipboard-list me-2"></i>Tabel Presensi
</div>

<div class="card filter-card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('presences.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label fw-bold small">Mata Kuliah</label>
                <select name="matkul_id" class="form-select" required>
                    @foreach($matkuls as $m)
                        <option value="{{ $m->id }}" {{ ($matkul && $matkul->id == $m->id) ? 'selected' : '' }}>
                            {{ $m->kode }} - {{ $m->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label fw-bold small">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control" required>
            </div>
            <div class="col-12 col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i>Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

@if($matkul && $mahasiswas->count() > 0)
<form method="POST" action="{{ route('presences.store') }}">
    @csrf
    <input type="hidden" name="matkul_id" value="{{ $matkul->id }}">
    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
    
    <div class="card presence-card shadow-sm">
        <div class="card-body">
            <div class="presence-title">
                <i class="fas fa-book me-2"></i>{{ $matkul->nama }} - {{ date('d/m/Y', strtotime($tanggal)) }}
            </div>

            <!-- Desktop Table View -->
            <div class="table-responsive presence-table-desktop">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="small">NIM</th>
                            <th class="small">Nama</th>
                            <th class="text-center small">Hadir</th>
                            <th class="text-center small">Izin</th>
                            <th class="text-center small">Sakit</th>
                            <th class="text-center small">Alpha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswas as $mhs)
                        @php
                            $presence = $presences[$mhs->id] ?? null;
                            $currentStatus = $presence ? $presence->status : 'alpha';
                        @endphp
                        <tr>
                            <td class="small">{{ $mhs->nim }}</td>
                            <td class="small">{{ $mhs->user->name }}</td>
                            <td class="text-center">
                                <input type="radio" name="presences[{{ $loop->index }}][status]" value="hadir" 
                                       {{ $currentStatus == 'hadir' ? 'checked' : '' }} class="form-check-input">
                            </td>
                            <td class="text-center">
                                <input type="radio" name="presences[{{ $loop->index }}][status]" value="izin" 
                                       {{ $currentStatus == 'izin' ? 'checked' : '' }} class="form-check-input">
                            </td>
                            <td class="text-center">
                                <input type="radio" name="presences[{{ $loop->index }}][status]" value="sakit" 
                                       {{ $currentStatus == 'sakit' ? 'checked' : '' }} class="form-check-input">
                            </td>
                            <td class="text-center">
                                <input type="radio" name="presences[{{ $loop->index }}][status]" value="alpha" 
                                       {{ $currentStatus == 'alpha' ? 'checked' : '' }} class="form-check-input">
                                <input type="hidden" name="presences[{{ $loop->index }}][mahasiswa_id]" value="{{ $mhs->id }}">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="presence-cards-mobile">
                @foreach($mahasiswas as $mhs)
                @php
                    $presence = $presences[$mhs->id] ?? null;
                    $currentStatus = $presence ? $presence->status : 'alpha';
                @endphp
                <div class="student-presence-card">
                    <div class="student-info">
                        <div class="student-name">{{ $mhs->user->name }}</div>
                        <div class="student-nim">NIM: {{ $mhs->nim }}</div>
                    </div>
                    <div class="status-buttons">
                        <label class="status-btn {{ $currentStatus == 'hadir' ? 'active-hadir' : '' }}">
                            <input type="radio" name="presences[{{ $loop->index }}][status]" value="hadir" 
                                   {{ $currentStatus == 'hadir' ? 'checked' : '' }}>
                            <i class="fas fa-check me-1"></i>Hadir
                        </label>
                        <label class="status-btn {{ $currentStatus == 'izin' ? 'active-izin' : '' }}">
                            <input type="radio" name="presences[{{ $loop->index }}][status]" value="izin" 
                                   {{ $currentStatus == 'izin' ? 'checked' : '' }}>
                            <i class="fas fa-file-alt me-1"></i>Izin
                        </label>
                        <label class="status-btn {{ $currentStatus == 'sakit' ? 'active-sakit' : '' }}">
                            <input type="radio" name="presences[{{ $loop->index }}][status]" value="sakit" 
                                   {{ $currentStatus == 'sakit' ? 'checked' : '' }}>
                            <i class="fas fa-hospital me-1"></i>Sakit
                        </label>
                        <label class="status-btn {{ $currentStatus == 'alpha' ? 'active-alpha' : '' }}">
                            <input type="radio" name="presences[{{ $loop->index }}][status]" value="alpha" 
                                   {{ $currentStatus == 'alpha' ? 'checked' : '' }}>
                            <i class="fas fa-times me-1"></i>Alpha
                        </label>
                    </div>
                    <input type="hidden" name="presences[{{ $loop->index }}][mahasiswa_id]" value="{{ $mhs->id }}">
                </div>
                @endforeach
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success w-100 w-md-auto">
                    <i class="fas fa-save me-2"></i>Simpan Presensi
                </button>
            </div>
        </div>
    </div>
</form>
@elseif($matkul)
    <div class="card presence-card shadow-sm">
        <div class="card-body text-center py-5">
            <div style="font-size:2.5rem;margin-bottom:1rem;">📭</div>
            <p class="text-muted mb-0">Tidak ada mahasiswa yang terdaftar pada mata kuliah ini.</p>
        </div>
    </div>
@endif

<script>
// Mobile status button interaction
document.querySelectorAll('.status-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const parent = this.closest('.student-presence-card');
        parent.querySelectorAll('.status-btn').forEach(b => {
            b.classList.remove('active-hadir', 'active-izin', 'active-sakit', 'active-alpha');
        });
        const value = this.querySelector('input').value;
        this.classList.add('active-' + value);
    });
});
</script>
@endsection
