@extends('layouts.app')

@section('content')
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
        --secondary-green: #10B981;
        --secondary-yellow: #F59E0B;
        
        --bg-primary: #0F0B1F;
        --bg-secondary: #1A1730;
        --bg-card: rgba(34, 31, 63, 0.8);
        --bg-surface: rgba(42, 38, 72, 0.8);
        --bg-hover: rgba(124, 58, 237, 0.1);
        
        --text-primary: #FFFFFF;
        --text-secondary: #C7D2FE;
        --text-muted: #94A3B8;
        --text-accent: #A78BFA;
        
        --border-color: rgba(124, 58, 237, 0.2);
        --border-light: rgba(167, 139, 250, 0.1);
        
        --gradient-purple: linear-gradient(135deg, #7C3AED 0%, #9333EA 100%);
        --gradient-violet: linear-gradient(135deg, #9333EA 0%, #8B5CF6 100%);
        --gradient-lavender: linear-gradient(135deg, #A78BFA 0%, #C4B5FD 100%);
        --gradient-pink: linear-gradient(135deg, #EC4899 0%, #F472B6 100%);
        --gradient-blue: linear-gradient(135deg, #3B82F6 0%, #60A5FA 100%);
        --gradient-green: linear-gradient(135deg, #10B981 0%, #34D399 100%);
        
        --shadow-sm: 0 1px 3px rgba(124, 58, 237, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(124, 58, 237, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(124, 58, 237, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(124, 58, 237, 0.15);
        
        --transition-fast: 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-base: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-slow: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Reset & Base */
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

    .student-dashboard-wrapper {
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
    }

    /* Animated Background */
    .student-bg {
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
        filter: blur(100px);
        opacity: 0.2;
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

    .blob-3 {
        width: 400px;
        height: 400px;
        background: var(--secondary-pink);
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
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
        border-radius: 8px;
        animation-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }

    .shape-1 {
        width: 40px;
        height: 40px;
        top: 20%;
        left: 10%;
        animation: float-shape 15s ease-in-out infinite;
    }

    .shape-2 {
        width: 30px;
        height: 30px;
        top: 60%;
        right: 15%;
        animation: float-shape 20s ease-in-out infinite reverse;
    }

    .shape-3 {
        width: 50px;
        height: 50px;
        bottom: 20%;
        left: 20%;
        animation: float-shape 25s ease-in-out infinite;
    }

    @keyframes float-blob {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(30px, -40px) rotate(120deg); opacity: 0.3; }
        66% { transform: translate(-20px, 30px) rotate(240deg); opacity: 0.2; }
    }

    @keyframes pulse-blob {
        0%, 100% { 
            transform: scale(1) translate(-50%, -50%);
            opacity: 0.2;
        }
        50% { 
            transform: scale(1.2) translate(-50%, -50%);
            opacity: 0.3;
        }
    }

    @keyframes float-shape {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-30px) rotate(180deg); }
    }

    /* Container */
    .student-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 1.5rem;
        position: relative;
        z-index: 1;
        animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Header */
    .student-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 0;
        margin-bottom: 2rem;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid var(--border-light);
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .logo i {
        font-size: 2rem;
        color: var(--purple-light);
        background: var(--gradient-purple);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .logo h1 {
        font-size: 1.5rem;
        font-weight: 800;
        background: var(--gradient-purple);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -0.5px;
    }

    .logo-badge {
        background: rgba(124, 58, 237, 0.2);
        color: var(--purple-light);
        padding: 0.25rem 0.75rem;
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
        border-color: var(--purple-light);
        box-shadow: var(--shadow-md);
    }

    .date-display i {
        color: var(--purple-light);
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

    .header-right {
        display: flex;
        align-items: center;
        gap: 1rem;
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
        border-color: var(--purple-light);
        color: var(--purple-light);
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
        border-color: var(--purple-light);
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
        font-weight: 700;
        color: white;
        font-size: 1.25rem;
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

    /* Welcome Section */
    .welcome-section {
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

    .welcome-section::before {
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
        background: linear-gradient(135deg, var(--text-primary) 0%, var(--purple-light) 100%);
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
        border-color: var(--purple-light);
        color: var(--purple-light);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .quick-attendance {
        background: var(--gradient-purple);
        border: none;
        color: white;
    }

    .quick-attendance:hover {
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
        border-color: var(--purple-light);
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
        color: var(--purple-light);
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
    .student-main-content {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 3rem;
    }

    @media (max-width: 1024px) {
        .student-main-content {
            grid-template-columns: 1fr;
        }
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
        color: var(--purple-light);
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
        border-color: var(--purple-light);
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
        color: var(--purple-light);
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
        color: var(--purple-light);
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

    .course-actions {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .enter-course {
        flex: 1;
        background: var(--gradient-purple);
        border: none;
        color: white;
        justify-content: center;
    }

    .enter-course:hover {
        background: var(--gradient-purple);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(124, 58, 237, 0.3);
    }

    .view-details {
        flex: 1;
        justify-content: center;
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
        color: var(--purple-light);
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
        gap: 1.5rem;
    }

    /* Quick Stats */
    .quick-stats-section {
        background: var(--bg-card);
        border-radius: 24px;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .stat-card.mini {
        background: var(--bg-surface);
        border-radius: 16px;
        padding: 1.25rem;
        border: 1px solid var(--border-light);
        transition: var(--transition-base);
    }

    .stat-card.mini:hover {
        border-color: var(--purple-light);
        transform: translateY(-3px);
    }

    .stat-card.mini .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        margin-bottom: 0.75rem;
        background: var(--gradient-purple);
        color: white;
    }

    .stat-card.mini .stat-content h3 {
        font-size: 0.9rem;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
        font-weight: 600;
    }

    .stat-card.mini .stat-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-primary);
    }

    /* Schedule Section */
    .schedule-section {
        background: var(--bg-card);
        border-radius: 24px;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
    }

    .view-all {
        color: var(--purple-light);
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
        border-color: var(--purple-light);
        background: rgba(124, 58, 237, 0.05);
    }

    .timeline-item:hover {
        border-color: var(--purple-light);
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

    /* Deadlines Section */
    .deadlines-section {
        background: var(--bg-card);
        border-radius: 24px;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
    }

    .deadlines-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .deadline-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.25rem;
        background: var(--bg-surface);
        border-radius: 16px;
        border: 1px solid var(--border-light);
        transition: var(--transition-base);
    }

    .deadline-item:hover {
        border-color: var(--purple-light);
        transform: translateX(5px);
    }

    .deadline-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: var(--gradient-purple);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
        flex-shrink: 0;
    }

    .deadline-content {
        flex: 1;
    }

    .deadline-content h4 {
        font-size: 0.95rem;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
        font-weight: 600;
    }

    .deadline-content p {
        font-size: 0.875rem;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
    }

    .deadline-time {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* Activity Section */
    .activity-section {
        background: var(--bg-card);
        border-radius: 24px;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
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
        border-color: var(--purple-light);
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

    .activity-icon:first-child {
        background: var(--gradient-purple);
    }

    .activity-icon:nth-child(2) {
        background: var(--gradient-green);
    }

    .activity-icon:nth-child(3) {
        background: var(--gradient-blue);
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

    /* Responsive Design */
    @media (max-width: 1200px) {
        .student-container {
            padding: 0 1rem;
        }
        
        .welcome-section {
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
        .student-header {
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
    }

    @media (max-width: 480px) {
        .welcome-section,
        .courses-section,
        .quick-stats-section,
        .schedule-section,
        .deadlines-section,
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
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="student-dashboard-wrapper">
    <!-- Animated Background -->
    <div class="student-bg">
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
    <div class="student-container">
        <!-- Header -->
        <header class="student-header">  
            <div class="header-center">
                <div class="date-display">
                    <i class="bi bi-calendar3"></i>
                    <span>{{ now()->format('l, F j, Y') }}</span>
                    <div class="time-display" id="live-clock">00:00:00</div>
                </div>
            </div>
            
            <div class="header-right">
                <div class="header-actions">
                    <button class="notification-btn">
                        <i class="bi bi-bell"></i>
                        <span class="notification-badge">2</span>
                    </button>
                    <div class="user-profile">
                        <div class="avatar">
                            {{ substr(Auth::guard('student')->user()->name, 0, 1) }}
                        </div>
                        <div class="user-info">
                            <span class="user-name">{{ Auth::guard('student')->user()->name }}</span>
                            <span class="user-role">{{ Auth::guard('student')->user()->student_id }}</span>
                        </div>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                </div>
            </div>
        </header>

        <!-- Welcome Section -->
        <section class="welcome-section">
            <div class="welcome-content">
                <h1 class="welcome-title">
                    <span class="greeting" id="dynamic-greeting">Good Morning,</span>
                    <span class="name">{{ Auth::guard('student')->user()->name }}! 👨‍🎓</span>
                </h1>
                <p class="welcome-message">Welcome back to your learning dashboard. Track your courses, attendance, and assignments in one place.</p>
                <div class="welcome-actions">
                    <button class="btn-action quick-attendance">
                        <i class="bi bi-qr-code-scan"></i>
                        Scan Attendance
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
                        <i class="bi bi-journals"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Enrolled Courses</span>
                        <span class="stat-value">{{ $courses->count() }}</span>
                        <span class="stat-subtext">This semester</span>
                    </div>
                </div>
                <div class="stat">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Attendance Rate</span>
                        <span class="stat-value">{{ rand(85, 95) }}%</span>
                        <span class="stat-subtext">Overall</span>
                    </div>
                </div>
                <div class="stat">
                    <div class="stat-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Next Class</span>
                        <span class="stat-value">10:30 AM</span>
                        <span class="stat-subtext">Algorithms</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content -->
        <main class="student-main-content">
            <!-- Left Column -->
            <div class="left-column">
                <!-- Courses Section -->
                <section class="courses-section">
                    <div class="section-header">
                        <div class="section-title">
                            <div class="title-icon">
                                <i class="bi bi-book-half"></i>
                            </div>
                            <div>
                                <h2>My Courses</h2>
                                <p class="section-subtitle">Spring Semester 2024</p>
                            </div>
                        </div>
                        <div class="section-actions">
                            <div class="filter-tabs">
                                <button class="tab active" data-filter="all">All</button>
                                <button class="tab" data-filter="ongoing">Ongoing</button>
                                <button class="tab" data-filter="completed">Completed</button>
                            </div>
                        </div>
                    </div>
                    
                    @if($courses->count() > 0)
                    <div class="courses-grid">
                        @foreach($courses as $course)
                        <div class="course-card">
                            <div class="course-card-header">
                                <div class="course-code">{{ $course->code }}</div>
                                <div class="course-badge">Spring 2024</div>
                            </div>
                            <div class="course-card-body">
                                <h3 class="course-title">{{ $course->name }}</h3>
                                <p class="course-department">Computer Science Department</p>
                                
                                <div class="course-meta">
                                    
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
                                        <span class="progress-label">Your Attendance</span>
                                        <span class="progress-value">{{ rand(85, 95) }}%</span>
                                    </div>
                                    <div class="progress-container">
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: {{ rand(85, 95) }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="course-actions">
                                    <a href="{{ route('student.subject', $course->id) }}" class="btn-action enter-course">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                        Enter Course
                                    </a>
                                    <button class="btn-action view-details">
                                        <i class="bi bi-info-circle"></i>
                                        Details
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
                        <h3>No Courses Enrolled</h3>
                        <p>You haven't been enrolled in any courses yet. Please contact your department.</p>
                        <button class="btn-action request-courses">
                            <i class="bi bi-envelope-plus"></i>
                            Request Enrollment
                        </button>
                    </div>
                    @endif
                </section>
            </div>

            <!-- Right Column -->
            <div class="right-column">
                <!-- Quick Stats -->
                <section class="quick-stats-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="bi bi-graph-up"></i>
                            Quick Stats
                        </h2>
                    </div>
                    <div class="stats-grid">
                        <div class="stat-card mini">
                            <div class="stat-icon">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Classes Attended</h3>
                                <p class="stat-value">{{ rand(25, 40) }}</p>
                            </div>
                        </div>
                        <div class="stat-card mini">
                            <div class="stat-icon">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Assignments Done</h3>
                                <p class="stat-value">{{ rand(8, 15) }}</p>
                            </div>
                        </div>
                        <div class="stat-card mini">
                            <div class="stat-icon">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Pending Tasks</h3>
                                <p class="stat-value">{{ rand(2, 5) }}</p>
                            </div>
                        </div>
                        <div class="stat-card mini">
                            <div class="stat-icon">
                                <i class="bi bi-star"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Overall Grade</h3>
                                <p class="stat-value">A-</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Today's Schedule -->
                <section class="schedule-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="bi bi-calendar2-day-fill"></i>
                            Today's Schedule
                        </h2>
                        <a href="#" class="view-all">View All</a>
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
                                    <p>Room 301 • Prof. Smith</p>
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
                                    <p>Room 205 • Dr. Johnson</p>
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
                                    <p>Lab 102 • Assistant</p>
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

                <!-- Upcoming Deadlines -->
                <section class="deadlines-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="bi bi-calendar2-check"></i>
                            Upcoming Deadlines
                        </h2>
                    </div>
                    
                    <div class="deadlines-list">
                        <div class="deadline-item">
                            <div class="deadline-icon">
                                <i class="bi bi-file-text"></i>
                            </div>
                            <div class="deadline-content">
                                <h4>Algorithms Assignment 3</h4>
                                <p>CS101 - Prof. Smith</p>
                                <span class="deadline-time">
                                    <i class="bi bi-clock"></i>
                                    Due Tomorrow, 11:59 PM
                                </span>
                            </div>
                        </div>
                        
                        <div class="deadline-item">
                            <div class="deadline-icon">
                                <i class="bi bi-file-code"></i>
                            </div>
                            <div class="deadline-content">
                                <h4>Database Project</h4>
                                <p>CS201 - Dr. Johnson</p>
                                <span class="deadline-time">
                                    <i class="bi bi-clock"></i>
                                    Due in 3 days
                                </span>
                            </div>
                        </div>
                        
                        <div class="deadline-item">
                            <div class="deadline-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <div class="deadline-content">
                                <h4>Lab Report</h4>
                                <p>CS102 - Assistant</p>
                                <span class="deadline-time">
                                    <i class="bi bi-clock"></i>
                                    Due next week
                                </span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Recent Activity -->
                <section class="activity-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="bi bi-activity"></i>
                            Recent Activity
                        </h2>
                    </div>
                    
                    <div class="activity-timeline">
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-header">
                                    <h4>Attendance Marked</h4>
                                    <span class="activity-time">Today, 10:30 AM</span>
                                </div>
                                <p class="activity-desc">CS101 - Algorithms</p>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="bi bi-file-earmark-check"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-header">
                                    <h4>Assignment Submitted</h4>
                                    <span class="activity-time">Yesterday</span>
                                </div>
                                <p class="activity-desc">Database Systems Project</p>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="bi bi-chat-left-text"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-header">
                                    <h4>New Announcement</h4>
                                    <span class="activity-time">2 days ago</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">


<script>
    document.addEventListener('DOMContentLoaded', function() {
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
        
        // Animate progress bars
        function animateProgressBars() {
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
        setTimeout(animateProgressBars, 500);
        
        // Course card hover effects
        const courseCards = document.querySelectorAll('.course-card');
        courseCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                const codeBadge = this.querySelector('.course-code');
                if (codeBadge) {
                    codeBadge.style.transform = 'scale(1.05)';
                    codeBadge.style.transition = 'transform 0.3s ease';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                const codeBadge = this.querySelector('.course-code');
                if (codeBadge) {
                    codeBadge.style.transform = 'scale(1)';
                }
            });
        });
        
        // Filter tabs functionality
        const filterTabs = document.querySelectorAll('.tab');
        filterTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                filterTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                const filter = this.dataset.filter;
                // Add filter logic here if needed
            });
        });
        
        // Schedule item hover effects
        const scheduleItems = document.querySelectorAll('.timeline-item');
        scheduleItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                const badge = this.querySelector('.timeline-badge');
                if (badge) {
                    badge.style.transform = 'scale(1.1) rotate(5deg)';
                    badge.style.transition = 'transform 0.3s ease';
                }
            });
            
            item.addEventListener('mouseleave', function() {
                const badge = this.querySelector('.timeline-badge');
                if (badge) {
                    badge.style.transform = 'scale(1) rotate(0deg)';
                }
            });
        });
        
        // Notification button
        const notificationBtn = document.querySelector('.notification-btn');
        if (notificationBtn) {
            notificationBtn.addEventListener('click', function() {
                showNotification('You have 2 new notifications', 'info');
            });
        }
        
        // Quick attendance button
        const attendanceBtn = document.querySelector('.quick-attendance');
        if (attendanceBtn) {
            attendanceBtn.addEventListener('click', function() {
                showNotification('Scan QR code to mark attendance', 'info');
            });
        }
        
        // View schedule button
        const scheduleBtn = document.querySelector('.view-schedule');
        if (scheduleBtn) {
            scheduleBtn.addEventListener('click', function() {
                // Scroll to schedule section
                document.querySelector('.schedule-section').scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        }
        
        // Notification system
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
            `;
            
            // Add styles if not exists
            if (!document.getElementById('notification-styles')) {
                const style = document.createElement('style');
                style.id = 'notification-styles';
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
                        max-width: 350px;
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
                        background: var(--gradient-green);
                    }
                    
                    .floating-notification.error .notification-icon {
                        background: linear-gradient(135deg, #EF4444 0%, #F87171 100%);
                    }
                    
                    .floating-notification.info .notification-icon {
                        background: var(--gradient-purple);
                    }
                    
                    .notification-message {
                        flex: 1;
                    }
                    
                    .notification-message p {
                        font-size: 0.9rem;
                        color: var(--text-primary);
                        line-height: 1.4;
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
                case 'info': return 'bi-info-circle';
                default: return 'bi-info-circle';
            }
        }
    });
</script>
@endsection