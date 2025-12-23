@extends('layouts.app')

@section('title', 'Validasi Izin')

@section('content')
<style>
    .page-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
    }

    .filter-card {
        border-radius: 14px;
        margin-bottom: 20px;
    }

    /* Mobile izin card */
    .izin-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
    }

    .izin-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .izin-student {
        font-weight: 600;
        color: #1e293b;
        font-size: 0.95rem;
    }

    .izin-nim {
        font-size: 0.8rem;
        color: #64748b;
    }

    .izin-status {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .izin-status.pending { background: #fef3c7; color: #92400e; }
    .izin-status.approved { background: #d1fae5; color: #065f46; }
    .izin-status.rejected { background: #fee2e2; color: #991b1b; }

    .izin-info {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 12px;
    }

    .izin-info-row {
        display: flex;
        align-items: center;
        margin-bottom: 4px;
    }

    .izin-info-row i {
        width: 20px;
        color: #94a3b8;
    }

    .izin-alasan {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px;
        font-size: 0.85rem;
        color: #374151;
        margin-bottom: 12px;
    }

    .izin-actions {
        display: flex;
        gap: 8px;
    }

    .izin-actions .btn {
        flex: 1;
        padding: 10px;
        font-size: 0.85rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-title {
            font-size: 1.2rem;
        }

        /* Hide table on mobile */
        .izin-table-desktop {
            display: none;
        }

        .izin-cards-mobile {
            display: block !important;
        }
    }

    @media (min-width: 769px) {
        .izin-cards-mobile {
            display: none !important;
        }
    }

    @media (max-width: 576px) {
        .page-title {
            font-size: 1.1rem;
        }

        .izin-card {
            padding: 14px;
        }

        .izin-actions .btn {
            padding: 8px;
            font-size: 0.8rem;
        }
    }
</style>

<div class="page-title">
    <i class="fas fa-check-circle me-2"></i>Validasi Izin Mahasiswa
</div>

<div class="card filter-card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('dosen.izin.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-9">
                <label class="form-label fw-bold small">Filter Mata Kuliah</label>
                <select name="matkul_id" class="form-select" onchange="this.form.submit();">
                    <option value="">Semua Mata Kuliah</option>
                    @foreach($matkuls as $m)
                        <option value="{{ $m->id }}" {{ $selectedMatkulId == $m->id ? 'selected' : '' }}>
                            {{ $m->kode }} - {{ $m->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3">
                <a href="{{ route('dosen.izin.index') }}" class="btn btn-secondary text-white w-100">
                    <i class="fas fa-redo me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm" style="border-radius:14px;">
    <div class="card-body">
        <!-- Desktop Table View -->
        <div class="table-responsive izin-table-desktop">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="small">Mahasiswa</th>
                        <th class="small">Mata Kuliah</th>
                        <th class="small">Tanggal</th>
                        <th class="small">Alasan</th>
                        <th class="small">Bukti</th>
                        <th class="small">Status</th>
                        <th class="small">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($izins as $izin)
                    <tr>
                        <td>
                            <div>
                                <strong class="small">{{ $izin->mahasiswa->user->name }}</strong><br>
                                <small class="text-muted">{{ $izin->mahasiswa->nim }}</small>
                            </div>
                        </td>
                        <td class="small">{{ $izin->matkul->kode }}</td>
                        <td class="small">{{ $izin->tanggal->format('d/m/Y') }}</td>
                        <td class="small">{{ Str::limit($izin->alasan ?? '-', 30) }}</td>
                        <td>
                            @if($izin->bukti_file)
                                <a href="{{ route('dosen.izin.bukti', $izin->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-file"></i>
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($izin->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($izin->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td>
                            @if($izin->status == 'pending')
                                <div class="d-flex gap-1">
                                    <form method="POST" action="{{ route('dosen.izin.approve', $izin->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Setujui izin ini?')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('dosen.izin.reject', $izin->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tolak izin ini?')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <small class="text-muted">
                                    {{ $izin->validated_at ? $izin->validated_at->format('d/m H:i') : '-' }}
                                </small>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <div style="font-size:2rem;margin-bottom:0.5rem;">📭</div>
                            Tidak ada data izin
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="izin-cards-mobile">
            @forelse($izins as $izin)
            <div class="izin-card">
                <div class="izin-header">
                    <div>
                        <div class="izin-student">{{ $izin->mahasiswa->user->name }}</div>
                        <div class="izin-nim">NIM: {{ $izin->mahasiswa->nim }}</div>
                    </div>
                    <span class="izin-status {{ $izin->status }}">
                        {{ ucfirst($izin->status) }}
                    </span>
                </div>

                <div class="izin-info">
                    <div class="izin-info-row">
                        <i class="fas fa-book"></i>
                        <span>{{ $izin->matkul->kode }} - {{ $izin->matkul->nama }}</span>
                    </div>
                    <div class="izin-info-row">
                        <i class="fas fa-calendar"></i>
                        <span>{{ $izin->tanggal->format('d M Y') }}</span>
                    </div>
                </div>

                @if($izin->alasan)
                <div class="izin-alasan">
                    <strong class="small">Alasan:</strong><br>
                    {{ $izin->alasan }}
                </div>
                @endif

                @if($izin->bukti_file)
                <a href="{{ route('dosen.izin.bukti', $izin->id) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100 mb-3">
                    <i class="fas fa-file me-1"></i>Lihat Bukti
                </a>
                @endif

                @if($izin->status == 'pending')
                <div class="izin-actions">
                    <form method="POST" action="{{ route('dosen.izin.approve', $izin->id) }}" style="flex:1;">
                        @csrf
                        <button type="submit" class="btn btn-success w-100" onclick="return confirm('Setujui izin ini?')">
                            <i class="fas fa-check me-1"></i>Approve
                        </button>
                    </form>
                    <form method="POST" action="{{ route('dosen.izin.reject', $izin->id) }}" style="flex:1;">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Tolak izin ini?')">
                            <i class="fas fa-times me-1"></i>Reject
                        </button>
                    </form>
                </div>
                @else
                <div class="text-center">
                    <small class="text-muted">
                        Divalidasi: {{ $izin->validated_at ? $izin->validated_at->format('d M Y, H:i') : '-' }}
                    </small>
                </div>
                @endif
            </div>
            @empty
            <div class="text-center py-5">
                <div style="font-size:3rem;margin-bottom:1rem;">📭</div>
                <p class="text-muted mb-0">Tidak ada data izin</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

