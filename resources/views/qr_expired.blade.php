<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QR Code Expired | Access Denied</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    /* Purple Theme Variables */
    :root {
        --primary-purple: #7C3AED;
        --purple-light: #8B5CF6;
        --purple-lighter: #A78BFA;
        --purple-dark: #6D28D9;
        --purple-darker: #5B21B6;
        
        --secondary-violet: #9333EA;
        --secondary-lavender: #A78BFA;
        --secondary-pink: #EC4899;
        --secondary-blue: #3B82F6;
        --secondary-red: #EF4444;
        --secondary-orange: #F59E0B;
        --secondary-yellow: #FBBF24;
        
        --bg-primary: #0F0B1F;
        --bg-secondary: #1A1730;
        --bg-card: rgba(34, 31, 63, 0.95);
        --bg-surface: rgba(42, 38, 72, 0.8);
        
        --text-primary: #FFFFFF;
        --text-secondary: #C7D2FE;
        --text-muted: #94A3B8;
        --text-accent: #A78BFA;
        
        --border-color: rgba(124, 58, 237, 0.2);
        --border-light: rgba(167, 139, 250, 0.1);
        
        --gradient-purple: linear-gradient(135deg, #7C3AED 0%, #9333EA 100%);
        --gradient-violet: linear-gradient(135deg, #9333EA 0%, #8B5CF6 100%);
        --gradient-red: linear-gradient(135deg, #EF4444 0%, #F87171 100%);
        --gradient-orange: linear-gradient(135deg, #F59E0B 0%, #FBBF24 100%);
        
        --shadow-sm: 0 1px 3px rgba(124, 58, 237, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(124, 58, 237, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(124, 58, 237, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(124, 58, 237, 0.2);
        
        --transition-fast: 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-base: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-slow: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * { 
        margin: 0; 
        padding: 0; 
        box-sizing: border-box; 
    }

    html, body {
        width: 100%;
        height: 100%;
        overflow: hidden;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: linear-gradient(135deg, #0F0B1F 0%, #1A1730 100%);
        color: var(--text-primary);
    }

    /* Animated Background */
    .background-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        pointer-events: none;
        overflow: hidden;
    }

    .purple-blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(120px);
        opacity: 0.15;
        animation-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }

    .blob-1 {
        width: 800px;
        height: 800px;
        background: var(--primary-purple);
        top: -400px;
        right: -300px;
        animation: float-blob 30s ease-in-out infinite;
    }

    .blob-2 {
        width: 600px;
        height: 600px;
        background: var(--secondary-violet);
        bottom: -200px;
        left: -200px;
        animation: float-blob 35s ease-in-out infinite reverse;
    }

    .blob-3 {
        width: 400px;
        height: 400px;
        background: var(--secondary-pink);
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation: pulse-blob 20s ease-in-out infinite;
    }

    @keyframes float-blob {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(40px, -50px) rotate(120deg); opacity: 0.2; }
        66% { transform: translate(-30px, 40px) rotate(240deg); opacity: 0.1; }
    }

    @keyframes pulse-blob {
        0%, 100% { 
            transform: scale(1) translate(-50%, -50%);
            opacity: 0.15;
        }
        50% { 
            transform: scale(1.3) translate(-50%, -50%);
            opacity: 0.25;
        }
    }

    .floating-particles {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        pointer-events: none;
    }

    .particle {
        position: absolute;
        border-radius: 50%;
        animation: float-particle 20s infinite linear;
    }

    @keyframes float-particle {
        0% {
            transform: translateY(100vh) translateX(0) rotate(0deg);
            opacity: 0;
        }
        10% {
            opacity: 0.6;
        }
        90% {
            opacity: 0.6;
        }
        100% {
            transform: translateY(-100px) translateX(100px) rotate(360deg);
            opacity: 0;
        }
    }

    /* Main Container */
    .expired-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 2rem;
        position: relative;
        z-index: 1;
        animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Expired Card */
    .expired-card {
        background: var(--bg-card);
        backdrop-filter: blur(20px);
        border-radius: 28px;
        padding: 3.5rem 4rem;
        max-width: 800px;
        width: 100%;
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-xl);
        position: relative;
        overflow: hidden;
        text-align: center;
    }

    .expired-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: var(--gradient-red);
        animation: border-glow 2s ease-in-out infinite alternate;
    }

    @keyframes border-glow {
        0% {
            box-shadow: 0 0 10px rgba(239, 68, 68, 0.3);
        }
        100% {
            box-shadow: 0 0 25px rgba(239, 68, 68, 0.6);
        }
    }

    /* Warning Icon */
    .warning-icon-container {
        position: relative;
        margin: 0 auto 2.5rem;
        width: 160px;
        height: 160px;
    }

    .warning-icon-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: var(--gradient-red);
        border-radius: 50%;
        animation: pulse-red 2s ease-in-out infinite;
        box-shadow: 0 15px 40px rgba(239, 68, 68, 0.4);
    }

    @keyframes pulse-red {
        0%, 100% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.1);
            opacity: 0.9;
        }
    }

    .warning-icon {
        position: relative;
        z-index: 2;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 5rem;
        color: white;
        animation: shake-icon 0.8s ease-in-out infinite alternate;
    }

    @keyframes shake-icon {
        0% {
            transform: rotate(-10deg) scale(1);
        }
        100% {
            transform: rotate(10deg) scale(1.1);
        }
    }

    /* Header */
    .expired-header {
        margin-bottom: 1.5rem;
    }

    .expired-header h1 {
        font-size: 3.5rem;
        font-weight: 900;
        background: linear-gradient(135deg, #EF4444 0%, #F59E0B 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.75rem;
        line-height: 1.1;
    }

    .expired-header p {
        font-size: 1.25rem;
        color: var(--text-secondary);
        line-height: 1.6;
        max-width: 600px;
        margin: 0 auto;
    }

    .highlight {
        background: rgba(239, 68, 68, 0.15);
        color: #EF4444;
        padding: 0.25rem 0.75rem;
        border-radius: 8px;
        font-weight: 600;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    /* Details Box */
    .details-section {
        background: var(--bg-surface);
        border-radius: 20px;
        padding: 2rem;
        margin: 2.5rem 0;
        border: 1px solid var(--border-light);
        text-align: left;
        position: relative;
        overflow: hidden;
    }

    .details-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: var(--gradient-red);
    }

    .details-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .details-header i {
        font-size: 1.5rem;
        color: #EF4444;
        background: rgba(239, 68, 68, 0.1);
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .details-header h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .reasons-list {
        list-style: none;
    }

    .reason-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.25rem;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        transition: var(--transition-base);
    }

    .reason-item:hover {
        background: rgba(239, 68, 68, 0.05);
        border-color: rgba(239, 68, 68, 0.2);
        transform: translateX(5px);
    }

    .reason-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(239, 68, 68, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #EF4444;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .reason-content {
        flex: 1;
    }

    .reason-content p {
        color: var(--text-secondary);
        font-size: 1.05rem;
        line-height: 1.5;
    }

    /* Action Buttons */
    .actions-section {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .action-btn {
        padding: 1.25rem 2.5rem;
        border-radius: 16px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        transition: var(--transition-base);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-width: 200px;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .action-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.1);
        opacity: 0;
        transition: var(--transition-fast);
    }

    .action-btn:hover::before {
        opacity: 1;
    }

    .primary-btn {
        background: var(--gradient-purple);
        color: white;
        box-shadow: 0 10px 30px rgba(124, 58, 237, 0.3);
        border: none;
    }

    .primary-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(124, 58, 237, 0.4);
        color: white;
    }

    .secondary-btn {
        background: var(--bg-surface);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
    }

    .secondary-btn:hover {
        border-color: var(--purple-light);
        color: var(--purple-light);
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    /* Footer */
    .footer-note {
        color: var(--text-muted);
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-light);
    }

    .footer-note i {
        color: var(--purple-light);
    }

    /* Timer Animation */
    .timer-animation {
        position: absolute;
        bottom: -20px;
        right: -20px;
        width: 120px;
        height: 120px;
        pointer-events: none;
        opacity: 0.5;
    }

    .timer-circle {
        position: absolute;
        width: 100%;
        height: 100%;
        border: 3px dashed rgba(239, 68, 68, 0.3);
        border-radius: 50%;
        animation: rotate-clockwise 20s linear infinite;
    }

    @keyframes rotate-clockwise {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .expired-container {
            padding: 1rem;
        }
        
        .expired-card {
            padding: 2.5rem 2rem;
        }
        
        .expired-header h1 {
            font-size: 2.5rem;
        }
        
        .expired-header p {
            font-size: 1.1rem;
        }
        
        .warning-icon-container {
            width: 120px;
            height: 120px;
        }
        
        .warning-icon {
            font-size: 3.5rem;
        }
        
        .actions-section {
            flex-direction: column;
        }
        
        .action-btn {
            width: 100%;
            min-width: auto;
        }
        
        .details-section {
            padding: 1.5rem;
        }
        
        .details-header h3 {
            font-size: 1.25rem;
        }
        
        .reason-item {
            padding: 0.875rem;
        }
        
        .reason-content p {
            font-size: 0.95rem;
        }
        
        .timer-animation {
            width: 80px;
            height: 80px;
            right: -10px;
            bottom: -10px;
        }
    }

    @media (max-width: 480px) {
        .expired-card {
            padding: 2rem 1.5rem;
        }
        
        .expired-header h1 {
            font-size: 2rem;
        }
        
        .warning-icon-container {
            width: 100px;
            height: 100px;
        }
        
        .warning-icon {
            font-size: 2.5rem;
        }
        
        .footer-note {
            text-align: center;
            flex-direction: column;
            gap: 0.5rem;
        }
    }
</style>
</head>
<body>
    <!-- Animated Background -->
    <div class="background-container">
        <div class="purple-blob blob-1"></div>
        <div class="purple-blob blob-2"></div>
        <div class="purple-blob blob-3"></div>
        <div class="floating-particles" id="particles"></div>
    </div>

    <!-- Main Content -->
    <div class="expired-container">
        <div class="expired-card">
            <!-- Timer Animation -->
            <div class="timer-animation">
                <div class="timer-circle"></div>
            </div>

            <!-- Warning Icon -->
            <div class="warning-icon-container">
                <div class="warning-icon-bg"></div>
                <div class="warning-icon">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>

            <!-- Header -->
            <div class="expired-header">
                <h1>QR Code Expired</h1>
                <p>
                    The QR code you scanned is <span class="highlight">no longer valid</span> or has been 
                    <span class="highlight">used already</span>. Please request a new QR code from your instructor.
                </p>
            </div>

            <!-- Details Section -->
            <div class="details-section">
                <div class="details-header">
                    <i class="bi bi-info-circle-fill"></i>
                    <h3>Possible Reasons</h3>
                </div>
                <ul class="reasons-list">
                    <li class="reason-item">
                        <div class="reason-icon">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="reason-content">
                            <p>The QR code has exceeded its 5-minute validity period</p>
                        </div>
                    </li>
                    <li class="reason-item">
                        <div class="reason-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="reason-content">
                            <p>This QR code has already been used for attendance marking</p>
                        </div>
                    </li>
                    <li class="reason-item">
                        <div class="reason-icon">
                            <i class="bi bi-calendar-x"></i>
                        </div>
                        <div class="reason-content">
                            <p>The QR code was generated for a different class session</p>
                        </div>
                    </li>
                    <li class="reason-item">
                        <div class="reason-icon">
                            <i class="bi bi-shield-exclamation"></i>
                        </div>
                        <div class="reason-content">
                            <p>Security protocols require new QR codes for each session</p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="actions-section">
                <a href="/student/dashboard" class="action-btn primary-btn">
                    <i class="bi bi-house-door"></i>
                    Back to Dashboard
                </a>
                <a href="javascript:void(0)" onclick="window.location.reload()" class="action-btn secondary-btn">
                    <i class="bi bi-arrow-clockwise"></i>
                    Try Again
                </a>
            </div>

            <!-- Footer -->
            <div class="footer-note">
                <i class="bi bi-shield-check"></i>
                <span>QR codes expire after 5 minutes for security purposes</span>
                <span class="separator">•</span>
                <i class="bi bi-info-circle"></i>
                <span>Contact your lecturer for a new QR code</span>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create floating particles
            const particlesContainer = document.getElementById('particles');
            const particleColors = [
                'rgba(124, 58, 237, 0.3)',
                'rgba(147, 51, 234, 0.25)',
                'rgba(236, 72, 153, 0.2)',
                'rgba(239, 68, 68, 0.25)'
            ];
            
            for(let i = 0; i < 30; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                // Random position
                particle.style.left = Math.random() * 100 + 'vw';
                
                // Random size
                const size = Math.random() * 10 + 5;
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                
                // Random color
                particle.style.backgroundColor = particleColors[Math.floor(Math.random() * particleColors.length)];
                
                // Random opacity
                particle.style.opacity = Math.random() * 0.4 + 0.1;
                
                // Random animation delay and duration
                particle.style.animationDelay = Math.random() * 5 + 's';
                particle.style.animationDuration = Math.random() * 15 + 15 + 's';
                
                particlesContainer.appendChild(particle);
            }

            // Add click effect to buttons
            const buttons = document.querySelectorAll('.action-btn');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                });
            });

            // Add typing animation effect to header
            const headerText = document.querySelector('.expired-header h1');
            const originalText = headerText.textContent;
            headerText.textContent = '';
            
            let charIndex = 0;
            function typeWriter() {
                if (charIndex < originalText.length) {
                    headerText.textContent += originalText.charAt(charIndex);
                    charIndex++;
                    setTimeout(typeWriter, 50);
                }
            }
            
            // Start typing animation after a delay
            setTimeout(typeWriter, 300);

            // Add pulse effect to warning icon
            const warningIcon = document.querySelector('.warning-icon');
            setInterval(() => {
                warningIcon.style.animation = 'none';
                setTimeout(() => {
                    warningIcon.style.animation = 'shake-icon 0.8s ease-in-out infinite alternate';
                }, 10);
            }, 4000);

            // Add subtle background animation
            const blobs = document.querySelectorAll('.purple-blob');
            blobs.forEach((blob, index) => {
                setTimeout(() => {
                    blob.style.animation = 'none';
                    setTimeout(() => {
                        blob.style.animation = '';
                    }, 10);
                }, index * 1000);
            });

            // Auto redirect after 60 seconds
            setTimeout(() => {
                // Show notification before redirect
                const notification = document.createElement('div');
                notification.style.cssText = `
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    background: var(--bg-card);
                    border: 1px solid var(--border-color);
                    border-left: 4px solid var(--purple-light);
                    border-radius: 12px;
                    padding: 1rem 1.25rem;
                    display: flex;
                    align-items: center;
                    gap: 1rem;
                    z-index: 9999;
                    animation: slideInUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                    backdrop-filter: blur(10px);
                    box-shadow: var(--shadow-lg);
                `;
                notification.innerHTML = `
                    <div style="color: var(--purple-light); font-size: 1.25rem;">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <div>
                        <p style="font-size: 0.9rem; color: var(--text-primary); line-height: 1.4;">
                            Redirecting you to dashboard in 5 seconds...
                        </p>
                    </div>
                `;
                
                // Add animation keyframes
                if (!document.querySelector('#slideInUp')) {
                    const style = document.createElement('style');
                    style.id = 'slideInUp';
                    style.textContent = `
                        @keyframes slideInUp {
                            from {
                                opacity: 0;
                                transform: translateY(100%);
                            }
                            to {
                                opacity: 1;
                                transform: translateY(0);
                            }
                        }
                    `;
                    document.head.appendChild(style);
                }
                
                document.body.appendChild(notification);
                
                // Remove notification after 5 seconds
                setTimeout(() => {
                    notification.style.animation = 'slideInUp 0.3s cubic-bezier(0.4, 0, 0.2, 1) reverse';
                    setTimeout(() => {
                        if (notification.parentElement) {
                            notification.remove();
                        }
                        // Redirect to dashboard
                        window.location.href = '/student/dashboard';
                    }, 300);
                }, 5000);
            }, 60000); // 60 seconds
        });
    </script>
</body>
</html>