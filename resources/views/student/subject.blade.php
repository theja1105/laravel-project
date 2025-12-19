@extends('layouts.app')

@section('content')
<div class="container py-5">
    

    <!-- QR Section -->
    <div class="qr-section">
        @if($activeQr)
            @php
                $url = url('/mark-attendance?token=' . $activeQr->token);
                $timeLeft = \Carbon\Carbon::now()->diffInMinutes($activeQr->expires_at);
            @endphp
            <div class="active-class-container">
                <div class="timer-section">
                    <i class="fas fa-clock"></i> Expires in <span class="countdown">{{ $timeLeft }}</span> minutes
                </div>

                <div class="qr-code-container">
                    <div id="qr-frame">
                        <p>Click button to scan QR</p>
                    </div>
                </div>

                <div class="action-buttons">
                    <button type="button" class="scanner-btn" id="openScannerBtn">
                        <i class="fas fa-camera"></i> Scan QR
                    </button>
                </div>
            </div>
        @else
            <div class="inactive-class-container">
                <i class="fas fa-moon inactive-icon"></i>
                <h3>Class Not Active</h3>
                <p>Please wait for your lecturer to start the class and generate the QR code.</p>
            </div>
        @endif
    </div>

    <!-- Attendance Section -->
    <div class="attendance-section">
        @if($attendancePercentage >= 75)
            <div class="success-message">
                <i class="fas fa-trophy"></i> Excellent! You're meeting the attendance requirement.
            </div>
        @else
            
        @endif
    </div>
</div>

<!-- Scanner Modal -->
<div id="customScannerModal" class="custom-scanner-modal">
    <div class="custom-scanner-modal-content">
        <div class="custom-scanner-modal-header">
            <h5>Scan QR Code - {{ $course->name }}</h5>
            <button type="button" id="closeScannerBtn">&times;</button>
        </div>
        <div class="custom-scanner-modal-body">
            <div id="qr-reader" style="width:100%;"></div>
            <div id="qr-result" class="scanner-result"></div>
        </div>
    </div>
</div>

<!-- Libraries -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.7/html5-qrcode.min.js"></script>

<style>
:root {
    --primary: #7c3aed;       /* Purple */
    --secondary: #111827;     /* Black/Dark */
    --accent: #a78bfa;        /* Light purple glow */
    --success: #10b981;
    --warning: #f97316;
    --bg: #1f2937;
}

/* General */
body { background: var(--bg); font-family:'Inter',sans-serif; color:#f3f4f6; }

/* Header */
.course-header {
    text-align: center;
    padding: 2rem;
    background: linear-gradient(135deg,#7c3aed,#5b21b6);
    color: #f3f4f6;
    border-radius: 25px;
    margin-bottom: 2.5rem;
    box-shadow: 0 10px 35px rgba(0,0,0,0.4);
    transition: transform 0.3s;
}
.course-header:hover { transform: translateY(-5px); }
.course-badge { font-size: 2rem; margin-bottom: 0.8rem; }
.course-title { font-size: 2.5rem; font-weight: 700; }
.course-code {
    background: rgba(255,255,255,0.1);
    padding: 0.4rem 1.2rem;
    border-radius: 25px;
    display: inline-block;
    margin-top: 0.5rem;
    font-weight: 500;
}

/* QR Section */
.qr-section { text-align: center; margin-bottom: 2rem; }
.active-class-container {
    background: #1e1b2c;
    padding: 2rem;
    border-radius: 25px;
    box-shadow: 0 10px 35px rgba(124,58,237,0.3);
    transition: transform 0.3s, box-shadow 0.3s;
}
.active-class-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 50px rgba(124,58,237,0.5);
}
.timer-section {
    margin-bottom: 1.5rem;
    font-weight: 600;
    color: var(--primary);
    font-size: 1.1rem;
}
.qr-code-container #qr-frame {
    background: #2e1f4b;
    padding: 25px;
    border-radius: 20px;
    display: inline-block;
    min-height: 200px;
    font-weight: 500;
    color: #e0d7f5;
    box-shadow: 0 0 15px var(--accent);
    animation: glow 2s infinite alternate;
}
@keyframes glow {
    0% { box-shadow: 0 0 15px var(--accent); }
    100% { box-shadow: 0 0 30px var(--primary); }
}
.scanner-btn {
    background: var(--primary);
    color: #f3f4f6;
    border: none;
    padding: 0.8rem 2rem;
    border-radius: 15px;
    font-size: 1rem;
    cursor: pointer;
    transition: 0.3s;
}
.scanner-btn:hover { background: #9d4edd; transform: scale(1.05); }

/* Inactive */
.inactive-class-container {
    background: #1e1b2c;
    padding: 2rem;
    border-radius: 25px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.5);
    text-align: center;
}
.inactive-icon { font-size: 3rem; margin-bottom: 1rem; color: var(--primary); }

