<?php
include 'rightsidebar_menu.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content=="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <title>FraudGuard Pro | Executive Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Corporate Theme Integration - Using Quantech Design System */
        :root {
            --primary-corporate: #1a3a5f;
            --secondary-corporate: #2c5282;
            --accent-corporate: #3b82f6;
            --neutral-light: #f8fafc;
            --neutral-mid: #e2e8f0;
            --neutral-dark: #4a5568;
            --success-corporate: #10b981;
            --warning-corporate: #f59e0b;
            --critical-corporate: #ef4444;
            --sidebar-bg: #1e293b;
            --sidebar-text: rgba(255, 255, 255, 0.85);
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --transition-ease: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        
        * {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f4f8;
            color: #2d3748;
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Header Styles */
        .header {
            background: linear-gradient(135deg, var(--primary-corporate), var(--secondary-corporate));
            color: white;
            padding: 0.95rem 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 72px;
        }
        
        .header-title-group {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
            max-width: 65%;
        }
        
        .header h1 {
            margin: 0;
            font-size: 1.65rem;
            font-weight: 600;
            letter-spacing: -0.5px;
            line-height: 1.3;
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
        }
        
        .header h1 i {
            font-size: 1.8rem;
            color: var(--accent-corporate);
        }
        
        .tagline {
            font-size: 0.98rem;
            font-weight: 400;
            letter-spacing: 0.3px;
            opacity: 0.92;
            color: rgba(255, 255, 255, 0.92);
            margin: 0;
            line-height: 1.4;
            display: block;
            font-style: italic;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-shrink: 0;
        }
        
        .system-status {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(16, 185, 129, 0.15);
            color: #047857;
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.875rem;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        
        .status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            flex-shrink: 0;
        }
        
        .btn-menu {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.45rem 1.1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            border-radius: 4px;
            transition: var(--transition-ease);
            height: 38px;
        }
        
        .btn-menu:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-1px);
        }
        
        .user-info {
            text-align: right;
            min-width: 180px;
        }
        
        #currentUser {
            font-weight: 600;
            color: white;
            font-size: 1.05rem;
        }
        
        .header-environment {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.9rem;
            margin-top: 4px;
            letter-spacing: 0.3px;
        }
        
        /* Main Content */
        .main-container {
            display: flex;
            padding: 1.5rem;
            max-width: 1800px;
            margin: 0 auto;
            width: 100%;
        }
        
        .dashboard-content {
            flex: 1;
            padding-left: 1.5rem;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin: 1.5rem 0;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            padding: 1.5rem;
            text-align: center;
            border-top: 4px solid var(--neutral-mid);
            transition: var(--transition-ease);
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card.high-risk { border-top-color: var(--critical-corporate); }
        .stat-card.flagged { border-top-color: var(--warning-corporate); }
        .stat-card.approved { border-top-color: var(--success-corporate); }
        .stat-card.total { border-top-color: var(--accent-corporate); }
        
        .stat-label {
            font-size: 1.05rem;
            font-weight: 600;
            color: var(--neutral-dark);
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .stat-value {
            font-size: 2.25rem;
            font-weight: 700;
            margin: 0.5rem 0;
        }
        
        .high-value { color: var(--critical-corporate); }
        .medium-value { color: var(--warning-corporate); }
        .low-value { color: var(--success-corporate); }
        
        .stat-desc {
            color: var(--neutral-dark);
            font-size: 0.9rem;
            opacity: 0.85;
            margin-top: 0.25rem;
        }
        
        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.75rem;
            margin-top: 1.5rem;
        }
        
        @media (max-width: 1100px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .dashboard-panel {
            background: white;
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            padding: 1.75rem;
            margin-bottom: 1.5rem;
        }
        
        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 1rem;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid var(--neutral-mid);
        }
        
        .panel-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--secondary-corporate);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .panel-actions {
            display: flex;
            gap: 0.75rem;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition-ease);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
        }
        
        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }
        
        .btn-primary {
            background: var(--accent-corporate);
            color: white;
            border: none;
        }
        
        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid var(--accent-corporate);
            color: var(--accent-corporate);
        }
        
        .btn-outline:hover {
            background: rgba(59, 130, 246, 0.08);
        }
        
        /* Charts */
        .chart-container {
            height: 280px;
            position: relative;
            margin-top: 1rem;
        }
        
        .mini-chart {
            height: 40px;
            background: var(--neutral-light);
            border-radius: 4px;
            margin-top: 0.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .chart-bar {
            position: absolute;
            bottom: 0;
            width: 8px;
            background: var(--accent-corporate);
            border-radius: 2px 2px 0 0;
            transition: height 0.5s ease;
        }
        
        /* Alerts */
        .alert-item {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 0.75rem;
            border-left: 3px solid var(--neutral-mid);
            background: var(--neutral-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .alert-item.critical {
            border-left-color: var(--critical-corporate);
            background: #fef2f2;
        }
        
        .alert-item.warning {
            border-left-color: var(--warning-corporate);
            background: #fffbeb;
        }
        
        .alert-item.info {
            border-left-color: var(--accent-corporate);
            background: #eff6ff;
        }
        
        .alert-content {
            flex: 1;
        }
        
        .alert-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .alert-time {
            font-size: 0.8rem;
            color: var(--neutral-dark);
            opacity: 0.7;
        }
        
        .alert-actions button {
            padding: 0.35rem 0.75rem;
            font-size: 0.85rem;
        }
        
        /* Transactions Table */
        .transactions-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        .transactions-table th {
            background: var(--neutral-light);
            padding: 0.75rem 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--secondary-corporate);
            border-bottom: 2px solid var(--neutral-mid);
        }
        
        .transactions-table td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--neutral-mid);
            color: var(--neutral-dark);
        }
        
        .transactions-table tr:hover {
            background: var(--neutral-light);
        }
        
        .risk-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .risk-high { background: #fee2e2; color: var(--critical-corporate); }
        .risk-medium { background: #ffedd5; color: var(--warning-corporate); }
        .risk-low { background: #dcfce7; color: var(--success-corporate); }
        
        /* AI Security Warning */
        .robo-security-warning {
            background: #0f172a;
            color: #39FF14;
            border: 1px solid #39FF14;
            border-radius: 8px;
            padding: 1.25rem;
            margin: 1.5rem 0;
            font-family: 'Courier New', monospace;
            box-shadow: 0 0 10px rgba(57, 255, 20, 0.25);
            position: relative;
            overflow: hidden;
        }
        
        .robo-security-warning::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                rgba(57, 255, 20, 0.1) 0%,
                rgba(57, 255, 20, 0.05) 50%,
                rgba(57, 255, 20, 0.1) 100%
            );
            transform: rotate(30deg);
            animation: scan 8s linear infinite;
        }
        
        @keyframes scan {
            0% { top: -50%; }
            100% { top: 150%; }
        }
        
        .robo-security-warning strong {
            color: #39FF14;
            text-shadow: 0 0 5px #39FF14;
        }
        
        /* Sidebar Menu */
        .offcanvas-end {
            width: 320px;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15);
            border-left: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .offcanvas-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.25rem 1.5rem;
            background: rgba(0, 0, 0, 0.1);
        }
        
        .offcanvas-title {
            font-weight: 700;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
        }
        
        .btn-close {
            filter: brightness(0) invert(1);
        }
        
        .menu-section {
            padding: 0.75rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
            background: rgba(0, 0, 0, 0.08);
        }
        
        .list-group-item {
            background: transparent;
            border: none;
            color: var(--sidebar-text);
            padding: 0.85rem 1.75rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--transition-ease);
            border-left: 3px solid transparent;
        }
        
        .list-group-item:hover {
            background: rgba(59, 130, 246, 0.15);
            color: white;
            border-left: 3px solid var(--accent-corporate);
            padding-left: 1.65rem;
        }
        
        .list-group-item.active {
            background: #334155;
            color: white;
            border-left: 3px solid var(--accent-corporate);
            font-weight: 600;
            position: relative;
        }
        
        .list-group-item.active::after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--accent-corporate);
        }
        
        .list-group-item i {
            width: 24px;
            text-align: center;
            font-size: 1.1rem;
            min-width: 24px;
        }
        
        .menu-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.6;
            background: rgba(0, 0, 0, 0.1);
            margin-top: auto;
        }
        
        .menu-footer .version {
            display: block;
            margin-top: 0.5rem;
            font-weight: 500;
            color: var(--accent-corporate);
        }
        
        /* Footer */
        .footer {
            background: var(--primary-corporate);
            color: rgba(255, 255, 255, 0.85);
            text-align: center;
            padding: 1.5rem;
            margin-top: 2rem;
            font-size: 0.92rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .main-container {
                flex-direction: column;
                padding: 1rem;
            }
            
            .dashboard-content {
                padding-left: 0;
                padding-right: 0;
            }
            
            .header-title-group {
                max-width: 100%;
            }
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
                padding: 1rem;
            }
            
            .header-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
        /* ========== MOBILE RENDERING OPTIMIZATIONS ========== */

