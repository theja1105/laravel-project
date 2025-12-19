<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Confirmed</title>
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* Purple Theme Variables */
        :root {
            --primary-purple: #7C3AED;
            --purple-light: #8B5CF6;
            --purple-lighter: #A78BFA;
            --purple-dark: #6D28D9;
            
            --secondary-violet: #9333EA;
            --secondary-green: #10B981;
            --secondary-blue: #3B82F6;
            --secondary-yellow: #F59E0B;
            
            --bg-primary: #0F0B1F;
            --bg-card: rgba(34, 31, 63, 0.95);
            
            --text-primary: #FFFFFF;
            --text-secondary: #C7D2FE;
            --text-muted: #94A3B8;
            
            --gradient-purple: linear-gradient(135deg, #7C3AED 0%, #9333EA 100%);
            --gradient-green: linear-gradient(135deg, #10B981 0%, #34D399 100%);
            --gradient-blue: linear-gradient(135deg, #3B82F6 0%, #60A5FA 100%);
            
            --shadow-lg: 0 20px 25px -5px rgba(124, 58, 237, 0.2);
        }

        /* Animated Background */
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #0F0B1F 0%, #1A1730 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }

        .background-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        .purple-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.15;
            animation-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }

        .blob-1 {
            width: 600px;
            height: 600px;
            background: var(--primary-purple);
            top: -200px;
            right: -200px;
            animation: float-blob 25s ease-in-out infinite;
        }

        .blob-2 {
            width: 500px;
            height: 500px;
            background: var(--secondary-violet);
            bottom: -150px;
            left: -100px;
            animation: float-blob 30s ease-in-out infinite reverse;
        }

        @keyframes float-blob {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -40px) rotate(120deg); opacity: 0.2; }
            66% { transform: translate(-20px, 30px) rotate(240deg); opacity: 0.1; }
        }

        .confetti {
            position: absolute;
            width: 10px;
            height: 20px;
            background: var(--primary-purple);
            opacity: 0.7;
            animation: confetti-fall 5s linear infinite;
        }

        @keyframes confetti-fall {
            0% {
                transform: translateY(-100vh) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }

        /* Custom SweetAlert Theme */
        .swal2-popup {
            background: var(--bg-card) !important;
            backdrop-filter: blur(20px) !important;
            border: 1px solid rgba(124, 58, 237, 0.2) !important;
            border-radius: 28px !important;
            padding: 3rem !important;
            color: var(--text-primary) !important;
            font-family: 'Inter', sans-serif !important;
            max-width: 500px !important;
            box-shadow: var(--shadow-lg) !important;
            position: relative !important;
            overflow: hidden !important;
        }

        .swal2-popup::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--gradient-green);
            z-index: 1;
        }

        .swal2-title {
            color: var(--text-primary) !important;
            font-size: 2.5rem !important;
            font-weight: 800 !important;
            margin-bottom: 1.5rem !important;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            background: linear-gradient(135deg, var(--text-primary) 0%, var(--purple-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .swal2-html-container {
            color: var(--text-secondary) !important;
            font-size: 1.1rem !important;
            line-height: 1.6 !important;
            padding: 0 !important;
            margin-top: 0 !important;
        }

        .confirmation-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem 0;
            border: 1px solid rgba(124, 58, 237, 0.1);
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(124, 58, 237, 0.1);
        }

        .student-avatar {
            width: 64px;
            height: 64px;
            background: var(--gradient-purple);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            font-weight: 700;
            color: white;
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
        }

        .student-details h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .student-details p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .attendance-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .detail-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .detail-value {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(16, 185, 129, 0.15);
            color: #10B981;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .confirmation-id {
            background: rgba(124, 58, 237, 0.1);
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-family: 'SF Mono', monospace;
            font-size: 1rem;
            color: var(--purple-light);
            font-weight: 600;
            text-align: center;
            letter-spacing: 1px;
            border: 1px solid rgba(124, 58, 237, 0.2);
        }

        .swal2-confirm {
            background: var(--gradient-purple) !important;
            color: white !important;
            font-weight: 600 !important;
            font-size: 1rem !important;
            border-radius: 14px !important;
            padding: 1rem 2rem !important;
            border: none !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            margin-top: 1.5rem !important;
            box-shadow: 0 10px 25px rgba(124, 58, 237, 0.3) !important;
        }

        .swal2-confirm:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 15px 35px rgba(124, 58, 237, 0.4) !important;
        }

        .swal2-confirm:focus {
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.3) !important;
        }

        .timer-progress {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            overflow: hidden;
            margin-top: 1.5rem;
        }

        .timer-fill {
            height: 100%;
            background: var(--gradient-green);
            border-radius: 3px;
            width: 100%;
            transition: width 1s linear;
        }

        .timer-text {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }

        .success-icon {
            position: relative;
            width: 100px;
            height: 100px;
            margin: 0 auto 2rem;
        }

        .success-circle {
            position: absolute;
            width: 100%;
            height: 100%;
            background: var(--gradient-green);
            border-radius: 50%;
            opacity: 0.2;
            animation: pulse-circle 2s ease-in-out infinite;
        }

        .checkmark {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            color: white;
            animation: scale-check 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) 0.5s both;
        }

        @keyframes pulse-circle {
            0%, 100% {
                transform: scale(1);
                opacity: 0.2;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.3;
            }
        }

        @keyframes scale-check {
            0% {
                transform: scale(0);
            }
            100% {
                transform: scale(1);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .swal2-popup {
                padding: 2rem !important;
                margin: 1rem !important;
            }
            
            .swal2-title {
                font-size: 2rem !important;
            }
            
            .student-info {
                flex-direction: column;
                text-align: center;
            }
            
            .attendance-details {
                grid-template-columns: 1fr;
            }
            
            .confirmation-card {
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .swal2-popup {
                padding: 1.5rem !important;
            }
            
            .swal2-title {
                font-size: 1.75rem !important;
            }
            
            .student-avatar {
                width: 56px;
                height: 56px;
                font-size: 1.5rem;
            }
            
            .success-icon {
                width: 80px;
                height: 80px;
            }
            
            .checkmark {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="background-container">
        <div class="purple-blob blob-1"></div>
        <div class="purple-blob blob-2"></div>
        <div id="confetti-container"></div>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.onload = function() {
            // Create confetti
            const confettiContainer = document.getElementById('confetti-container');
            const colors = ['#7C3AED', '#8B5CF6', '#A78BFA', '#9333EA', '#EC4899'];
            
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.width = Math.random() * 8 + 4 + 'px';
                confetti.style.height = Math.random() * 15 + 10 + 'px';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animationDelay = Math.random() * 5 + 's';
                confetti.style.animationDuration = Math.random() * 3 + 3 + 's';
                confettiContainer.appendChild(confetti);
            }

            // Generate random confirmation ID
            const confirmationId = 'ATT-' + Math.random().toString(36).substring(2, 10).toUpperCase();
            
            // Get current time
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
            const dateString = now.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            // Show confirmation modal
            Swal.fire({
                html: `
                    <div class="success-icon">
                        <div class="success-circle"></div>
                        <div class="checkmark">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                    </div>
                    
                    <div class="confirmation-card">
                        <div class="student-info">
                            <div class="student-avatar">
                                {{ substr($student->name, 0, 1) }}
                            </div>
                            <div class="student-details">
                                <h3>{{ $student->name }}</h3>
                                <p>{{ $student->student_id }}</p>
                            </div>
                        </div>
                        
                        <div class="attendance-details">
                            <div class="detail-item">
                                <span class="detail-label">Status</span>
                                <span class="status-badge">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Present
                                </span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Date</span>
                                <span class="detail-value">${dateString}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Time</span>
                                <span class="detail-value">${timeString}</span>
                            </div>
                        </div>
                        
                        <div class="confirmation-id">
                            ${confirmationId}
                        </div>
                    </div>
                    
                    <div class="timer-progress">
                        <div class="timer-fill" id="timer-fill"></div>
                    </div>
                    <div class="timer-text">Auto-redirecting in <span id="countdown">10</span> seconds</div>
                `,
                showConfirmButton: true,
                confirmButtonText: '<i class="bi bi-house-door"></i> Go to Dashboard',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showCloseButton: false,
                showLoaderOnConfirm: false,
                customClass: {
                    container: 'attendance-confirmed-container'
                },
                didOpen: () => {
                    // Start countdown timer
                    let seconds = 10;
                    const countdownElement = document.getElementById('countdown');
                    const timerFill = document.getElementById('timer-fill');
                    
                    const countdownInterval = setInterval(() => {
                        seconds--;
                        countdownElement.textContent = seconds;
                        timerFill.style.width = `${seconds * 10}%`;
                        
                        if (seconds <= 0) {
                            clearInterval(countdownInterval);
                            window.location.href = "/student/dashboard";
                        }
                    }, 1000);
                    
                    // Add click handler to button
                    document.querySelector('.swal2-confirm').addEventListener('click', () => {
                        clearInterval(countdownInterval);
                    });
                    
                    // Add keyboard shortcut (Enter)
                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter') {
                            clearInterval(countdownInterval);
                            window.location.href = "/student/dashboard";
                        }
                    });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "/student/dashboard";
                }
            });

            // Play success sound
            try {
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                
                oscillator.frequency.value = 523.25; // C5
                oscillator.type = 'sine';
                
                gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 1);
                
                oscillator.start();
                oscillator.stop(audioContext.currentTime + 1);
            } catch (e) {
                console.log('Audio not supported');
            }
        }
    </script>
</body>
</html>