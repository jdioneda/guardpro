<?php

include 'rightsidebar_menu.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FraudGuard Pro | Enterprise Fraud Management Suite</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="quantech-corporate-theme.css">
    <style>
         /* ONLY add critical page-specific tweaks here */
    .robo-security-warning { margin-top: 1.5rem; }
    #alertsList { max-height: 500px; }
    </style>
</head>
<body>
    <!-- HEADER -->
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
            <button class="btn-menu" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                <i class="fas fa-bars"></i> <span>Menu</span>
            </button>
        </div>
    </div>

    <!-- RIGHT SIDEBAR MENU -->
    <div class="rightsidebar  rightsidebar -end" tabindex="-1" id=""sidebarMenu"rightsidebar_menu" aria-labelledby="sidebarMenuLabel">
    
        </div>
        

    <!-- MAIN CONTENT AREA - MULTIPLE PAGES -->
    <div class="main-container">
        <div class="dashboard-content">
            
            <!-- REAL-TIME ALERTS PAGE -->
            <div id="page-alerts" class="page active">
                <div class="page-header">
                    <h1 class="page-title"><i class="fas fa-bell"></i> Real-time Alerts</h1>
                    <p class="page-subtitle">Monitor and respond to critical fraud events as they occur. Alerts are prioritized by severity and updated in real-time.</p>
                </div>
                
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-filter"></i> Alert Filters</div>
                        <div class="panel-actions">
                            <button class="btn btn-sm btn-outline" id="refreshAlerts">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#alertSettingsModal">
                                <i class="fas fa-cog"></i> Settings
                            </button>
                        </div>
                    </div>
                    
                    <div class="content-grid">
                        <div>
                            <label class="form-label fw-bold">Severity Level</label>
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-sm btn-outline-danger active" data-severity="critical">Critical (3)</button>
                                <button class="btn btn-sm btn-outline-warning" data-severity="warning">Warning (8)</button>
                                <button class="btn btn-sm btn-outline-info" data-severity="info">Info (12)</button>
                                <button class="btn btn-sm btn-outline-secondary" data-severity="all">All</button>
                            </div>
                        </div>
                        <div>
                            <label class="form-label fw-bold">Time Range</label>
                            <select class="form-select" id="alertTimeRange">
                                <option value="15m">Last 15 minutes</option>
                                <option value="1h" selected>Last hour</option>
                                <option value="4h">Last 4 hours</option>
                                <option value="24h">Last 24 hours</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-bold">Status</label>
                            <select class="form-select" id="alertStatus">
                                <option value="all">All Statuses</option>
                                <option value="new" selected>New</option>
                                <option value="acknowledged">Acknowledged</option>
                                <option value="resolved">Resolved</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="alert-container" id="alertsList">
                        <!-- Alerts will be populated by TypeScript -->
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <div class="text-muted">Showing <span id="alertsCount">23</span> of <span id="totalAlerts">142</span> alerts</div>
                        <button class="btn btn-outline">View All Alerts History</button>
                    </div>
                </div>
                
                <div class="content-grid">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-chart-line"></i> Alert Trends</div>
                        </div>
                        <div style="height: 250px; background: var(--neutral-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--neutral-dark)">
                            <div class="text-center">
                                <i class="fas fa-chart-area" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                                <p>Real-time alert trend visualization would appear here</p>
                                <p class="text-muted mt-2">Connected to live data stream</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-bullhorn"></i> Notification Settings</div>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                            <label class="form-check-label" for="emailNotifications">
                                Email notifications for critical alerts
                            </label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="smsNotifications" checked>
                            <label class="form-check-label" for="smsNotifications">
                                SMS alerts for critical events
                            </label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="pushNotifications" checked>
                            <label class="form-check-label" for="pushNotifications">
                                Browser push notifications
                            </label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="escalationEnabled" checked>
                            <label class="form-check-label" for="escalationEnabled">
                                Auto-escalate unacknowledged alerts after 15 minutes
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- RULES ENGINE PAGE -->
            <div id="page-rules-engine" class="page">
                <div class="page-header">
                    <h1 class="page-title"><i class="fas fa-brain"></i> Fraud Rules Engine</h1>
                    <p class="page-subtitle">Configure, test, and deploy fraud detection rules. Monitor rule performance and impact on false positive rates.</p>
                </div>
                
                <div class="content-grid">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-list"></i> Active Rules</div>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newRuleModal">
                                <i class="fas fa-plus"></i> Create Rule
                            </button>
                        </div>
                        
                        <div id="rulesList">
                            <!-- Rules will be populated by TypeScript -->
                        </div>
                    </div>
                    
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-chart-pie"></i> Rule Performance</div>
                        </div>
                        <div style="height: 300px; background: var(--neutral-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--neutral-dark)">
                            <div class="text-center">
                                <i class="fas fa-chart-bar" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                                <p>Rule performance metrics and impact analysis</p>
                                <p class="text-muted mt-2">Hit rate, false positive rate, risk coverage</p>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <h5 class="mb-3">Rule Testing Sandbox</h5>
                            <div class="mb-3">
                                <label class="form-label">Test Transaction Data</label>
                                <textarea class="form-control" rows="3" placeholder='{"amount": 5000, "country": "NG", "merchant": "Luxury Store"}'>{"amount": 25000, "country": "NG", "merchant": "Watch Store", "userId": "USER-789"}</textarea>
                            </div>
                            <button class="btn btn-primary w-100" id="testRuleBtn">
                                <i class="fas fa-vial"></i> Test Against Active Rules
                            </button>
                            <div id="ruleTestResult" class="mt-3 p-3 bg-light rounded d-none">
                                <h6>Test Results:</h6>
                                <ul class="mt-2 mb-0" id="testResultsList"></ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="panel mt-3">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-history"></i> Rule Deployment History</div>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Rule Name</th>
                                <th>Action</th>
                                <th>Deployed By</th>
                                <th>Status</th>
                                <th>Impact</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>2026-02-16 14:22:18</td>
                                <td>Nigeria High-Value Transaction</td>
                                <td>Activated</td>
                                <td>admin</td>
                                <td><span class="badge badge-success">Active</span></td>
                                <td>Blocked 3 fraudulent transactions</td>
                            </tr>
                            <tr>
                                <td>2026-02-15 09:45:33</td>
                                <td>Velocity Check Threshold</td>
                                <td>Modified</td>
                                <td>analyst_jane</td>
                                <td><span class="badge badge-info">Updated</span></td>
                                <td>Reduced false positives by 18%</td>
                            </tr>
                            <tr>
                                <td>2026-02-14 16:30:05</td>
                                <td>Suspicious Merchant Pattern</td>
                                <td>Deactivated</td>
                                <td>admin</td>
                                <td><span class="badge badge-warning">Inactive</span></td>
                                <td>High false positive rate (42%)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- AUDIT LOGS PAGE -->
            <div id="page-audit-logs" class="page">
                <div class="page-header">
                    <h1 class="page-title"><i class="fas fa-clipboard-check"></i> Audit Trail Logs</h1>
                    <p class="page-subtitle">Immutable record of all system activities for compliance and forensic investigations. Meets FFIEC, PCI DSS, and GDPR requirements.</p>
                </div>
                
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-search"></i> Log Search & Filters</div>
                        <button class="btn btn-outline" id="exportAuditLogs">
                            <i class="fas fa-download"></i> Export CSV
                        </button>
                    </div>
                    
                    <div class="content-grid">
                        <div>
                            <label class="form-label fw-bold">Date Range</label>
                            <input type="date" class="form-control mb-2" value="2026-02-15">
                            <input type="date" class="form-control" value="2026-02-16">
                        </div>
                        <div>
                            <label class="form-label fw-bold">User</label>
                            <select class="form-select">
                                <option>All Users</option>
                                <option>admin</option>
                                <option>analyst_jane</option>
                                <option>analyst_john</option>
                                <option>compliance_officer</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-bold">Action Type</label>
                            <select class="form-select">
                                <option>All Actions</option>
                                <option>TRANSACTION_REVIEW</option>
                                <option>RULE_MODIFICATION</option>
                                <option>USER_MANAGEMENT</option>
                                <option>REPORT_GENERATION</option>
                                <option>SYSTEM_CONFIGURATION</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-bold">Resource ID</label>
                            <input type="text" class="form-control" placeholder="Transaction ID, Rule ID, etc.">
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <button class="btn btn-primary w-100" id="searchAuditLogs">
                            <i class="fas fa-search"></i> Search Audit Logs
                        </button>
                    </div>
                </div>
                
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-list"></i> Audit Log Entries</div>
                        <div class="panel-actions">
                            <button class="btn btn-sm btn-outline">
                                <i class="fas fa-redo"></i> Refresh
                            </button>
                        </div>
                    </div>
                    
                    <div style="overflow-x: auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Timestamp (UTC)</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Resource</th>
                                    <th>IP Address</th>
                                    <th>Details</th>
                                    <th>Evidence Hash</th>
                                </tr>
                            </thead>
                            <tbody id="auditLogEntries">
                                <!-- Logs will be populated by TypeScript -->
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <div class="text-muted">Showing 1-50 of 1,248 entries</div>
                        <div>
                            <button class="btn btn-sm btn-outline me-2">Previous</button>
                            <button class="btn btn-sm btn-primary">Next</button>
                        </div>
                    </div>
                </div>
                
                <div class="panel mt-3">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-shield-alt"></i> Compliance Evidence Package</div>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="flex-fill">
                            <h5 class="mb-3">Regulatory Requirements Met:</h5>
                            <ul class="compliance-item">
                                <li>FFIEC Cybersecurity Assessment Tool (CAT) - Section III.D.3</li>
                                <li>PCI DSS Requirement 10: Track and monitor all access to network resources and cardholder data</li>
                                <li>GDPR Article 30: Records of processing activities</li>
                                <li>SOX Section 404: Internal controls over financial reporting</li>
                                <li>Local Central Bank Circular 1112 (Philippines)</li>
                            </ul>
                        </div>
                        <div class="text-center" style="min-width: 200px;">
                            <div class="mb-3">
                                <span class="badge badge-success status-compliant fs-5">COMPLIANT</span>
                            </div>
                            <button class="btn btn-success w-100 mb-2">
                                <i class="fas fa-file-pdf"></i> Generate Compliance Report
                            </button>
                            <button class="btn btn-outline w-100">
                                <i class="fas fa-certificate"></i> Verify Evidence Integrity
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- COMPLIANCE REPORTS PAGE -->
            <div id="page-compliance-reports" class="page">
                <div class="page-header">
                    <h1 class="page-title"><i class="fas fa-balance-scale"></i> Regulatory Compliance Reports</h1>
                    <p class="page-subtitle">Pre-built templates and automated reporting for financial regulations. Generate evidence packages for auditors with one click.</p>
                </div>
                
                <div class="content-grid">
                    <div class="compliance-report">
                        <div class="compliance-header">
                            <h2 class="compliance-title">PCI DSS Compliance Report</h2>
                            <div class="compliance-meta">
                                <span>Reporting Period: January 1 - February 15, 2026</span> | 
                                <span>Generated: February 16, 2026 14:30 UTC</span> | 
                                <span>Report ID: PCI-2026-Q1-087</span>
                            </div>
                        </div>
                        
                        <div class="compliance-section">
                            <h3 class="compliance-section-title"><i class="fas fa-tasks"></i> Requirement 11.5: Deploy a Change-Detection Mechanism</h3>
                            <div class="compliance-item">Real-time monitoring of all system components for unauthorized changes <span class="compliance-status status-compliant">Implemented</span></div>
                            <div class="compliance-item">Alerts generated for file integrity monitoring events <span class="compliance-status status-compliant">Implemented</span></div>
                            <div class="compliance-item">Weekly review of change-detection reports by security team <span class="compliance-status status-compliant">Implemented</span></div>
                        </div>
                        
                        <div class="compliance-section">
                            <h3 class="compliance-section-title"><i class="fas fa-user-shield"></i> Requirement 8: Identify and Authenticate Access</h3>
                            <div class="compliance-item">Multi-factor authentication for all non-console administrative access <span class="compliance-status status-compliant">Implemented</span></div>
                            <div class="compliance-item">Automatic session expiration after 15 minutes of inactivity <span class="compliance-status status-compliant">Implemented</span></div>
                            <div class="compliance-item">Unique user IDs for all system users <span class="compliance-status status-compliant">Implemented</span></div>
                        </div>
                        
                        <div class="compliance-section">
                            <h3 class="compliance-section-title"><i class="fas fa-file-contract"></i> Requirement 10: Track and Monitor Access</h3>
                            <div class="compliance-item">Audit trails for all access to cardholder data <span class="compliance-status status-compliant">Implemented</span></div>
                            <div class="compliance-item">Audit logs protected from modification <span class="compliance-status status-compliant">Implemented</span></div>
                            <div class="compliance-item">Retention of audit logs for minimum of 1 year <span class="compliance-status status-compliant">Implemented</span></div>
                        </div>
                        
                        <div class="text-center mt-4 pt-3 border-top">
                            <button class="btn btn-success me-3">
                                <i class="fas fa-file-pdf"></i> Download Full Report (PDF)
                            </button>
                            <button class="btn btn-primary">
                                <i class="fas fa-envelope"></i> Email to Auditor
                            </button>
                        </div>
                    </div>
                    
                    <div class="compliance-report">
                        <div class="compliance-header">
                            <h2 class="compliance-title">GDPR Article 32 Security Measures Report</h2>
                            <div class="compliance-meta">
                                <span>Reporting Period: Q4 2025 - Q1 2026</span> | 
                                <span>Generated: February 16, 2026 14:35 UTC</span> | 
                                <span>Report ID: GDPR-ART32-2026-042</span>
                            </div>
                        </div>
                        
                        <div class="compliance-section">
                            <h3 class="compliance-section-title"><i class="fas fa-lock"></i> Pseudonymization and Encryption</h3>
                            <div class="compliance-item">Personal data encrypted at rest using AES-256 <span class="compliance-status status-compliant">Implemented</span></div>
                            <div class="compliance-item">Data in transit protected with TLS 1.3 <span class="compliance-status status-compliant">Implemented</span></div>
                            <div class="compliance-item">PII redaction in non-production environments <span class="compliance-status status-compliant">Implemented</span></div>
                        </div>
                        
                        <div class="compliance-section">
                            <h3 class="compliance-section-title"><i class="fas fa-shield-alt"></i> Confidentiality, Integrity, Availability</h3>
                            <div class="compliance-item">Regular testing of security measures (quarterly penetration tests) <span class="compliance-status status-compliant">Implemented</span></div>
                            <div class="compliance-item">Business continuity and disaster recovery plan <span class="compliance-status status-compliant">Implemented</span></div>
                            <div class="compliance-item">Data processing agreement with all processors <span class="compliance-status status-compliant">Implemented</span></div>
                        </div>
                        
                        <div class="compliance-section">
                            <h3 class="compliance-section-title"><i class="fas fa-user-friends"></i> Data Subject Rights</h3>
                            <div class="compliance-item">Process for handling data subject access requests <span class="compliance-status status-compliant">Implemented</span></div>
                            <div class="compliance-item">Right to erasure ("right to be forgotten") workflow <span class="compliance-status status-review">In Review</span></div>
                            <div class="compliance-item">Data portability mechanism <span class="compliance-status status-compliant">Implemented</span></div>
                        </div>
                        
                        <div class="text-center mt-4 pt-3 border-top">
                            <button class="btn btn-success me-3">
                                <i class="fas fa-file-pdf"></i> Download Full Report (PDF)
                            </button>
                            <button class="btn btn-primary">
                                <i class="fas fa-sync-alt"></i> Refresh Data
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="panel mt-3">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-calendar-alt"></i> Compliance Calendar</div>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
                        <div class="border-start border-4 border-success ps-3 py-2">
                            <div class="fw-bold">February 28, 2026</div>
                            <div class="mt-1">Quarterly PCI DSS Internal Scan</div>
                        </div>
                        <div class="border-start border-4 border-warning ps-3 py-2">
                            <div class="fw-bold">March 15, 2026</div>
                            <div class="mt-1">GDPR Data Protection Impact Assessment Review</div>
                        </div>
                        <div class="border-start border-4 border-info ps-3 py-2">
                            <div class="fw-bold">March 31, 2026</div>
                            <div class="mt-1">Annual SOC 2 Type II Audit Preparation</div>
                        </div>
                        <div class="border-start border-4 border-primary ps-3 py-2">
                            <div class="fw-bold">April 10, 2026</div>
                            <div class="mt-1">Central Bank Regulatory Filing Deadline</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- NETWORK ANALYSIS PAGE -->
            <div id="page-network-analysis" class="page">
                <div class="page-header">
                    <h1 class="page-title"><i class="fas fa-sitemap"></i> Entity Network Analysis</h1>
                    <p class="page-subtitle">Visualize relationships between users, devices, and transactions to uncover organized fraud rings and sophisticated attack patterns.</p>
                </div>
                
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-project-diagram"></i> Fraud Ring Visualization</div>
                        <div class="panel-actions">
                            <button class="btn btn-sm btn-outline">
                                <i class="fas fa-download"></i> Export PNG
                            </button>
                            <button class="btn btn-sm btn-outline">
                                <i class="fas fa-expand"></i> Full Screen
                            </button>
                        </div>
                    </div>
                    
                    <div class="network-container" id="networkGraph">
                        <!-- Network visualization will be rendered by TypeScript -->
                        <div class="network-node" style="top: 40%; left: 15%;">U1</div>
                        <div class="network-node" style="top: 25%; left: 35%;">U2</div>
                        <div class="network-node" style="top: 55%; left: 35%;">U3</div>
                        <div class="network-node" style="top: 40%; left: 55%;">U4</div>
                        <div class="network-node" style="top: 25%; left: 75%;">U5</div>
                        <div class="network-node" style="top: 55%; left: 75%;">U6</div>
                        
                        <div class="network-edge" style="top: 38%; left: 18%; width: 17%; transform: rotate(25deg);"></div>
                        <div class="network-edge" style="top: 47%; left: 18%; width: 17%; transform: rotate(-25deg);"></div>
                        <div class="network-edge" style="top: 32%; left: 38%; width: 17%; transform: rotate(0deg);"></div>
                        <div class="network-edge" style="top: 48%; left: 38%; width: 17%; transform: rotate(0deg);"></div>
                        <div class="network-edge" style="top: 32%; left: 58%; width: 17%; transform: rotate(-25deg);"></div>
                        <div class="network-edge" style="top: 48%; left: 58%; width: 17%; transform: rotate(25deg);"></div>
                    </div>
                    
                    <div class="mt-4">
                        <h5 class="mb-3">Detected Fraud Ring: "Operation Phoenix"</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="border p-3 rounded h-100">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-users me-2"></i>Entities Involved</h6>
                                    <ul class="mb-0">
                                        <li>6 User Accounts</li>
                                        <li>4 IP Addresses</li>
                                        <li>3 Device Fingerprints</li>
                                        <li>2 Phone Numbers</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="border p-3 rounded h-100">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-exchange-alt me-2"></i>Transaction Pattern</h6>
                                    <ul class="mb-0">
                                        <li>Layering: Small transactions across multiple accounts</li>
                                        <li>Integration: Funds moved to "clean" accounts</li>
                                        <li>Geographic dispersion: Transactions across 5 countries</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="border p-3 rounded h-100">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-chart-line me-2"></i>Risk Assessment</h6>
                                    <ul class="mb-0">
                                        <li>Risk Score: 94/100 (Critical)</li>
                                        <li>Confidence: 92%</li>
                                        <li>Estimated Fraud Value: $187,500</li>
                                        <li>First Detected: 2026-02-10</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-3 mt-4">
                            <button class="btn btn-danger">
                                <i class="fas fa-ban"></i> Block All Entities
                            </button>
                            <button class="btn btn-warning">
                                <i class="fas fa-flag"></i> Flag for Investigation
                            </button>
                            <button class="btn btn-outline">
                                <i class="fas fa-file-export"></i> Export Network Data
                            </button>
                            <button class="btn btn-outline">
                                <i class="fas fa-share-alt"></i> Share with Law Enforcement
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="content-grid">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-search"></i> Entity Search</div>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Search by User ID, IP, Device ID, Phone...">
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary">
                                <i class="fas fa-search"></i> Analyze Entity Network
                            </button>
                        </div>
                        <div class="mt-4">
                            <h6 class="fw-bold mb-3">Recent Entity Searches</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    USER-78901
                                    <span class="badge bg-danger rounded-pill">Critical</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    192.168.1.105
                                    <span class="badge bg-warning rounded-pill">Warning</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    DEVICE-ABC123
                                    <span class="badge bg-info rounded-pill">Info</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    +639171234567
                                    <span class="badge bg-success rounded-pill">Low Risk</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-robot"></i> AI-Powered Insights</div>
                        </div>
                        <div class="alert alert-info">
                            <h6 class="fw-bold mb-2"><i class="fas fa-brain me-2"></i>Fraud Ring Detection Alert</h6>
                            <p class="mb-0">Our AI engine has detected a high-probability fraud ring involving 6 accounts with shared attributes. The network shows classic layering behavior with funds moving through multiple accounts before integration into seemingly legitimate transactions.</p>
                        </div>
                        
                        <div class="mt-4">
                            <h6 class="fw-bold mb-3">Key Indicators</h6>
                            <ul class="mb-4">
                                <li class="mb-2"><i class="fas fa-circle text-danger me-2"></i> <strong>Shared Device Fingerprint:</strong> 4 accounts accessed from identical device configuration</li>
                                <li class="mb-2"><i class="fas fa-circle text-danger me-2"></i> <strong>IP Rotation Pattern:</strong> Sequential transactions from different IPs in same geographic cluster</li>
                                <li class="mb-2"><i class="fas fa-circle text-warning me-2"></i> <strong>Transaction Timing:</strong> Activity concentrated during non-business hours across timezones</li>
                                <li><i class="fas fa-circle text-warning me-2"></i> <strong>Merchant Diversity:</strong> Unusual variety of merchant categories for single user profile</li>
                            </ul>
                            
                            <div class="d-grid">
                                <button class="btn btn-primary">
                                    <i class="fas fa-play"></i> Run Deep Network Analysis
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- WORKFLOW AUTOMATION PAGE -->
            <div id="page-workflow-automation" class="page">
                <div class="page-header">
                    <h1 class="page-title"><i class="fas fa-robot"></i> Workflow Automation Studio</h1>
                    <p class="page-subtitle">Design, test, and deploy automated investigation workflows. Reduce manual effort and ensure consistent handling of fraud cases.</p>
                </div>
                
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-project-diagram"></i> Active Workflows</div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newWorkflowModal">
                            <i class="fas fa-plus"></i> Create Workflow
                        </button>
                    </div>
                    
                    <div class="content-grid">
                        <div class="border rounded p-3">
                            <h5 class="fw-bold mb-3"><i class="fas fa-bolt text-warning me-2"></i>High-Risk Transaction Workflow</h5>
                            <p class="text-muted mb-3">Automatically routes high-risk transactions (>85 score) for senior analyst review</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span><span class="badge badge-success">Active</span> | 1,247 cases processed</span>
                                <div>
                                    <button class="btn btn-sm btn-outline me-2">Edit</button>
                                    <button class="btn btn-sm btn-danger">Deactivate</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border rounded p-3">
                            <h5 class="fw-bold mb-3"><i class="fas fa-clock text-info me-2"></i>After-Hours Alert Workflow</h5>
                            <p class="text-muted mb-3">Routes critical alerts during non-business hours to on-call analyst with SMS escalation</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span><span class="badge badge-success">Active</span> | 89 cases processed</span>
                                <div>
                                    <button class="btn btn-sm btn-outline me-2">Edit</button>
                                    <button class="btn btn-sm btn-danger">Deactivate</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border rounded p-3">
                            <h5 class="fw-bold mb-3"><i class="fas fa-sync-alt text-primary me-2"></i>False Positive Learning Workflow</h5>
                            <p class="text-muted mb-3">Automatically adjusts risk scores for merchants with high false positive rates</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span><span class="badge badge-warning">Paused</span> | 42 cases processed</span>
                                <div>
                                    <button class="btn btn-sm btn-outline me-2">Edit</button>
                                    <button class="btn btn-sm btn-success">Activate</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="panel mt-3">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-magic"></i> Visual Workflow Builder</div>
                        <button class="btn btn-success">
                            <i class="fas fa-save"></i> Save Workflow
                        </button>
                    </div>
                    
                    <div class="workflow-canvas">
                        <div class="workflow-step" style="top: 40%; left: 5%;">
                            <div class="fw-bold">Trigger</div>
                            <div class="mt-1">Risk Score > 85</div>
                        </div>
                        
                        <div class="workflow-connector" style="top: 48%; left: 12%; width: 80px;"></div>
                        
                        <div class="workflow-step analyst" style="top: 40%; left: 25%;">
                            <div class="fw-bold">Assign Analyst</div>
                            <div class="mt-1">Senior Fraud Team</div>
                        </div>
                        
                        <div class="workflow-connector" style="top: 48%; left: 42%; width: 80px;"></div>
                        
                        <div class="workflow-step" style="top: 20%; left: 60%;">
                            <div class="fw-bold">Review Case</div>
                            <div class="mt-1">24-hour SLA</div>
                        </div>
                        
                        <div class="workflow-step" style="top: 60%; left: 60%;">
                            <div class="fw-bold">Auto-Approve</div>
                            <div class="mt-1">If score < 90</div>
                        </div>
                        
                        <div class="workflow-connector" style="top: 30%; left: 75%; width: 80px; transform: rotate(45deg);"></div>
                        <div class="workflow-connector" style="top: 65%; left: 75%; width: 80px; transform: rotate(-45deg);"></div>
                        
                        <div class="workflow-step approval" style="top: 40%; left: 85%;">
                            <div class="fw-bold">Final Decision</div>
                            <div class="mt-1">Block or Approve</div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h5 class="mb-3">Workflow Configuration</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Workflow Name</label>
                                <input type="text" class="form-control" value="High-Risk Transaction Workflow">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Trigger Condition</label>
                                <select class="form-select">
                                    <option>Risk Score Threshold</option>
                                    <option>Transaction Amount</option>
                                    <option>Geographic Location</option>
                                    <option>Velocity Pattern</option>
                                    <option>Time of Day</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Priority Level</label>
                                <select class="form-select">
                                    <option>Critical</option>
                                    <option>High</option>
                                    <option>Medium</option>
                                    <option>Low</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Assigned Team</label>
                                <select class="form-select">
                                    <option>Senior Fraud Analysts</option>
                                    <option>Fraud Investigation Team</option>
                                    <option>Compliance Officers</option>
                                    <option>Executive Review Board</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">SLA (Hours)</label>
                                <input type="number" class="form-control" value="24">
                            </div>
                        </div>
                        
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="autoEscalate" checked>
                            <label class="form-check-label" for="autoEscalate">
                                Auto-escalate if SLA is breached
                            </label>
                        </div>
                        
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notifyStakeholders" checked>
                            <label class="form-check-label" for="notifyStakeholders">
                                Notify stakeholders on workflow completion
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="content-grid mt-3">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-chart-bar"></i> Workflow Performance</div>
                        </div>
                        <div style="height: 250px; background: var(--neutral-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--neutral-dark)">
                            <div class="text-center">
                                <i class="fas fa-chart-line" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                                <p>Workflow efficiency metrics and SLA compliance</p>
                                <p class="text-muted mt-2">Cases processed, avg. handling time, escalation rate</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-history"></i> Workflow Execution History</div>
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Timestamp</th>
                                    <th>Workflow</th>
                                    <th>Case ID</th>
                                    <th>Status</th>
                                    <th>Duration</th>
                                    <th>Outcome</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2026-02-16 14:22:18</td>
                                    <td>High-Risk Transaction</td>
                                    <td>CASE-9876</td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>1h 24m</td>
                                    <td>Blocked</td>
                                </tr>
                                <tr>
                                    <td>2026-02-16 13:45:09</td>
                                    <td>After-Hours Alert</td>
                                    <td>CASE-9875</td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>42m</td>
                                    <td>Approved</td>
                                </tr>
                                <tr>
                                    <td>2026-02-16 12:30:55</td>
                                    <td>High-Risk Transaction</td>
                                    <td>CASE-9874</td>
                                    <td><span class="badge badge-warning">Escalated</span></td>
                                    <td>3h 15m</td>
                                    <td>Pending Review</td>
                                </tr>
                                <tr>
                                    <td>2026-02-16 11:17:33</td>
                                    <td>False Positive Learning</td>
                                    <td>CASE-9873</td>
                                    <td><span class="badge badge-success">Completed</span></td>
                                    <td>8m</td>
                                    <td>Auto-Adjusted</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- SYSTEM HEALTH PAGE -->
            <div id="page-system-health" class="page">
                <div class="page-header">
                    <h1 class="page-title"><i class="fas fa-heartbeat"></i> System Health Monitor</h1>
                    <p class="page-subtitle">Real-time monitoring of system performance, availability, and security posture. Proactive alerts for potential issues.</p>
                </div>
                
                <div class="content-grid">
                    <div class="panel text-center p-4">
                        <div class="display-4 fw-bold text-success mb-2">99.998%</div>
                        <div class="fs-5 fw-bold">System Uptime (30 Days)</div>
                        <div class="mt-3 text-muted">Last downtime: 2025-12-15 (Scheduled Maintenance)</div>
                    </div>
                    
                    <div class="panel text-center p-4">
                        <div class="display-4 fw-bold text-primary mb-2">187 ms</div>
                        <div class="fs-5 fw-bold">Avg. API Response Time</div>
                        <div class="mt-3 text-muted">P95: 320 ms | P99: 450 ms</div>
                    </div>
                    
                    <div class="panel text-center p-4">
                        <div class="display-4 fw-bold text-info mb-2">42</div>
                        <div class="fs-5 fw-bold">Active Users</div>
                        <div class="mt-3 text-muted">Peak today: 68 users at 10:15 AM</div>
                    </div>
                    
                    <div class="panel text-center p-4">
                        <div class="display-4 fw-bold text-warning mb-2">1,842</div>
                        <div class="fs-5 fw-bold">Transactions Processed (24h)</div>
                        <div class="mt-3 text-muted">Avg. risk score: 28.4</div>
                    </div>
                </div>
                
                <div class="content-grid">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-server"></i> Service Status</div>
                            <button class="btn btn-sm btn-outline">
                                <i class="fas fa-redo"></i> Refresh
                            </button>
                        </div>
                        
                        <div class="mt-3">
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <div>
                                    <div class="fw-bold">Fraud Detection Engine</div>
                                    <div class="text-muted">Real-time transaction analysis</div>
                                </div>
                                <span class="badge badge-success fs-6">Operational</span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <div>
                                    <div class="fw-bold">Alert Notification Service</div>
                                    <div class="text-muted">Email, SMS, push notifications</div>
                                </div>
                                <span class="badge badge-success fs-6">Operational</span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <div>
                                    <div class="fw-bold">Database Cluster</div>
                                    <div class="text-muted">Transaction storage & retrieval</div>
                                </div>
                                <span class="badge badge-success fs-6">Operational</span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <div>
                                    <div class="fw-bold">API Gateway</div>
                                    <div class="text-muted">External system integrations</div>
                                </div>
                                <span class="badge badge-warning fs-6">Degraded Performance</span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">Reporting Engine</div>
                                    <div class="text-muted">Compliance report generation</div>
                                </div>
                                <span class="badge badge-success fs-6">Operational</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-chart-line"></i> Performance Metrics</div>
                        </div>
                        <div style="height: 300px; background: var(--neutral-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--neutral-dark)">
                            <div class="text-center">
                                <i class="fas fa-chart-area" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                                <p>Real-time system performance visualization</p>
                                <p class="text-muted mt-2">CPU, memory, database connections, API throughput</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="panel mt-3">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-exclamation-triangle"></i> Recent Incidents</div>
                    </div>
                    
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Service</th>
                                <th>Severity</th>
                                <th>Description</th>
                                <th>Duration</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="warning">
                                <td>2026-02-16 13:42:18</td>
                                <td>API Gateway</td>
                                <td><span class="badge badge-warning">Warning</span></td>
                                <td>Elevated response times (P95: 850ms)</td>
                                <td>18 minutes</td>
                                <td><span class="badge badge-success">Resolved</span></td>
                            </tr>
                            <tr class="critical">
                                <td>2026-02-15 09:17:33</td>
                                <td>Database Cluster</td>
                                <td><span class="badge badge-critical">Critical</span></td>
                                <td>Connection pool exhaustion</td>
                                <td>42 minutes</td>
                                <td><span class="badge badge-success">Resolved</span></td>
                            </tr>
                            <tr>
                                <td>2026-02-14 16:05:22</td>
                                <td>Fraud Detection Engine</td>
                                <td><span class="badge badge-info">Info</span></td>
                                <td>Scheduled rule update deployment</td>
                                <td>8 minutes</td>
                                <td><span class="badge badge-success">Completed</span></td>
                            </tr>
                            <tr>
                                <td>2026-02-13 22:30:15</td>
                                <td>Alert Notification Service</td>
                                <td><span class="badge badge-warning">Warning</span></td>
                                <td>Temporary SMS gateway outage</td>
                                <td>27 minutes</td>
                                <td><span class="badge badge-success">Resolved</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="content-grid mt-3">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-shield-alt"></i> Security Posture</div>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span>Penetration Test Status</span>
                                <span class="badge badge-success">Passed (Jan 15, 2026)</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span>Vulnerability Scan</span>
                                <span class="badge badge-success">Clean (Feb 10, 2026)</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span>SSL Certificate Expiry</span>
                                <span class="badge badge-info">Valid until Aug 22, 2026</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span>Security Patch Level</span>
                                <span class="badge badge-success">Up to date</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Compliance Audit Status</span>
                                <span class="badge badge-warning">Due in 45 days</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-cog"></i> Maintenance Schedule</div>
                        </div>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <div>
                                    <div class="fw-bold">Database Optimization</div>
                                    <div class="text-muted">Index rebuild & statistics update</div>
                                </div>
                                <span class="text-muted">Feb 22, 2026 (2:00 AM UTC)</span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <div>
                                    <div class="fw-bold">Security Patch Deployment</div>
                                    <div class="text-muted">OS & middleware updates</div>
                                </div>
                                <span class="text-muted">Mar 5, 2026 (1:00 AM UTC)</span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">Quarterly Disaster Recovery Test</div>
                                    <div class="text-muted">Full system failover exercise</div>
                                </div>
                                <span class="text-muted">Mar 18, 2026 (10:00 PM UTC)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- ACTIVE CASES PAGE -->
            <div id="page-active-cases" class="page">
                <div class="page-header">
                    <h1 class="page-title"><i class="fas fa-tasks"></i> Active Cases</h1>
                    <p class="page-subtitle">Manage ongoing fraud investigations. Assign cases, track progress, and collaborate with team members.</p>
                </div>
                
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-filter"></i> Case Filters</div>
                        <div class="panel-actions">
                            <button class="btn btn-sm btn-outline">
                                <i class="fas fa-redo"></i> Refresh
                            </button>
                            <button class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> New Case
                            </button>
                        </div>
                    </div>
                    
                    <div class="content-grid">
                        <div>
                            <label class="form-label fw-bold">Priority</label>
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-sm btn-outline-danger active">Critical (5)</button>
                                <button class="btn btn-sm btn-outline-warning">High (12)</button>
                                <button class="btn btn-sm btn-outline-info">Medium (28)</button>
                                <button class="btn btn-sm btn-outline-secondary">All</button>
                            </div>
                        </div>
                        <div>
                            <label class="form-label fw-bold">Assigned To</label>
                            <select class="form-select">
                                <option>All Analysts</option>
                                <option>Unassigned</option>
                                <option>analyst_jane</option>
                                <option>analyst_john</option>
                                <option>senior_analyst</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-bold">Case Status</label>
                            <select class="form-select">
                                <option>All Statuses</option>
                                <option>New</option>
                                <option>In Progress</option>
                                <option>Pending Review</option>
                                <option>Escalated</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-bold">Date Range</label>
                            <select class="form-select">
                                <option>Last 24 hours</option>
                                <option>Last 7 days</option>
                                <option>Last 30 days</option>
                                <option>Custom Range</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="panel mt-3">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-list"></i> Case List</div>
                        <div class="panel-actions">
                            <button class="btn btn-sm btn-outline">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                    
                    <div style="overflow-x: auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Case ID</th>
                                    <th>Priority</th>
                                    <th>Transaction</th>
                                    <th>Risk Score</th>
                                    <th>Assigned To</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="critical">
                                    <td><strong>CASE-9876</strong></td>
                                    <td><span class="badge badge-critical">Critical</span></td>
                                    <td>TXN-A7B9C2 ($24,500)</td>
                                    <td><span class="badge badge-critical">92</span></td>
                                    <td>Unassigned</td>
                                    <td><span class="badge badge-warning">New</span></td>
                                    <td>14:28:15</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary">Review</button>
                                    </td>
                                </tr>
                                <tr class="warning">
                                    <td><strong>CASE-9875</strong></td>
                                    <td><span class="badge badge-warning">High</span></td>
                                    <td>TXN-D4E6F8 ($4,850)</td>
                                    <td><span class="badge badge-warning">68</span></td>
                                    <td>analyst_jane</td>
                                    <td><span class="badge badge-info">In Progress</span></td>
                                    <td>14:15:33</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline">Update</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>CASE-9874</strong></td>
                                    <td><span class="badge badge-info">Medium</span></td>
                                    <td>TXN-G1H3J5 ($127.85)</td>
                                    <td><span class="badge badge-info">42</span></td>
                                    <td>analyst_john</td>
                                    <td><span class="badge badge-success">Pending Review</span></td>
                                    <td>13:52:07</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline">Update</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>CASE-9873</strong></td>
                                    <td><span class="badge badge-info">Medium</span></td>
                                    <td>TXN-K7L9M2 ($349.99)</td>
                                    <td><span class="badge badge-info">38</span></td>
                                    <td>senior_analyst</td>
                                    <td><span class="badge badge-danger">Escalated</span></td>
                                    <td>13:41:22</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline">Update</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>CASE-9872</strong></td>
                                    <td><span class="badge badge-success">Low</span></td>
                                    <td>TXN-N4P6Q8 ($42.50)</td>
                                    <td><span class="badge badge-success">18</span></td>
                                    <td>analyst_jane</td>
                                    <td><span class="badge badge-info">In Progress</span></td>
                                    <td>13:27:45</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline">Update</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <div class="text-muted">Showing 1-5 of 47 active cases</div>
                        <div>
                            <button class="btn btn-sm btn-outline me-2">Previous</button>
                            <button class="btn btn-sm btn-primary">Next</button>
                        </div>
                    </div>
                </div>
                
                <div class="content-grid mt-3">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-user-friends"></i> Team Workload</div>
                        </div>
                        <div style="height: 250px; background: var(--neutral-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--neutral-dark)">
                            <div class="text-center">
                                <i class="fas fa-users" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                                <p>Analyst workload distribution and capacity</p>
                                <p class="text-muted mt-2">Cases assigned, avg. handling time, backlog</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-chart-pie"></i> Case Distribution</div>
                        </div>
                        <div style="height: 250px; background: var(--neutral-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--neutral-dark)">
                            <div class="text-center">
                                <i class="fas fa-chart-bar" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                                <p>Case distribution by priority, status, and type</p>
                                <p class="text-muted mt-2">Visual breakdown of active caseload</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- CASE HISTORY PAGE -->
            <div id="page-case-history" class="page">
                <div class="page-header">
                    <h1 class="page-title"><i class="fas fa-history"></i> Case History</h1>
                    <p class="page-subtitle">Comprehensive archive of resolved fraud cases. Search, filter, and analyze historical investigations for pattern recognition and training.</p>
                </div>
                
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-search"></i> Case Search</div>
                        <button class="btn btn-outline">
                            <i class="fas fa-download"></i> Export Results
                        </button>
                    </div>
                    
                    <div class="content-grid">
                        <div>
                            <label class="form-label fw-bold">Case ID / Transaction ID</label>
                            <input type="text" class="form-control" placeholder="CASE-XXXX or TXN-XXXX">
                        </div>
                        <div>
                            <label class="form-label fw-bold">Date Range</label>
                            <input type="date" class="form-control mb-2" value="2026-01-01">
                            <input type="date" class="form-control" value="2026-02-16">
                        </div>
                        <div>
                            <label class="form-label fw-bold">Outcome</label>
                            <select class="form-select">
                                <option>All Outcomes</option>
                                <option>Fraud Confirmed</option>
                                <option>False Positive</option>
                                <option>Legitimate Transaction</option>
                                <option>Customer Dispute</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label fw-bold">Analyst</label>
                            <select class="form-select">
                                <option>All Analysts</option>
                                <option>analyst_jane</option>
                                <option>analyst_john</option>
                                <option>senior_analyst</option>
                                <option>compliance_officer</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <button class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Search Case History
                        </button>
                    </div>
                </div>
                
                <div class="panel mt-3">
                    <div class="panel-header">
                        <div class="panel-title"><i class="fas fa-database"></i> Historical Cases</div>
                        <div class="panel-actions">
                            <button class="btn btn-sm btn-outline">
                                <i class="fas fa-redo"></i> Refresh
                            </button>
                        </div>
                    </div>
                    
                    <div style="overflow-x: auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Case ID</th>
                                    <th>Transaction</th>
                                    <th>Risk Score</th>
                                    <th>Analyst</th>
                                    <th>Outcome</th>
                                    <th>Resolution Time</th>
                                    <th>Resolved Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>CASE-9800</strong></td>
                                    <td>TXN-Z9Y8X7 ($18,750)</td>
                                    <td><span class="badge badge-critical">89</span></td>
                                    <td>senior_analyst</td>
                                    <td><span class="badge badge-danger">Fraud Confirmed</span></td>
                                    <td>2h 17m</td>
                                    <td>2026-02-15 16:42:18</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline">View Details</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>CASE-9799</strong></td>
                                    <td>TXN-W6V5U4 ($320.50)</td>
                                    <td><span class="badge badge-warning">62</span></td>
                                    <td>analyst_jane</td>
                                    <td><span class="badge badge-success">False Positive</span></td>
                                    <td>48m</td>
                                    <td>2026-02-15 14:22:05</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline">View Details</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>CASE-9798</strong></td>
                                    <td>TXN-T3S2R1 ($1,250.00)</td>
                                    <td><span class="badge badge-warning">71</span></td>
                                    <td>analyst_john</td>
                                    <td><span class="badge badge-info">Legitimate</span></td>
                                    <td>1h 35m</td>
                                    <td>2026-02-15 11:17:33</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline">View Details</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>CASE-9797</strong></td>
                                    <td>TXN-Q0P9O8 ($4,200.00)</td>
                                    <td><span class="badge badge-critical">94</span></td>
                                    <td>senior_analyst</td>
                                    <td><span class="badge badge-danger">Fraud Confirmed</span></td>
                                    <td>3h 42m</td>
                                    <td>2026-02-14 18:05:22</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline">View Details</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>CASE-9796</strong></td>
                                    <td>TXN-N7M6L5 ($87.25)</td>
                                    <td><span class="badge badge-info">38</span></td>
                                    <td>analyst_jane</td>
                                    <td><span class="badge badge-warning">Customer Dispute</span></td>
                                    <td>2h 08m</td>
                                    <td>2026-02-14 15:30:15</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline">View Details</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <div class="text-muted">Showing 1-5 of 1,248 historical cases</div>
                        <div>
                            <button class="btn btn-sm btn-outline me-2">Previous</button>
                            <button class="btn btn-sm btn-primary">Next</button>
                        </div>
                    </div>
                </div>
                
                <div class="content-grid mt-3">
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-chart-line"></i> Case Resolution Trends</div>
                        </div>
                        <div style="height: 250px; background: var(--neutral-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--neutral-dark)">
                            <div class="text-center">
                                <i class="fas fa-chart-area" style="font-size: 3rem; opacity: 0.3; margin-bottom: 1rem;"></i>
                                <p>Historical case resolution metrics and trends</p>
                                <p class="text-muted mt-2">Resolution time, outcome distribution, analyst performance</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="panel">
                        <div class="panel-header">
                            <div class="panel-title"><i class="fas fa-graduation-cap"></i> Training Insights</div>
                        </div>
                        <div class="mt-3">
                            <h6 class="fw-bold mb-3">Top Fraud Patterns Identified</h6>
                            <ul class="mb-4">
                                <li class="mb-2"><i class="fas fa-circle text-danger me-2"></i> <strong>Nigeria High-Value Transactions:</strong> 27 confirmed fraud cases in last 30 days</li>
                                <li class="mb-2"><i class="fas fa-circle text-danger me-2"></i> <strong>Card Testing from Bangkok:</strong> 18 confirmed fraud cases with velocity patterns</li>
                                <li class="mb-2"><i class="fas fa-circle text-warning me-2"></i> <strong>Behavioral Shifts in Philippines:</strong> Jewelry purchases after 24 months of grocery transactions</li>
                                <li><i class="fas fa-circle text-warning me-2"></i> <strong>Merchant Category Mismatches:</strong> High-risk transactions at low-risk merchant types</li>
                            </ul>
                            
                            <div class="d-grid">
                                <button class="btn btn-primary">
                                    <i class="fas fa-book"></i> Generate Training Report
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <p>Quantech AI Architecture &copy; 2026 | FraudGuard Pro v3.2.1 | <a href="#" style="color:var(--accent-corporate); text-decoration: underline;">Compliance Documentation</a> | <a href="#" style="color:var(--accent-corporate); text-decoration: underline;">System Status</a></p>
            <p class="mt-1">All systems operate under ISO/IEC 27001:2022, GDPR, PCI DSS, and FFIEC frameworks. Unauthorized access prohibited.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        /**
         * FraudGuard Pro Enterprise Suite - TypeScript Architecture
         * Multi-Page Application with Unified Navigation
         * 
         * @author Quantech AI Engineering
         * @version 3.2.1
         * @license Proprietary - Quantech International
         */
        
        // TypeScript Interfaces (for documentation)
        interface Alert {
            id: string;
            type: 'critical' | 'warning' | 'info';
            title: string;
            description: string;
            timestamp: number;
            userId?: string;
            transactionId?: string;
            status: 'new' | 'acknowledged' | 'resolved';
        }
        
        interface Rule {
            id: string;
            name: string;
            description: string;
            severity: 'high' | 'medium' | 'low';
            conditions: string[];
            status: 'active' | 'inactive' | 'testing';
            hitCount: number;
            falsePositiveRate: number;
        }
        
        interface AuditLogEntry {
            id: string;
            timestamp: number;
            user: string;
            action: string;
            resource: string;
            ipAddress: string;
            details: string;
            evidenceHash: string;
        }
        
        // Main Application Class
        class FraudGuardApp {
            private currentPage: string = 'alerts';
            private alerts: Alert[] = [];
            private rules: Rule[] = [];
            private auditLogs: AuditLogEntry[] = [];
            
            constructor() {
                this.init();
            }
            
            /**
             * Initialize the application
             */
            private init(): void {
                // Set up page navigation
                this.setupPageNavigation();
                
                // Initialize current page
                this.initPage(this.currentPage);
                
                // Set up logout handler
                document.getElementById('logoutBtn')?.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.logout();
                });
                
                // Update last update time
                this.updateLastUpdateTime();
                
                // Set up auto-refresh for alerts page
                if (this.currentPage === 'alerts') {
                    setInterval(() => this.refreshAlerts(), 30000);
                }
            }
            
            /**
             * Set up page navigation handlers
             */
            private setupPageNavigation(): void {
                document.querySelectorAll('.list-group-item[data-page]').forEach(item => {
                    item.addEventListener('click', (e) => {
                        e.preventDefault();
                        
                        // Update active menu item
                        document.querySelectorAll('.list-group-item').forEach(el => {
                            el.classList.remove('active');
                        });
                        item.classList.add('active');
                        
                        // Navigate to page
                        const pageId = (item as HTMLElement).dataset.page;
                        if (pageId) {
                            this.navigateToPage(pageId);
                        }
                    });
                });
            }
            
            /**
             * Navigate to a specific page
             * @param pageId - Page identifier
             */
            private navigateToPage(pageId: string): void {
                // Hide current page
                document.querySelectorAll('.page').forEach(page => {
                    page.classList.remove('active');
                });
                
                // Show new page
                const newPage = document.getElementById(`page-${pageId}`);
                if (newPage) {
                    newPage.classList.add('active');
                    this.currentPage = pageId;
                    
                    // Initialize page-specific functionality
                    this.initPage(pageId);
                    
                    // Close sidebar menu on mobile
                    const sidebar = document.getElementById('sidebarMenu');
                    if (sidebar) {
                        const bsOffcanvas = bootstrap.Offcanvas.getInstance(sidebar);
                        if (bsOffcanvas) bsOffcanvas.hide();
                    }
                    
                    // Update URL hash for bookmarking
                    window.history.pushState({ page: pageId }, '', `#${pageId}`);
                }
            }
            
            /**
             * Initialize page-specific functionality
             * @param pageId - Page identifier
             */
            private initPage(pageId: string): void {
                switch(pageId) {
                    case 'alerts':
                        this.initAlertsPage();
                        break;
                    case 'rules-engine':
                        this.initRulesEnginePage();
                        break;
                    case 'audit-logs':
                        this.initAuditLogsPage();
                        break;
                    case 'compliance-reports':
                        this.initComplianceReportsPage();
                        break;
                    case 'network-analysis':
                        this.initNetworkAnalysisPage();
                        break;
                    case 'workflow-automation':
                        this.initWorkflowAutomationPage();
                        break;
                    case 'system-health':
                        this.initSystemHealthPage();
                        break;
                    case 'active-cases':
                        this.initActiveCasesPage();
                        break;
                    case 'case-history':
                        this.initCaseHistoryPage();
                        break;
                }
            }
            
            /**
             * Initialize Real-time Alerts page
             */
            private initAlertsPage(): void {
                // Load sample alerts
                this.loadSampleAlerts();
                this.renderAlerts();
                
                // Set up refresh button
                document.getElementById('refreshAlerts')?.addEventListener('click', () => {
                    this.refreshAlerts();
                });
                
                // Set up severity filters
                document.querySelectorAll('[data-severity]').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        document.querySelectorAll('[data-severity]').forEach(b => {
                            b.classList.remove('active');
                        });
                        (e.target as HTMLElement).classList.add('active');
                        // In real app: filter alerts
                    });
                });
            }
            
            /**
             * Initialize Rules Engine page
             */
            private initRulesEnginePage(): void {
                // Load sample rules
                this.loadSampleRules();
                this.renderRules();
                
                // Set up test rule button
                document.getElementById('testRuleBtn')?.addEventListener('click', () => {
                    this.testRules();
                });
            }
            
            /**
             * Initialize Audit Logs page
             */
            private initAuditLogsPage(): void {
                // Load sample audit logs
                this.loadSampleAuditLogs();
                this.renderAuditLogs();
                
                // Set up export button
                document.getElementById('exportAuditLogs')?.addEventListener('click', () => {
                    this.exportAuditLogs();
                });
            }
            
            // Other page initializers would follow similar patterns...
            
            /**
             * Load sample alerts for demo
             */
            private loadSampleAlerts(): void {
                this.alerts = [
                    {
                        id: 'ALT-001',
                        type: 'critical',
                        title: 'High-Value Transaction',
                        description: 'User ID: USER-78901 | $24,500 at Luxury Watch Store (Nigeria)',
                        timestamp: Date.now() - 2 * 60 * 1000,
                        userId: 'USER-78901',
                        transactionId: 'TXN-A7B9C2',
                        status: 'new'
                    },
                    {
                        id: 'ALT-002',
                        type: 'warning',
                        title: 'Location Anomaly',
                        description: 'User ID: USER-45678 | Multiple transactions in Bangkok after 2 years in Manila',
                        timestamp: Date.now() - 15 * 60 * 1000,
                        userId: 'USER-45678',
                        status: 'new'
                    },
                    {
                        id: 'ALT-003',
                        type: 'info',
                        title: 'Behavioral Shift',
                        description: 'User ID: USER-12345 | Jewelry purchase at Shangri-La EDSA (normally groceries in Cebu)',
                        timestamp: Date.now() - 47 * 60 * 1000,
                        userId: 'USER-12345',
                        status: 'new'
                    },
                    {
                        id: 'ALT-004',
                        type: 'warning',
                        title: 'Card Testing Pattern',
                        description: 'Multiple small transactions from same IP in last 10 minutes',
                        timestamp: Date.now() - 60 * 60 * 1000,
                        status: 'new'
                    }
                ];
            }
            
            /**
             * Render alerts to the DOM
             */
            private renderAlerts(): void {
                const container = document.getElementById('alertsList');
                if (!container) return;
                
                container.innerHTML = this.alerts.map(alert => `
                    <div class="alert-item ${alert.type}">
                        <div class="alert-content">
                            <div class="alert-title">
                                <i class="fas ${alert.type === 'critical' ? 'fa-exclamation-triangle text-danger' : 
                                        alert.type === 'warning' ? 'fa-map-marker-alt text-warning' : 'fa-shopping-bag text-info'}"></i>
                                ${alert.title}
                            </div>
                            <div class="alert-description">${alert.description}</div>
                            <div class="alert-meta">
                                <span><i class="fas fa-clock me-1"></i> ${this.formatTimeAgo(alert.timestamp)}</span>
                                ${alert.transactionId ? `<span><i class="fas fa-file-code me-1"></i> ${alert.transactionId}</span>` : ''}
                                <span><i class="fas fa-user me-1"></i> ${alert.userId || 'System'}</span>
                            </div>
                        </div>
                        <div class="alert-actions">
                            <button class="btn btn-sm btn-primary" onclick="app.handleAlertAction('${alert.id}', 'review')">
                                <i class="fas fa-eye"></i> Review
                            </button>
                            <button class="btn btn-sm btn-outline" onclick="app.handleAlertAction('${alert.id}', 'acknowledge')">
                                <i class="fas fa-check"></i> Acknowledge
                            </button>
                        </div>
                    </div>
                `).join('');
                
                // Update counts
                document.getElementById('alertsCount')!.textContent = this.alerts.length.toString();
                document.getElementById('totalAlerts')!.textContent = '142';
            }
            
            /**
             * Refresh alerts (simulated)
             */
            private refreshAlerts(): void {
                // In real app: fetch from API
                this.showNotification('Alerts refreshed successfully', 'success');
                document.querySelector('.system-status')!.innerHTML = `
                    <span class="status-dot"></span>
                    <span>Data Updated Just Now</span>
                `;
                this.updateLastUpdateTime();
            }
            
            /**
             * Load sample rules for demo
             */
            private loadSampleRules(): void {
                this.rules = [
                    {
                        id: 'RULE-001',
                        name: 'Nigeria High-Value Transaction',
                        description: 'Flag transactions over $5,000 from Nigeria',
                        severity: 'high',
                        conditions: [
                            'country == "NG"',
                            'amount > 5000'
                        ],
                        status: 'active',
                        hitCount: 27,
                        falsePositiveRate: 0.12
                    },
                    {
                        id: 'RULE-002',
                        name: 'Velocity Check',
                        description: 'Flag users with >5 transactions in 1 hour',
                        severity: 'medium',
                        conditions: [
                            'transaction_count(1h) > 5'
                        ],
                        status: 'active',
                        hitCount: 142,
                        falsePositiveRate: 0.18
                    },
                    {
                        id: 'RULE-003',
                        name: 'Suspicious Merchant Pattern',
                        description: 'Flag transactions at high-risk merchant categories',
                        severity: 'medium',
                        conditions: [
                            'merchant_category in ["casino", "adult", "gambling"]',
                            'user_history == "low_risk"'
                        ],
                        status: 'inactive',
                        hitCount: 8,
                        falsePositiveRate: 0.42
                    }
                ];
            }
            
            /**
             * Render rules to the DOM
             */
            private renderRules(): void {
                const container = document.getElementById('rulesList');
                if (!container) return;
                
                container.innerHTML = this.rules.map(rule => `
                    <div class="rule-card">
                        <div class="rule-header">
                            <div class="rule-title">${rule.name}</div>
                            <span class="rule-severity severity-${rule.severity}">${rule.severity.toUpperCase()}</span>
                        </div>
                        <p class="text-muted mb-3">${rule.description}</p>
                        <div class="rule-conditions">
                            ${rule.conditions.map(cond => `• ${cond}`).join('<br>')}
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <div>
                                <span class="badge ${rule.status === 'active' ? 'badge-success' : rule.status === 'testing' ? 'badge-info' : 'badge-warning'}">
                                    ${rule.status.toUpperCase()}
                                </span>
                                <span class="ms-3"><i class="fas fa-chart-bar me-1"></i> ${rule.hitCount} hits</span>
                                <span class="ms-3"><i class="fas fa-percentage me-1"></i> ${Math.round(rule.falsePositiveRate * 100)}% false positives</span>
                            </div>
                            <div>
                                <button class="btn btn-sm btn-outline me-2">Edit</button>
                                <button class="btn btn-sm ${rule.status === 'active' ? 'btn-danger' : 'btn-success'}">
                                    ${rule.status === 'active' ? '<i class="fas fa-pause"></i> Deactivate' : '<i class="fas fa-play"></i> Activate'}
                                </button>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
            
            /**
             * Test rules against sample transaction
             */
            private testRules(): void {
                const testResultsList = document.getElementById('testResultsList');
                const ruleTestResult = document.getElementById('ruleTestResult');
                if (!testResultsList || !ruleTestResult) return;
                
                // Simulate rule testing
                testResultsList.innerHTML = `
                    <li><i class="fas fa-check-circle text-success me-2"></i> Rule "Nigeria High-Value Transaction" TRIGGERED (Risk +40)</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Rule "Velocity Check" NOT TRIGGERED</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i> Rule "Suspicious Merchant Pattern" TRIGGERED (Risk +25)</li>
                    <li class="mt-2"><strong>Total Risk Score: 65/100</strong> (Medium Risk)</li>
                    <li><strong>Recommended Action:</strong> Flag for analyst review</li>
                `;
                
                ruleTestResult.classList.remove('d-none');
                this.showNotification('Rule test completed successfully', 'success');
            }
            
            /**
             * Load sample audit logs
             */
            private loadSampleAuditLogs(): void {
                this.auditLogs = [
                    {
                        id: 'AUDIT-001',
                        timestamp: Date.now() - 5 * 60 * 1000,
                        user: 'admin',
                        action: 'RULE_ACTIVATION',
                        resource: 'RULE-001',
                        ipAddress: '192.168.1.100',
                        details: 'Activated rule "Nigeria High-Value Transaction"',
                        evidenceHash: 'a1b2c3d4e5f6...'
                    },
                    {
                        id: 'AUDIT-002',
                        timestamp: Date.now() - 15 * 60 * 1000,
                        user: 'analyst_jane',
                        action: 'TRANSACTION_REVIEW',
                        resource: 'TXN-A7B9C2',
                        ipAddress: '192.168.1.105',
                        details: 'Reviewed transaction TXN-A7B9C2, marked as FRAUD',
                        evidenceHash: 'f6e5d4c3b2a1...'
                    },
                    {
                        id: 'AUDIT-003',
                        timestamp: Date.now() - 45 * 60 * 1000,
                        user: 'compliance_officer',
                        action: 'REPORT_GENERATION',
                        resource: 'PCI-DSS-Q1-2026',
                        ipAddress: '192.168.1.110',
                        details: 'Generated PCI DSS compliance report for Q1 2026',
                        evidenceHash: '1a2b3c4d5e6f...'
                    }
                ];
            }
            
            /**
             * Render audit logs to the DOM
             */
            private renderAuditLogs(): void {
                const container = document.getElementById('auditLogEntries');
                if (!container) return;
                
                container.innerHTML = this.auditLogs.map(log => `
                    <tr>
                        <td>${new Date(log.timestamp).toISOString().replace('T', ' ').substring(0, 19)} UTC</td>
                        <td>${log.user}</td>
                        <td>${log.action}</td>
                        <td>${log.resource}</td>
                        <td>${log.ipAddress}</td>
                        <td>${log.details}</td>
                        <td><code class="small">${log.evidenceHash.substring(0, 10)}...</code></td>
                    </tr>
                `).join('');
            }
            
            /**
             * Export audit logs (simulated)
             */
            private exportAuditLogs(): void {
                this.showNotification('Audit logs exported successfully', 'success');
                // In real app: trigger file download
            }
            
            /**
             * Handle alert actions
             * @param alertId - Alert ID
             * @param action - Action type
             */
            public handleAlertAction(alertId: string, action: string): void {
                const alert = this.alerts.find(a => a.id === alertId);
                if (alert) {
                    switch(action) {
                        case 'review':
                            this.showNotification(`Opening review for: ${alert.title}`, 'info');
                            // In real app: navigate to case review page
                            break;
                        case 'acknowledge':
                            alert.status = 'acknowledged';
                            this.renderAlerts();
                            this.showNotification('Alert acknowledged', 'success');
                            break;
                    }
                }
            }
            
            /**
             * Format timestamp as "X minutes ago"
             * @param timestamp - Timestamp in milliseconds
             * @returns Formatted time string
             */
            private formatTimeAgo(timestamp: number): string {
                const diffMs = Date.now() - timestamp;
                const diffMins = Math.floor(diffMs / 60000);
                const diffHours = Math.floor(diffMins / 60);
                
                if (diffMins < 1) return 'Just now';
                if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
                if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
                return new Date(timestamp).toLocaleTimeString([], { 
                    hour: '2-digit', 
                    minute: '2-digit' 
                });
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
             * Display notification to user
             * @param message - Notification message
             * @param type - Notification type
             */
            public showNotification(message: string, type: 'success' | 'error' | 'info' | 'warning'): void {
                // Create notification element if it doesn't exist
                let notification = document.getElementById('appNotification');
                if (!notification) {
                    notification = document.createElement('div');
                    notification.id = 'appNotification';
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
            
            /**
             * Logout handler
             */
            private logout(): void {
                if (confirm('Are you sure you want to log out?')) {
                    // In real app: clear session, redirect to login
                    this.showNotification('You have been logged out', 'info');
                    // Redirect to login page
                    // window.location.href = '/login.html';
                }
            }
        }
        
        // Initialize application when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            // Create global app instance for access from HTML onclick handlers
            (window as any).app = new FraudGuardApp();
            
            // Handle URL hash navigation
            window.addEventListener('hashchange', () => {
                const pageId = window.location.hash.substring(1) || 'alerts';
                document.querySelectorAll('.list-group-item').forEach(el => {
                    el.classList.remove('active');
                });
                const menuItem = document.querySelector(`.list-group-item[data-page="${pageId}"]`);
                if (menuItem) menuItem.classList.add('active');
                (window as any).app.navigateToPage(pageId);
            });
            
            // Initialize tooltips if needed
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map((tooltipTriggerEl: HTMLElement) => {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
</body>
</html>