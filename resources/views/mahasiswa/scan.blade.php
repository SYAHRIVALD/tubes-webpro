
@extends('layouts.app')

@section('title', 'Scan QR Absensi')

@section('content')
<style>
    .scan-container {
        max-width: 600px;
        margin: 0 auto;
    }

    .scan-header {
        text-align: center;
        margin-bottom: 24px;
    }

    .scan-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .scan-header p {
        color: #64748b;
        font-size: 0.9rem;
    }

    .scanner-wrapper {
        background: #000;
        border-radius: 16px;
        overflow: hidden;
        position: relative;
        margin-bottom: 20px;
    }

    #reader {
        width: 100%;
        max-width: 100%;
        margin: 0 auto;
    }

    .scanner-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 200px;
        height: 200px;
        border: 3px solid rgba(255, 255, 255, 0.5);
        border-radius: 16px;
        pointer-events: none;
    }

    .scanner-corner {
        position: absolute;
        width: 20px;
        height: 20px;
        border-color: #3b82f6;
        border-style: solid;
        border-width: 0;
    }

    .scanner-corner.tl { top: -2px; left: -2px; border-top-width: 4px; border-left-width: 4px; border-top-left-radius: 12px; }
    .scanner-corner.tr { top: -2px; right: -2px; border-top-width: 4px; border-right-width: 4px; border-top-right-radius: 12px; }
    .scanner-corner.bl { bottom: -2px; left: -2px; border-bottom-width: 4px; border-left-width: 4px; border-bottom-left-radius: 12px; }
    .scanner-corner.br { bottom: -2px; right: -2px; border-bottom-width: 4px; border-right-width: 4px; border-bottom-right-radius: 12px; }

    .manual-input-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 16px;
    }

    .manual-input-card h6 {
        font-weight: 600;
        color: #374151;
        margin-bottom: 12px;
        font-size: 0.9rem;
    }

    .scan-status {
        text-align: center;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 16px;
        display: none;
    }

    .scan-status.scanning {
        display: block;
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
    }

    .scan-status.success {
        display: block;
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }

    .scan-status.error {
        display: block;
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
    }

    .action-buttons {
        display: flex;
        gap: 12px;
    }

    .action-buttons .btn {
        flex: 1;
        padding: 14px;
        font-weight: 600;
        border-radius: 12px;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .scan-header h2 {
            font-size: 1.25rem;
        }

        .scan-header p {
            font-size: 0.85rem;
        }

        .scanner-wrapper {
            border-radius: 12px;
            margin: 0 -12px 16px;
        }

        .scanner-overlay {
            width: 180px;
            height: 180px;
        }

        .manual-input-card {
            padding: 16px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-buttons .btn {
            width: 100%;
        }
    }

    @media (max-width: 576px) {
        .scan-container {
            padding: 0;
        }

        .scan-header h2 {
            font-size: 1.1rem;
        }

        .scanner-overlay {
            width: 160px;
            height: 160px;
        }

        .scanner-corner {
            width: 16px;
            height: 16px;
        }
    }
</style>

<div class="scan-container">
    <div class="scan-header">
        <h2><i class="fas fa-qrcode me-2"></i>Scan QR Absensi</h2>
        <p>Arahkan kamera ke QR Code yang ditampilkan dosen</p>
    </div>

    <div id="scanStatus" class="scan-status scanning">
        <i class="fas fa-spinner fa-spin me-2"></i>Memuat kamera...
    </div>

    <div class="scanner-wrapper">
        <div id="reader"></div>
    </div>

    <div class="manual-input-card">
        <h6><i class="fas fa-keyboard me-2"></i>Input Manual Token</h6>
        <p class="text-muted small mb-3">Jika kamera tidak bekerja, masukkan token secara manual:</p>
        <form id="manualForm" method="POST" action="{{ route('mahasiswa.scan.store') }}">
            @csrf
            <div class="input-group">
                <input name="token" id="manualToken" class="form-control" placeholder="Masukkan token QR di sini" style="font-size: 16px;">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </form>
    </div>

    <div class="action-buttons">
        <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<script src="/vendor/html5-qrcode/html5-qrcode.min.js"></script>
<script>
    const html5QrCode = new Html5Qrcode("reader");
    const statusEl = document.getElementById('scanStatus');

    function updateStatus(type, message) {
        statusEl.className = 'scan-status ' + type;
        statusEl.innerHTML = message;
    }

    function onScanSuccess(decodedText, decodedResult) {
        updateStatus('success', '<i class="fas fa-check-circle me-2"></i>QR Code terdeteksi! Memproses...');
        
        html5QrCode.stop().then(() => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('mahasiswa.scan.store') }}';

            const tokenInput = document.createElement('input');
            tokenInput.name = 'token';
            tokenInput.value = decodedText;
            form.appendChild(tokenInput);

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);

            document.body.appendChild(form);
            form.submit();
        });
    }

    function onScanError(errorMessage) {
        // Ignore scan errors
    }

    // Responsive QR box size
    function getQrBoxSize() {
        const width = window.innerWidth;
        if (width < 400) return { width: 180, height: 180 };
        if (width < 600) return { width: 200, height: 200 };
        return { width: 250, height: 250 };
    }

    Html5Qrcode.getCameras().then(cameras => {
        if (cameras && cameras.length) {
            let cameraId = cameras[0].id;
            // Prefer back camera on mobile
            if (cameras.length > 1) {
                const backCam = cameras.find(cam => 
                    cam.label.toLowerCase().includes('back') || 
                    cam.label.toLowerCase().includes('rear') ||
                    cam.label.toLowerCase().includes('environment')
                );
                if (backCam) cameraId = backCam.id;
            }

            updateStatus('scanning', '<i class="fas fa-camera me-2"></i>Kamera aktif. Arahkan ke QR Code...');

            html5QrCode.start(
                cameraId,
                { 
                    fps: 10, 
                    qrbox: getQrBoxSize(),
                    aspectRatio: 1
                },
                onScanSuccess,
                onScanError
            ).catch(err => {
                console.warn('Camera error:', err);
                updateStatus('error', '<i class="fas fa-exclamation-circle me-2"></i>Tidak bisa akses kamera. Gunakan input manual.');
            });
        } else {
            updateStatus('error', '<i class="fas fa-exclamation-circle me-2"></i>Tidak ada kamera ditemukan. Gunakan input manual.');
        }
    }).catch(err => {
        console.warn(err);
        updateStatus('error', '<i class="fas fa-exclamation-circle me-2"></i>Gagal memuat kamera. Gunakan input manual.');
    });
</script>

@endsection