/* 1. Global Box-Sizing & Font Smoothing */
*, *::before, *::after {
    box-sizing: border-box;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    text-rendering: optimizeLegibility;
}

/* 2. High-DPI/Retina Image & Icon Clarity */
img, svg, i[class*="fa-"] {
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
    transform: translateZ(0);
    will-change: transform;
}

/* 3. GPU Acceleration for Animated/Interactive Elements */
.stat-card, 
.transaction-item, 
.btn, 
.tab, 
.notification {
    transform: translateZ(0);
    will-change: transform;
    backface-visibility: hidden;
    perspective: 1000px;
}

/* 4. Touch Optimization - Prevent Blur on Tap */
* {
    -webkit-tap-highlight-color: transparent;
    touch-action: manipulation;
}

/* 5. Viewport-Responsive Typography */
@media (max-width: 768px) {
    body {
        font-size: 16px; /* Prevents iOS zoom-on-input */
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }
    
    h1, .header-title-group h1 {
        font-size: clamp(1.5rem, 4.5vw, 1.8rem);
        line-height: 1.3;
    }
    
    .stat-value {
        font-size: clamp(1.75rem, 5vw, 2.25rem);
    }
    
    .panel-title {
        font-size: clamp(1.25rem, 4vw, 1.5rem);
    }
}

/* 6. Optimized Shadows for Mobile Performance */
@media (max-width: 768px) {
    .stat-card, 
    .panel, 
    .auth-panel,
    .security-notice {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); /* Lighter shadow */
    }
    
    .stat-card:hover,
    .btn:hover {
        transform: none; /* Disable hover lift on touch devices */
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }
}

/* 7. Chart & Canvas Rendering Clarity */
.chart-container, 
.chart-bar {
    image-rendering: pixelated;
    shape-rendering: crispEdges;
}

/* 8. Fix Blurry Borders on High-DPI Screens */
.panel, 
.form-group input, 
.form-group select,
.transaction-list {
    border-width: 1px;
    border-style: solid;
}

@media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
    .panel, 
    .form-group input, 
    .form-group select {
        border-width: 0.5px; /* Subpixel borders for Retina */
    }
}

