@extends('layouts.app')

@section('title', 'Laporan Presensi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-header" style="background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%); color: white;">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>Laporan Presensi
                    </h4>
                </div>
                <div class="card-body">
                    @if($matkuls->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada mata kuliah yang tersedia.</p>
                        </div>
                    @else
                    <div class="row">
                        @foreach($matkuls as $matkul)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">{{ $matkul->nama }}</h5>
                                    <p class="card-text text-muted small">{{ $matkul->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                                    <div class="mb-3">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>{{ $matkul->hari ?? '-' }}
                                            <i class="fas fa-clock ms-2 me-1"></i>{{ $matkul->jam ?? '-' }}
                                        </small>
                                    </div>
                                    
                                    <!-- Form Export PDF -->
                                    <form action="{{ route('dosen.reports.generate') }}" method="POST" class="mb-2">
                                        @csrf
                                        <input type="hidden" name="matkul_id" value="{{ $matkul->id }}">
                                        <input type="hidden" name="type" value="pdf">
                                        <div class="input-group input-group-sm mb-2">
                                            <input type="month" name="month" class="form-control" value="{{ date('Y-m') }}">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-file-pdf me-1"></i>PDF
                                            </button>
                                        </div>
                                    </form>
                                    
                                    <!-- Form Export Excel -->
                                    <form action="{{ route('dosen.reports.generate') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="matkul_id" value="{{ $matkul->id }}">
                                        <input type="hidden" name="type" value="excel">
                                        <div class="input-group input-group-sm">
                                            <input type="month" name="month" class="form-control" value="{{ date('Y-m') }}">
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-file-excel me-1"></i>Excel
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