/* Attendance */
.attendance-section { margin-top: 2rem; text-align: center; }
.success-message { color: var(--success); font-weight: 700; font-size: 1.1rem; }
.warning-message { color: var(--warning); font-weight: 700; font-size: 1.1rem; }

/* Modal */
.custom-scanner-modal {
    display:none;
    position:fixed;
    top:0; left:0; width:100%; height:100%;
    background:rgba(0,0,0,0.85);
    z-index:9999;
    justify-content:center;
    align-items:center;
}
.custom-scanner-modal-content {
    background: #1e1b2c;
    padding:2rem;
    border-radius:25px;
    width:90%; max-width:500px;
    box-shadow:0 10px 35px rgba(124,58,237,0.5);
    animation: fadeIn 0.3s ease-in-out;
    color:#f3f4f6;
}
@keyframes fadeIn { from {opacity:0; transform:translateY(-15px);} to {opacity:1; transform:translateY(0);} }
.custom-scanner-modal-header {
    display:flex; justify-content:space-between; align-items:center;
    margin-bottom:1rem;
}
#closeScannerBtn { font-size:1.5rem; border:none; background:none; cursor:pointer; color:#f3f4f6; transition:0.2s; }
#closeScannerBtn:hover { color: var(--primary); }
.scanner-result { margin-top:1rem; font-weight:bold; color: var(--primary); text-align:center; }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const customModal = document.getElementById('customScannerModal');
    const openScannerBtn = document.getElementById('openScannerBtn');
    const closeScannerBtn = document.getElementById('closeScannerBtn');
    const qrResult = document.getElementById('qr-result');
    let scanner = null;

    const activeQrUrl = "{{ $activeQr ? url('/mark-attendance?token=' . $activeQr->token) : '' }}";

    function openScannerModal() {
        customModal.style.display = 'flex';
        if(scanner) { scanner.stop(); }
        scanner = new Html5Qrcode("qr-reader");
        scanner.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: 250 },
            (decodedText) => {
                if(decodedText === activeQrUrl){
                    qrResult.innerHTML = "✅ QR Code Scanned! Redirecting...";
                    scanner.stop();
                    setTimeout(()=>{ window.location.href = decodedText; },1000);
                } else {
                    qrResult.innerHTML = "❌ Invalid QR Code!";
                }
            },
            (error)=>{ /* ignore scan errors */ }
        ).catch(err=>{ qrResult.innerHTML = "Camera Error: "+err; });
    }

    function closeScannerModal(){
        customModal.style.display = 'none';
        if(scanner){ scanner.stop(); scanner=null; }
        qrResult.innerHTML = "";
    }

    openScannerBtn.addEventListener('click', openScannerModal);
    closeScannerBtn.addEventListener('click', closeScannerModal);
    customModal.addEventListener('click', function(e){ if(e.target===customModal) closeScannerModal(); });
});
</script>
@endsection