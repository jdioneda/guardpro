<?php
include 'rightsidebar_menu.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Risk Heatmap | FraudGuard Pro</title>
    <!-- External Dependencies (Consistent with dashboard.php) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="quantech-corporate-theme.css">
    
    <style>
        /* Page-Specific Styles (Operational Isolation) */
        .heatmap-container {
            position: relative;
            padding: 2rem;
            background: var(--neutral-light);
            border-radius: 8px;
            overflow-x: auto;
            min-height: 400px;
        }
        .heatmap-grid {
            display: grid;
            gap: 2px;
            margin-top: 1rem;
        }
        .heatmap-cell {
            padding: 0.75rem;
            text-align: center;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .heatmap-cell:hover {
            transform: scale(1.05);
            z-index: 10;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        /* Risk Color Coding (Consistent with Alert Severity) */
        .heatmap-cell.low { background: #10b981; color: white; }
        .heatmap-cell.medium { background: #84cc16; color: white; }
        .heatmap-cell.elevated { background: #eab308; color: white; }
        .heatmap-cell.high { background: #f97316; color: white; }
        .heatmap-cell.critical { background: #ef4444; color: white; }
        
        .heatmap-legend {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            margin-top: 1.5rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
        }
        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .legend-color {
            width: 24px;
            height: 24px;
            border-radius: 4px;
        }
        .hotspot-card {
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid;
            background: white;
        }
        .hotspot-card.critical { border-left-color: #ef4444; background: linear-gradient(135deg, #fef2f2 0%, white 100%); }
        .hotspot-card.warning { border-left-color: #f97316; background: linear-gradient(135deg, #fff7ed 0%, white 100%); }
    </style>
</head>
<body>
    <!-- HEADER (Consistent with dashboard.php) -->
    <div class="header">
        <div class="header-title-group">
            <h1><i class="fas fa-shield-alt"></i> FraudGuard Pro</h1>
            <div class="tagline">Enterprise Fraud Management Suite</div>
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
            <button class="btn-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <i class="fas fa-bars"></i> <span>Menu</span>
            </button>
        </div>
    </div>
       <!-- RIGHT SIDEBAR MENU -->
    <!-- RIGHT SIDEBAR MENU -->
    <div class="rightsidebar  rightsidebar -end" tabindex="-1" id=""sidebarMenu"rightsidebar_menu" aria-labelledby="sidebarMenuLabel">
            </div>
        
    

    <!-- MAIN CONTENT AREA -->
    <div class="main-container">
        <div class="dashboard-content">
            
            <!-- RISK HEATMAP PAGE SECTION -->
            <div id="page-risk-heatmap" class="page active">
                <div class="page-header">
                    <h1 class="page-title"><i class="fas fa-fire"></i> Risk Heatmap</h1>
                    <p class="page-subtitle">Visualize fraud risk across multiple dimensions including geography, time, transaction types, and user segments.</p>
                </div>
                
                <!-- Configuration Panel -->
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-filter"></i> Heatmap Configuration</div>
                        <div class="panel-actions">
                            <button class="btn btn-sm btn-outline" id="refreshHeatmap">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                            <button class="btn btn-sm btn-primary" id="exportHeatmap">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                    <div class="content-grid">
                        <div>
                            <label class="form-label fw-bold">Dimension X</label>
                            <select class="form-select" id="heatmapDimensionX">
                                <option value="hour">Time of Day</option>
                                <option value="country">Country</option>
                                <option value="merchant">Merchant Category</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-bold">Dimension Y</label>
                            <select class="form-select" id="heatmapDimensionY">
                                <option value="country">Country</option>
                                <option value="hour">Time of Day</option>
                                <option value="risk">Risk Score</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-bold">Metric</label>
                            <select class="form-select" id="heatmapMetric">
                                <option value="fraudRate">Fraud Rate (%)</option>
                                <option value="transactionCount">Transaction Count</option>
                                <option value="totalAmount">Total Amount ($)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Visualization Panel -->
                <div class="panel mt-3">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-th"></i> Risk Distribution</div>
                    </div>
                    <div class="heatmap-container" id="riskHeatmap">
                        <!-- Rendered by TypeScript -->
                        <div class="heatmap-legend">
                            <div class="legend-item"><span class="legend-color" style="background: #10b981;"></span><span>Low</span></div>
                            <div class="legend-item"><span class="legend-color" style="background: #eab308;"></span><span>Elevated</span></div>
                            <div class="legend-item"><span class="legend-color" style="background: #ef4444;"></span><span>Critical</span></div>
                        </div>
                    </div>
                </div>

                <!-- Hotspots Panel -->
                <div class="content-grid mt-3">
                    <div class="hotspot-card critical">
                        <div class="hotspot-header">
                            <h5><i class="fas fa-fire text-danger"></i> Critical Hotspot</h5>
                            <span class="badge badge-critical">94% Risk</span>
                        </div>
                        <div class="hotspot-details">
                            <div><strong>Location:</strong> Lagos, Nigeria</div>
                            <div><strong>Fraud Rate:</strong> 67%</div>
                        </div>
                    </div>
                    <div class="hotspot-card warning">
                        <div class="hotspot-header">
                            <h5><i class="fas fa-exclamation-triangle text-warning"></i> High Risk</h5>
                            <span class="badge badge-warning">78% Risk</span>
                        </div>
                        <div class="hotspot-details">
                            <div><strong>Location:</strong> Bangkok, Thailand</div>
                            <div><strong>Fraud Rate:</strong> 45%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <p>Quantech AI Architecture &copy; 2026 | FraudGuard Pro v3.2.1</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Modular TypeScript Architecture (Compiled) -->
    <script src="FraudGuardApp.js"></script>
    <script src="HeatmapModule.js"></script>
</body>
</html>