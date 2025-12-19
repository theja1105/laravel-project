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

    .attendance-wrapper {
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
    }

    /* Animated Background */
    .attendance-bg {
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

    /* Main Container */
    .attendance-container {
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

    /* Header Section */
    .attendance-header {
        padding: 1.5rem 0;
        margin-bottom: 2rem;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid var(--border-light);
    }

    .header-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .back-section {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .back-btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: var(--transition-base);
        width: fit-content;
    }

    .back-btn:hover {
        border-color: var(--purple-light);
        color: var(--purple-light);
        transform: translateX(-5px);
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .breadcrumb i {
        font-size: 0.75rem;
    }

    .breadcrumb .active {
        color: var(--purple-light);
        font-weight: 600;
    }

    .user-section {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.75rem 1.25rem 0.75rem 1rem;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        min-width: 220px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--gradient-purple);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: white;
        font-size: 1rem;
    }

    .user-details {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.95rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-role {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .header-main {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 2rem;
    }

    .course-info {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .course-icon {
        width: 64px;
        height: 64px;
        background: var(--gradient-purple);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        box-shadow: var(--shadow-lg);
        animation: pulse-icon 4s ease-in-out infinite;
    }

    @keyframes pulse-icon {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .course-details {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .course-title {
        font-size: 2rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1.2;
    }

    .course-meta {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: var(--bg-surface);
        border: 1px solid var(--border-light);
        border-radius: 8px;
        color: var(--text-secondary);
        font-size: 0.85rem;
        font-weight: 500;
    }

    .meta-item i {
        color: var(--purple-light);
    }

    .header-actions {
        display: flex;
        gap: 0.75rem;
    }

    .header-action-btn {
        padding: 0.875rem 1.5rem;
        border: 1px solid var(--border-color);
        background: var(--bg-surface);
        border-radius: 12px;
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: var(--transition-base);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        white-space: nowrap;
    }

    .header-action-btn:hover {
        border-color: var(--purple-light);
        color: var(--purple-light);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .header-action-btn.primary {
        background: var(--gradient-purple);
        border: none;
        color: white;
    }

    .header-action-btn.primary:hover {
        background: var(--gradient-purple);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(124, 58, 237, 0.3);
    }

    /* Stats Overview */
    .stats-overview {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
        animation: slideUp 0.6s ease-out 0.2s both;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .stat-card {
        background: var(--bg-card);
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        transition: var(--transition-base);
        display: flex;
        flex-direction: column;
        gap: 1rem;
        backdrop-filter: blur(10px);
    }

    .stat-card:hover {
        border-color: var(--purple-light);
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }

    .stat-icon.purple {
        background: var(--gradient-purple);
    }

    .stat-icon.violet {
        background: var(--gradient-violet);
    }

    .stat-icon.lavender {
        background: var(--gradient-lavender);
    }

    .stat-icon.pink {
        background: var(--gradient-pink);
    }

    .stat-content {
        display: flex;
        align-items: baseline;
        gap: 0.75rem;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1;
    }

    .stat-label {
        font-size: 0.9rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    .stat-trend {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-muted);
        font-size: 0.8rem;
        margin-top: auto;
    }

    .stat-trend i {
        color: var(--secondary-green);
    }

    /* Attendance Content */
    .attendance-content {
        margin-bottom: 3rem;
        animation: fadeInUp 0.6s ease-out 0.4s both;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Attendance Grid */
    .attendance-grid {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 2rem;
    }

    @media (max-width: 1024px) {
        .attendance-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Table Section */
    .table-section {
        background: var(--bg-card);
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
    }

    .section-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--border-light);
        background: var(--bg-surface);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1.5rem;
    }

    @media (max-width: 768px) {
        .section-header {
            flex-direction: column;
            align-items: stretch;
        }
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .section-title h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .section-title i {
        color: var(--purple-light);
        font-size: 1.5rem;
    }

    .record-badge {
        background: var(--gradient-purple);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .table-controls {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .search-box {
        position: relative;
        min-width: 250px;
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
    }

    .search-box input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.5rem;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        color: var(--text-primary);
        font-size: 0.9rem;
        transition: var(--transition-base);
    }

    .search-box input:focus {
        outline: none;
        border-color: var(--purple-light);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
    }

    .filter-dropdown select {
        padding: 0.75rem 1rem;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        color: var(--text-primary);
        font-size: 0.9rem;
        min-width: 160px;
        cursor: pointer;
        transition: var(--transition-base);
    }

    .filter-dropdown select:focus {
        outline: none;
        border-color: var(--purple-light);
    }

    /* Table Container */
    .table-container {
        overflow-x: auto;
        max-height: 600px;
        overflow-y: auto;
    }

    .attendance-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 1000px;
    }

    .attendance-table thead {
        background: var(--bg-surface);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .attendance-table th {
        padding: 1.25rem 1.5rem;
        text-align: left;
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--border-light);
        white-space: nowrap;
    }

    .attendance-table th i {
        margin-right: 0.5rem;
        color: var(--purple-light);
        font-size: 0.9rem;
    }

    .attendance-table tbody tr {
        transition: var(--transition-base);
        border-bottom: 1px solid var(--border-light);
    }

    .attendance-table tbody tr:hover {
        background: var(--bg-hover);
    }

    .attendance-table tbody tr:nth-child(even) {
        background: rgba(255, 255, 255, 0.02);
    }

    .attendance-table tbody tr:nth-child(even):hover {
        background: var(--bg-hover);
    }

    .attendance-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
    }

    /* Student Cell */
    .student-cell {
        min-width: 250px;
    }

    .student-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .student-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--gradient-purple);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: white;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .student-details {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .student-name {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.95rem;
    }

    .student-email {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    /* ID Cell */
    .id-cell {
        min-width: 120px;
    }

    .id-badge {
        padding: 0.5rem 1rem;
        background: rgba(56, 161, 105, 0.1);
        color: #10B981;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        border: 1px solid rgba(56, 161, 105, 0.3);
    }

    /* Date Cell */
    .date-cell {
        min-width: 100px;
    }

    .date-display {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .date-day {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        min-width: 30px;
        text-align: center;
    }

    .date-info {
        display: flex;
        flex-direction: column;
        gap: 0.125rem;
    }

    .date-month {
        font-size: 0.85rem;
        color: var(--purple-light);
        font-weight: 600;
        text-transform: uppercase;
    }

    .date-year {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Time Cell */
    .time-cell {
        min-width: 100px;
    }

    .time-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: rgba(59, 130, 246, 0.1);
        color: #3B82F6;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }

    .time-badge i {
        font-size: 0.8rem;
    }

    /* Status Cell */
    .status-cell {
        min-width: 100px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .status-badge.present {
        background: rgba(16, 185, 129, 0.15);
        color: #10B981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .status-badge.absent {
        background: rgba(239, 68, 68, 0.15);
        color: #EF4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    /* Action Cell */
    .action-cell {
        min-width: 150px;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background: var(--bg-surface);
        color: var(--text-muted);
        cursor: pointer;
        transition: var(--transition-base);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        border-color: var(--purple-light);
    }

    .view-btn:hover {
        color: #3B82F6;
        border-color: #3B82F6;
    }

    .edit-btn:hover {
        color: #F59E0B;
        border-color: #F59E0B;
    }

    .delete-btn:hover {
        color: #EF4444;
        border-color: #EF4444;
    }

    /* Table Footer */
    .table-footer {
        padding: 1.5rem;
        border-top: 1px solid var(--border-light);
        background: var(--bg-surface);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pagination-info {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .export-actions {
        display: flex;
        gap: 0.75rem;
    }

    .export-btn {
        padding: 0.75rem 1.25rem;
        border: 1px solid var(--border-color);
        background: var(--bg-surface);
        border-radius: 10px;
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: var(--transition-base);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        white-space: nowrap;
    }

    .export-btn:hover {
        border-color: var(--purple-light);
        color: var(--purple-light);
        transform: translateY(-2px);
    }

    /* Sidebar Section */
    .sidebar-section {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* Summary Card */
    .summary-card {
        background: var(--bg-card);
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
    }

    .summary-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .summary-header i {
        color: var(--purple-light);
        font-size: 1.25rem;
    }

    .summary-header h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .summary-content {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem;
        background: var(--bg-surface);
        border-radius: 12px;
        border: 1px solid var(--border-light);
        transition: var(--transition-base);
    }

    .summary-item:hover {
        border-color: var(--purple-light);
        transform: translateX(5px);
    }

    .item-label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .item-label i {
        color: var(--purple-light);
    }

    .item-value {
        font-weight: 700;
        color: var(--text-primary);
        font-size: 1.1rem;
    }

    /* Activity Card */
    .activity-card {
        background: var(--bg-card);
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
    }

    .activity-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .activity-header i {
        color: var(--purple-light);
        font-size: 1.25rem;
    }

    .activity-header h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 0.75rem;
        background: var(--bg-surface);
        border-radius: 12px;
        border: 1px solid var(--border-light);
        transition: var(--transition-base);
    }

    .activity-item:hover {
        border-color: var(--purple-light);
        transform: translateX(5px);
    }

    .activity-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: var(--gradient-purple);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        color: white;
        flex-shrink: 0;
    }

    .activity-content {
        flex: 1;
    }

    .activity-content p {
        font-size: 0.9rem;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
        line-height: 1.4;
    }

    .activity-time {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Quick Actions Card */
    .quick-actions-card {
        background: var(--bg-card);
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        backdrop-filter: blur(10px);
    }

    .actions-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .actions-header i {
        color: var(--purple-light);
        font-size: 1.25rem;
    }

    .actions-header h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .actions-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .action-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.875rem 1rem;
        background: var(--bg-surface);
        border: 1px solid var(--border-light);
        border-radius: 12px;
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: var(--transition-base);
    }

    .action-link:hover {
        border-color: var(--purple-light);
        color: var(--purple-light);
        transform: translateX(5px);
    }

    .action-link i {
        color: var(--purple-light);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--bg-card);
        border-radius: 20px;
        border: 2px dashed var(--border-color);
        backdrop-filter: blur(10px);
        animation: fadeIn 0.8s ease-out;
    }

    .empty-icon {
        font-size: 5rem;
        color: var(--purple-light);
        margin-bottom: 1.5rem;
        opacity: 0.5;
    }

    .empty-state h2 {
        font-size: 2rem;
        color: var(--text-primary);
        margin-bottom: 1rem;
        font-weight: 700;
    }

    .empty-message {
        color: var(--text-muted);
        font-size: 1.1rem;
        max-width: 500px;
        margin: 0 auto 2.5rem;
        line-height: 1.6;
    }

    .empty-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .empty-btn {
        padding: 1rem 2rem;
        background: var(--gradient-purple);
        border: none;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        text-decoration: none;
        transition: var(--transition-base);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        box-shadow: 0 6px 20px rgba(124, 58, 237, 0.3);
    }

    .empty-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
        color: white;
    }

    .empty-btn.secondary {
        background: var(--bg-surface);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        box-shadow: none;
    }

    .empty-btn.secondary:hover {
        border-color: var(--purple-light);
        color: var(--purple-light);
        background: var(--bg-surface);
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .attendance-container {
            padding: 0 1rem;
        }
        
        .header-main {
            flex-direction: column;
            align-items: flex-start;
            gap: 1.5rem;
        }
        
        .header-actions {
            width: 100%;
            justify-content: flex-start;
        }
    }

    @media (max-width: 768px) {
        .attendance-header {
            margin-bottom: 1.5rem;
        }
        
        .header-top {
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .user-info {
            width: 100%;
            justify-content: center;
        }
        
        .course-info {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .course-meta {
            justify-content: center;
        }
        
        .stats-overview {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .stat-card {
            padding: 1.25rem;
        }
        
        .table-controls {
            flex-direction: column;
            width: 100%;
        }
        
        .search-box {
            width: 100%;
        }
        
        .filter-dropdown select {
            width: 100%;
        }
        
        .attendance-table th,
        .attendance-table td {
            padding: 1rem;
        }
        
        .student-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .action-btn {
            width: 32px;
            height: 32px;
        }
        
        .table-footer {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
        
        .export-actions {
            width: 100%;
            justify-content: center;
        }
        
        .empty-state {
            padding: 3rem 1rem;
        }
        
        .empty-btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .stats-overview {
            grid-template-columns: 1fr;
        }
        
        .section-title {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
        
        .record-badge {
            align-self: flex-start;
        }
        
        .course-title {
            font-size: 1.5rem;
        }
        
        .empty-state h2 {
            font-size: 1.75rem;
        }
        
        .empty-icon {
            font-size: 4rem;
        }
    }
</style>
<div class="attendance-wrapper">
    <!-- Animated Background -->
    <div class="attendance-bg">
        <div class="purple-blob blob-1"></div>
        <div class="purple-blob blob-2"></div>
        <div class="purple-blob blob-3"></div>
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </div>

    <!-- Main Attendance Container -->
    <div class="attendance-container">
        <!-- Header Section -->
        <div class="attendance-header">
            <div class="header-top">
                <div class="back-section">
                    <a href="{{ url()->previous() }}" class="back-btn">
                        <i class="bi bi-arrow-left"></i>
                        <span>Back</span>
                    </a>
                    <div class="breadcrumb">
                       
                    </div>
                </div>
                
                <div class="user-section">
                    <div class="user-info">
                        <div class="user-avatar">
                            {{ substr(auth('lecturer')->user()->name ?? 'L', 0, 1) }}
                        </div>
                        <div class="user-details">
                            <span class="user-name">{{ auth('lecturer')->user()->name ?? 'Lecturer' }}</span>
                            <span class="user-role">{{ $course->code ?? '' }} Instructor</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="header-main">
                <div class="course-info">
                    <div class="course-icon">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </div>
                    <div class="course-details">
                        <div class="course-meta">
                            <span class="meta-item">
                                <i class="bi bi-code-slash"></i>
                            </span>
                            <span class="meta-item">
                                <i class="bi bi-calendar"></i>
                                Spring 2025
                            </span>
                            <span class="meta-item">
                                <i class="bi bi-people-fill"></i>
                                {{ $attendances->unique('student_id')->count() }} Students
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="header-actions">
                    <button class="header-action-btn" id="refresh-btn">
                        <i class="bi bi-arrow-clockwise"></i>
                        Refresh
                    </button>
                    <button class="header-action-btn primary" id="print-btn">
                        <i class="bi bi-printer-fill"></i>
                        Print Report
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="stats-overview">
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div class="stat-content">
                    <span class="stat-value">{{ $attendances->count() }}</span>
                    <span class="stat-label">Total Records</span>
                </div>
                <div class="stat-trend">
                    <i class="bi bi-graph-up"></i>
                    <span>This month</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon violet">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-content">
                    <span class="stat-value">
                        @if($attendances->count() > 0)
                            {{ $attendances->unique('student_id')->count() }}
                        @else
                            0
                        @endif
                    </span>
                    <span class="stat-label">Unique Students</span>
                </div>
                <div class="stat-trend">
                    <i class="bi bi-graph-up"></i>
                    <span>Enrolled</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon lavender">
                    <i class="bi bi-calendar-week"></i>
                </div>
                <div class="stat-content">
                    <span class="stat-value">
                        @if($attendances->count() > 0)
                            {{ $attendances->unique('date')->count() }}
                        @else
                            0
                        @endif
                    </span>
                    <span class="stat-label">Class Days</span>
                </div>
                <div class="stat-trend">
                    <i class="bi bi-calendar2-week"></i>
                    <span>Sessions</span>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon pink">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="stat-content">
                    <span class="stat-value">
                        @if($attendances->count() > 0)
                            {{ number_format($attendances->unique('student_id')->count() / max(1, $attendances->unique('date')->count()), 1) }}
                        @else
                            0
                        @endif
                    </span>
                    <span class="stat-label">Avg. Daily</span>
                </div>
                <div class="stat-trend">
                    <i class="bi bi-calculator"></i>
                    <span>Attendance Rate</span>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="attendance-content">
            @if($attendances->count() > 0)
            <div class="attendance-grid">
                <!-- Table Section -->
                <div class="table-section">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="bi bi-table"></i>
                            <h2>Attendance Records</h2>
                            <span class="record-badge">{{ $attendances->count() }} records</span>
                        </div>
                        
                        <div class="table-controls">
                            <div class="search-box">
                                <i class="bi bi-search"></i>
                                <input type="text" placeholder="Search students..." id="search-input">
                            </div>
                            <div class="filter-dropdown">
                                <select id="date-filter">
                                    <option value="">All Dates</option>
                                    @foreach($attendances->sortByDesc('date')->unique('date') as $attendance)
                                        <option value="{{ $attendance->date }}">
                                            {{ \Carbon\Carbon::parse($attendance->date)->format('M d, Y') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="table-container">
                        <table class="attendance-table">
                            <thead>
                                <tr>
                                    <th class="student-col">
                                        <i class="bi bi-person"></i>
                                        Student
                                    </th>
                                    <th class="id-col">
                                        <i class="bi bi-id-card"></i>
                                        Student ID
                                    </th>
                                    <th class="date-col">
                                        <i class="bi bi-calendar"></i>
                                        Date
                                    </th>
                                    <th class="time-col">
                                        <i class="bi bi-clock"></i>
                                        Time
                                    </th>
                                    <th class="status-col">
                                        <i class="bi bi-check-circle"></i>
                                        Status
                                    </th>
                                    <th class="action-col">
                                        <i class="bi bi-gear"></i>
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($attendances->sortByDesc('date') as $attendance)
                                <tr class="attendance-row">
                                    <td class="student-cell">
                                        <div class="student-info">
                                            <div class="student-avatar">
                                                {{ substr($attendance->student->name, 0, 1) }}
                                            </div>
                                            <div class="student-details">
                                                <span class="student-name">{{ $attendance->student->name }}</span>
                                                <span class="student-email">{{ $attendance->student->email }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="id-cell">
                                        <span class="id-badge">{{ $attendance->student->student_id }}</span>
                                    </td>
                                    <td class="date-cell">
                                        <div class="date-display">
                                            <span class="date-day">{{ \Carbon\Carbon::parse($attendance->date)->format('d') }}</span>
                                            <div class="date-info">
                                                <span class="date-month">{{ \Carbon\Carbon::parse($attendance->date)->format('M') }}</span>
                                                <span class="date-year">{{ \Carbon\Carbon::parse($attendance->date)->format('Y') }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="time-cell">
                                        <span class="time-badge">
                                            <i class="bi bi-clock-fill"></i>
                                            {{ \Carbon\Carbon::parse($attendance->time)->format('h:i A') }}
                                        </span>
                                    </td>
                                    <td class="status-cell">
                                        <span class="status-badge present">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Present
                                        </span>
                                    </td>
                                    <td class="action-cell">
                                        <div class="action-buttons">
                                            <button class="action-btn view-btn" data-student="{{ $attendance->student_id }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <button class="action-btn edit-btn" data-id="{{ $attendance->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="action-btn delete-btn" data-id="{{ $attendance->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="table-footer">
                        <div class="pagination-info">
                            Showing {{ $attendances->count() }} records
                        </div>
                        <div class="export-actions">
                            <button class="export-btn" id="export-csv">
                                <i class="bi bi-file-earmark-excel"></i>
                                Export CSV
                            </button>
                            <button class="export-btn" id="export-pdf">
                                <i class="bi bi-file-earmark-pdf"></i>
                                Export PDF
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Summary -->
                <div class="sidebar-section">
                    <!-- Attendance Summary -->
                    <div class="summary-card">
                        <div class="summary-header">
                            <i class="bi bi-bar-chart-fill"></i>
                            <h3>Attendance Summary</h3>
                        </div>
                        <div class="summary-content">
                            <div class="summary-item">
                                <div class="item-label">
                                    <i class="bi bi-check-circle"></i>
                                    <span>Total Present</span>
                                </div>
                                <span class="item-value">{{ $attendances->count() }}</span>
                            </div>
                            <div class="summary-item">
                                <div class="item-label">
                                    <i class="bi bi-people"></i>
                                    <span>Unique Students</span>
                                </div>
                                <span class="item-value">{{ $attendances->unique('student_id')->count() }}</span>
                            </div>
                            <div class="summary-item">
                                <div class="item-label">
                                    <i class="bi bi-calendar"></i>
                                    <span>Class Days</span>
                                </div>
                                <span class="item-value">{{ $attendances->unique('date')->count() }}</span>
                            </div>
                            <div class="summary-item">
                                <div class="item-label">
                                    <i class="bi bi-percent"></i>
                                    <span>Attendance Rate</span>
                                </div>
                                <span class="item-value">
                                    @if($attendances->count() > 0)
                                        {{ number_format(($attendances->unique('student_id')->count() / max(1, $attendances->unique('date')->count())) * 100, 1) }}%
                                    @else
                                        0%
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="activity-card">
                        <div class="activity-header">
                            <i class="bi bi-activity"></i>
                            <h3>Recent Activity</h3>
                        </div>
                        <div class="activity-list">
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="bi bi-qr-code-scan"></i>
                                </div>
                                <div class="activity-content">
                                    <p>Generated QR for today's class</p>
                                    <span class="activity-time">Today, 10:30 AM</span>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="bi bi-person-check"></i>
                                </div>
                                <div class="activity-content">
                                    <p>15 students marked present</p>
                                    <span class="activity-time">Yesterday, 2:00 PM</span>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="bi bi-calendar-plus"></i>
                                </div>
                                <div class="activity-content">
                                    <p>Added new class session</p>
                                    <span class="activity-time">2 days ago</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="quick-actions-card">
                        <div class="actions-header">
                            <i class="bi bi-lightning-charge"></i>
                            <h3>Quick Actions</h3>
                        </div>
                        <div class="actions-list">
                            <a href="#" class="action-link">
                                <i class="bi bi-qr-code-scan"></i>
                                Generate QR
                            </a>
                            <a href="/lecturer/dashboard" class="action-link">
                                <i class="bi bi-speedometer2"></i>
                                Dashboard
                            </a>
                            <a href="#" class="action-link">
                                <i class="bi bi-calendar-plus"></i>
                                Add Session
                            </a>
                            <a href="#" class="action-link">
                                <i class="bi bi-download"></i>
                                Export All
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-calendar-x"></i>
                </div>
                <h2>No Attendance Records Found</h2>
                <p class="empty-message">No attendance has been recorded for this course yet. Start by generating a QR code for your class.</p>
                <div class="empty-actions">
                    <a href="{{ url()->previous() }}" class="empty-btn secondary">
                        <i class="bi bi-arrow-left"></i>
                        Back to Courses
                    </a>
                    <a href="/lecturer/dashboard" class="empty-btn">
                        <i class="bi bi-plus-circle"></i>
                        Generate QR Code
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">



<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.getElementById('search-input');
        const attendanceRows = document.querySelectorAll('.attendance-row');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            attendanceRows.forEach(row => {
                const studentName = row.querySelector('.student-name').textContent.toLowerCase();
                const studentId = row.querySelector('.id-badge').textContent.toLowerCase();
                const studentEmail = row.querySelector('.student-email').textContent.toLowerCase();
                
                const matches = studentName.includes(searchTerm) || 
                               studentId.includes(searchTerm) || 
                               studentEmail.includes(searchTerm);
                
                row.style.display = matches ? '' : 'none';
            });
        });

        // Date filter functionality
        const dateFilter = document.getElementById('date-filter');
        
        dateFilter.addEventListener('change', function() {
            const selectedDate = this.value;
            
            attendanceRows.forEach(row => {
                const dateCell = row.querySelector('.date-cell');
                const rowDate = dateCell.getAttribute('data-date') || 
                               dateCell.textContent.trim();
                
                if (!selectedDate || rowDate.includes(selectedDate)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Export CSV functionality
        const exportCsvBtn = document.getElementById('export-csv');
        
        exportCsvBtn.addEventListener('click', function() {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="bi bi-hourglass-split"></i> Exporting...';
            this.disabled = true;
            
            setTimeout(() => {
                // Create CSV content
                const headers = ['Student Name', 'Student ID', 'Date', 'Time', 'Status'];
                const rows = Array.from(attendanceRows).map(row => {
                    const name = row.querySelector('.student-name').textContent;
                    const id = row.querySelector('.id-badge').textContent;
                    const date = row.querySelector('.date-day').textContent + ' ' + 
                                row.querySelector('.date-month').textContent + ' ' + 
                                row.querySelector('.date-year').textContent;
                    const time = row.querySelector('.time-badge').textContent.replace('🕒 ', '');
                    const status = row.querySelector('.status-badge').textContent;
                    
                    return `"${name}","${id}","${date}","${time}","${status}"`;
                });
                
                const csvContent = [headers.join(','), ...rows].join('\n');
                
                // Create download link
                const blob = new Blob([csvContent], { type: 'text/csv' });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `attendance-${new Date().toISOString().split('T')[0]}.csv`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);
                
                this.innerHTML = originalText;
                this.disabled = false;
                
                showNotification('CSV exported successfully!', 'success');
            }, 1000);
        });

        // Export PDF functionality
        const exportPdfBtn = document.getElementById('export-pdf');
        
        exportPdfBtn.addEventListener('click', function() {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="bi bi-hourglass-split"></i> Generating...';
            this.disabled = true;
            
            setTimeout(() => {
                window.print();
                this.innerHTML = originalText;
                this.disabled = false;
                showNotification('PDF generated successfully!', 'success');
            }, 1500);
        });

        // Print button
        const printBtn = document.getElementById('print-btn');
        
        printBtn.addEventListener('click', function() {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="bi bi-hourglass-split"></i> Preparing...';
            this.disabled = true;
            
            setTimeout(() => {
                window.print();
                this.innerHTML = originalText;
                this.disabled = false;
            }, 1000);
        });

        // Refresh button
        const refreshBtn = document.getElementById('refresh-btn');
        
        refreshBtn.addEventListener('click', function() {
            this.classList.add('loading');
            this.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Refreshing...';
            
            setTimeout(() => {
                window.location.reload();
            }, 800);
        });

        // Row hover effects
        attendanceRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
                this.style.transition = 'transform 0.3s ease';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });

        // Action button functionality
        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const studentId = this.dataset.student;
                showNotification(`Viewing student ${studentId} details`, 'info');
            });
        });
        
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const attendanceId = this.dataset.id;
                showNotification(`Editing attendance record ${attendanceId}`, 'info');
            });
        });
        
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const attendanceId = this.dataset.id;
                if (confirm('Are you sure you want to delete this attendance record?')) {
                    showNotification('Attendance record deleted!', 'success');
                }
            });
        });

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