/* 9. Notification Animation Optimization */
.notification {
    will-change: transform;
    transform: translate3d(400px, 0, 0); /* Use 3D transform for smoother animation */
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.notification.show {
    transform: translate3d(0, 0, 0);
}

/* 10. Fix Header Icon Color Syntax Error */
.header-title-group h1 i {
    color: #60a5fa; /* Ensure valid hex */
    display: inline-flex;
    align-items: center;
}

/* Fix invalid CSS in original: color: yellow(255, 255, 255, 0.85) */
.header-environment {
    color: rgba(255, 255, 255, 0.85); /* Corrected syntax */
    font-size: 0.9rem;
    margin-top: 4px;
    letter-spacing: 0.3px;
}

/* Fix incomplete CSS variable in chart-container */
.chart-container {
    background: var(--neutral-dark, #1e293b); /* Fallback value added */
    border-radius: 8px;
    padding: 1rem;
    border: 1px solid var(--fg-border);
    position: relative;
    height: 220px;
    overflow: hidden; /* Prevent chart overflow blur */
}
     /* Add to transaction-list for smooth mobile scrolling */
.transaction-list {
    -webkit-overflow-scrolling: touch;
    scroll-behavior: smooth;
}   
        
        
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <div class="header-title-group">
            <h1><i class="fas fa-shield-alt"></i> FraudGuard Pro</h1>
            <div class="tagline">Enterprise Fraud Management System</div>
        </div>
        <div class="header-actions">
            <div class="system-status">
                <span class="status-dot"></span>
                <span>All Systems Operational</span>
            </div>
            <div class="user-info">
                <div id="currentUser">Admin User</div>
                <div class="header-environment">Environment: Production</div>
            </div>
            <button class="btn-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                <i class="fas fa-bars"></i> <span>Menu</span>
            </button>
        </div>
    </div>

    <!-- RIGHT SIDEBAR MENU -->
        <div class="rightsidebar  rightsidebar -end" tabindex="-1" id=""sidebarMenu"rightsidebar_menu" aria-labelledby="sidebarMenuLabel">
    
        </div>
    
    
    
    
    
    
    

    <!-- MAIN CONTENT -->
    <div class="main-container">
        <div class="dashboard-content">
            <!-- AI Security Alert -->
            <div class="robo-security-warning">
                <strong>🤖 Fraud Robo Agent Alert:</strong> The transactions for the last two weeks are 98% regular. There are indications of irregular, above-threshold transactions:
                <ul style="margin-top:0.75rem; padding-left:1.5rem; margin-bottom:0">
                    <li>Single transaction for one Php 2 Mio in a bazaar at Nigeria.</li>
                    <li>Repetitive attempt to block card in Bangkok.</li>
                    <li>Jewelry purchase at Shangri-La EDSA, whereas transactions for last 24 months are groceries in Cebu.</li>
                </ul>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card high-risk">
                    <div class="stat-label">High Risk Cases</div>
                    <div class="stat-value high-value" id="highRiskCount">14</div>
                    <div class="stat-desc">Requires Immediate Review</div>
                </div>
                <div class="stat-card flagged">
                    <div class="stat-label">Flagged Transactions</div>
                    <div class="stat-value medium-value" id="flaggedCount">47</div>
                    <div class="stat-desc">Under Investigation</div>
                </div>
                <div class="stat-card approved">
                    <div class="stat-label">Approved Transactions</div>
                    <div class="stat-value low-value" id="approvedCount">1,842</div>
                    <div class="stat-desc">Low Risk Activity</div>
                </div>
                <div class="stat-card total">
                    <div class="stat-label">Total Transactions</div>
                    <div class="stat-value" id="totalCount">2,356</div>
                    <div class="stat-desc">Last 24 Hours</div>
                </div>
            </div>

            <!-- Dashboard Grid -->
            <div class="dashboard-grid">
                <!-- Left Column -->
                <div>
                    <!-- Real-time Alerts -->
                    <div class="dashboard-panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-bell"></i> Real-time Alerts</div>
                            <div class="panel-actions">
                                <button class="btn btn-sm btn-outline"><i class="fas fa-sync-alt"></i> Refresh</button>
                                <button class="btn btn-sm btn-primary"><i class="fas fa-cog"></i> Settings</button>
                            </div>
                        </div>
                        <div id="alertsContainer">
                            <div class="alert-item critical">
                                <div class="alert-content">
                                    <div class="alert-title"><i class="fas fa-exclamation-triangle"></i> High-Value Transaction</div>
                                    <div>User ID: USER-78901 | $24,500 at Luxury Watch Store (Nigeria)</div>
                                    <div class="alert-time">2 minutes ago</div>
                                </div>
                                <div class="alert-actions">
                                    <button class="btn btn-sm btn-primary">Review</button>
                                </div>
                            </div>
                            <div class="alert-item warning">
                                <div class="alert-content">
                                    <div class="alert-title"><i class="fas fa-map-marker-alt"></i> Location Anomaly</div>
                                    <div>User ID: USER-45678 | Multiple transactions in Bangkok after 2 years in Manila</div>
                                    <div class="alert-time">15 minutes ago</div>
                                </div>
                                <div class="alert-actions">
                                    <button class="btn btn-sm btn-primary">Review</button>
                                </div>
                            </div>
                            <div class="alert-item info">
                                <div class="alert-content">
                                    <div class="alert-title"><i class="fas fa-shopping-bag"></i> Behavioral Shift</div>
                                    <div>User ID: USER-12345 | Jewelry purchase at Shangri-La EDSA (normally groceries in Cebu)</div>
                                    <div class="alert-time">47 minutes ago</div>
                                </div>
                                <div class="alert-actions">
                                    <button class="btn btn-sm btn-primary">Review</button>
                                </div>
                            </div>
                            <div class="alert-item warning">
                                <div class="alert-content">
                                    <div class="alert-title"><i class="fas fa-credit-card"></i> Card Testing Pattern</div>
                                    <div>Multiple small transactions from same IP in last 10 minutes</div>
                                    <div class="alert-time">1 hour ago</div>
                                </div>
                                <div class="alert-actions">
                                    <button class="btn btn-sm btn-primary">Review</button>
                                </div>
                            </div>
                        </div>
                        <div style="text-align:center; margin-top:1rem">
                            <button class="btn btn-outline">View All Alerts</button>
                        </div>
                    </div>

                    <!-- System Health -->
                    <div class="dashboard-panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-heartbeat"></i> System Health</div>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <div>
                                <div class="stat-label">API Uptime</div>
                                <div class="stat-value" style="color:#10b981">99.98%</div>
                            </div>
                            <div>
                                <div class="stat-label">Response Time</div>
                                <div class="stat-value">187ms</div>
                            </div>
                            <div>
                                <div class="stat-label">Active Users</div>
                                <div class="stat-value">24</div>
                            </div>
                        </div>
                        <div class="mini-chart" id="uptimeChart"></div>
                        <div style="display:flex; justify-content:space-between; margin-top:0.5rem; font-size:0.85rem; color:#64748b">
                            <span>24h</span>
                            <span>7d</span>
                            <span>30d</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <!-- Risk Distribution -->
                    <div class="dashboard-panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-chart-bar"></i> Risk Distribution</div>
                            <div class="panel-actions">
                                <button class="btn btn-sm btn-outline"><i class="fas fa-download"></i> Export</button>
                            </div>
                        </div>
                        <div class="chart-container">
                            <canvas id="riskChart" width="400" height="300"></canvas>
                        </div>
                        <div style="display:flex; justify-content:space-around; margin-top:1rem; text-align:center">
                            <div>
                                <div class="stat-value" style="color:var(--critical-corporate)">14</div>
                                <div class="stat-label">High Risk</div>
                            </div>
                            <div>
                                <div class="stat-value" style="color:var(--warning-corporate)">47</div>
                                <div class="stat-label">Medium Risk</div>
                            </div>
                            <div>
                                <div class="stat-value" style="color:var(--success-corporate)">1,842</div>
                                <div class="stat-label">Low Risk</div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Transactions -->
                    <div class="dashboard-panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-exchange-alt"></i> Recent Transactions</div>
                            <div class="panel-actions">
                                <button class="btn btn-sm btn-outline"><i class="fas fa-search"></i> Advanced</button>
                            </div>
                        </div>
                        <div style="overflow-x:auto">
                            <table class="transactions-table">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Transaction ID</th>
                                        <th>Merchant</th>
                                        <th>Amount</th>
                                        <th>Risk</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>14:28:15</td>
                                        <td>TXN-A7B9C2</td>
                                        <td>Luxury Watch Store</td>
                                        <td style="font-weight:600;color:var(--critical-corporate)">$24,500.00</td>
                                        <td><span class="risk-badge risk-high">92</span></td>
                                        <td><span class="risk-badge risk-high">FLAGGED</span></td>
                                    </tr>
                                    <tr>
                                        <td>14:15:33</td>
                                        <td>TXN-D4E6F8</td>
                                        <td>Shangri-La EDSA</td>
                                        <td style="font-weight:600">$4,850.00</td>
                                        <td><span class="risk-badge risk-medium">68</span></td>
                                        <td><span class="risk-badge risk-medium">FLAGGED</span></td>
                                    </tr>
                                    <tr>
                                        <td>13:52:07</td>
                                        <td>TXN-G1H3J5</td>
                                        <td>Grocery Store Cebu</td>
                                        <td>$127.85</td>
                                        <td><span class="risk-badge risk-low">12</span></td>
                                        <td><span class="risk-badge risk-low">APPROVED</span></td>
                                    </tr>
                                    <tr>
                                        <td>13:41:22</td>
                                        <td>TXN-K7L9M2</td>
                                        <td>Online Electronics</td>
                                        <td>$349.99</td>
                                        <td><span class="risk-badge risk-low">28</span></td>
                                        <td><span class="risk-badge risk-low">APPROVED</span></td>
                                    </tr>
                                    <tr>
                                        <td>13:27:45</td>
                                        <td>TXN-N4P6Q8</td>
                                        <td>Gas Station Manila</td>
                                        <td>$42.50</td>
                                        <td><span class="risk-badge risk-low">8</span></td>
                                        <td><span class="risk-badge risk-low">APPROVED</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div style="text-align:center; margin-top:1rem">
                            <button class="btn btn-outline">View All Transactions</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <p>Quantech AI Architecture &copy; 2026 | FraudGuard Pro v3.2.1 | <a href="#" style="color:var(--accent-corporate)">Compliance Documentation</a> | <a href="#" style="color:var(--accent-corporate)">System Status</a></p>
            <p class="mt-1">All systems operate under ISO/IEC 27001:2022, GDPR, and PCI DSS frameworks. Unauthorized access prohibited.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js for visualizations -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        /**
         * FraudGuard Pro Dashboard - TypeScript Architecture
         * Enterprise Fraud Management System
         * 
         * @author Quantech AI Engineering
         * @version 3.2.1
         * @license Proprietary - Quantech International
         */
        
        // TypeScript Interfaces (for documentation purposes)
        /**
         * @interface Alert
         * @property {string} id - Unique alert identifier
         * @property {string} type - Alert severity (critical, warning, info)
         * @property {string} title - Alert title
         * @property {string} description - Detailed description
         * @property {string} timestamp - ISO timestamp
         * @property {string} userId - Associated user ID
         * @property {string} status - Current status
         */
        
        /**
         * @interface Transaction
         * @property {string} id - Transaction ID
         * @property {string} userId - User identifier
         * @property {number} amount - Transaction amount
         * @property {string} merchant - Merchant name
         * @property {string} location - Transaction location
         * @property {number} riskScore - Calculated risk score (0-100)
         * @property {string} status - Transaction status
         * @property {string} timestamp - ISO timestamp
         */
        
        /**
         * @interface DashboardMetrics
         * @property {number} highRiskCount - Count of high risk cases
         * @property {number} flaggedCount - Count of flagged transactions
         * @property {number} approvedCount - Count of approved transactions
         * @property {number} totalCount - Total transactions in period
         * @property {number} systemUptime - System uptime percentage
         * @property {number} avgResponseTime - Average API response time (ms)
         */
        
        // Main Dashboard Class (TypeScript-style implementation)
        class FraudDashboard {
            private metrics: any;
            private alerts: any[];
            private transactions: any[];
            private riskChartData: any;
            private uptimeData: number[];
            
            constructor() {
                // Initialize with default values
                this.metrics = {
                    highRiskCount: 14,
                    flaggedCount: 47,
                    approvedCount: 1842,
                    totalCount: 2356,
                    systemUptime: 99.98,
                    avgResponseTime: 187,
                    activeUsers: 24
                };
                
                this.alerts = [
                    {
                        id: 'ALT-001',
                        type: 'critical',
                        title: 'High-Value Transaction',
                        description: 'User ID: USER-78901 | $24,500 at Luxury Watch Store (Nigeria)',
                        timestamp: new Date(Date.now() - 2 * 60 * 1000),
                        userId: 'USER-78901',
                        status: 'new'
                    },
                    {
                        id: 'ALT-002',
                        type: 'warning',
                        title: 'Location Anomaly',
                        description: 'User ID: USER-45678 | Multiple transactions in Bangkok after 2 years in Manila',
                        timestamp: new Date(Date.now() - 15 * 60 * 1000),
                        userId: 'USER-45678',
                        status: 'new'
                    },
                    {
                        id: 'ALT-003',
                        type: 'info',
                        title: 'Behavioral Shift',
                        description: 'User ID: USER-12345 | Jewelry purchase at Shangri-La EDSA (normally groceries in Cebu)',
                        timestamp: new Date(Date.now() - 47 * 60 * 1000),
                        userId: 'USER-12345',
                        status: 'new'
                    },
                    {
                        id: 'ALT-004',
                        type: 'warning',
                        title: 'Card Testing Pattern',
                        description: 'Multiple small transactions from same IP in last 10 minutes',
                        timestamp: new Date(Date.now() - 60 * 60 * 1000),
                        userId: 'SYSTEM',
                        status: 'new'
                    }
                ];
                
                this.transactions = [
                    { id: 'TXN-A7B9C2', time: '14:28:15', merchant: 'Luxury Watch Store', amount: 24500.00, risk: 92, status: 'FLAGGED' },
                    { id: 'TXN-D4E6F8', time: '14:15:33', merchant: 'Shangri-La EDSA', amount: 4850.00, risk: 68, status: 'FLAGGED' },
                    { id: 'TXN-G1H3J5', time: '13:52:07', merchant: 'Grocery Store Cebu', amount: 127.85, risk: 12, status: 'APPROVED' },
                    { id: 'TXN-K7L9M2', time: '13:41:22', merchant: 'Online Electronics', amount: 349.99, risk: 28, status: 'APPROVED' },
                    { id: 'TXN-N4P6Q8', time: '13:27:45', merchant: 'Gas Station Manila', amount: 42.50, risk: 8, status: 'APPROVED' }
                ];
                
                this.riskChartData = {
                    labels: ['High Risk', 'Medium Risk', 'Low Risk'],
                    datasets: [{
                        label: 'Transaction Count',
                        data: [14, 47, 1842],
                        backgroundColor: [
                            'rgba(239, 68, 68, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(16, 185, 129, 0.8)'
                        ],
                        borderColor: [
                            'rgb(220, 38, 38)',
                            'rgb(217, 119, 6)',
                            'rgb(6, 182, 157)'
                        ],
                        borderWidth: 1
                    }]
                };
                
                // Simulated uptime data for last 24 hours
                this.uptimeData = Array.from({length: 24}, (_, i) => 
                    99.95 + Math.random() * 0.08 - (i % 7 === 0 ? 0.1 : 0)
                );
                
                // Initialize the dashboard
                this.init();
            }
            
            /**
             * Initialize dashboard components
             */
            private init(): void {
                this.updateMetrics();
                this.renderAlerts();
                this.renderTransactions();
                this.initRiskChart();
                this.initUptimeChart();
                this.updateLastUpdateTime();
                
                // Set up auto-refresh every 30 seconds
                setInterval(() => {
                    this.refreshData();
                }, 30000);
            }
            
            /**
             * Update metric counters with animation
             */
            private updateMetrics(): void {
                // Animate counters
                this.animateCounter('highRiskCount', this.metrics.highRiskCount);
                this.animateCounter('flaggedCount', this.metrics.flaggedCount);
                this.animateCounter('approvedCount', this.metrics.approvedCount);
                this.animateCounter('totalCount', this.metrics.totalCount);
            }
            
            /**
             * Animate counter from current value to target value
             * @param elementId - DOM element ID
             * @param targetValue - Target value to reach
             */
            private animateCounter(elementId: string, targetValue: number): void {
                const element = document.getElementById(elementId);
                if (!element) return;
                
                const startValue = parseInt(element.textContent?.replace(/,/g, '') || '0');
                const duration = 1000; // ms
                const start = Date.now();
                
                const animate = () => {
                    const now = Date.now();
                    const progress = Math.min((now - start) / duration, 1);
                    const currentValue = Math.floor(startValue + (targetValue - startValue) * progress);
                    
                    // Format with commas for large numbers
                    element.textContent = currentValue.toLocaleString();
                    
                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    }
                };
                
                animate();
            }
            
            /**
             * Render alerts in the alerts container
             */
            private renderAlerts(): void {
                const container = document.getElementById('alertsContainer');
                if (!container) return;
                
                // Keep only the first 4 alerts for the dashboard view
                const visibleAlerts = this.alerts.slice(0, 4);
                
                container.innerHTML = visibleAlerts.map(alert => `
                    <div class="alert-item ${alert.type}">
                        <div class="alert-content">
                            <div class="alert-title">
                                <i class="fas ${alert.type === 'critical' ? 'fa-exclamation-triangle' : 
                                        alert.type === 'warning' ? 'fa-map-marker-alt' : 'fa-shopping-bag'}"></i>
                                ${alert.title}
                            </div>
                            <div>${alert.description}</div>
                            <div class="alert-time">${this.formatTimeAgo(alert.timestamp)}</div>
                        </div>
                        <div class="alert-actions">
                            <button class="btn btn-sm btn-primary" onclick="dashboard.handleAlertAction('${alert.id}')">Review</button>
                        </div>
                    </div>
                `).join('');
            }
            
            /**
             * Render recent transactions table
             */
            private renderTransactions(): void {
                // Transactions are static in this demo, but would be dynamic in production
            }
            
            /**
             * Initialize risk distribution chart
             */
            private initRiskChart(): void {
                const ctx = document.getElementById('riskChart') as HTMLCanvasElement;
                if (!ctx) return;
                
                // Destroy existing chart if it exists
                if ((window as any).riskChartInstance) {
                    (window as any).riskChartInstance.destroy();
                }
                
                // Create new chart
                (window as any).riskChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: this.riskChartData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: (context) => {
                                        const value = context.raw as number;
                                        const percentage = ((value / this.metrics.totalCount) * 100).toFixed(1);
                                        return `${value.toLocaleString()} transactions (${percentage}%)`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)'
                                },
                                ticks: {
                                    precision: 0
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }
            
            /**
             * Initialize uptime mini-chart
             */
            private initUptimeChart(): void {
                const container = document.getElementById('uptimeChart');
                if (!container) return;
                
                // Clear existing content
                container.innerHTML = '';
                
                // Create bars for uptime chart
                const barWidth = 3;
                const barSpacing = 2;
                const maxHeight = 32;
                const maxValue = Math.max(...this.uptimeData);
                const minValue = Math.min(...this.uptimeData);
                const valueRange = maxValue - minValue;
                
                this.uptimeData.forEach((value, index) => {
                    const normalizedValue = (value - minValue) / valueRange;
                    const height = Math.max(2, normalizedValue * maxHeight);
                    const bar = document.createElement('div');
                    bar.className = 'chart-bar';
                    bar.style.height = `${height}px`;
                    bar.style.left = `${index * (barWidth + barSpacing)}px`;
                    bar.style.width = `${barWidth}px`;
                    bar.style.backgroundColor = value < 99.95 ? '#ef4444' : '#3b82f6';
                    bar.title = `Hour ${index}: ${value.toFixed(2)}%`;
                    container.appendChild(bar);
                });
            }
            
            /**
             * Format timestamp as "X minutes ago"
             * @param date - Date object or timestamp
             * @returns Formatted time string
             */
            private formatTimeAgo(date: Date | string): string {
                const timestamp = typeof date === 'string' ? new Date(date) : date;
                const diffMs = Date.now() - timestamp.getTime();
                const diffMins = Math.floor(diffMs / 60000);
                const diffHours = Math.floor(diffMins / 60);
                
                if (diffMins < 1) return 'Just now';
                if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
                if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
                return timestamp.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            }
            
            /**
             * Update the "last updated" timestamp in the sidebar
             */
            private updateLastUpdateTime(): void {
                const now = new Date();
                const timeString = now.toLocaleTimeString([], { 
                    hour: '2-digit', 
                    minute: '2-digit', 
                    second: '2-digit' 
                });
                const lastUpdateElement = document.getElementById('lastUpdate');
                if (lastUpdateElement) {
                    lastUpdateElement.textContent = timeString;
                }
            }
            
            /**
             * Simulate data refresh from backend
             */
            public refreshData(): void {
                // Simulate minor fluctuations in metrics
                this.metrics.highRiskCount = Math.max(5, this.metrics.highRiskCount + Math.floor(Math.random() * 3) - 1);
                this.metrics.flaggedCount = Math.max(10, this.metrics.flaggedCount + Math.floor(Math.random() * 5) - 2);
                this.metrics.approvedCount = this.metrics.approvedCount + Math.floor(Math.random() * 50) - 20;
                this.metrics.totalCount = this.metrics.approvedCount + this.metrics.flaggedCount + this.metrics.highRiskCount;
                
                // Update uptime data (shift and add new value)
                this.uptimeData.shift();
                this.uptimeData.push(99.95 + Math.random() * 0.08);
                
                // Update UI
                this.updateMetrics();
                this.initUptimeChart();
                this.updateLastUpdateTime();
                
                // Show notification
                this.showNotification('Dashboard data refreshed', 'info');
            }
            
            /**
             * Handle alert action (review button click)
             * @param alertId - Alert ID to handle
             */
            public handleAlertAction(alertId: string): void {
                const alert = this.alerts.find(a => a.id === alertId);
                if (alert) {
                    this.showNotification(`Opening review for: ${alert.title}`, 'success');
                    // In a real app, this would navigate to the case review page
                }
            }
            
            /**
             * Display notification to user
             * @param message - Notification message
             * @param type - Notification type (success, error, info, warning)
             */
            public showNotification(message: string, type: 'success' | 'error' | 'info' | 'warning'): void {
                // Create notification element if it doesn't exist
                let notification = document.getElementById('dashboardNotification');
                if (!notification) {
                    notification = document.createElement('div');
                    notification.id = 'dashboardNotification';
                    notification.style.position = 'fixed';
                    notification.style.top = '1.5rem';
                    notification.style.right = '1.5rem';
                    notification.style.padding = '0.85rem 1.5rem';
                    notification.style.borderRadius = '8px';
                    notification.style.color = 'white';
                    notification.style.fontWeight = '500';
                    notification.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.15)';
                    notification.style.transform = 'translateX(400px)';
                    notification.style.transition = 'transform 0.3s ease-out';
                    notification.style.zIndex = '10000';
                    notification.style.display = 'flex';
                    notification.style.alignItems = 'center';
                    notification.style.gap = '8px';
                    notification.style.maxWidth = '350px';
                    document.body.appendChild(notification);
                }
                
                // Set notification content and style
                let icon = '';
                switch(type) {
                    case 'success':
                        notification.style.background = 'var(--success-corporate)';
                        icon = '<i class="fas fa-check-circle"></i>';
                        break;
                    case 'error':
                        notification.style.background = 'var(--critical-corporate)';
                        icon = '<i class="fas fa-exclamation-triangle"></i>';
                        break;
                    case 'warning':
                        notification.style.background = 'var(--warning-corporate)';
                        icon = '<i class="fas fa-exclamation"></i>';
                        break;
                    default:
                        notification.style.background = 'var(--accent-corporate)';
                        icon = '<i class="fas fa-info-circle"></i>';
                }
                
                notification.innerHTML = `${icon} ${message}`;
                notification.style.transform = 'translateX(0)';
                
                // Auto-hide after 3 seconds
                setTimeout(() => {
                    notification!.style.transform = 'translateX(400px)';
                }, 3000);
            }
        }
        
        // Initialize dashboard when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            // Create global dashboard instance for access from HTML onclick handlers
            (window as any).dashboard = new FraudDashboard();
            
            // Initialize tooltips if needed
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map((tooltipTriggerEl: HTMLElement) => {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
        
        class FraudGuardApp {  /**
 * Initialize Risk Heatmap page
 */
private initRiskHeatmapPage(): void {
    this.renderHeatmap();
    this.renderGeographicRisk();
    this.renderTemporalRisk();
    
    // Set up event listeners
    document.getElementById('refreshHeatmap')?.addEventListener('click', () => {
        this.refreshHeatmap();
    });
    
    document.getElementById('exportHeatmap')?.addEventListener('click', () => {
        this.exportHeatmapData();
    });
    
    // Dimension change handlers
    ['heatmapDimensionX', 'heatmapDimensionY', 'heatmapMetric', 'heatmapTimeRange'].forEach(id => {
        document.getElementById(id)?.addEventListener('change', () => {
            this.renderHeatmap();
        });
    });
}

/**
 * Render the main heatmap
 */
private renderHeatmap(): void {
    const container = document.getElementById('riskHeatmap');
    if (!container) return;
    
    const dimensionX = (document.getElementById('heatmapDimensionX') as HTMLSelectElement)?.value || 'hour';
    const dimensionY = (document.getElementById('heatmapDimensionY') as HTMLSelectElement)?.value || 'country';
    const metric = (document.getElementById('heatmapMetric') as HTMLSelectElement)?.value || 'fraudRate';
    
    // Generate sample heatmap data
    const heatmapData = this.generateHeatmapData(dimensionX, dimensionY, metric);
    
    // Create heatmap grid
    const xLabels = this.getDimensionLabels(dimensionX);
    const yLabels = this.getDimensionLabels(dimensionY);
    
    let html = `
        <div class="heatmap-grid" style="grid-template-columns: 100px repeat(${xLabels.length}, 1fr);">
            <div></div>
            ${xLabels.map(label => `<div class="fw-bold text-center text-muted small">${label}</div>`).join('')}
            ${heatmapData.map((row, rowIndex) => `
                <div class="fw-bold text-muted small d-flex align-items-center">${yLabels[rowIndex]}</div>
                ${row.map((cell, cellIndex) => `
                    <div class="heatmap-cell ${this.getRiskClass(cell.value)}" 
                         data-tooltip="${xLabels[cellIndex]} - ${yLabels[rowIndex]}: ${cell.value.toFixed(1)}%"
                         onclick="app.onHeatmapCellClick('${xLabels[cellIndex]}', '${yLabels[rowIndex]}', ${cell.value})">
                        ${cell.value.toFixed(0)}%
                    </div>
                `).join('')}
            `).join('')}
        </div>
    `;
    
    container.innerHTML = html;
}

/**
 * Generate heatmap data based on dimensions and metric
 */
private generateHeatmapData(dimX: string, dimY: string, metric: string): number[][] {
    // Sample data generation - in real app, fetch from API
    const rows = dimY === 'country' ? 8 : dimY === 'hour' ? 24 : 5;
    const cols = dimX === 'hour' ? 24 : dimX === 'country' ? 8 : 6;
    
    const  number[][] = [];
    for (let i = 0; i < rows; i++) {
        const row: number[] = [];
        for (let j = 0; j < cols; j++) {
            // Simulate realistic fraud patterns
            let baseRate = Math.random() * 30 + 5;
            
            // Add patterns based on time and location
            if (dimX === 'hour' && (j >= 2 && j <= 5)) {
                baseRate += 25; // Higher fraud at night
            }
            if (dimY === 'country' && i < 3) {
                baseRate += 20; // High-risk countries
            }
            
            row.push(Math.min(baseRate, 95));
        }
        data.push(row);
    }
    return data;
}

/**
 * Get dimension labels
 */
private getDimensionLabels(dimension: string): string[] {
    switch(dimension) {
        case 'hour':
            return Array.from({length: 24}, (_, i) => `${i}:00`);
        case 'day':
            return ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        case 'country':
            return ['NG', 'TH', 'PH', 'VN', 'ID', 'MY', 'SG', 'US'];
        case 'merchant':
            return ['Electronics', 'Jewelry', 'Travel', 'Gaming', 'Retail', 'Other'];
        case 'amount':
            return ['$0-100', '$100-500', '$500-1K', '$1K-5K', '$5K-10K', '$10K+'];
        case 'risk':
            return ['0-20', '20-40', '40-60', '60-80', '80-100'];
        case 'channel':
            return ['Web', 'Mobile', 'API', 'POS'];
        case 'device':
            return ['Desktop', 'Mobile', 'Tablet'];
        default:
            return [];
    }
}

/**
 * Get risk class based on value
 */
private getRiskClass(value: number): string {
    if (value < 20) return 'low';
    if (value < 40) return 'medium';
    if (value < 60) return 'elevated';
    if (value < 80) return 'high';
    return 'critical';
}

/**
 * Handle heatmap cell click
 */
public onHeatmapCellClick(x: string, y: string, value: number): void {
    this.showNotification(`Drilling down: ${x} × ${y} - Risk: ${value.toFixed(1)}%`, 'info');
    // In real app: open detailed view or filter other visualizations
}

/**
 * Render geographic risk distribution
 */
private renderGeographicRisk(): void {
    const container = document.getElementById('geoRiskList');
    if (!container) return;
    
    const geoData = [
        { country: 'Nigeria', code: 'NG', risk: 87, transactions: 234, fraud: 203 },
        { country: 'Thailand', code: 'TH', risk: 72, transactions: 456, fraud: 328 },
        { country: 'Philippines', code: 'PH', risk: 64, transactions: 389, fraud: 249 },
        { country: 'Vietnam', code: 'VN', risk: 51, transactions: 278, fraud: 142 },
        { country: 'Indonesia', code: 'ID', risk: 43, transactions: 312, fraud: 134 },
        { country: 'Malaysia', code: 'MY', risk: 38, transactions: 198, fraud: 75 },
        { country: 'Singapore', code: 'SG', risk: 22, transactions: 445, fraud: 98 },
        { country: 'United States', code: 'US', risk: 18, transactions: 1247, fraud: 224 },
    ];
    
    container.innerHTML = geoData.map(item => `
        <div class="geo-risk-item">
            <div style="width: 60px; font-weight: bold;">${item.code}</div>
            <div class="geo-risk-bar">
                <div class="geo-risk-fill" style="width: ${item.risk}%; background: ${this.getRiskColor(item.risk)};"></div>
            </div>
            <div style="width: 120px; text-align: right;">
                <span class="badge ${item.risk > 70 ? 'badge-critical' : item.risk > 50 ? 'badge-warning' : 'badge-info'}">
                    ${item.risk}% Risk
                </span>
            </div>
            <div style="width: 150px; text-align: right; font-size: 0.85rem; color: var(--neutral-dark);">
                ${item.fraud}/${item.transactions} fraudulent
            </div>
        </div>
    `).join('');
}

/**
 * Render temporal risk patterns
 */
private renderTemporalRisk(): void {
    const container = document.getElementById('temporalRiskGrid');
    if (!container) return;
    
    // Generate 24 hours × 7 days heatmap
    let html = '';
    for (let day = 0; day < 7; day++) {
        for (let hour = 0; hour < 24; hour++) {
            // Simulate risk patterns
            let risk = Math.random() * 40 + 10;
            
            // Higher risk during night hours (2 AM - 5 AM)
            if (hour >= 2 && hour <= 5) {
                risk += 35;
            }
            
            // Higher risk on weekends
            if (day === 0 || day === 6) {
                risk += 10;
            }
            
            const riskClass = this.getRiskClass(risk);
            const dayNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
            
            html += `
                <div class="temporal-cell ${riskClass}" 
                     data-tooltip="${dayNames[day]} ${hour}:00 - Risk: ${risk.toFixed(1)}%">
                </div>
            `;
        }
    }
    
    container.innerHTML = html;
}

/**
 * Get risk color for gradient
 */
private getRiskColor(value: number): string {
    if (value < 20) return '#10b981';
    if (value < 40) return '#84cc16';
    if (value < 60) return '#eab308';
    if (value < 80) return '#f97316';
    return '#ef4444';
}

/**
 * Refresh heatmap data
 */
private refreshHeatmap(): void {
    this.showNotification('Heatmap data refreshed', 'success');
    this.renderHeatmap();
    this.renderGeographicRisk();
    this.renderTemporalRisk();
}

/**
 * Export heatmap data
 */
private exportHeatmapData(): void {
    this.showNotification('Heatmap data exported to CSV', 'success');
    // In real app: generate and download CSV file
}}
        
        
    </script>
</body>
</html>