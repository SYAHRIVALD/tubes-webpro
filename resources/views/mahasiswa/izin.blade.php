@extends('layouts.app')

@section('title', 'Ajukan Izin')

@section('content')
<style>
    .page-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
    }

    .form-card {
        border-radius: 16px;
    }

    .form-card .card-body {
        padding: 24px;
    }

    .form-label {
        font-size: 0.9rem;
    }

    .action-buttons {
        display: flex;
        gap: 12px;
    }

    .action-buttons .btn {
        flex: 1;
        padding: 14px;
    }

    /* Mobile */
    @media (max-width: 768px) {
        .page-title {
            font-size: 1.2rem;
        }

        .form-card .card-body {
            padding: 20px;
        }
    }

    @media (max-width: 576px) {
        .page-title {
            font-size: 1.1rem;
        }

        .form-card .card-body {
            padding: 16px;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="page-title">
    <i class="fas fa-paper-plane me-2"></i>Ajukan Izin
</div>

<div class="card form-card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('mahasiswa.izin.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label for="matkul_id" class="form-label fw-bold">
                    <i class="fas fa-book me-1 text-primary"></i>Mata Kuliah <span class="text-danger">*</span>
                </label>
                <select name="matkul_id" id="matkul_id" class="form-select @error('matkul_id') is-invalid @enderror" required>
                    <option value="">Pilih Mata Kuliah</option>
                    @foreach($matkuls as $matkul)
                    <option value="{{ $matkul->id }}" {{ old('matkul_id') == $matkul->id ? 'selected' : '' }}>
                        {{ $matkul->kode }} - {{ $matkul->nama }}
                    </option>
                    @endforeach
                </select>
                @error('matkul_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label fw-bold">
                    <i class="fas fa-calendar me-1 text-primary"></i>Tanggal Izin <span class="text-danger">*</span>
                </label>
                <input type="date" name="tanggal" id="tanggal" 
                       class="form-control @error('tanggal') is-invalid @enderror" 
                       value="{{ old('tanggal') }}" required>
                @error('tanggal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alasan" class="form-label fw-bold">
                    <i class="fas fa-comment me-1 text-primary"></i>Alasan
                </label>
                <textarea name="alasan" id="alasan" rows="3" 
                          class="form-control @error('alasan') is-invalid @enderror" 
                          placeholder="Masukkan alasan izin (opsional)">{{ old('alasan') }}</textarea>
                @error('alasan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="bukti_file" class="form-label fw-bold">
                    <i class="fas fa-file-upload me-1 text-primary"></i>Upload Bukti <span class="text-danger">*</span>
                </label>
                <input type="file" name="bukti_file" id="bukti_file" 
                       class="form-control @error('bukti_file') is-invalid @enderror" 
                       accept=".pdf,.jpg,.jpeg,.png" required>
                <small class="form-text text-muted">Format: PDF, JPG, PNG (Max: 2MB)</small>
                @error('bukti_file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="action-buttons">
                <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane me-1"></i>Ajukan Izin
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

