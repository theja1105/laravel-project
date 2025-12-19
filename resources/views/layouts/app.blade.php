<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SA.System | @yield('title', 'Student Attendance System')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* University Theme */
        :root {
            --siba-primary: #2c5282;
            --siba-secondary: #38a169;
            --siba-accent: #4299e1;
            --siba-light: #f7fafc;
            --siba-dark: #1a365d;
            --siba-border: #e2e8f0;
            --siba-text: #2d3748;
            --siba-gray: #718096;
            --success-color: #38a169;
            --warning-color: #ed8936;
            --error-color: #e53e3e;
            --gradient-primary: linear-gradient(135deg, #2c5282 0%, #4299e1 100%);
            --gradient-success: linear-gradient(135deg, #38a169 0%, #48bb78 100%);
            --gradient-admin: linear-gradient(135deg, #442c82 0%, #5c42e1 100%);
            --gradient-lecturer: linear-gradient(135deg, #2c5282 0%, #4299e1 100%);
            --gradient-student: linear-gradient(135deg, #38a169 0%, #48bb78 100%);
            --logout-gradient: linear-gradient(135deg, #e53e3e 0%, #f56565 100%);
        }

        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            color: var(--siba-text);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background */
        .main-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            opacity: 0.3;
        }

        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(66, 153, 225, 0.1) 0%, rgba(66, 153, 225, 0) 70%);
            animation: floatShape 20s infinite linear;
        }

        .floating-shape:nth-child(1) {
            width: 300px;
            height: 300px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            width: 200px;
            height: 200px;
            top: 60%;
            right: 10%;
            animation-delay: 5s;
            background: radial-gradient(circle, rgba(56, 161, 105, 0.1) 0%, rgba(56, 161, 105, 0) 70%);
        }

        .floating-shape:nth-child(3) {
            width: 150px;
            height: 150px;
            bottom: 20%;
            left: 20%;
            animation-delay: 10s;
            background: radial-gradient(circle, rgba(237, 137, 54, 0.1) 0%, rgba(237, 137, 54, 0) 70%);
        }

        @keyframes floatShape {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.3;
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
                opacity: 0.5;
            }
        }

        /* Main Navigation Bar */
        .main-navbar {
            background: white;
            box-shadow: 0 4px 30px rgba(44, 82, 130, 0.15);
            border-bottom: 3px solid transparent;
            border-image: var(--gradient-primary);
            border-image-slice: 1;
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 0 40px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            animation: slideDown 0.5s ease-out;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Logo and Brand Section */
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo-container {
            width: 60px;
            height: 60px;
            background: var(--gradient-admin);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(89, 56, 161, 0.3);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .logo-container:hover {
            transform: scale(1.05) rotate(5deg);
            box-shadow: 0 12px 35px rgba(89, 56, 161, 0.4);
        }

        .logo-container::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, 
                transparent 30%, 
                rgba(255,255,255,0.2) 50%, 
                transparent 70%);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .logo-icon {
            font-size: 28px;
            color: white;
            z-index: 1;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .main-title {
            font-size: 24px;
            font-weight: 900;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
            line-height: 1.2;
            position: relative;
            display: inline-block;
        }

        .main-title::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--gradient-primary);
            border-radius: 2px;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .main-title:hover::after {
            transform: scaleX(1);
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--siba-gray);
            font-weight: 500;
            margin-top: 2px;
            letter-spacing: 0.5px;
        }

        /* Navigation Links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
            margin: 0 40px;
            flex: 1;
            justify-content: center;
        }

        .nav-item {
            position: relative;
            text-decoration: none;
            color: var(--siba-text);
            font-weight: 600;
            font-size: 15px;
            padding: 10px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .nav-item:hover {
            background: #f7fafc;
            color: var(--siba-accent);
            transform: translateY(-2px);
        }

        .nav-item.active {
            background: var(--gradient-admin);
            color: white;
            box-shadow: 0 4px 15px rgba(89, 56, 161, 0.2);
        }

        .nav-item.active:hover {
            background: var(--gradient-admin);
            color: white;
        }

        .nav-item i {
            font-size: 16px;
        }

        .nav-badge {
            background: var(--error-color);
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
            min-width: 20px;
            text-align: center;
        }

        /* Mobile Navigation Toggle */
        .mobile-nav-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--siba-dark);
            font-size: 24px;
            cursor: pointer;
            padding: 8px;
        }

        /* User Info Section */
        .user-info-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        /* Logout Button */
        .logout-container {
            display: flex;
            align-items: center;
        }

        .logout-btn {
            padding: 10px 24px;
            background: var(--logout-gradient);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(229, 62, 62, 0.2);
            position: relative;
            overflow: hidden;
        }

        .logout-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.3), 
                transparent);
            transition: left 0.5s ease;
        }

        .logout-btn:hover::before {
            left: 100%;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(229, 62, 62, 0.3);
        }

        .logout-btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 15px rgba(229, 62, 62, 0.2);
        }

        .logout-btn i {
            font-size: 16px;
        }

        .logout-btn span {
            display: inline-block;
        }

        /* Mobile Logout Button */
        .mobile-logout-btn {
            display: none;
            padding: 12px 24px;
            background: var(--logout-gradient);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            width: 100%;
            margin-top: 15px;
            transition: all 0.3s ease;
        }

        .mobile-logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(229, 62, 62, 0.3);
        }

        /* User Dropdown Styles */
        .user-dropdown {
            position: relative;
            z-index: 1000;
        }

        .user-trigger {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border: 1px solid var(--siba-border);
            border-radius: 18px;
            padding: 8px 16px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-width: 220px;
        }

        .user-trigger:hover {
            background: #f7fafc;
            border-color: var(--siba-accent);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(44, 82, 130, 0.1);
        }

        .user-avatar {
            position: relative;
            width: 42px;
            height: 42px;
        }

        .avatar-placeholder {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: var(--gradient-admin);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            box-shadow: 0 4px 15px rgba(89, 56, 161, 0.3);
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .status-indicator {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #10b981;
            border: 2px solid white;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .user-details {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            flex: 1;
        }

        .user-name {
            font-weight: 700;
            font-size: 14px;
            color: var(--siba-dark);
            line-height: 1.2;
        }

        .user-email {
            font-size: 12px;
            color: var(--siba-gray);
            line-height: 1.2;
        }

        .dropdown-icon {
            color: var(--siba-gray);
            font-size: 14px;
            transition: transform 0.3s ease;
        }

        .user-dropdown.active .dropdown-icon {
            transform: rotate(180deg);
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            min-width: 280px;
            background: white;
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid var(--siba-border);
            box-shadow: 0 25px 50px -12px rgba(44, 82, 130, 0.15);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1001;
            overflow: hidden;
        }

        .user-dropdown.active .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 20px;
            border-bottom: 1px solid var(--siba-border);
            background: #f7fafc;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }

        .role-badge.admin {
            background: var(--gradient-admin);
            color: white;
            border: 1px solid rgba(89, 56, 161, 0.4);
        }

        .role-badge i {
            font-size: 14px;
        }

        .badge-glow {
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: glowSlide 3s infinite;
        }

        @keyframes glowSlide {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .dropdown-body {
            padding: 12px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 12px;
            color: var(--siba-text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }

        .dropdown-item:hover {
            background: #f7fafc;
            color: var(--siba-dark);
            transform: translateX(5px);
        }

        .dropdown-item i {
            font-size: 16px;
            color: var(--siba-gray);
            width: 20px;
        }

        .dropdown-item:hover i {
            color: var(--siba-accent);
        }

        .notification-count {
            margin-left: auto;
            background: var(--error-color);
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
            min-width: 20px;
            text-align: center;
        }

        .dropdown-divider {
            height: 1px;
            background: var(--siba-border);
            margin: 8px 16px;
        }

        /* Main Content Container */
        .main-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 40px;
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Alert Messages */
        .alert-container {
            margin-bottom: 30px;
        }

        .alert-message {
            padding: 20px 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideInRight 0.5s ease-out;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            border: none;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-message::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 6px;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(56, 161, 105, 0.1) 0%, rgba(72, 187, 120, 0.1) 100%);
            border: 2px solid rgba(56, 161, 105, 0.2);
        }

        .alert-success::before {
            background: var(--gradient-success);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(229, 62, 62, 0.1) 0%, rgba(245, 101, 101, 0.1) 100%);
            border: 2px solid rgba(229, 62, 62, 0.2);
        }

        .alert-danger::before {
            background: var(--logout-gradient);
        }

        .alert-icon {
            font-size: 24px;
            flex-shrink: 0;
        }

        .alert-success .alert-icon {
            color: var(--success-color);
        }

        .alert-danger .alert-icon {
            color: var(--error-color);
        }

        .alert-content {
            flex: 1;
        }

        .alert-title {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 5px;
            color: var(--siba-dark);
        }

        .alert-text {
            font-size: 14px;
            color: var(--siba-text);
            line-height: 1.5;
        }

        .alert-close {
            background: none;
            border: none;
            color: var(--siba-gray);
            font-size: 20px;
            cursor: pointer;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.3s ease;
        }

        .alert-close:hover {
            color: var(--siba-dark);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .nav-links {
                gap: 15px;
                margin: 0 20px;
            }
            
            .nav-item {
                padding: 10px 15px;
                font-size: 14px;
            }
        }

        @media (max-width: 1024px) {
            .main-navbar {
                padding: 0 25px;
                height: 70px;
            }
            
            .nav-links {
                display: none;
            }
            
            .mobile-nav-toggle {
                display: block;
                order: 1;
            }
            
            .nav-brand {
                order: 2;
                flex: 1;
                justify-content: center;
            }
            
            .user-info-section {
                order: 3;
            }
            
            .main-container {
                padding: 0 25px;
            }
            
            .main-title {
                font-size: 20px;
            }
            
            .logo-container {
                width: 50px;
                height: 50px;
            }
            
            .user-trigger {
                min-width: 200px;
            }
        }

        @media (max-width: 768px) {
            .main-navbar {
                padding: 0 20px;
                flex-wrap: wrap;
                height: auto;
                padding: 15px 20px;
                gap: 15px;
            }
            
            .mobile-nav-toggle {
                font-size: 22px;
            }
            
            .nav-brand {
                width: auto;
                order: 2;
                flex: none;
            }
            
            .user-info-section {
                width: 100%;
                order: 4;
                margin-top: 15px;
                justify-content: space-between;
            }
            
            .logout-btn span {
                display: none;
            }
            
            .logout-btn {
                padding: 10px 12px;
                min-width: auto;
            }
            
            .mobile-logout-btn {
                display: flex;
            }
            
            .main-container {
                padding: 0 20px;
                margin: 20px auto;
            }
            
            .main-title {
                font-size: 18px;
            }
            
            .brand-subtitle {
                font-size: 11px;
            }
            
            .logo-container {
                width: 45px;
                height: 45px;
            }
            
            .logo-icon {
                font-size: 24px;
            }
            
            .user-trigger {
                min-width: auto;
                width: 100%;
                max-width: 300px;
            }
            
            .dropdown-menu {
                position: fixed;
                top: auto;
                bottom: 0;
                right: 0;
                left: 0;
                border-radius: 20px 20px 0 0;
                max-height: 80vh;
                overflow-y: auto;
                transform: translateY(100%);
            }
            
            .user-dropdown.active .dropdown-menu {
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .main-navbar {
                padding: 0 15px;
            }
            
            .main-container {
                padding: 0 15px;
            }
            
            .nav-brand {
                gap: 15px;
            }
            
            .main-title {
                font-size: 16px;
            }
            
            .brand-subtitle {
                font-size: 10px;
            }
            
            .user-info-section {
                flex-direction: column;
                gap: 10px;
            }
            
            .logout-container {
                width: 100%;
                order: 2;
            }
            
            .logout-btn {
                width: 100%;
                justify-content: center;
                padding: 12px;
            }
            
            .logout-btn span {
                display: inline-block;
            }
            
            .user-dropdown {
                order: 1;
                width: 100%;
            }
            
            .user-trigger {
                width: 100%;
            }
            
            .alert-message {
                padding: 15px 20px;
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .alert-icon {
                font-size: 20px;
            }
        }

        /* Mobile Navigation Menu */
        .mobile-nav-menu {
            position: fixed;
            top: 0;
            left: -100%;
            width: 280px;
            height: 100vh;
            background: white;
            box-shadow: 0 0 50px rgba(0, 0, 0, 0.2);
            z-index: 2000;
            transition: left 0.3s ease;
            overflow-y: auto;
            padding: 20px;
        }

        .mobile-nav-menu.active {
            left: 0;
        }

        .mobile-nav-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--siba-border);
        }

        .mobile-nav-close {
            background: none;
            border: none;
            color: var(--siba-dark);
            font-size: 24px;
            cursor: pointer;
            padding: 5px;
        }

        .mobile-nav-items {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .mobile-nav-item {
            padding: 15px 20px;
            border-radius: 12px;
            color: var(--siba-text);
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .mobile-nav-item:hover,
        .mobile-nav-item.active {
            background: var(--gradient-admin);
            color: white;
        }

        .mobile-nav-item i {
            font-size: 18px;
            width: 24px;
        }

        .mobile-nav-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .mobile-nav-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Animation for page transitions */
        .page-transition {
            animation: pageFadeIn 0.5s ease-out;
        }

        @keyframes pageFadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--siba-light);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #2c5282 0%, #2c5282 100%);
        }

        /* Selection color */
        ::selection {
            background: rgba(66, 153, 225, 0.3);
            color: var(--siba-dark);
        }

        /* Focus styles */
        *:focus {
            outline: 2px solid var(--siba-accent);
            outline-offset: 2px;
        }

        *:focus:not(:focus-visible) {
            outline: none;
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="main-bg">
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
    </div>

    <!-- Main Navigation -->
    <nav class="main-navbar">
        <!-- Mobile Navigation Toggle -->
        <button class="mobile-nav-toggle" id="mobileNavToggle">
            <i class="bi bi-list"></i>
        </button>

        <!-- Logo and Brand -->
        <div class="nav-brand">
            <div class="logo-container">
                <i class="bi bi-shield-lock logo-icon"></i>
            </div>
            <div class="brand-text">
                <span class="main-title">SA.System</span>
            </div>
        </div>

        <!-- Navigation Links (Desktop) -->
        <div class="nav-links">
            <!-- Check if admin.dashboard route exists -->
            @if(Route::has('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            @else
                <a href="#" class="nav-item">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            @endif
            
            <!-- Check if admin.students route exists -->
            @if(Route::has('admin.students'))
                <a href="{{ route('admin.students') }}" class="nav-item {{ request()->routeIs('admin.students') ? 'active' : '' }}">
                    <i class="bi bi-mortarboard"></i>
                    <span>Students</span>
                    <span class="nav-badge">{{ $pendingStudents ?? 0 }}</span>
                </a>
            @else
                <a href="#" class="nav-item">
                    <i class="bi bi-mortarboard"></i>
                    <span>Students</span>
                </a>
            @endif
            
            <!-- Check if admin.lecturers route exists -->
            @if(Route::has('admin.lecturers'))
                <a href="{{ route('admin.lecturers') }}" class="nav-item {{ request()->routeIs('admin.lecturers') ? 'active' : '' }}">
                    <i class="bi bi-person-workspace"></i>
                    <span>Lecturers</span>
                    <span class="nav-badge">{{ $pendingLecturers ?? 0 }}</span>
                </a>
            @else
                <a href="#" class="nav-item">
                    <i class="bi bi-person-workspace"></i>
                    <span>Lecturers</span>
                </a>
            @endif
            
            <!-- Check if admin.courses route exists -->
            @if(Route::has('admin.courses'))
                <a href="{{ route('admin.courses') }}" class="nav-item {{ request()->routeIs('admin.courses') ? 'active' : '' }}">
                    <i class="bi bi-book"></i>
                    <span>Courses</span>
                </a>
            @else
                <a href="#" class="nav-item">
                    <i class="bi bi-book"></i>
                    <span>Courses</span>
                </a>
            @endif
            
            <!-- Check if admin.reports route exists -->
            @if(Route::has('admin.reports'))
                <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i>
                    <span>Reports</span>
                </a>
            @else
                <a href="#" class="nav-item">
                    <i class="bi bi-bar-chart"></i>
                    <span>Reports</span>
                </a>
            @endif
        </div>

        <!-- User Information and Actions -->
        <div class="user-info-section">
            <!-- Logout Button (Visible on Desktop) -->
            <div class="logout-container">
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-btn" id="logoutBtn">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>

            <!-- User Profile Dropdown -->
            <div class="user-dropdown" id="userDropdown">
                <button class="user-trigger" id="userTrigger">
                    <!-- User Avatar -->
                    <div class="user-avatar">
                        @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->profile_image)
                            <img src="{{ Auth::guard('admin')->user()->profile_image }}" alt="Admin">
                        @else
                            <div class="avatar-placeholder">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        @endif
                        <div class="status-indicator"></div>
                    </div>
                    
                    <!-- User Details -->
                    <div class="user-details">
                        <span class="user-name">
                            @auth('admin')
                                {{ Auth::guard('admin')->user()->name ?? 'Admin User' }}
                            @endauth
                        </span>
                        <span class="user-email">
                            @auth('admin')
                                {{ Auth::guard('admin')->user()->email ?? 'admin@system.com' }}
                            @endauth
                        </span>
                    </div>
                    
                    <!-- Dropdown Icon -->
                    <i class="bi bi-chevron-down dropdown-icon"></i>
                </button>
                
                <!-- Dropdown Menu -->
                <div class="dropdown-menu" id="dropdownMenu">
                    <!-- Role Badge -->
                    <div class="dropdown-header">
                        <div class="role-badge admin">
                            <i class="bi bi-shield-check"></i>
                            <span>Administrator</span>
                            <div class="badge-glow"></div>
                        </div>
                    </div>
                    
                    <!-- Menu Items -->
                    <div class="dropdown-body">
                        <!-- Use # links for undefined routes -->
                        <a href="#" class="dropdown-item">
                            <i class="bi bi-person"></i>
                            <span>My Profile</span>
                        </a>
                        
                        <a href="#" class="dropdown-item">
                            <i class="bi bi-gear"></i>
                            <span>Settings</span>
                        </a>
                        
                        <a href="#" class="dropdown-item">
                            <i class="bi bi-bell"></i>
                            <span>Notifications</span>
                            <span class="notification-count">3</span>
                        </a>
                        
                        <div class="dropdown-divider"></div>
                        
                        <!-- Mobile Logout Button (Hidden on Desktop) -->
                        <form action="{{ route('logout') }}" method="POST" class="logout-form">
                            @csrf
                            <button type="submit" class="mobile-logout-btn">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Navigation Menu -->
    <div class="mobile-nav-menu" id="mobileNavMenu">
        <div class="mobile-nav-header">
            <h3>Menu</h3>
            <button class="mobile-nav-close" id="mobileNavClose">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        
        <div class="mobile-nav-items">
            <!-- Dashboard -->
            @if(Route::has('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            @else
                <a href="#" class="mobile-nav-item">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            @endif
            
            <!-- Students -->
            @if(Route::has('admin.students'))
                <a href="{{ route('admin.students') }}" class="mobile-nav-item {{ request()->routeIs('admin.students') ? 'active' : '' }}">
                    <i class="bi bi-mortarboard"></i>
                    <span>Students</span>
                    <span class="nav-badge">{{ $pendingStudents ?? 0 }}</span>
                </a>
            @else
                <a href="#" class="mobile-nav-item">
                    <i class="bi bi-mortarboard"></i>
                    <span>Students</span>
                </a>
            @endif
            
            <!-- Lecturers -->
            @if(Route::has('admin.lecturers'))
                <a href="{{ route('admin.lecturers') }}" class="mobile-nav-item {{ request()->routeIs('admin.lecturers') ? 'active' : '' }}">
                    <i class="bi bi-person-workspace"></i>
                    <span>Lecturers</span>
                    <span class="nav-badge">{{ $pendingLecturers ?? 0 }}</span>
                </a>
            @else
                <a href="#" class="mobile-nav-item">
                    <i class="bi bi-person-workspace"></i>
                    <span>Lecturers</span>
                </a>
            @endif
            
            <!-- Courses -->
            @if(Route::has('admin.courses'))
                <a href="{{ route('admin.courses') }}" class="mobile-nav-item {{ request()->routeIs('admin.courses') ? 'active' : '' }}">
                    <i class="bi bi-book"></i>
                    <span>Courses</span>
                </a>
            @else
                <a href="#" class="mobile-nav-item">
                    <i class="bi bi-book"></i>
                    <span>Courses</span>
                </a>
            @endif
            
            <!-- Reports -->
            @if(Route::has('admin.reports'))
                <a href="{{ route('admin.reports') }}" class="mobile-nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i>
                    <span>Reports</span>
                </a>
            @else
                <a href="#" class="mobile-nav-item">
                    <i class="bi bi-bar-chart"></i>
                    <span>Reports</span>
                </a>
            @endif
            
            <div class="dropdown-divider"></div>
            
            <!-- Profile and Settings -->
            <a href="#" class="mobile-nav-item">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
            </a>
            
            <a href="#" class="mobile-nav-item">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
            
            <a href="#" class="mobile-nav-item">
                <i class="bi bi-bell"></i>
                <span>Notifications</span>
                <span class="notification-count">3</span>
            </a>
        </div>
    </div>
    
    <!-- Mobile Navigation Overlay -->
    <div class="mobile-nav-overlay" id="mobileNavOverlay"></div>

    <!-- Main Content Area -->
    <div class="main-container page-transition">
        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert-container">
                <div class="alert-message alert-success">
                    <i class="bi bi-check-circle-fill alert-icon"></i>
                    <div class="alert-content">
                        <div class="alert-title">Success!</div>
                        <div class="alert-text">{{ session('success') }}</div>
                    </div>
                    <button class="alert-close">&times;</button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-container">
                <div class="alert-message alert-danger">
                    <i class="bi bi-exclamation-triangle-fill alert-icon"></i>
                    <div class="alert-content">
                        <div class="alert-title">Error!</div>
                        <div class="alert-text">{{ session('error') }}</div>
                    </div>
                    <button class="alert-close">&times;</button>
                </div>
            </div>
        @endif

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile navigation functionality
            const mobileNavToggle = document.getElementById('mobileNavToggle');
            const mobileNavMenu = document.getElementById('mobileNavMenu');
            const mobileNavClose = document.getElementById('mobileNavClose');
            const mobileNavOverlay = document.getElementById('mobileNavOverlay');

            if (mobileNavToggle) {
                mobileNavToggle.addEventListener('click', function() {
                    mobileNavMenu.classList.add('active');
                    mobileNavOverlay.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
            }

            if (mobileNavClose) {
                mobileNavClose.addEventListener('click', function() {
                    mobileNavMenu.classList.remove('active');
                    mobileNavOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                });
            }

            if (mobileNavOverlay) {
                mobileNavOverlay.addEventListener('click', function() {
                    mobileNavMenu.classList.remove('active');
                    mobileNavOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                });
            }

            // Close mobile menu when clicking on a link
            const mobileNavItems = document.querySelectorAll('.mobile-nav-item');
            mobileNavItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    // Check if href is "#" - prevent closing if it's just a placeholder
                    if (this.getAttribute('href') !== '#') {
                        mobileNavMenu.classList.remove('active');
                        mobileNavOverlay.classList.remove('active');
                        document.body.style.overflow = '';
                    } else {
                        // If it's a placeholder link, prevent default and show message
                        e.preventDefault();
                        alert('This feature is coming soon!');
                    }
                });
            });

            // User dropdown functionality
            const userDropdown = document.getElementById('userDropdown');
            const userTrigger = document.getElementById('userTrigger');
            const dropdownMenu = document.getElementById('dropdownMenu');

            if (userTrigger) {
                // Toggle dropdown
                userTrigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userDropdown.classList.toggle('active');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!userDropdown.contains(e.target)) {
                        userDropdown.classList.remove('active');
                    }
                });

                // Close dropdown on escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        userDropdown.classList.remove('active');
                    }
                });

                // Prevent dropdown from closing when clicking inside
                if (dropdownMenu) {
                    dropdownMenu.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });
                }
            }

            // Logout confirmation for both buttons
            const logoutButtons = document.querySelectorAll('.logout-form');
            logoutButtons.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Are you sure you want to logout?')) {
                        e.preventDefault();
                    }
                });
            });

            // Handle placeholder links in navigation
            const navItems = document.querySelectorAll('.nav-item, .mobile-nav-item, .dropdown-item');
            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#') {
                        e.preventDefault();
                        alert('This feature is coming soon!');
                    }
                });
            });

            // Close alert messages
            const closeButtons = document.querySelectorAll('.alert-close');
            closeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const alert = this.closest('.alert-message');
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateX(20px)';
                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 300);
                });
            });

            // Auto-hide success alerts after 5 seconds
            const successAlerts = document.querySelectorAll('.alert-success');
            successAlerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.style.display !== 'none') {
                        alert.style.opacity = '0';
                        alert.style.transform = 'translateX(20px)';
                        setTimeout(() => {
                            alert.style.display = 'none';
                        }, 300);
                    }
                }, 5000);
            });

            // Add hover effect to logo
            const logoContainer = document.querySelector('.logo-container');
            if (logoContainer) {
                logoContainer.addEventListener('mouseenter', function() {
                    this.style.animation = 'shine 1.5s ease';
                });

                logoContainer.addEventListener('mouseleave', function() {
                    this.style.animation = '';
                });
            }

            // Add scroll effect to navbar
            let lastScroll = 0;
            const navbar = document.querySelector('.main-navbar');
            
            if (navbar) {
                window.addEventListener('scroll', function() {
                    const currentScroll = window.pageYOffset;
                    
                    if (currentScroll <= 0) {
                        navbar.style.boxShadow = '0 4px 30px rgba(44, 82, 130, 0.15)';
                        navbar.style.transform = 'translateY(0)';
                        return;
                    }
                    
                    if (currentScroll > lastScroll && currentScroll > 100) {
                        // Scrolling down past 100px
                        navbar.style.transform = 'translateY(-100%)';
                    } else {
                        // Scrolling up
                        navbar.style.transform = 'translateY(0)';
                        navbar.style.boxShadow = '0 4px 30px rgba(44, 82, 130, 0.2)';
                    }
                    
                    lastScroll = currentScroll;
                });
            }

            // Add keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Escape to close alerts, dropdowns, and mobile menu
                if (e.key === 'Escape') {
                    closeButtons.forEach(btn => btn.click());
                    if (userDropdown) {
                        userDropdown.classList.remove('active');
                    }
                    if (mobileNavMenu) {
                        mobileNavMenu.classList.remove('active');
                        mobileNavOverlay.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                }
                
                // Ctrl+L for logout
                if (e.ctrlKey && e.key === 'l') {
                    e.preventDefault();
                    const logoutBtn = document.getElementById('logoutBtn');
                    if (logoutBtn) {
                        logoutBtn.click();
                    }
                }
                
                // Ctrl+M for mobile menu
                if (e.ctrlKey && e.key === 'm') {
                    e.preventDefault();
                    if (mobileNavToggle) {
                        mobileNavToggle.click();
                    }
                }
            });

            // Add page load animation
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
            
            // Prevent form resubmission on page refresh
            if (window.history.replaceState) {
                window.history.replaceState(null, null, window.location.href);
            }

            // Add ripple effect to logout button
            const logoutBtn = document.getElementById('logoutBtn');
            if (logoutBtn) {
                logoutBtn.addEventListener('click', function(e) {
                    // Add ripple effect
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.3);
                        width: ${size}px;
                        height: ${size}px;
                        top: ${y}px;
                        left: ${x}px;
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                    `;
                    
                    this.style.position = 'relative';
                    this.style.overflow = 'hidden';
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                        this.style.position = '';
                        this.style.overflow = '';
                    }, 600);
                });
            }

            // Highlight active navigation item based on current URL
            const currentPath = window.location.pathname;
            const allNavItems = document.querySelectorAll('.nav-item, .mobile-nav-item');
            
            allNavItems.forEach(item => {
                const href = item.getAttribute('href');
                if (href && href !== '#') {
                    if (currentPath === href || 
                        (href !== '/' && currentPath.startsWith(href))) {
                        item.classList.add('active');
                    } else {
                        item.classList.remove('active');
                    }
                }
            });

            // Add CSS for ripple animation
            const rippleStyle = document.createElement('style');
            rippleStyle.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(rippleStyle);
        });
    </script>
</body>
</html>