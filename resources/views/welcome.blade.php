<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Professional QR Attendance System for educational institutions. Streamline attendance tracking with cutting-edge technology.">
    
    <title>QR Attendance Pro | Digital Campus Solution</title>

    <!-- Preconnect & Preload -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    
    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:600,700,800" rel="stylesheet" />
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    <style>
        :root {
            --primary: #8b5cf6;
            --primary-dark: #7c3aed;
            --primary-light: #a78bfa;
            --secondary: #0f172a;
            --accent: #f59e0b;
            --light: #f8fafc;
            --dark: #1e293b;
            --gray: #94a3b8;
            --gray-light: #334155;
            --success: #10b981;
            --warning: #f59e0b;
            --shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
            --shadow-lg: 0 20px 40px -10px rgba(0, 0, 0, 0.4);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --radius: 12px;
            --gradient-bg: linear-gradient(135deg, #1e1b4b 0%, #0f172a 50%, #000000 100%);
            --gradient-primary: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 50%, #6d28d9 100%);
            --gradient-card: linear-gradient(145deg, rgba(30, 27, 75, 0.8), rgba(15, 23, 42, 0.9));
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #e2e8f0;
            background: var(--gradient-bg);
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, h4 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            line-height: 1.2;
            color: #ffffff;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(139, 92, 246, 0.2);
            z-index: 1000;
            padding: 20px 0;
            transition: var(--transition);
        }

        .navbar.scrolled {
            background: rgba(15, 23, 42, 0.95);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
        }

        .logo-text {
            font-size: 24px;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 32px;
            align-items: center;
        }

        .nav-link {
            color: var(--gray);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
        }

        .nav-link:hover {
            color: var(--primary-light);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-primary);
            transition: var(--transition);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-actions {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .btn {
            padding: 12px 28px;
            border-radius: var(--radius);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 2px solid transparent;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
        }

        .btn-outline {
            border-color: var(--primary);
            color: var(--primary);
            background: transparent;
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
        }

        .btn-sm {
            padding: 8px 20px;
            font-size: 14px;
        }

        /* Hero Section */
        .hero {
            padding: 180px 0 120px;
            position: relative;
            overflow: hidden;
            background: radial-gradient(circle at 20% 50%, rgba(139, 92, 246, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(124, 58, 237, 0.1) 0%, transparent 50%),
                        var(--gradient-bg);
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%238b5cf6' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 24px;
            background: linear-gradient(135deg, #ffffff 0%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 4px 20px rgba(139, 92, 246, 0.2);
        }

        .hero-content p {
            font-size: 1.2rem;
            color: #cbd5e1;
            margin-bottom: 32px;
            max-width: 500px;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            margin-top: 48px;
        }

        .stat {
            text-align: center;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: block;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero-visual {
            position: relative;
        }

        .dashboard-preview {
            background: var(--gradient-card);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(139, 92, 246, 0.3);
            border-radius: 24px;
            padding: 24px;
            box-shadow: var(--shadow-lg);
            transform: rotate(3deg);
        }

        .dashboard-header {
            height: 20px;
            background: rgba(139, 92, 246, 0.2);
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .dashboard-item {
            height: 80px;
            background: rgba(139, 92, 246, 0.1);
            border-radius: 16px;
            border: 1px solid rgba(139, 92, 246, 0.2);
        }

        .dashboard-item:nth-child(1) {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.3), rgba(124, 58, 237, 0.5));
        }

        .dashboard-item:nth-child(2) {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.3), rgba(109, 40, 217, 0.5));
        }

        .qr-preview {
            position: absolute;
            bottom: -30px;
            right: -30px;
            background: var(--gradient-card);
            backdrop-filter: blur(20px);
            padding: 20px;
            border-radius: 20px;
            box-shadow: var(--shadow-lg);
            transform: rotate(-5deg);
            border: 1px solid rgba(139, 92, 246, 0.3);
        }

        .qr-code {
            width: 120px;
            height: 120px;
            background: conic-gradient(at 50% 50%, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 16px;
            animation: pulse 4s infinite alternate;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(139, 92, 246, 0.4);
            }
            100% {
                box-shadow: 0 0 0 20px rgba(139, 92, 246, 0);
            }
        }

        /* Features */
        .section {
            padding: 100px 0;
            position: relative;
        }

        .section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
        }

        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 60px;
            position: relative;
            z-index: 1;
        }

        .section-title {
            font-size: 2.5rem;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #ffffff 0%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-subtitle {
            color: var(--gray);
            font-size: 1.1rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .feature-card {
            background: var(--gradient-card);
            backdrop-filter: blur(20px);
            padding: 40px 32px;
            border-radius: var(--radius);
            border: 1px solid rgba(139, 92, 246, 0.2);
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: var(--shadow-lg);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: var(--gradient-primary);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            color: white;
            font-size: 28px;
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
        }

        .feature-title {
            font-size: 1.3rem;
            margin-bottom: 12px;
            color: #ffffff;
        }

        .feature-description {
            color: #cbd5e1;
            margin-bottom: 20px;
        }

        /* How It Works */
        .how-it-works {
            background: radial-gradient(circle at 50% 50%, rgba(30, 27, 75, 0.5) 0%, transparent 70%),
                        var(--gradient-bg);
        }

        .steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            max-width: 900px;
            margin: 0 auto;
        }

        .steps::before {
            content: '';
            position: absolute;
            top: 40px;
            left: 100px;
            right: 100px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            z-index: 1;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 2;
            flex: 1;
        }

        .step-number {
            width: 80px;
            height: 80px;
            background: var(--gradient-card);
            backdrop-filter: blur(10px);
            border: 2px solid var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 800;
            color: var(--primary);
            margin: 0 auto 20px;
            position: relative;
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
        }

        .step-content {
            padding: 0 20px;
        }

        .step-title {
            font-size: 1.2rem;
            margin-bottom: 8px;
            color: #ffffff;
        }

        .step-description {
            color: #cbd5e1;
        }

        /* CTA */
        .cta {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(15, 23, 42, 0.8));
            border: 1px solid rgba(139, 92, 246, 0.3);
            color: white;
            padding: 80px 0;
            text-align: center;
            border-radius: 24px;
            margin: 0 24px;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            right: -50%;
            bottom: -50%;
            background: conic-gradient(from 0deg, transparent, var(--primary), transparent);
            animation: rotate 10s linear infinite;
            z-index: 1;
        }

        .cta > * {
            position: relative;
            z-index: 2;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .cta h2 {
            font-size: 2.5rem;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #ffffff 0%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .cta p {
            font-size: 1.1rem;
            color: #cbd5e1;
            max-width: 600px;
            margin: 0 auto 40px;
        }

        /* Footer */
        .footer {
            background: linear-gradient(180deg, #0f172a 0%, #000000 100%);
            color: white;
            padding: 80px 0 40px;
            border-top: 1px solid rgba(139, 92, 246, 0.2);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 60px;
        }

        .footer-column h3 {
            font-size: 1.2rem;
            margin-bottom: 24px;
            color: #ffffff;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--primary-light);
        }

        .copyright {
            text-align: center;
            padding-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #64748b;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 16px 0;
            }
            
            .nav-links {
                display: none;
            }
            
            .hero {
                padding: 140px 0 80px;
            }
            
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .steps {
                flex-direction: column;
                gap: 40px;
            }
            
            .steps::before {
                display: none;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .delay-1 {
            animation-delay: 0.2s;
        }

        .delay-2 {
            animation-delay: 0.4s;
        }

        .delay-3 {
            animation-delay: 0.6s;
        }

        /* Floating elements */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 0;
        }

        .floating-element {
            position: absolute;
            background: var(--gradient-primary);
            border-radius: 50%;
            opacity: 0.1;
            filter: blur(40px);
        }

        .float-1 {
            width: 300px;
            height: 300px;
            top: 10%;
            left: 10%;
            animation: float 15s infinite ease-in-out;
        }

        .float-2 {
            width: 200px;
            height: 200px;
            bottom: 20%;
            right: 10%;
            animation: float 20s infinite ease-in-out reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(180deg); }
        }
    </style>
</head>
<body>

    <!-- Floating Background Elements -->
    <div class="floating-elements">
        <div class="floating-element float-1"></div>
        <div class="floating-element float-2"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <a href="/" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-qrcode"></i>
                </div>
                <span class="logo-text">SA.System </span>
            </a>
            
            <div class="nav-links">
                <a href="#features" class="nav-link">Features</a>
                <a href="#how-it-works" class="nav-link">How It Works</a>
                <a href="#contact" class="nav-link">Contact</a>
            </div>
            
            <div class="nav-actions">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Sign In</a>
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Get Started</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content animate">
                    <h1>Transform Attendance Tracking with QR Technology</h1>
                    <p>A professional dark theme solution for educational institutions to streamline attendance management with cutting-edge QR code technology.</p>
                    
                    <div class="nav-actions">
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fas fa-rocket"></i> Start Free Trial
                        </a>
                        <a href="#features" class="btn btn-outline">
                            <i class="fas fa-play-circle"></i> Watch Demo
                        </a>
                    </div>
                    
                    <div class="hero-stats">
                        <div class="stat">
                            <span class="stat-value">99.8%</span>
                            <span class="stat-label">Accuracy</span>
                        </div>
                        <div class="stat">
                            <span class="stat-value">2.5K+</span>
                            <span class="stat-label">Institutions</span>
                        </div>
                        <div class="stat">
                            <span class="stat-value">85%</span>
                            <span class="stat-label">Time Saved</span>
                        </div>
                    </div>
                </div>
                
                <div class="hero-visual animate delay-1">
                    <div class="dashboard-preview">
                        <div class="dashboard-header"></div>
                        <div class="dashboard-grid">
                            <div class="dashboard-item"></div>
                            <div class="dashboard-item"></div>
                            <div class="dashboard-item"></div>
                            <div class="dashboard-item"></div>
                        </div>
                    </div>
                    <div class="qr-preview">
                        <div class="qr-code"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section" id="features">
        <div class="container">
            <div class="section-header animate">
                <h2 class="section-title">Powerful Features for Modern Education</h2>
                <p class="section-subtitle">Everything you need to manage attendance efficiently and effectively</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card animate delay-1">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 class="feature-title">Instant Scanning</h3>
                    <p class="feature-description">Scan QR codes in milliseconds with our optimized mobile and web applications.</p>
                    <a href="#features" class="nav-link">Learn more →</a>
                </div>
                
                <div class="feature-card animate delay-2">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">Advanced Security</h3>
                    <p class="feature-description">End-to-end encryption and secure authentication to protect sensitive data.</p>
                    <a href="#features" class="nav-link">Learn more →</a>
                </div>
                
                <div class="feature-card animate delay-3">
                    <div class="feature-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h3 class="feature-title">Real-time Analytics</h3>
                    <p class="feature-description">Comprehensive dashboards and reports to track attendance patterns and trends.</p>
                    <a href="#features" class="nav-link">Learn more →</a>
                </div>
                
                <div class="feature-card animate">
                    <div class="feature-icon">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <h3 class="feature-title">Automatic Sync</h3>
                    <p class="feature-description">Real-time synchronization across all devices and platforms.</p>
                    <a href="#features" class="nav-link">Learn more →</a>
                </div>
                
                <div class="feature-card animate delay-1">
                    <div class="feature-icon">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h3 class="feature-title">Role Management</h3>
                    <p class="feature-description">Granular permissions for students, lecturers, and administrators.</p>
                    <a href="#features" class="nav-link">Learn more →</a>
                </div>
                
                <div class="feature-card animate delay-2">
                    <div class="feature-icon">
                        <i class="fas fa-file-export"></i>
                    </div>
                    <h3 class="feature-title">Export Data</h3>
                    <p class="feature-description">Export attendance records in PDF, Excel, and CSV formats.</p>
                    <a href="#features" class="nav-link">Learn more →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="section how-it-works" id="how-it-works">
        <div class="container">
            <div class="section-header animate">
                <h2 class="section-title">Simple & Effective Process</h2>
                <p class="section-subtitle">Get started in just three easy steps</p>
            </div>
            
            <div class="steps">
                <div class="step animate">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3 class="step-title">Generate QR Code</h3>
                        <p class="step-description">Create unique QR codes for each class or session with one click.</p>
                    </div>
                </div>
                
                <div class="step animate delay-1">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3 class="step-title">Students Scan</h3>
                        <p class="step-description">Students scan the QR code using their mobile devices or campus kiosks.</p>
                    </div>
                </div>
                
                <div class="step animate delay-2">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3 class="step-title">Track & Analyze</h3>
                        <p class="step-description">Monitor attendance in real-time and generate detailed reports.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section">
        <div class="container">
            <div class="cta animate">
                <h2>Ready to Transform Your Attendance System?</h2>
                <p>Join thousands of educational institutions that trust QR Attendance Pro for their attendance management needs.</p>
                <div class="nav-actions" style="justify-content: center;">
                    <a href="{{ route('login') }}" class="btn btn-primary" style="background: white; color: var(--primary);">
                        <i class="fas fa-calendar-check"></i> Start Free Trial
                    </a>
                    <a href="#contact" class="btn btn-outline" style="border-color: white; color: white;">
                        <i class="fas fa-phone-alt"></i> Schedule Demo
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <a href="/" class="logo" style="margin-bottom: 24px;">
                        <div class="logo-icon">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <span class="logo-text">QR Attendance Pro</span>
                    </a>
                    <p style="color: #94a3b8; margin-bottom: 24px;">Professional attendance management solution for modern educational institutions.</p>
                    <div style="display: flex; gap: 16px;">
                        <a href="#" style="color: #94a3b8; font-size: 20px;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color: #94a3b8; font-size: 20px;"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="color: #94a3b8; font-size: 20px;"><i class="fab fa-linkedin"></i></a>
                        <a href="#" style="color: #94a3b8; font-size: 20px;"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Product</h3>
                    <ul class="footer-links">
                        <li><a href="#features">Features</a></li>
                        <li><a href="#how-it-works">How It Works</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Company</h3>
                    <ul class="footer-links">
                        <li><a href="#contact">About Us</a></li>
                        <li><a href="#contact">Careers</a></li>
                        <li><a href="#contact">Blog</a></li>
                        <li><a href="#contact">Press</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Support</h3>
                    <ul class="footer-links">
                        <li><a href="#contact">Help Center</a></li>
                        <li><a href="#contact">Documentation</a></li>
                        <li><a href="#contact">Contact Us</a></li>
                        <li><a href="#contact">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            
           
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        // Observe elements
        document.querySelectorAll('.section-header, .feature-card, .step, .cta').forEach(el => {
            observer.observe(el);
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Page load animation
        document.addEventListener('DOMContentLoaded', () => {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        });
    </script>

</body>
</html>