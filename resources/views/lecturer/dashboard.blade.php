@extends('layouts.app')

@section('content')
<style>
    /* Purple Theme Variables */
    :root {
        /* Primary Colors */
        --primary-purple: #7C3AED;
        --primary-purple-light: #8B5CF6;
        --primary-purple-lighter: #A78BFA;
        --primary-purple-dark: #6D28D9;
        --primary-purple-darker: #5B21B6;
        
        /* Secondary Colors */
        --secondary-violet: #9333EA;
        --secondary-lavender: #A78BFA;
        --secondary-pink: #EC4899;
        --secondary-blue: #3B82F6;
        
        /* Background Colors */
        --bg-primary: #0F0B1F;
        --bg-secondary: #1A1730;
        --bg-card: rgba(34, 31, 63, 0.8);
        --bg-surface: rgba(42, 38, 72, 0.8);
        --bg-hover: rgba(124, 58, 237, 0.1);
        
        /* Text Colors */
        --text-primary: #FFFFFF;
        --text-secondary: #C7D2FE;
        --text-muted: #94A3B8;
        --text-accent: #A78BFA;
        
        /* Border Colors */
        --border-color: rgba(124, 58, 237, 0.2);
        --border-light: rgba(167, 139, 250, 0.1);
        
        /* Gradient Colors */
        --gradient-purple: linear-gradient(135deg, #7C3AED 0%, #9333EA 100%);
        --gradient-violet: linear-gradient(135deg, #9333EA 0%, #8B5CF6 100%);
        --gradient-lavender: linear-gradient(135deg, #A78BFA 0%, #C4B5FD 100%);
        --gradient-pink: linear-gradient(135deg, #EC4899 0%, #F472B6 100%);
        
        /* Shadows */
        --shadow-sm: 0 1px 3px rgba(124, 58, 237, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(124, 58, 237, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(124, 58, 237, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(124, 58, 237, 0.15);
        --shadow-inner: inset 0 2px 4px 0 rgba(124, 58, 237, 0.06);
        
        /* Animation */
        --transition-fast: 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-base: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-slow: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Base Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: var(--bg-primary);
        color: var(--text-primary);
        overflow-x: hidden;
        line-height: 1.5;
    }

    .lecturer-dashboard {
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
    }

    /* Animated Background */
    .purple-background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        pointer-events: none;
        overflow: hidden;
    }

    .purple-gradient {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at 20% 80%, rgba(124, 58, 237, 0.15) 0%, transparent 50%),
                   radial-gradient(circle at 80% 20%, rgba(147, 51, 234, 0.1) 0%, transparent 50%);
    }

    .purple-blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.3;
        animation-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }

    .blob-1 {
        width: 600px;
        height: 600px;
        background: var(--primary-purple);
        top: -300px;
        right: -200px;
        animation: float-blob 25s ease-in-out infinite;
    }

    .blob-2 {
        width: 500px;
        height: 500px;
        background: var(--secondary-violet);
        bottom: -200px;
        left: -150px;
        animation: float-blob 30s ease-in-out infinite reverse;
    }

    .blob-3 {
        width: 400px;
        height: 400px;
        background: var(--secondary-pink);
        top: 50%;
        left: 70%;
        animation: pulse-blob 20s ease-in-out infinite;
    }

    .floating-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
    }

    .shape {
        position: absolute;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        animation-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }

    .shape-1 {
        width: 60px;
        height: 60px;
        top: 15%;
        left: 8%;
        animation: float-shape 20s ease-in-out infinite;
    }

    .shape-2 {
        width: 40px;
        height: 40px;
        top: 65%;
        right: 12%;
        animation: float-shape 25s ease-in-out infinite reverse;
    }

    .shape-3 {
        width: 80px;
        height: 80px;
        bottom: 15%;
        left: 15%;
        animation: float-shape 30s ease-in-out infinite;
    }

    @keyframes float-blob {
        0%, 100% { 
            transform: translate(0, 0) rotate(0deg);
            opacity: 0.3;
        }
        33% { 
            transform: translate(30px, -40px) rotate(120deg);
            opacity: 0.4;
        }
        66% { 
            transform: translate(-20px, 30px) rotate(240deg);
            opacity: 0.25;
        }
    }

    @keyframes pulse-blob {
        0%, 100% { 
            transform: scale(1) translate(-50%, -50%);
            opacity: 0.3;
        }
        50% { 
            transform: scale(1.2) translate(-50%, -50%);
            opacity: 0.5;
        }
    }

    @keyframes float-shape {
        0%, 100% { 
            transform: translateY(0) rotate(0deg);
        }
        50% { 
            transform: translateY(-30px) rotate(180deg);
        }
    }

    /* Dashboard Container */
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 1.5rem;
        position: relative;
        z-index: 1;
    }

    /* Header Styles */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 0;
        margin-bottom: 2rem;
        backdrop-filter: blur(10px);
        position: sticky;
        top: 0;
        z-index: 100;
        background: rgba(15, 11, 31, 0.8);
        border-bottom: 1px solid var(--border-light);
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .logo-icon {
        width: 56px;
        height: 56px;
        background: var(--gradient-purple);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        box-shadow: var(--shadow-lg);
        animation: logo-pulse 4s ease-in-out infinite;
    }

    @keyframes logo-pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .logo-text {
        font-size: 1.5rem;
        font-weight: 800;
        background: var(--gradient-purple);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -0.5px;
    }

    .logo-badge {
        background: rgba(124, 58, 237, 0.2);
        color: var(--primary-purple-light);
        padding: 0.375rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid rgba(124, 58, 237, 0.3);
        backdrop-filter: blur(10px);
    }

    .header-center {
        flex: 1;
        display: flex;
        justify-content: center;
        margin: 0 2rem;
    }

    .date-display {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.875rem 2rem;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        backdrop-filter: blur(10px);
        transition: var(--transition-base);
    }

    .date-display:hover {
        border-color: var(--primary-purple-light);
        box-shadow: var(--shadow-md);
    }

    .date-display i {
        color: var(--primary-purple-light);
        font-size: 1.25rem;
    }

    .time-display {
        margin-left: auto;
        font-family: 'SF Mono', monospace;
        font-weight: 600;
        color: var(--text-accent);
        padding-left: 1rem;
        border-left: 1px solid var(--border-light);
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .notification-btn {
        position: relative;
        width: 56px;
        height: 56px;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary);
        cursor: pointer;
        transition: var(--transition-base);
    }

    .notification-btn:hover {
        border-color: var(--primary-purple-light);
        color: var(--primary-purple-light);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .notification-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        width: 24px;
        height: 24px;
        background: var(--secondary-pink);
        color: white;
        border-radius: 50%;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        border: 3px solid var(--bg-primary);
        box-shadow: 0 2px 8px rgba(236, 72, 153, 0.3);
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.75rem 1.25rem 0.75rem 1rem;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        cursor: pointer;
        transition: var(--transition-base);
        min-width: 220px;
    }

    .user-profile:hover {
        border-color: var(--primary-purple-light);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .avatar {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: var(--gradient-purple);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
    }

    .user-info {
        display: flex;
        flex-direction: column;
        flex: 1;
        overflow: hidden;
    }

    .user-name {
        font-weight: 700;
        color: var(--text-primary);
        font-size: 1rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-role {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    .dropdown-arrow {
        color: var(--text-muted);
        transition: transform var(--transition-fast);
    }

    .user-profile:hover .dropdown-arrow {
        transform: rotate(180deg);
    }

    /* Welcome Card */
    .welcome-card {
        background: var(--bg-card);
        border-radius: 24px;
        padding: 2.5rem;
        margin-bottom: 2.5rem;
        border: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 2rem;
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }

    .welcome-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, 
            rgba(124, 58, 237, 0.05) 0%,
            rgba(147, 51, 234, 0.03) 50%,
            rgba(236, 72, 153, 0.01) 100%);
    }

    .welcome-content {
        flex: 1;
        position: relative;
        z-index: 1;
    }

    .welcome-title {
        margin-bottom: 1rem;
    }

    .greeting {
        display: block;
        font-size: 1rem;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    .name {
        display: block;
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        line-height: 1.2;
        background: linear-gradient(135deg, var(--text-primary) 0%, var(--primary-purple-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .welcome-message {
        color: var(--text-secondary);
        font-size: 1.125rem;
        max-width: 600px;
        line-height: 1.6;
        margin-bottom: 2rem;
    }

    .welcome-actions {
        display: flex;
        gap: 1rem;
    }

    .btn-action {
        padding: 0.875rem 1.75rem;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        background: var(--bg-surface);
        color: var(--text-primary);
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: var(--transition-base);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .btn-action:hover {
        border-color: var(--primary-purple-light);
        color: var(--primary-purple-light);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .quick-generate {
        background: var(--gradient-purple);
        border: none;
        color: white;
    }

    .quick-generate:hover {
        background: var(--gradient-purple);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(124, 58, 237, 0.3);
    }

    .welcome-stats {
        display: flex;
        gap: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .stat {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem 1.75rem;
        background: var(--bg-surface);
        border-radius: 16px;
        border: 1px solid var(--border-light);
        min-width: 220px;
        transition: var(--transition-base);
    }

    .stat:hover {
        border-color: var(--primary-purple-light);
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        background: rgba(124, 58, 237, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--primary-purple-light);
    }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-label {
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
        font-weight: 500;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 800;
        line-height: 1;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }

    .stat-subtext {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Main Content Layout */
    .main-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 3rem;
    }

    @media (max-width: 1200px) {
        .main-content {
            grid-template-columns: 1fr;
        }
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }

    .stat-card {
        background: var(--bg-card);
        border-radius: 20px;
        padding: 1.75rem;
        border: 1px solid var(--border-color);
        transition: var(--transition-base);
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(10px);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary-purple-light);
        box-shadow: var(--shadow-lg);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-purple);
    }

    .purple-card::before { background: var(--gradient-purple); }
    .violet-card::before { background: var(--gradient-violet); }
    .lavender-card::before { background: var(--gradient-lavender); }
    .pink-card::before { background: var(--gradient-pink); }

    .stat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }

    .stat-card-header h3 {
        font-size: 1rem;
        color: var(--text-muted);
        font-weight: 600;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .purple-card .stat-icon {
        background: rgba(124, 58, 237, 0.15);
        color: var(--primary-purple-light);
    }

    .violet-card .stat-icon {
        background: rgba(147, 51, 234, 0.15);
        color: var(--secondary-violet);
    }

    .lavender-card .stat-icon {
        background: rgba(167, 139, 250, 0.15);
        color: var(--secondary-lavender);
    }

    .pink-card .stat-icon {
        background: rgba(236, 72, 153, 0.15);
        color: var(--secondary-pink);
    }

    .stat-card-body {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .stat-value {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1;
        color: var(--text-primary);
    }

    .stat-value small {
        font-size: 1.5rem;
        font-weight: 600;
    }

    .stat-trend {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .trend-up {
        color: #10B981;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
        font-weight: 500;
    }

    .stat-progress {
        margin-top: 0.5rem;
    }

    .progress-bar {
        height: 8px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 0.5rem;
    }

    .progress-fill {
        height: 100%;
        background: var(--gradient-purple);
        border-radius: 4px;
        position: relative;
        transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .progress-text {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .due-date {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-muted);
        font-size: 0.875rem;
    }

    /* Courses Section */
    .courses-section {
        background: var(--bg-card);
        border-radius: 24px;
        padding: 2rem;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 2rem;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .title-icon {
        width: 56px;
        height: 56px;
        background: var(--bg-surface);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--primary-purple-light);
    }

    .section-title h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }

    .section-subtitle {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .section-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .filter-tabs {
        display: flex;
        gap: 0.25rem;
        background: var(--bg-surface);
        padding: 0.25rem;
        border-radius: 12px;
    }

    .tab {
        padding: 0.625rem 1.25rem;
        background: none;
        border: none;
        color: var(--text-muted);
        border-radius: 10px;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 600;
        transition: var(--transition-fast);
    }

    .tab:hover {
        color: var(--text-primary);
        background: rgba(255, 255, 255, 0.05);
    }

    .tab.active {
        background: var(--gradient-purple);
        color: white;
        box-shadow: var(--shadow-sm);
    }

    .btn-refresh {
        width: 48px;
        height: 48px;
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        cursor: pointer;
        transition: var(--transition-base);
    }

    .btn-refresh:hover {
        border-color: var(--primary-purple-light);
        color: var(--primary-purple-light);
        transform: rotate(180deg);
    }

    .courses-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
    }

    @media (max-width: 768px) {
        .courses-grid {
            grid-template-columns: 1fr;
        }
    }

    .course-card {
        background: var(--bg-surface);
        border-radius: 20px;
        border: 1px solid var(--border-light);
        overflow: hidden;
        transition: var(--transition-base);
        position: relative;
    }

    .course-card:hover {
        border-color: var(--primary-purple-light);
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }

    .course-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 1.5rem;
        background: rgba(124, 58, 237, 0.05);
        border-bottom: 1px solid var(--border-light);
    }

    .course-code {
        background: var(--gradient-purple);
        color: white;
        padding: 0.5rem 1.25rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.875rem;
        letter-spacing: 0.5px;
        box-shadow: var(--shadow-sm);
    }

    .course-badge {
        background: rgba(255, 255, 255, 0.1);
        color: var(--text-muted);
        padding: 0.375rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .course-card-body {
        padding: 1.5rem;
    }

    .course-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .course-department {
        color: var(--text-muted);
        font-size: 0.875rem;
        margin-bottom: 1.5rem;
    }

    .course-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .meta-item i {
        color: var(--primary-purple-light);
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .meta-content {
        display: flex;
        flex-direction: column;
    }

    .meta-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-bottom: 0.125rem;
    }

    .meta-value {
        font-size: 0.875rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    .attendance-progress {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-light);
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
        font-size: 0.875rem;
    }

    .progress-label {
        color: var(--text-muted);
    }

    .progress-value {
        color: var(--primary-purple-light);
        font-weight: 700;
    }

    .progress-container {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .progress-bar {
        height: 8px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: var(--gradient-purple);
        border-radius: 4px;
    }

    .progress-stats {
        display: flex;
        justify-content: space-between;
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    .present {
        color: #10B981;
    }

    .absent {
        color: #EF4444;
    }

    .course-actions {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .qr-generate {
        flex: 1;
        background: var(--gradient-purple);
        border: none;
        color: white;
        justify-content: center;
    }

    .qr-generate:hover {
        background: var(--gradient-purple);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(124, 58, 237, 0.3);
    }

    .view-attendance {
        flex: 1;
        justify-content: center;
    }

    .course-menu-toggle {
        width: 48px;
        height: 48px;
        padding: 0;
        justify-content: center;
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        color: var(--text-muted);
    }

    .course-menu-toggle:hover {
        border-color: var(--primary-purple-light);
        color: var(--primary-purple-light);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        background: var(--bg-surface);
        border-radius: 16px;
        border: 2px dashed var(--border-color);
    }

    .empty-icon {
        font-size: 4rem;
        color: var(--primary-purple-light);
        margin-bottom: 1.5rem;
        opacity: 0.5;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        color: var(--text-primary);
        margin-bottom: 0.75rem;
    }

    .empty-state p {
        color: var(--text-muted);
        max-width: 400px;
        margin: 0 auto 2rem;
        line-height: 1.6;
    }

    .request-courses {
        background: var(--gradient-purple);
        border: none;
        color: white;
        margin: 0 auto;
    }

    .request-courses:hover {
        background: var(--gradient-purple);
        color: white;
    }

    /* Right Column */
    .right-column {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    /* Quick Actions */
    .quick-actions-section {
        background: var(--bg-card);
        border-radius: 24px;
        padding: 1.75rem;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    @media (max-width: 768px) {
        .quick-actions-grid {
            grid-template-columns: 1fr;
        }
    }

    .action-card {
        background: var(--bg-surface);
        border-radius: 16px;
        padding: 1.25rem;
        text-decoration: none;
        border: 1px solid var(--border-light);
        transition: var(--transition-base);
        display: flex;
        align-items: center;
        gap: 1rem;
        position: relative;
        overflow: hidden;
    }

    .action-card:hover {
        border-color: var(--primary-purple-light);
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: var(--gradient-purple);
        opacity: 0;
        transition: var(--transition-fast);
    }

    .action-card:hover::before {
        opacity: 1;
    }

    .action-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        flex-shrink: 0;
    }

    .purple-icon {
        background: var(--gradient-purple);
    }

    .violet-icon {
        background: var(--gradient-violet);
    }

    .lavender-icon {
        background: var(--gradient-lavender);
    }

    .pink-icon {
        background: var(--gradient-pink);
    }

    .action-info {
        flex: 1;
    }

    .action-info h3 {
        font-size: 1rem;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
        font-weight: 600;
    }

    .action-info p {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .unread {
        color: var(--secondary-pink);
        font-weight: 600;
    }

    .action-arrow {
        color: var(--text-muted);
        font-size: 1.25rem;
        transition: var(--transition-fast);
    }

    .action-card:hover .action-arrow {
        color: var(--primary-purple-light);
        transform: translateX(5px);
    }

    /* Schedule Section */
    .schedule-section {
        background: var(--bg-card);
        border-radius: 24px;
        padding: 1.75rem;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
    }

    .view-all {
        color: var(--primary-purple-light);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 600;
        transition: var(--transition-fast);
    }

    .view-all:hover {
        text-decoration: underline;
    }

    .schedule-timeline {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .timeline-item {
        display: flex;
        gap: 1rem;
        padding: 1.25rem;
        background: var(--bg-surface);
        border-radius: 16px;
        border: 1px solid var(--border-light);
        transition: var(--transition-base);
    }

    .timeline-item.current {
        border-color: var(--primary-purple-light);
        background: rgba(124, 58, 237, 0.05);
    }

    .timeline-item:hover {
        border-color: var(--primary-purple-light);
        transform: translateX(5px);
    }

    .timeline-time {
        min-width: 100px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 0.75rem;
        background: rgba(124, 58, 237, 0.1);
        border-radius: 12px;
    }

    .time {
        font-weight: 700;
        color: var(--text-primary);
        font-size: 1.125rem;
    }

    .duration {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 0.25rem;
    }

    .timeline-content {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .timeline-badge {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        flex-shrink: 0;
    }

    .cs101 {
        background: var(--gradient-purple);
    }

    .cs201 {
        background: var(--gradient-violet);
    }

    .lab {
        background: var(--gradient-pink);
    }

    .timeline-details {
        flex: 1;
    }

    .timeline-details h3 {
        font-size: 1rem;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
        font-weight: 600;
    }

    .timeline-details p {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .timeline-status {
        flex-shrink: 0;
    }

    .status-badge {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .upcoming {
        background: rgba(245, 158, 11, 0.15);
        color: #F59E0B;
    }

    .later {
        background: rgba(59, 130, 246, 0.15);
        color: #3B82F6;
    }

    /* Activity Section */
    .activity-section {
        background: var(--bg-card);
        border-radius: 24px;
        padding: 1.75rem;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
    }

    .btn-clear {
        background: none;
        border: none;
        color: var(--text-muted);
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition-fast);
    }

    .btn-clear:hover {
        color: var(--secondary-pink);
    }

    .activity-timeline {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem;
        background: var(--bg-surface);
        border-radius: 16px;
        border: 1px solid var(--border-light);
        transition: var(--transition-base);
    }

    .activity-item:hover {
        border-color: var(--primary-purple-light);
        transform: translateX(5px);
    }

    .activity-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
        flex-shrink: 0;
    }

    .qr-icon {
        background: var(--gradient-purple);
    }

    .attendance-icon {
        background: var(--gradient-violet);
    }

    .assignment-icon {
        background: var(--gradient-pink);
    }

    .message-icon {
        background: linear-gradient(135deg, #3B82F6 0%, #8B5CF6 100%);
    }

    .activity-content {
        flex: 1;
    }

    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.5rem;
    }

    .activity-header h4 {
        font-size: 0.95rem;
        color: var(--text-primary);
        font-weight: 600;
    }

    .activity-time {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    .activity-desc {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    /* Notification Panel */
    .notification-panel {
        position: fixed;
        top: 0;
        right: -400px;
        width: 380px;
        height: 100vh;
        background: var(--bg-card);
        border-left: 1px solid var(--border-color);
        box-shadow: var(--shadow-xl);
        z-index: 1000;
        transition: right 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(20px);
    }

    .notification-panel.active {
        right: 0;
    }

    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-light);
    }

    .notification-header h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .close-panel {
        width: 40px;
        height: 40px;
        background: var(--bg-surface);
        border: 1px solid var(--border-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        cursor: pointer;
        transition: var(--transition-fast);
    }

    .close-panel:hover {
        border-color: var(--primary-purple-light);
        color: var(--primary-purple-light);
    }

    .notification-list {
        padding: 1rem;
        overflow-y: auto;
        max-height: calc(100vh - 80px);
    }

    .notification-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        background: var(--bg-surface);
        border-radius: 12px;
        margin-bottom: 0.75rem;
        border: 1px solid var(--border-light);
        transition: var(--transition-fast);
    }

    .notification-item.unread {
        border-color: var(--primary-purple-light);
        background: rgba(124, 58, 237, 0.05);
    }

    .notification-item:hover {
        border-color: var(--primary-purple-light);
        transform: translateX(5px);
    }

    .notification-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: white;
        flex-shrink: 0;
    }

    .warning {
        background: linear-gradient(135deg, #F59E0B 0%, #FBBF24 100%);
    }

    .info {
        background: linear-gradient(135deg, #3B82F6 0%, #60A5FA 100%);
    }

    .success {
        background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
    }

    .notification-content {
        flex: 1;
    }

    .notification-content h4 {
        font-size: 0.95rem;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
        font-weight: 600;
    }

    .notification-content p {
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
    }

    .notification-time {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* QR Form Loading */
    .qr-form button.loading {
        position: relative;
        color: transparent !important;
    }

    .qr-form button.loading::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s linear infinite;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
    }

    @keyframes spin {
        to { transform: translate(-50%, -50%) rotate(360deg); }
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .dashboard-container {
            padding: 0 1rem;
        }
        
        .welcome-card {
            flex-direction: column;
            text-align: center;
        }
        
        .welcome-actions {
            justify-content: center;
        }
        
        .welcome-stats {
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
        }
    }

    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            gap: 1rem;
            padding: 1rem 0;
        }
        
        .header-center {
            margin: 0;
            width: 100%;
        }
        
        .date-display {
            width: 100%;
            justify-content: center;
        }
        
        .header-right {
            width: 100%;
        }
        
        .user-profile {
            flex: 1;
        }
        
        .name {
            font-size: 2rem;
        }
        
        .section-header {
            flex-direction: column;
            gap: 1rem;
            align-items: stretch;
        }
        
        .section-actions {
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .filter-tabs {
            width: 100%;
        }
        
        .tab {
            flex: 1;
            text-align: center;
        }
        
        .timeline-item {
            flex-direction: column;
            gap: 1rem;
        }
        
        .timeline-time {
            width: 100%;
            flex-direction: row;
            justify-content: space-between;
        }
        
        .notification-panel {
            width: 100%;
            right: -100%;
        }
    }

    @media (max-width: 480px) {
        .welcome-card,
        .courses-section,
        .quick-actions-section,
        .schedule-section,
        .activity-section {
            padding: 1.5rem;
        }
        
        .stat {
            min-width: 100%;
        }
        
        .course-actions {
            flex-direction: column;
        }
        
        .btn-action {
            width: 100%;
            justify-content: center;
        }
        
        .course-menu-toggle {
            width: 100%;
        }
    }
</style>
<div class="lecturer-dashboard purple-theme">
    <!-- Animated Background -->
    <div class="purple-background">
        <div class="purple-gradient"></div>
        <div class="purple-blob blob-1"></div>
        <div class="purple-blob blob-2"></div>
        <div class="purple-blob blob-3"></div>
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="dashboard-container">
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div>
                        <div class="logo-text">SA.System</div>
                        <span class="logo-badge">Lecturer Portal</span>
                    </div>
                </div>
            </div>
            
            <div class="header-center">
                <div class="date-display">
                    <i class="bi bi-calendar3"></i>
                    <span>{{ now()->format('l, F j, Y') }}</span>
                    <div class="time-display" id="live-clock">00:00:00</div>
                </div>
            </div>
            
            <div class="header-right">
                <div class="header-actions">
                    <button class="notification-btn" id="notification-toggle">
                        <i class="bi bi-bell"></i>
                        <span class="notification-badge">3</span>
                    </button>
                    <div class="user-profile" id="profile-dropdown">
                        <div class="avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div class="user-info">
                            <span class="user-name">{{ auth('lecturer')->user()->name ?? 'Lecturer' }}</span>
                            <span class="user-role">Professor</span>
                        </div>
                        <i class="bi bi-chevron-down dropdown-arrow"></i>
                    </div>
                </div>
            </div>
        </header>

        <!-- Welcome Card -->
        <div class="welcome-card">
            <div class="welcome-content">
                <h1 class="welcome-title">
                    <span class="greeting" id="dynamic-greeting">Good Morning,</span>
                    <span class="name">{{ auth('lecturer')->user()->name ?? 'Professor' }}! 👨‍🏫</span>
                </h1>
                <p class="welcome-message">Ready to inspire minds today? Track attendance, manage courses, and engage with students.</p>
                <div class="welcome-actions">
                    <button class="btn-action quick-generate">
                        <i class="bi bi-qr-code-scan"></i>
                        Quick QR
                    </button>
                    <button class="btn-action view-schedule">
                        <i class="bi bi-calendar2-week"></i>
                        Today's Schedule
                    </button>
                </div>
            </div>
            <div class="welcome-stats">
                <div class="stat">
                    <div class="stat-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Next Class</span>
                        <span class="stat-value">10:30 AM</span>
                        <span class="stat-subtext">CS101 - Algorithms</span>
                    </div>
                </div>
                <div class="stat">
                    <div class="stat-icon">
                        <i class="bi bi-calendar-week"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Academic Week</span>
                        <span class="stat-value">Week 12</span>
                        <span class="stat-subtext">Spring 2024</span>
                    </div>
                </div>
                <div class="stat">
                    <div class="stat-icon">
                        <i class="bi bi-clipboard-data"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Pending Tasks</span>
                        <span class="stat-value">5</span>
                        <span class="stat-subtext">3 assignments to grade</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Left Column -->
            <div class="left-column">
                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card purple-card">
                        <div class="stat-card-header">
                            <h3>Total Courses</h3>
                            <div class="stat-icon">
                                <i class="bi bi-journals"></i>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <div class="stat-value" id="course-count">{{ $courses->count() }}</div>
                            <div class="stat-trend">
                                <span class="trend-up">
                                    <i class="bi bi-graph-up-arrow"></i>
                                    +2 this semester
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card violet-card">
                        <div class="stat-card-header">
                            <h3>Active Students</h3>
                            <div class="stat-icon">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <div class="stat-value" id="student-count">142</div>
                            <div class="stat-trend">
                                <span class="trend-up">
                                    <i class="bi bi-graph-up-arrow"></i>
                                    +12 enrolled
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card lavender-card">
                        <div class="stat-card-header">
                            <h3>Attendance Rate</h3>
                            <div class="stat-icon">
                                <i class="bi bi-calendar2-check"></i>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <div class="stat-value">89<small>%</small></div>
                            <div class="stat-progress">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 89%"></div>
                                </div>
                                <span class="progress-text">+5% from last week</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card pink-card">
                        <div class="stat-card-header">
                            <h3>Assignments Due</h3>
                            <div class="stat-icon">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                        </div>
                        <div class="stat-card-body">
                            <div class="stat-value">3</div>
                            <div class="due-date">
                                <i class="bi bi-clock"></i>
                                <span>This week</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Courses Section -->
                <section class="courses-section">
                    <div class="section-header">
                        <div class="section-title">
                            <div class="title-icon">
                                <i class="bi bi-book-half"></i>
                            </div>
                            <div>
                                <h2>My Courses</h2>
                                <p class="section-subtitle">Manage your courses and track attendance</p>
                            </div>
                        </div>
                        <div class="section-actions">
                            <div class="filter-tabs">
                                <button class="tab active" data-filter="all">All</button>
                                <button class="tab" data-filter="active">Active</button>
                                <button class="tab" data-filter="upcoming">Upcoming</button>
                            </div>
                            <button class="btn-refresh" id="refresh-courses">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </div>
                    </div>
                    
                    @if($courses->count() > 0)
                    <div class="courses-grid" id="courses-container">
                        @foreach($courses as $course)
                        <div class="course-card" data-status="active">
                            <div class="course-card-header">
                                <div class="course-code">{{ $course->code }}</div>
                                <div class="course-badge">Spring 2024</div>
                            </div>
                            <div class="course-card-body">
                                <h3 class="course-title">{{ $course->name }}</h3>
                                <p class="course-department">Computer Science Department</p>
                                
                                <div class="course-meta">
                                    <div class="meta-item">
                                        <i class="bi bi-people-fill"></i>
                                        <div class="meta-content">
                                            <span class="meta-label">Students</span>
                                            <span class="meta-value">35 enrolled</span>
                                        </div>
                                    </div>
                                    <div class="meta-item">
                                        <i class="bi bi-clock-fill"></i>
                                        <div class="meta-content">
                                            <span class="meta-label">Schedule</span>
                                            <span class="meta-value">Mon/Wed/Fri 10:30</span>
                                        </div>
                                    </div>
                                    <div class="meta-item">
                                        <i class="bi bi-building"></i>
                                        <div class="meta-content">
                                            <span class="meta-label">Location</span>
                                            <span class="meta-value">Room 301</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="attendance-progress">
                                    <div class="progress-header">
                                        <span class="progress-label">Attendance Rate</span>
                                        <span class="progress-value">85%</span>
                                    </div>
                                    <div class="progress-container">
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: 85%"></div>
                                        </div>
                                        <div class="progress-stats">
                                            <span class="present">29</span>
                                            <span class="absent">6</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="course-actions">
                                    <form action="/lecturer/generate-qr/{{ $course->id }}" method="POST" class="qr-form">
                                        @csrf
                                        <button type="submit" class="btn-action qr-generate">
                                            <i class="bi bi-qr-code"></i>
                                            Generate QR
                                        </button>
                                    </form>
                                    <a href="/lecturer/attendance/{{ $course->id }}" class="btn-action view-attendance">
                                        <i class="bi bi-calendar-check"></i>
                                        Attendance
                                    </a>
                                    <button class="btn-more course-menu-toggle">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="bi bi-journal-x"></i>
                        </div>
                        <h3>No Courses Assigned</h3>
                        <p>You haven't been assigned to any courses yet. Contact your department head.</p>
                        <button class="btn-action request-courses">
                            <i class="bi bi-envelope-plus"></i>
                            Request Courses
                        </button>
                    </div>
                    @endif
                </section>
            </div>

            <!-- Right Column -->
            <div class="right-column">
                <!-- Quick Actions -->
                <section class="quick-actions-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="bi bi-lightning-charge-fill"></i>
                            Quick Actions
                        </h2>
                    </div>
                    <div class="quick-actions-grid">
                        <a href="#" class="action-card" data-action="new-assignment">
                            <div class="action-icon purple-icon">
                                <i class="bi bi-plus-circle-fill"></i>
                            </div>
                            <div class="action-info">
                                <h3>New Assignment</h3>
                                <p>Create and assign tasks</p>
                            </div>
                            <i class="bi bi-arrow-right-short action-arrow"></i>
                        </a>
                        <a href="#" class="action-card" data-action="analytics">
                            <div class="action-icon violet-icon">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div class="action-info">
                                <h3>View Analytics</h3>
                                <p>Student performance</p>
                            </div>
                            <i class="bi bi-arrow-right-short action-arrow"></i>
                        </a>
                        <a href="#" class="action-card" data-action="messages">
                            <div class="action-icon lavender-icon">
                                <i class="bi bi-chat-left-text-fill"></i>
                            </div>
                            <div class="action-info">
                                <h3>Messages</h3>
                                <p class="unread">12 unread</p>
                            </div>
                            <i class="bi bi-arrow-right-short action-arrow"></i>
                        </a>
                        <a href="#" class="action-card" data-action="schedule">
                            <div class="action-icon pink-icon">
                                <i class="bi bi-calendar-plus-fill"></i>
                            </div>
                            <div class="action-info">
                                <h3>Schedule</h3>
                                <p>Manage timetable</p>
                            </div>
                            <i class="bi bi-arrow-right-short action-arrow"></i>
                        </a>
                    </div>
                </section>

                <!-- Today's Schedule -->
                <section class="schedule-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="bi bi-calendar2-day-fill"></i>
                            Today's Schedule
                        </h2>
                        <a href="#" class="view-all">View Weekly</a>
                    </div>
                    
                    <div class="schedule-timeline">
                        <div class="timeline-item current">
                            <div class="timeline-time">
                                <span class="time">10:30 AM</span>
                                <span class="duration">90 mins</span>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-badge cs101"></div>
                                <div class="timeline-details">
                                    <h3>CS101 - Algorithms</h3>
                                    <p>Room 301 • 35 Students</p>
                                </div>
                                <div class="timeline-status">
                                    <span class="status-badge upcoming">
                                        <i class="bi bi-clock-history"></i>
                                        Starting Soon
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-time">
                                <span class="time">02:00 PM</span>
                                <span class="duration">60 mins</span>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-badge cs201"></div>
                                <div class="timeline-details">
                                    <h3>CS201 - Database Systems</h3>
                                    <p>Room 205 • 28 Students</p>
                                </div>
                                <div class="timeline-status">
                                    <span class="status-badge later">
                                        <i class="bi bi-clock"></i>
                                        Later Today
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-time">
                                <span class="time">04:30 PM</span>
                                <span class="duration">90 mins</span>
                            </div>
                            <div class="timeline-content">
                                <div class="timeline-badge lab"></div>
                                <div class="timeline-details">
                                    <h3>Lab Session</h3>
                                    <p>Lab 102 • 20 Students</p>
                                </div>
                                <div class="timeline-status">
                                    <span class="status-badge later">
                                        <i class="bi bi-clock"></i>
                                        Late Afternoon
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                

    <!-- Notification Panel (Hidden by default) -->
    <div class="notification-panel" id="notification-panel">
        <div class="notification-header">
            <h3>Notifications</h3>
            <button class="close-panel" id="close-notifications">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="notification-list">
            <div class="notification-item unread">
                <div class="notification-icon warning">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div class="notification-content">
                    <h4>Low Attendance Alert</h4>
                    <p>CS201 has 65% attendance this week</p>
                    <span class="notification-time">10 min ago</span>
                </div>
            </div>
            <div class="notification-item unread">
                <div class="notification-icon info">
                    <i class="bi bi-info-circle"></i>
                </div>
                <div class="notification-content">
                    <h4>Assignment Due</h4>
                    <p>Algorithms assignment due tomorrow</p>
                    <span class="notification-time">1 hour ago</span>
                </div>
            </div>
            <div class="notification-item">
                <div class="notification-icon success">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="notification-content">
                    <h4>QR Code Generated</h4>
                    <p>Successfully created for CS101</p>
                    <span class="notification-time">2 hours ago</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">



<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize all dashboard functionality
        initializeDashboard();
    });
    
    function initializeDashboard() {
        // Live Clock
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', {
                hour12: true,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('live-clock').textContent = timeString;
        }
        updateClock();
        setInterval(updateClock, 1000);
        
        // Dynamic Greeting
        function updateGreeting() {
            const hour = new Date().getHours();
            const greetingElement = document.getElementById('dynamic-greeting');
            let greeting;
            
            if (hour < 12) greeting = 'Good Morning,';
            else if (hour < 18) greeting = 'Good Afternoon,';
            else greeting = 'Good Evening,';
            
            greetingElement.textContent = greeting;
        }
        updateGreeting();
        
        // Animated Stats
        function animateStats() {
            const stats = document.querySelectorAll('.stat-value');
            stats.forEach(stat => {
                const text = stat.textContent;
                if (text.match(/^\d+$/)) {
                    const finalValue = parseInt(text);
                    let currentValue = 0;
                    const duration = 1500;
                    const increment = finalValue / (duration / 16);
                    
                    const animate = () => {
                        currentValue += increment;
                        if (currentValue < finalValue) {
                            stat.textContent = Math.floor(currentValue);
                            requestAnimationFrame(animate);
                        } else {
                            stat.textContent = finalValue;
                        }
                    };
                    
                    setTimeout(animate, 500);
                }
            });
            
            // Animate progress bars
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                    bar.style.transition = 'width 1.2s cubic-bezier(0.4, 0, 0.2, 1)';
                }, 200);
            });
        }
        animateStats();
        
        // Notification Panel
        const notificationToggle = document.getElementById('notification-toggle');
        const notificationPanel = document.getElementById('notification-panel');
        const closeNotifications = document.getElementById('close-notifications');
        
        if (notificationToggle) {
            notificationToggle.addEventListener('click', () => {
                notificationPanel.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        }
        
        if (closeNotifications) {
            closeNotifications.addEventListener('click', () => {
                notificationPanel.classList.remove('active');
                document.body.style.overflow = '';
            });
        }
        
        // Click outside to close notifications
        document.addEventListener('click', (e) => {
            if (notificationPanel.classList.contains('active') &&
                !notificationPanel.contains(e.target) &&
                !notificationToggle.contains(e.target)) {
                notificationPanel.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
        
        // Course Filtering
        const filterTabs = document.querySelectorAll('.filter-tabs .tab');
        const courseCards = document.querySelectorAll('.course-card');
        
        filterTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                filterTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                const filter = this.dataset.filter;
                filterCourses(filter);
            });
        });
        
        function filterCourses(filter) {
            courseCards.forEach(card => {
                switch(filter) {
                    case 'all':
                        card.style.display = 'block';
                        break;
                    case 'active':
                        card.style.display = card.dataset.status === 'active' ? 'block' : 'none';
                        break;
                    case 'upcoming':
                        card.style.display = card.dataset.status === 'upcoming' ? 'block' : 'none';
                        break;
                }
            });
        }
        
        // QR Code Generation
        const qrButtons = document.querySelectorAll('.qr-form button');
        qrButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const form = this.closest('form');
                const originalHTML = this.innerHTML;
                
                // Show loading state
                this.innerHTML = '<i class="bi bi-hourglass-split"></i> Generating...';
                this.disabled = true;
                this.classList.add('loading');
                
                // Simulate generation and show notification
                setTimeout(() => {
                    showNotification('QR code generated successfully!', 'success');
                }, 800);
                
                // Submit form after delay
                setTimeout(() => {
                    form.submit();
                }, 1500);
                
                // Reset button after 5 seconds (fallback)
                setTimeout(() => {
                    this.innerHTML = originalHTML;
                    this.disabled = false;
                    this.classList.remove('loading');
                }, 5000);
            });
        });
        
        // Refresh Courses
        const refreshBtn = document.getElementById('refresh-courses');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function() {
                this.classList.add('loading');
                
                // Simulate refresh
                setTimeout(() => {
                    this.classList.remove('loading');
                    showNotification('Courses refreshed successfully!', 'info');
                }, 1000);
            });
        }
        
        // Clear Activity
        const clearBtn = document.getElementById('clear-activity');
        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                if (confirm('Are you sure you want to clear all recent activity?')) {
                    const activityItems = document.querySelectorAll('.activity-item');
                    activityItems.forEach(item => {
                        item.style.opacity = '0';
                        item.style.transform = 'translateX(-20px)';
                        setTimeout(() => item.remove(), 300);
                    });
                    
                    showNotification('Activity cleared successfully!', 'info');
                }
            });
        }
        
        // Course Card Hover Effects
        courseCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                const codeBadge = this.querySelector('.course-code');
                if (codeBadge) {
                    codeBadge.style.transform = 'scale(1.05)';
                    codeBadge.style.transition = 'transform 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                const codeBadge = this.querySelector('.course-code');
                if (codeBadge) {
                    codeBadge.style.transform = 'scale(1)';
                }
            });
        });
        
        // Action Card Interactions
        const actionCards = document.querySelectorAll('.action-card');
        actionCards.forEach(card => {
            card.addEventListener('click', function(e) {
                e.preventDefault();
                const action = this.dataset.action;
                
                switch(action) {
                    case 'new-assignment':
                        showNotification('Opening assignment creator...', 'info');
                        break;
                    case 'analytics':
                        showNotification('Loading analytics dashboard...', 'info');
                        break;
                    case 'messages':
                        showNotification('Opening messages...', 'info');
                        break;
                    case 'schedule':
                        showNotification('Opening schedule manager...', 'info');
                        break;
                }
            });
        });
        
        // Notification System
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `floating-notification ${type}`;
            notification.innerHTML = `
                <div class="notification-icon">
                    <i class="bi ${getNotificationIcon(type)}"></i>
                </div>
                <div class="notification-message">
                    <p>${message}</p>
                </div>
                <button class="notification-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
            `;
            
            // Add styles if not exists
            if (!document.getElementById('floating-notification-styles')) {
                const style = document.createElement('style');
                style.id = 'floating-notification-styles';
                style.textContent = `
                    .floating-notification {
                        position: fixed;
                        top: 100px;
                        right: 20px;
                        background: var(--bg-card);
                        border: 1px solid var(--border-color);
                        border-left: 4px solid var(--primary-purple);
                        border-radius: 12px;
                        padding: 1rem 1.25rem;
                        display: flex;
                        align-items: center;
                        gap: 1rem;
                        z-index: 9999;
                        animation: slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                        max-width: 400px;
                        backdrop-filter: blur(10px);
                        box-shadow: var(--shadow-lg);
                    }
                    
                    .floating-notification.success {
                        border-left-color: #10B981;
                    }
                    
                    .floating-notification.error {
                        border-left-color: #EF4444;
                    }
                    
                    .floating-notification.info {
                        border-left-color: var(--primary-purple);
                    }
                    
                    .floating-notification.warning {
                        border-left-color: #F59E0B;
                    }
                    
                    .floating-notification .notification-icon {
                        width: 32px;
                        height: 32px;
                        border-radius: 8px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 1rem;
                        color: white;
                    }
                    
                    .floating-notification.success .notification-icon {
                        background: linear-gradient(135deg, #10B981 0%, #34D399 100%);
                    }
                    
                    .floating-notification.error .notification-icon {
                        background: linear-gradient(135deg, #EF4444 0%, #F87171 100%);
                    }
                    
                    .floating-notification.info .notification-icon {
                        background: var(--gradient-purple);
                    }
                    
                    .floating-notification.warning .notification-icon {
                        background: linear-gradient(135deg, #F59E0B 0%, #FBBF24 100%);
                    }
                    
                    .notification-message {
                        flex: 1;
                    }
                    
                    .notification-message p {
                        font-size: 0.9rem;
                        color: var(--text-primary);
                        line-height: 1.4;
                    }
                    
                    .notification-close {
                        background: none;
                        border: none;
                        color: var(--text-muted);
                        cursor: pointer;
                        padding: 0.25rem;
                        border-radius: 6px;
                        transition: all 0.3s ease;
                    }
                    
                    .notification-close:hover {
                        background: rgba(255, 255, 255, 0.1);
                        color: var(--text-primary);
                    }
                    
                    @keyframes slideInRight {
                        from {
                            opacity: 0;
                            transform: translateX(100%);
                        }
                        to {
                            opacity: 1;
                            transform: translateX(0);
                        }
                    }
                `;
                document.head.appendChild(style);
            }
            
            document.body.appendChild(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                notification.style.animation = 'slideInRight 0.3s cubic-bezier(0.4, 0, 0.2, 1) reverse';
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 300);
            }, 5000);
        }
        
        function getNotificationIcon(type) {
            switch(type) {
                case 'success': return 'bi-check-circle';
                case 'error': return 'bi-x-circle';
                case 'warning': return 'bi-exclamation-triangle';
                case 'info': return 'bi-info-circle';
                default: return 'bi-info-circle';
            }
        }
        
        // Initialize tooltips
        initializeTooltips();
    }
    
    function initializeTooltips() {
        const elements = document.querySelectorAll('[title]');
        elements.forEach(el => {
            el.removeAttribute('title');
            
            el.addEventListener('mouseenter', function(e) {
                const tooltip = document.createElement('div');
                tooltip.className = 'tooltip';
                tooltip.textContent = this.getAttribute('data-tooltip') || this.dataset.tooltip;
                document.body.appendChild(tooltip);
                
                const rect = this.getBoundingClientRect();
                tooltip.style.left = rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + 'px';
                tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
            });
            
            el.addEventListener('mouseleave', function() {
                const tooltip = document.querySelector('.tooltip');
                if (tooltip) tooltip.remove();
            });
        });
    }
</script>
@endsection