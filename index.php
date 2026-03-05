<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content=="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
  <title>Quantech AI Architecture | Enterprise Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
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
      --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      --transition-ease: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
      --sidebar-bg: #1e293b;
      --sidebar-text: rgba(255, 255, 255, 0.85);
      --sidebar-hover: rgba(59, 130, 246, 0.15);
      --sidebar-active: #334155;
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
      padding: 0.75rem 1.5rem;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
      position: sticky;
      top: 0;
      z-index: 1020;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .header h1 {
      margin: 0;
      font-size: 1.65rem;
      font-weight: 600;
      letter-spacing: -0.5px;
      display: flex;
      align-items: center;
      gap: 12px;
    }
    
    .header h1 i {
      font-size: 1.8rem;
      color: var(--accent-corporate);
    }
    
    .header-actions {
      display: flex;
      align-items: center;
      gap: 1.5rem;
    }
    
    .tagline {
      font-size: 0.95rem;
      opacity: 0.95;
      font-weight: 400;
      letter-spacing: 0.5px;
      display: flex;
      align-items: center;
      gap: 6px;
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
    }
    
    .btn-menu:hover {
      background: rgba(255, 255, 255, 0.25);
      transform: translateY(-1px);
    }
    
    /* Sidebar Menu Styles */
    .offcanvas-end {
      width: 320px;
      background: var(--sidebar-bg);
      color: var(--sidebar-text);
      box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15);
    }
    
    .offcanvas-header {
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 1.25rem 1.5rem;
    }
    
    .offcanvas-title {
      font-weight: 700;
      font-size: 1.4rem;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .btn-close {
      filter: brightness(0) invert(1);
    }
    
    .offcanvas-body {
      padding: 0;
    }
    
    .menu-section {
      padding: 0.75rem 1.5rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      font-weight: 600;
      font-size: 0.85rem;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.6);
    }
    
    .list-group {
      padding: 0.5rem 0;
    }
    
    .list-group-item {
      background: transparent;
      border: none;
      border-radius: 0;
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
      background: var(--sidebar-hover);
      color: white;
      border-left: 3px solid var(--accent-corporate);
      padding-left: 1.65rem;
    }
    
    .list-group-item.active {
      background: var(--sidebar-active);
      color: white;
      border-left: 3px solid var(--accent-corporate);
      font-weight: 600;
    }
    
    .list-group-item i {
      width: 24px;
      text-align: center;
      font-size: 1.1rem;
    }
    
    .menu-footer {
      padding: 1.5rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      font-size: 0.85rem;
      color: rgba(255, 255, 255, 0.6);
      line-height: 1.6;
    }
    
    .menu-footer .version {
      display: block;
      margin-top: 0.5rem;
      font-weight: 500;
      color: var(--accent-corporate);
    }
    
    /* Introduction Panel */
    .intro-panel {
      background: white;
      border-left: 4px solid var(--accent-corporate);
      border-radius: 0 4px 4px 0;
      padding: 1.25rem;
      margin: 1.75rem auto;
      max-width: 950px;
      box-shadow: var(--card-shadow);
      line-height: 1.7;
    }
    
    .intro-panel p {
      margin: 0.5rem 0;
      color: var(--neutral-dark);
    }
    
    .intro-panel strong {
      color: var(--secondary-corporate);
      font-weight: 600;
    }
    
    /* Card System */
    .card-container {
      max-width: 1400px;
      margin: 0 auto 2.5rem;
    }
    
    .section-title {
      font-size: 1.55rem;
      font-weight: 700;
      color: var(--primary-corporate);
      margin: 2.25rem 0 1.5rem;
      padding-bottom: 0.5rem;
      border-bottom: 2px solid var(--neutral-mid);
      text-align: center;
    }
    
    .card {
      border-radius: 10px;
      box-shadow: var(--card-shadow);
      border: 1px solid var(--neutral-mid);
      transition: var(--transition-ease);
      height: 100%;
      background: white;
      margin-bottom: 1.5rem;
      display: flex;
      flex-direction: column;
    }
    
    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
      border-color: var(--accent-corporate);
    }
    
    .card-body {
      padding: 1.5rem;
      text-align: center;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    
    .card-icon {
      width: 68px;
      height: 68px;
      background: linear-gradient(135deg, var(--primary-corporate), var(--secondary-corporate));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1.25rem;
      color: white;
      font-size: 1.75rem;
      box-shadow: 0 4px 6px rgba(26, 58, 95, 0.25);
    }
    
    .card-title {
      font-weight: 700;
      font-size: 1.35rem;
      margin-bottom: 0.75rem;
      color: var(--secondary-corporate);
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
    }
    
    .card-text {
      color: var(--neutral-dark);
      font-size: 0.98rem;
      min-height: 48px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      margin-bottom: 0.75rem;
    }
    
    .card-link {
      display: inline-block;
      margin-top: auto;
      color: var(--accent-corporate);
      font-weight: 500;
      text-decoration: none;
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
      transition: var(--transition-ease);
      align-self: center;
    }
    
    .card-link:hover {
      background-color: rgba(59, 130, 246, 0.08);
      text-decoration: underline;
      color: var(--secondary-corporate);
    }
    
    /* Category Color System */
    .category-banking { border-top: 4px solid #1e40af; }
    .category-advisor { border-top: 4px solid #047857; }
    .category-fraud { border-top: 4px solid #b91c1c; }
    .category-compliance { border-top: 4px solid #7e22ce; }
    .category-wealth { border-top: 4px solid #c2410c; }
    .category-governance { border-top: 4px solid #4338ca; }
    .category-retail { border-top: 4px solid #0f766e; }
    .category-risk { border-top: 4px solid #8c52ff; }
    .category-collections { border-top: 4px solid #0891b2; }
    .category-treasury { border-top: 4px solid #9f1239; }
    .category-service { border-top: 4px solid #4d44b5; }
    .category-energy { border-top: 4px solid #0c4a6e; }
    
    /* Footer */
    .footer {
      background: var(--primary-corporate);
      color: rgba(255, 255, 255, 0.85);
      text-align: center;
      padding: 1.5rem;
      margin-top: 2rem;
      font-size: 0.92rem;
    }
    
    .footer a {
      color: var(--accent-corporate);
      text-decoration: underline;
    }
    
    .footer a:hover {
      color: white;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 992px) {
      .offcanvas-end {
        width: 280px;
      }
    }
    
    @media (max-width: 768px) {
      .header h1 {
        font-size: 1.4rem;
      }
      
      .tagline {
        display: none;
      }
      
      .card-icon {
        width: 56px;
        height: 56px;
        font-size: 1.4rem;
      }
      
      .card-title {
        font-size: 1.2rem;
      }
      
      .section-title {
        font-size: 1.4rem;
      }
      
      .btn-menu span {
        display: none;
      }
      
      .btn-menu i {
        margin: 0;
      }
    }
    
    /* Accessibility Enhancements */
    @media (prefers-reduced-motion: reduce) {
      * {
        transition: none !important;
        animation: none !important;
      }
    }
    
    /* Status indicator in header */
    .system-status {
      display: flex;
      align-items: center;
      gap: 6px;
      background: rgba(20, 185, 129, 0.15);
      color: green;
      padding: 0.35rem 0.85rem;
      border-radius: 20px;
      font-weight: 500;
      font-size: 0.875rem;
    }
    
    .status-dot {
      display: inline-block;
      width: 8px;
      height: 8px;
      background: #10b981;
      border-radius: 50%;
    }
    
    /* Header container adjustments */
.header {
  padding: 0.95rem 1.5rem; /* Slightly increased vertical padding */
  align-items: center; /* Maintains vertical centering of action items */
}

/* Title group container */
.header-title-group {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 0.25rem; /* Precise spacing between title and tagline */
  max-width: 65%; /* Prevents title group from compressing actions on narrow viewports */
}

/* Title styling */
.header h1 {
  margin: 0;
  font-size: 1.65rem;
  line-height: 1.3;
  display: flex;
  align-items: center;
  gap: 12px;
}

.header h1 i {
  font-size: 1.8rem;
  color: var(--accent-corporate);
}

/* Professional tagline styling */
.tagline {
  font-size: 0.98rem;
  font-weight: 400;
  letter-spacing: 0.3px;
  opacity: 0.92;
  color: rgba(255, 255, 255, 0.92);
  margin: 0;
  line-height: 1.4;
  display: block; /* Removes inherited flex properties */
}

/* Responsive behavior */
@media (max-width: 992px) {
  .header-title-group {
    max-width: 100%;
    align-items: flex-start;
  }
  
  .tagline {
    font-size: 0.92rem;
    opacity: 0.88;
  }
}

@media (max-width: 768px) {
  .header {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem;
  }
  
  .header-title-group {
    width: 100%;
    align-items: flex-start;
  }
  
  .header-actions {
    width: 100%;
    justify-content: space-between;
    display: flex;
  }
  
  .btn-menu span {
    display: none;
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
    <h1><i class="fas fa-microchip"></i> Quantech AI Architecture</h1>
    <div class="tagline">Engineering Intelligence. Empowering Humanity</div>
  </div>
  <div class="header-actions">
    <div class="system-status">
      <span class="status-dot"></span>
      <span>All Systems Operational</span>
    </div>
    <button class="btn btn-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
      <i class="fas fa-bars"></i> <span>Menu</span>
    </button>
  </div>
</div>
  <!-- INTRODUCTION PANEL -->
  <div class="container">
    <div class="intro-panel">
      <p><strong>Welcome to the Quantech AI Enterprise Architecture Dashboard.</strong> This host agent provides comprehensive monitoring of AI system health across all operational agents and solutions.</p>
      <p>Utilize the navigation menu to access specific solution modules and agent assistants. All systems operate under Quantech's governance framework with SOC 2 Type II compliance.</p>
    </div>
  </div>

  <!-- SOLUTIONS SECTION -->
  <div class="container card-container">
    <h2 class="section-title">Enterprise AI Solutions</h2>
    
    <div class="row">
      <!-- Banking Agent -->
      <div class="col-md-4 mb-4">
        <div class="card category-banking">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-landmark"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-shield-alt"></i> Banking Agent</h5>
            <p class="card-text">Core Banking System Integration & Transaction Processing</p>
          </div>
        </div>
      </div>
      
      <!-- Robo Advisor -->
      <div class="col-md-4 mb-4">
        <div class="card category-advisor">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-robot"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-chart-pie"></i> Robo Advisor</h5>
            <p class="card-text">Collateral Asset Management & Portfolio Optimization</p>
          </div>
        </div>
      </div>
      
      <!-- Fraud Management -->
      <div class="col-md-4 mb-4">
        <div class="card category-fraud">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-user-secret"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-exclamation-triangle"></i> Fraud Detection Agent</h5>
            <p class="card-text">Real-time Fraud Management System with Behavioral Analytics</p>
            <a href="https://ai.quantech.international/FMS.html" class="card-link">Access FMS Portal</a>
          </div>
        </div>
      </div>
    </div>
    
    <div class="row">
      <!-- AMLA System -->
      <div class="col-md-4 mb-4">
        <div class="card category-compliance">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-balance-scale"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-file-contract"></i> AMLA Agent</h5>
            <p class="card-text">Anti-Money Laundering Compliance & Transaction Monitoring</p>
          </div>
        </div>
      </div>
      
      <!-- Private Banking -->
      <div class="col-md-4 mb-4">
        <div class="card category-wealth">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-suitcase"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-hand-holding-usd"></i> Private Banker</h5>
            <p class="card-text">Wealth Management & Private Banking Solutions Suite</p>
          </div>
        </div>
      </div>
      
      <!-- GRC System -->
      <div class="col-md-4 mb-4">
        <div class="card category-governance">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-gavel"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-tasks"></i> Governance Officer</h5>
            <p class="card-text">Integrated Governance, Risk & Compliance Framework</p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="row">
      <!-- Retail Lending -->
      <div class="col-md-4 mb-4">
        <div class="card category-retail">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-store"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-handshake"></i> Consumer Lending Agent</h5>
            <p class="card-text">Retail Lending System with Digital Onboarding Platform</p>
          </div>
        </div>
      </div>
      
      <!-- Risk Modeling -->
      <div class="col-md-4 mb-4">
        <div class="card category-risk">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-brain"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-project-diagram"></i> Universal Risk Agent</h5>
            <p class="card-text">Enterprise Risk Modeling & Analytical Workbench</p>
          </div>
        </div>
      </div>
      
      <!-- Collections -->
      <div class="col-md-4 mb-4">
        <div class="card category-collections">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-history"></i> Collections Agent</h5>
            <p class="card-text">Intelligent Collection & Recovery Management System</p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="row">
      <!-- Treasury -->
      <div class="col-md-4 mb-4">
        <div class="card category-treasury">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-coins"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-calculator"></i> Treasury Agent</h5>
            <p class="card-text">Treasury Operations & Capital Management Platform</p>
          </div>
        </div>
      </div>
      
      <!-- Customer Service -->
      <div class="col-md-4 mb-4">
        <div class="card category-service">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-headset"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-comments"></i> Customer Service Agent</h5>
            <p class="card-text">AI-Powered Customer Engagement & Support System</p>
          </div>
        </div>
      </div>
      
      <!-- Energy Solutions -->
      <div class="col-md-4 mb-4">
        <div class="card category-energy">
          <div class="card-body">
            <div class="card-icon">
              <i class="fas fa-bolt"></i>
            </div>
            <h5 class="card-title"><i class="fas fa-charging-station"></i> Mr. Energy</h5>
            <p class="card-text">Smart Grid Optimization & Energy Distribution Analytics</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <p>Quantech AI Architecture &copy; 2026 | Enterprise Intelligence Platform | <a href="#">Compliance Documentation</a> | <a href="#">System Status</a></p>
      <p class="mt-1">All systems operate under ISO/IEC 27001:2022 and GDPR frameworks. Unauthorized access prohibited.</p>
    </div>
  </footer>

  <!-- RIGHT SIDEBAR MENU -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="sidebarMenuLabel"><i class="fas fa-bars"></i> Main Navigation</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="menu-section">Core Systems</div>
      <div class="list-group list-group-flush">
        <a href="#" class="list-group-item active">
          <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="#" class="list-group-item">
          <i class="fas fa-microchip"></i> AI Health Monitor
        </a>
        <a href="#" class="list-group-item">
          <i class="fas fa-cogs"></i> System Configuration
        </a>
        <a href="#" class="list-group-item">
          <i class="fas fa-chart-line"></i> Performance Analytics
        </a>
      </div>
      
      <div class="menu-section mt-3">Solution Modules</div>
      <div class="list-group list-group-flush">
        <a href="#" class="list-group-item">
          <i class="fas fa-landmark"></i> Banking Solutions
        </a>
        <a href="#" class="list-group-item">
          <i class="fas fa-user-shield"></i> Fraud & Compliance
        </a>
        <a href="#" class="list-group-item">
          <i class="fas fa-hand-holding-usd"></i> Wealth Management
        </a>
        <a href="#" class="list-group-item">
          <i class="fas fa-project-diagram"></i> Risk Management
        </a>
        <a href="#" class="list-group-item">
          <i class="fas fa-bolt"></i> Energy Solutions
        </a>
      </div>
      
      <div class="menu-section mt-3">Support</div>
      <div class="list-group list-group-flush">
        <a href="#" class="list-group-item">
          <i class="fas fa-question-circle"></i> Help Center
        </a>
        <a href="#" class="list-group-item">
          <i class="fas fa-book"></i> Documentation
        </a>
        <a href="#" class="list-group-item">
          <i class="fas fa-headset"></i> Support Tickets
        </a>
        <a href="#" class="list-group-item">
          <i class="fas fa-sync-alt"></i> System Updates
        </a>
      </div>
      
      <div class="menu-footer">
        <div class="mb-2">
          <strong>Quantech AI Architecture v3.2.1</strong><br>
          Enterprise Intelligence Platform
        </div>
        <div class="version">
          <i class="fas fa-shield-alt me-1"></i> SOC 2 Type II Compliant
        </div>
        <div class="mt-2">
          <span class="status-dot"></span> All systems operational
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Initialize tooltips if needed
      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
      tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
      })
      
      // Card interaction enhancement
      document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('mouseenter', function() {
          this.style.zIndex = '10';
        });
        card.addEventListener('mouseleave', function() {
          this.style.zIndex = '1';
        });
      });
      
      // Set active menu item
      document.querySelectorAll('.list-group-item').forEach(item => {
        item.addEventListener('click', function() {
          document.querySelectorAll('.list-group-item').forEach(i => i.classList.remove('active'));
          this.classList.add('active');
        });
      });
      
      // System status simulation (for demo purposes)
      setTimeout(() => {
        const statusElement = document.querySelector('.system-status');
        if (Math.random() > 0.8) { // 20% chance of warning status
          statusElement.innerHTML = '<span class="status-dot" style="background:#f59e0b"></span> <span>Minor Service Degradation</span>';
          statusElement.style.background = 'rgba(245, 158, 11, 0.15)';
          statusElement.style.color = '#92400e';
        }
      }, 3000);
    });
  </script>
</body>
</html>