@extends('layouts.app')

@section('title', 'Permintaan Enrollment')

@section('content')
<style>
    .page-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
    }

    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 16px;
    }

    /* Mobile enrollment card */
    .enrollment-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
    }

    .enrollment-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .enrollment-student {
        font-weight: 600;
        color: #1e293b;
        font-size: 0.95rem;
    }

    .enrollment-nim {
        font-size: 0.8rem;
        color: #64748b;
    }

    .enrollment-matkul {
        background: #dbeafe;
        color: #1d4ed8;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .enrollment-date {
        font-size: 0.75rem;
        color: #64748b;
        margin-bottom: 12px;
    }

    .enrollment-actions {
        display: flex;
        gap: 8px;
    }

    .enrollment-actions .btn {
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
        .enrollment-table-desktop {
            display: none;
        }

        .enrollment-cards-mobile {
            display: block !important;
        }
    }

    @media (min-width: 769px) {
        .enrollment-cards-mobile {
            display: none !important;
        }
    }

    @media (max-width: 576px) {
        .page-title {
            font-size: 1.1rem;
        }

        .enrollment-card {
            padding: 14px;
        }

        .enrollment-actions .btn {
            padding: 8px;
            font-size: 0.8rem;
        }
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="page-title">
            <i class="fas fa-user-plus me-2"></i>Permintaan Enrollment
        </div>
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card-premium">
            <h6 class="section-title"><i class="fas fa-clock me-2"></i>Permintaan Pending</h6>
            
            @if($enrollmentRequests->count() > 0)
                <!-- Desktop Table View -->
                <div class="table-responsive enrollment-table-desktop">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th class="small">Mahasiswa</th>
                                <th class="small">NIM</th>
                                <th class="small">Mata Kuliah</th>
                                <th class="small">Tanggal</th>
                                <th class="small">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enrollmentRequests as $request)
                                <tr>
                                    <td class="small">{{ $request->mahasiswa->user->name }}</td>
                                    <td class="small">{{ $request->mahasiswa->nim }}</td>
                                    <td class="small">{{ $request->matkul->nama }}</td>
                                    <td class="small">{{ $request->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('dosen.enrollments.approve', $request) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fas fa-check me-1"></i>Setujui
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('dosen.enrollments.reject', $request) }}" class="d-inline ms-1">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-times me-1"></i>Tolak
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="enrollment-cards-mobile">
                    @foreach($enrollmentRequests as $request)
                    <div class="enrollment-card">
                        <div class="enrollment-header">
                            <div>
                                <div class="enrollment-student">{{ $request->mahasiswa->user->name }}</div>
                                <div class="enrollment-nim">NIM: {{ $request->mahasiswa->nim }}</div>
                            </div>
                            <span class="enrollment-matkul">{{ $request->matkul->kode }}</span>
                        </div>
                        <div class="enrollment-date">
                            <i class="fas fa-book me-1"></i>{{ $request->matkul->nama }}
                            <br>
                            <i class="fas fa-calendar me-1"></i>{{ $request->created_at->format('d M Y, H:i') }}
                        </div>
                        <div class="enrollment-actions">
                            <form method="POST" action="{{ route('dosen.enrollments.approve', $request) }}" style="flex:1;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-check me-1"></i>Setujui
                                </button>
                            </form>
                            <form method="POST" action="{{ route('dosen.enrollments.reject', $request) }}" style="flex:1;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-times me-1"></i>Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <div style="font-size:3rem;margin-bottom:1rem;">✅</div>
                    <p class="text-muted mb-0">Tidak ada permintaan enrollment yang pending</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection