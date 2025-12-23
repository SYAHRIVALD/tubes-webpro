@extends('layouts.app')

@section('title', 'QR Code Absensi')

@section('content')
<style>
    .qr-page-container {
        max-width: 500px;
        margin: 0 auto;
    }

    .qr-header {
        text-align: center;
        margin-bottom: 20px;
    }

    .qr-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .countdown-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .countdown-badge.warning {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
    }

    .countdown-badge.expired {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        color: #fff;
    }

    .qr-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .qr-display {
        background: #ffffff;
        border: 3px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin: 0 auto 20px;
        display: inline-block;
    }

    #qrcode {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #qrcode img, #qrcode canvas {
        max-width: 100%;
        height: auto;
    }

    .qr-info {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 16px;
    }

    .qr-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .qr-info-row:last-child {
        border-bottom: none;
    }

    .qr-info-label {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 500;
    }

    .qr-info-value {
        font-size: 0.9rem;
        color: #1e293b;
        font-weight: 600;
        text-align: right;
        word-break: break-all;
    }

    .token-display {
        background: #1e293b;
        color: #10b981;
        padding: 12px 16px;
        border-radius: 10px;
        font-family: 'Monaco', 'Consolas', monospace;
        font-size: 0.8rem;
        word-break: break-all;
        text-align: center;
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

    /* Fullscreen mode for projector */
    .fullscreen-btn {
        position: absolute;
        top: 16px;
        right: 16px;
        background: rgba(0, 0, 0, 0.1);
        border: none;
        border-radius: 8px;
        padding: 8px 12px;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .fullscreen-btn:hover {
        background: rgba(0, 0, 0, 0.2);
        color: #1e293b;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .qr-header h2 {
            font-size: 1.25rem;
        }

        .countdown-badge {
            font-size: 1rem;
            padding: 8px 16px;
        }

        .qr-card {
            padding: 16px;
            border-radius: 16px;
        }

        .qr-display {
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
        .qr-page-container {
            padding: 0;
        }

        .qr-header h2 {
            font-size: 1.1rem;
        }

        .qr-display {
            padding: 12px;
            border-radius: 12px;
        }

        .qr-info {
            padding: 12px;
        }

        .qr-info-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }

        .qr-info-value {
            text-align: left;
        }

        .token-display {
            font-size: 0.7rem;
            padding: 10px 12px;
        }
    }
</style>

<div class="qr-page-container">
    <div class="qr-header">
        <h2><i class="fas fa-qrcode me-2"></i>QR Code Absensi</h2>
        <div class="countdown-badge" id="countdownBadge">
            <i class="fas fa-clock"></i>
            <span id="countdown">15:00</span>
        </div>
    </div>

    <div class="qr-card text-center position-relative">
        <button class="fullscreen-btn hide-on-mobile" onclick="toggleFullscreen()" title="Fullscreen">
            <i class="fas fa-expand"></i>
        </button>

        <div class="qr-display">
            <div id="qrcode"></div>
        </div>

        @if(isset($matkuls) && isset($matkulId))
        <div class="qr-info">
            <div class="qr-info-row">
                <span class="qr-info-label"><i class="fas fa-book me-2"></i>Mata Kuliah</span>
                <span class="qr-info-value">{{ optional($matkuls->firstWhere('id', $matkulId))->kode }} - {{ optional($matkuls->firstWhere('id', $matkulId))->nama }}</span>
            </div>
            <div class="qr-info-row">
                <span class="qr-info-label"><i class="fas fa-calendar me-2"></i>Tanggal</span>
                <span class="qr-info-value">{{ now()->format('d M Y') }}</span>
            </div>
            <div class="qr-info-row">
                <span class="qr-info-label"><i class="fas fa-hourglass-end me-2"></i>Expired</span>
                <span class="qr-info-value">{{ $expiresAt->format('H:i:s') }}</span>
            </div>
        </div>
        @endif

        <div class="mb-3">
            <small class="text-muted d-block mb-2">Token (untuk input manual):</small>
            <div class="token-display">{{ $token }}</div>
        </div>
    </div>

    <div class="action-buttons">
        <a href="{{ route('dosen.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        <button onclick="regenerateQR()" class="btn btn-primary">
            <i class="fas fa-sync-alt me-2"></i>Generate Baru
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    const token = @json($token);
    const expiresAt = new Date(@json($expiresAtTimestamp));
    
    // Responsive QR size
    function getQRSize() {
        const width = window.innerWidth;
        if (width < 400) return 200;
        if (width < 600) return 240;
        return 280;
    }

    const qrSize = getQRSize();
    new QRCode(document.getElementById("qrcode"), {
        text: token,
        width: qrSize,
        height: qrSize,
        colorDark: "#1e293b",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });
    
    function updateCountdown() {
        const now = new Date().getTime();
        const distance = expiresAt.getTime() - now;
        const badge = document.getElementById('countdownBadge');
        
        if (distance < 0) {
            document.getElementById("countdown").textContent = "EXPIRED";
            badge.classList.add('expired');
            return;
        }
        
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        document.getElementById("countdown").textContent = 
            String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');

        // Warning when less than 3 minutes
        if (minutes < 3) {
            badge.classList.add('warning');
        }
    }
    
    updateCountdown();
    setInterval(updateCountdown, 1000);

    function regenerateQR() {
        window.location.reload();
    }

    function toggleFullscreen() {
        const elem = document.querySelector('.qr-card');
        if (!document.fullscreenElement) {
            elem.requestFullscreen().catch(err => {
                console.log('Fullscreen error:', err);
            });
        } else {
            document.exitFullscreen();
        }
    }
</script>
@endsection

