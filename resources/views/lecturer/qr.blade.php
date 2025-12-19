@extends('layouts.app')

@section('content')
<div class="qr-page">
    <div class="container">

        <!-- Header -->
        <header class="qr-header">
            <h1>Attendance QR Code</h1>
            <div id="current-date-time">Loading...</div>
        </header>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <span>Lecturer</span>
                <strong>{{ substr(auth('lecturer')->user()->name ?? 'Lecturer',0,15) }}</strong>
            </div>

            <div class="stat-card timer">
                <span>Time Remaining</span>
                <strong id="expiry-timer">30:00</strong>
            </div>
        </div>

        <!-- QR Section -->
        <div class="qr-card">
            <div class="qr-code" id="qr-frame">
                {!! QrCode::size(300)->generate($url) !!}
            </div>

            <p class="qr-instruction">Scan with your phone camera</p>

            <div class="qr-actions">
                <button id="openScannerBtn">
                    <i class="bi bi-camera"></i> Scan QR
                </button>
            </div>

            <div id="qr-result" class="scanner-result"></div>

            <div class="qr-footer">
                Generated: <span id="generated-time">Loading...</span> |
                Expires: 30 minutes
            </div>
        </div>

        <!-- Bottom Actions -->
        <div class="bottom-actions">
            <a href="{{ url()->previous() }}" class="action-btn">
                Back to Dashboard
            </a>
            <button onclick="window.location.reload()" class="action-btn">
                Generate New Code
            </button>
        </div>

    </div>
</div>

<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.7/html5-qrcode.min.js"></script>

<style>
body{
    font-family:'Inter',sans-serif;
    background:#0b0a1e;
    color:#e0e0e0;
    margin:0;
}
.container{
    max-width:1000px;
    margin:auto;
    padding:24px;
}

/* Header */
.qr-header{
    text-align:center;
    margin-bottom:32px;
}
.qr-header h1{
    font-size:32px;
    font-weight:700;
    margin-bottom:8px;
    color:#a78bfa;
}
#current-date-time{
    font-size:14px;
    color:#c4b5fd;
}

/* Stats */
.stats-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(150px,1fr));
    gap:16px;
    margin-bottom:32px;
}
.stat-card{
    background:#1f1b2e;
    padding:16px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 4px 12px rgba(0,0,0,0.5);
}
.stat-card span{
    display:block;
    color:#a1a1aa;
    margin-bottom:4px;
    font-weight:500;
}
.stat-card strong{
    font-size:20px;
    font-weight:700;
    color:#e0e0e0;
}

/* QR Card */
.qr-card{
    background:#1f1b2e;
    padding:24px;
    border-radius:16px;
    text-align:center;
    box-shadow:0 6px 20px rgba(124,58,237,0.5);
    margin-bottom:32px;
}
.qr-code svg{
    width:300px;
    height:300px;
    margin-bottom:16px;
    background:white;
    padding:15px;
    border-radius:12px;
    box-shadow:0 0 20px #a78bfa;
    animation: glow 2s infinite alternate;
}
@keyframes glow {
    0% { box-shadow:0 0 20px #a78bfa; }
    100% { box-shadow:0 0 35px #7c3aed; }
}
.qr-instruction{
    color:#c4b5fd;
    margin-bottom:16px;
}
.qr-actions button{
    background:#7c3aed;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:12px;
    cursor:pointer;
    transition:0.3s;
}
.qr-actions button:hover{
    background:#a78bfa;
    transform:scale(1.05);
}
.scanner-result{
    margin-top:10px;
    font-weight:bold;
    color:#a78bfa;
}

/* Bottom */
.bottom-actions{
    display:flex;
    justify-content:center;
    gap:16px;
    flex-wrap:wrap;
}
.action-btn{
    background:#10b981;
    color:white;
    padding:12px 24px;
    border-radius:10px;
    text-decoration:none;
    font-weight:600;
    border:none;
    cursor:pointer;
    transition:0.3s;
}
.action-btn:hover{
    background:#059669;
}

@media(max-width:768px){
    .stats-grid{grid-template-columns:1fr;}
    .qr-code svg{width:250px;height:250px;}
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function(){

    /* ===== Time & Date ===== */
    function getTime(){ return new Date(); }
    function formatTime(d){
        let h = d.getHours(), m = d.getMinutes(), a = h>=12?'PM':'AM';
        h=h%12||12;
        return `${h.toString().padStart(2,'0')}:${m.toString().padStart(2,'0')} ${a}`;
    }
    function formatDate(d){
        return d.toLocaleDateString('en-US',{weekday:'short',month:'short',day:'2-digit',year:'numeric'});
    }
    function updateTime(){
        const t = getTime();
        document.getElementById('current-date-time').textContent = `${formatDate(t)} • ${formatTime(t)}`;
        document.getElementById('generated-time').textContent = formatTime(t);
    }
    updateTime();
    setInterval(updateTime,1000);

    /* ===== QR Timer 30 Minutes ===== */
    let total = 30*60; // 30 minutes in seconds
    const expiry=document.getElementById('expiry-timer');
    function updateTimer(){
        if(total<=0){ expiry.textContent='00:00'; alert('QR Code Expired!'); return; }
        let m=Math.floor(total/60), s=total%60;
        expiry.textContent=`${m.toString().padStart(2,'0')}:${s.toString().padStart(2,'0')}`;
        total--;
    }
    updateTimer();
    setInterval(updateTimer,1000);

    /* ===== QR Validation ===== */
    const scannerBtn = document.getElementById('openScannerBtn');
    const qrResult = document.getElementById('qr-result');
    const validUrl = "{{ $url }}";

    scannerBtn.addEventListener('click', ()=>{
        const html5QrCode = new Html5Qrcode("qr-frame");
        html5QrCode.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: 250 },
            (decodedText)=>{
                if(decodedText === validUrl){
                    qrResult.textContent = "✅ QR Code Valid! Redirecting...";
                    html5QrCode.stop();
                    setTimeout(()=>{ window.location.href = decodedText; },1000);
                } else {
                    qrResult.textContent = "❌ Invalid QR Code!";
                }
            },
            (errorMessage)=>{
                // ignore scan errors
            }
        ).catch(err=>{
            qrResult.textContent = "Camera Error: "+err;
        });
    });
});
</script>
@endsection