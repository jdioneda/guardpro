/**
 * FraudGuard Pro Enterprise Suite - JavaScript Application
 * Multi-Page Application with Unified Navigation
 * 
 * @author Quantech AI Engineering
 * @version 3.2.1
 * @license Proprietary - Quantech International
 * @file FraudGuardApp.js
 * @path /public/js/FraudGuardApp.js
 */

class FraudGuardApp {
    constructor() {
        this.currentPage = 'alerts';
        this.alerts = [];
        this.rules = [];
        this.auditLogs = [];
        this.heatmapData = [];
        this.cases = [];
        this.workflows = [];
        this.init();
    }

    /**
     * Initialize the application
     */
    init() {
        this.setupPageNavigation();
        this.initPage(this.currentPage);
        this.setupLogoutHandler();
        this.updateLastUpdateTime();
        this.setupAutoRefresh();
        this.handleHashNavigation();
        this.initializeTooltips();
    }

    /**
     * Set up page navigation handlers
     */
    setupPageNavigation() {
        document.querySelectorAll('.list-group-item[data-page]').forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('.list-group-item').forEach(el => {
                    el.classList.remove('active');
                });
                item.classList.add('active');
                const pageId = item.dataset.page;
                if (pageId) {
                    this.navigateToPage(pageId);
                }
            });
        });
    }

    /**
     * Navigate to a specific page
     */
    navigateToPage(pageId) {
        document.querySelectorAll('.page').forEach(page => {
            page.classList.remove('active');
        });
        const newPage = document.getElementById(`page-${pageId}`);
        if (newPage) {
            newPage.classList.add('active');
            this.currentPage = pageId;
            this.initPage(pageId);
            this.closeSidebarOnMobile();
            window.history.pushState({ page: pageId }, '', `#${pageId}`);
        }
    }

    /**
     * Close sidebar on mobile after navigation
     */
    closeSidebarOnMobile() {
        const sidebar = document.getElementById('sidebarMenu');
        if (sidebar) {
            const bsOffcanvas = bootstrap.Offcanvas.getInstance(sidebar);
            if (bsOffcanvas) bsOffcanvas.hide();
        }
    }

    /**
     * Initialize page-specific functionality
     */
    initPage(pageId) {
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
            case 'risk-heatmap':
                this.initRiskHeatmapPage();
                break;
            default:
                this.initAlertsPage();
        }
    }

    /**
     * Initialize Real-time Alerts page
     */
    initAlertsPage() {
        this.loadSampleAlerts();
        this.renderAlerts();
        document.getElementById('refreshAlerts')?.addEventListener('click', () => {
            this.refreshAlerts();
        });
        document.querySelectorAll('[data-severity]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                document.querySelectorAll('[data-severity]').forEach(b => {
                    b.classList.remove('active');
                });
                e.target.classList.add('active');
                this.filterAlerts(e.target.dataset.severity);
            });
        });
    }

    /**
     * Initialize Rules Engine page
     */
    initRulesEnginePage() {
        this.loadSampleRules();
        this.renderRules();
        document.getElementById('testRuleBtn')?.addEventListener('click', () => {
            this.testRules();
        });
    }

    /**
     * Initialize Audit Logs page
     */
    initAuditLogsPage() {
        this.loadSampleAuditLogs();
        this.renderAuditLogs();
        document.getElementById('exportAuditLogs')?.addEventListener('click', () => {
            this.exportAuditLogs();
        });
        document.getElementById('searchAuditLogs')?.addEventListener('click', () => {
            this.searchAuditLogs();
        });
    }

    /**
     * Initialize Compliance Reports page
     */
    initComplianceReportsPage() {
        this.loadComplianceReports();
        this.renderComplianceReports();
    }

    /**
     * Initialize Network Analysis page
     */
    initNetworkAnalysisPage() {
        this.loadNetworkData();
        this.renderNetworkGraph();
    }

    /**
     * Initialize Workflow Automation page
     */
    initWorkflowAutomationPage() {
        this.loadWorkflows();
        this.renderWorkflows();
    }

    /**
     * Initialize System Health page
     */
    initSystemHealthPage() {
        this.loadSystemMetrics();
        this.renderSystemHealth();
    }

    /**
     * Initialize Active Cases page
     */
    initActiveCasesPage() {
        this.loadActiveCases();
        this.renderActiveCases();
    }

    /**
     * Initialize Case History page
     */
    initCaseHistoryPage() {
        this.loadCaseHistory();
        this.renderCaseHistory();
    }

    /**
     * Initialize Risk Heatmap page
     */
    initRiskHeatmapPage() {
        this.renderHeatmap();
        this.renderGeographicRisk();
        this.renderTemporalRisk();
        document.getElementById('refreshHeatmap')?.addEventListener('click', () => {
            this.refreshHeatmap();
        });
        document.getElementById('exportHeatmap')?.addEventListener('click', () => {
            this.exportHeatmapData();
        });
        ['heatmapDimensionX', 'heatmapDimensionY', 'heatmapMetric', 'heatmapTimeRange'].forEach(id => {
            document.getElementById(id)?.addEventListener('change', () => {
                this.renderHeatmap();
            });
        });
    }

    /**
     * Load sample alerts for demo
     */
    loadSampleAlerts() {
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
    renderAlerts() {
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
        document.getElementById('alertsCount').textContent = this.alerts.length.toString();
        document.getElementById('totalAlerts').textContent = '142';
    }

    /**
     * Filter alerts by severity
     */
    filterAlerts(severity) {
        if (severity === 'all') {
            this.renderAlerts();
        } else {
            const filtered = this.alerts.filter(alert => alert.type === severity);
            this.renderFilteredAlerts(filtered);
        }
    }

    /**
     * Render filtered alerts
     */
    renderFilteredAlerts(filteredAlerts) {
        const container = document.getElementById('alertsList');
        if (!container) return;
        container.innerHTML = filteredAlerts.map(alert => `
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
        document.getElementById('alertsCount').textContent = filteredAlerts.length.toString();
    }

    /**
     * Refresh alerts (simulated)
     */
    refreshAlerts() {
        this.showNotification('Alerts refreshed successfully', 'success');
        const statusElement = document.querySelector('.system-status');
        if (statusElement) {
            statusElement.innerHTML = `<span class="status-dot"></span><span>Data Updated Just Now</span>`;
        }
        this.updateLastUpdateTime();
    }

    /**
     * Load sample rules for demo
     */
    loadSampleRules() {
        this.rules = [
            {
                id: 'RULE-001',
                name: 'Nigeria High-Value Transaction',
                description: 'Flag transactions over $5,000 from Nigeria',
                severity: 'high',
                conditions: ['country == "NG"', 'amount > 5000'],
                status: 'active',
                hitCount: 27,
                falsePositiveRate: 0.12
            },
            {
                id: 'RULE-002',
                name: 'Velocity Check',
                description: 'Flag users with >5 transactions in 1 hour',
                severity: 'medium',
                conditions: ['transaction_count(1h) > 5'],
                status: 'active',
                hitCount: 142,
                falsePositiveRate: 0.18
            },
            {
                id: 'RULE-003',
                name: 'Suspicious Merchant Pattern',
                description: 'Flag transactions at high-risk merchant categories',
                severity: 'medium',
                conditions: ['merchant_category in ["casino", "adult", "gambling"]', 'user_history == "low_risk"'],
                status: 'inactive',
                hitCount: 8,
                falsePositiveRate: 0.42
            }
        ];
    }

    /**
     * Render rules to the DOM
     */
    renderRules() {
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
    testRules() {
        const testResultsList = document.getElementById('testResultsList');
        const ruleTestResult = document.getElementById('ruleTestResult');
        if (!testResultsList || !ruleTestResult) return;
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
    loadSampleAuditLogs() {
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
    renderAuditLogs() {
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
     * Search audit logs
     */
    searchAuditLogs() {
        this.showNotification('Search completed - 3 results found', 'info');
    }

    /**
     * Export audit logs (simulated)
     */
    exportAuditLogs() {
        this.showNotification('Audit logs exported successfully', 'success');
    }

    /**
     * Load compliance reports
     */
    loadComplianceReports() {
        // Compliance reports are static HTML in the template
    }

    /**
     * Render compliance reports
     */
    renderComplianceReports() {
        // Compliance reports are static HTML in the template
    }

    /**
     * Load network data
     */
    loadNetworkData() {
        // Network visualization data
    }

    /**
     * Render network graph
     */
    renderNetworkGraph() {
        // Network graph rendering logic
    }

    /**
     * Load workflows
     */
    loadWorkflows() {
        this.workflows = [
            { id: 'WF-001', name: 'High-Risk Transaction Workflow', status: 'active', casesProcessed: 1247 },
            { id: 'WF-002', name: 'After-Hours Alert Workflow', status: 'active', casesProcessed: 89 },
            { id: 'WF-003', name: 'False Positive Learning Workflow', status: 'paused', casesProcessed: 42 }
        ];
    }

    /**
     * Render workflows
     */
    renderWorkflows() {
        // Workflow rendering logic
    }

    /**
     * Load system metrics
     */
    loadSystemMetrics() {
        // System health metrics
    }

    /**
     * Render system health
     */
    renderSystemHealth() {
        // System health rendering logic
    }

    /**
     * Load active cases
     */
    loadActiveCases() {
        this.cases = [
            { id: 'CASE-9876', priority: 'critical', transaction: 'TXN-A7B9C2 ($24,500)', riskScore: 92, assignedTo: 'Unassigned', status: 'new', created: '14:28:15' },
            { id: 'CASE-9875', priority: 'high', transaction: 'TXN-D4E6F8 ($4,850)', riskScore: 68, assignedTo: 'analyst_jane', status: 'in_progress', created: '14:15:33' },
            { id: 'CASE-9874', priority: 'medium', transaction: 'TXN-G1H3J5 ($127.85)', riskScore: 42, assignedTo: 'analyst_john', status: 'pending_review', created: '13:52:07' }
        ];
    }

    /**
     * Render active cases
     */
    renderActiveCases() {
        // Active cases rendering logic
    }

    /**
     * Load case history
     */
    loadCaseHistory() {
        // Case history data
    }

    /**
     * Render case history
     */
    renderCaseHistory() {
        // Case history rendering logic
    }

    /**
     * Render the main heatmap
     */
    renderHeatmap() {
        const container = document.getElementById('riskHeatmap');
        if (!container) return;
        const dimensionX = document.getElementById('heatmapDimensionX')?.value || 'hour';
        const dimensionY = document.getElementById('heatmapDimensionY')?.value || 'country';
        const xLabels = this.getDimensionLabels(dimensionX);
        const yLabels = this.getDimensionLabels(dimensionY);
        const heatmapData = this.generateHeatmapData(dimensionX, dimensionY);
        let html = `
            <div class="heatmap-grid" style="grid-template-columns: 100px repeat(${xLabels.length}, 1fr);">
                <div></div>
                ${xLabels.map(label => `<div class="fw-bold text-center text-muted small">${label}</div>`).join('')}
                ${heatmapData.map((row, rowIndex) => `
                    <div class="fw-bold text-muted small d-flex align-items-center">${yLabels[rowIndex]}</div>
                    ${row.map((cell, cellIndex) => `
                        <div class="heatmap-cell ${this.getRiskClass(cell)}" 
                             data-tooltip="${xLabels[cellIndex]} - ${yLabels[rowIndex]}: ${cell.toFixed(1)}%"
                             onclick="app.onHeatmapCellClick('${xLabels[cellIndex]}', '${yLabels[rowIndex]}', ${cell})">
                            ${cell.toFixed(0)}%
                        </div>
                    `).join('')}
                `).join('')}
            </div>
        `;
        container.innerHTML = html;
    }

    /**
     * Generate heatmap data based on dimensions
     */
    generateHeatmapData(dimX, dimY) {
        const rows = dimY === 'country' ? 8 : dimY === 'hour' ? 24 : 5;
        const cols = dimX === 'hour' ? 24 : dimX === 'country' ? 8 : 6;
        const data = [];
        for (let i = 0; i < rows; i++) {
            const row = [];
            for (let j = 0; j < cols; j++) {
                let baseRate = Math.random() * 30 + 5;
                if (dimX === 'hour' && (j >= 2 && j <= 5)) {
                    baseRate += 25;
                }
                if (dimY === 'country' && i < 3) {
                    baseRate += 20;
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
    getDimensionLabels(dimension) {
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
    getRiskClass(value) {
        if (value < 20) return 'low';
        if (value < 40) return 'medium';
        if (value < 60) return 'elevated';
        if (value < 80) return 'high';
        return 'critical';
    }

    /**
     * Handle heatmap cell click
     */
    onHeatmapCellClick(x, y, value) {
        this.showNotification(`Drilling down: ${x} × ${y} - Risk: ${value.toFixed(1)}%`, 'info');
    }

    /**
     * Render geographic risk distribution
     */
    renderGeographicRisk() {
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
            { country: 'United States', code: 'US', risk: 18, transactions: 1247, fraud: 224 }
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
    renderTemporalRisk() {
        const container = document.getElementById('temporalRiskGrid');
        if (!container) return;
        let html = '';
        for (let day = 0; day < 7; day++) {
            for (let hour = 0; hour < 24; hour++) {
                let risk = Math.random() * 40 + 10;
                if (hour >= 2 && hour <= 5) {
                    risk += 35;
                }
                if (day === 0 || day === 6) {
                    risk += 10;
                }
                const riskClass = this.getRiskClass(risk);
                html += `<div class="temporal-cell ${riskClass}" data-tooltip="Day ${day} ${hour}:00 - Risk: ${risk.toFixed(1)}%"></div>`;
            }
        }
        container.innerHTML = html;
    }

    /**
     * Get risk color for gradient
     */
    getRiskColor(value) {
        if (value < 20) return '#10b981';
        if (value < 40) return '#84cc16';
        if (value < 60) return '#eab308';
        if (value < 80) return '#f97316';
        return '#ef4444';
    }

    /**
     * Refresh heatmap data
     */
    refreshHeatmap() {
        this.showNotification('Heatmap data refreshed', 'success');
        this.renderHeatmap();
        this.renderGeographicRisk();
        this.renderTemporalRisk();
    }

    /**
     * Export heatmap data
     */
    exportHeatmapData() {
        this.showNotification('Heatmap data exported to CSV', 'success');
    }

    /**
     * Handle alert actions
     */
    handleAlertAction(alertId, action) {
        const alert = this.alerts.find(a => a.id === alertId);
        if (alert) {
            switch(action) {
                case 'review':
                    this.showNotification(`Opening review for: ${alert.title}`, 'info');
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
     */
    formatTimeAgo(timestamp) {
        const diffMs = Date.now() - timestamp;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMins / 60);
        if (diffMins < 1) return 'Just now';
        if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
        if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
        return new Date(timestamp).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    /**
     * Update the "last updated" timestamp in the sidebar
     */
    updateLastUpdateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        const lastUpdateElement = document.getElementById('lastUpdate');
        if (lastUpdateElement) {
            lastUpdateElement.textContent = timeString;
        }
    }

    /**
     * Set up logout handler
     */
    setupLogoutHandler() {
        document.getElementById('logoutBtn')?.addEventListener('click', (e) => {
            e.preventDefault();
            this.logout();
        });
    }

    /**
     * Set up auto-refresh for alerts page
     */
    setupAutoRefresh() {
        if (this.currentPage === 'alerts') {
            setInterval(() => this.refreshAlerts(), 30000);
        }
    }

    /**
     * Handle URL hash navigation
     */
    handleHashNavigation() {
        window.addEventListener('hashchange', () => {
            const pageId = window.location.hash.substring(1) || 'alerts';
            document.querySelectorAll('.list-group-item').forEach(el => {
                el.classList.remove('active');
            });
            const menuItem = document.querySelector(`.list-group-item[data-page="${pageId}"]`);
            if (menuItem) menuItem.classList.add('active');
            this.navigateToPage(pageId);
        });
    }

    /**
     * Initialize tooltips
     */
    initializeTooltips() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(tooltipTriggerEl => {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    /**
     * Display notification to user
     */
    showNotification(message, type) {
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
        let icon = '';
        switch(type) {
            case 'success':
                notification.style.background = 'var(--success-corporate, #10b981)';
                icon = '<i class="fas fa-check-circle"></i>';
                break;
            case 'error':
                notification.style.background = 'var(--critical-corporate, #ef4444)';
                icon = '<i class="fas fa-exclamation-triangle"></i>';
                break;
            case 'warning':
                notification.style.background = 'var(--warning-corporate, #f97316)';
                icon = '<i class="fas fa-exclamation"></i>';
                break;
            default:
                notification.style.background = 'var(--accent-corporate, #0d6efd)';
                icon = '<i class="fas fa-info-circle"></i>';
        }
        notification.innerHTML = `${icon} ${message}`;
        notification.style.transform = 'translateX(0)';
        setTimeout(() => {
            notification.style.transform = 'translateX(400px)';
        }, 3000);
    }

    /**
     * Logout handler
     */
    logout() {
        if (confirm('Are you sure you want to log out?')) {
            this.showNotification('You have been logged out', 'info');
            // window.location.href = '/login.html';
        }
    }
}

// Initialize application when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.app = new FraudGuardApp();
});
/**
 * Initialize Case History Monitoring page
 */
function initCaseHistoryPage() {
    // Set up search button
    document.getElementById('searchCaseHistory')?.addEventListener('click', () => {
        searchCaseHistory();
    });
    
    // Set up reset filters
    document.getElementById('resetFilters')?.addEventListener('click', () => {
        resetCaseHistoryFilters();
    });
    
    // Set up export
    document.getElementById('exportCaseHistory')?.addEventListener('click', () => {
        exportCaseHistory();
    });
    
    // Set up saved search
    document.getElementById('saveSearch')?.addEventListener('click', () => {
        saveCaseHistorySearch();
    });
    
    // Set up view case buttons
    document.querySelectorAll('[data-case]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const caseId = e.currentTarget.dataset.case;
            viewCaseDetails(caseId);
        });
    });
    
    // Set up trend time range change
    document.getElementById('trendTimeRange')?.addEventListener('change', (e) => {
        updateCaseHistoryTrends(e.target.value);
    });
}

/**
 * Search case history (simulated)
 */
function searchCaseHistory() {
    const searchParams = {
        caseId: document.getElementById('searchCaseId')?.value,
        dateFrom: document.getElementById('dateFrom')?.value,
        dateTo: document.getElementById('dateTo')?.value,
        outcome: document.getElementById('filterOutcome')?.value,
        analyst: document.getElementById('filterAnalyst')?.value,
        riskMin: document.getElementById('riskMin')?.value,
        riskMax: document.getElementById('riskMax')?.value,
        merchant: document.getElementById('filterMerchant')?.value
    };
    
    showNotification(`Searching case history with ${Object.values(searchParams).filter(v => v).length} filters...`, 'info');
    
    // In production: fetch from API
    // fetch('/api/cases/history', { method: 'POST', body: JSON.stringify(searchParams) })
    //   .then(response => response.json())
    //   .then(data => renderCaseHistoryTable(data));
    
    // Simulate search completion
    setTimeout(() => {
        showNotification('Search completed - 1,248 results found', 'success');
    }, 800);
}

/**
 * Reset case history filters
 */
function resetCaseHistoryFilters() {
    document.getElementById('searchCaseId')?.value = '';
    document.getElementById('dateFrom')?.value = '2026-01-01';
    document.getElementById('dateTo')?.value = '2026-02-18';
    document.getElementById('filterOutcome')?.value = 'all';
    document.getElementById('filterAnalyst')?.value = 'all';
    document.getElementById('riskMin')?.value = '';
    document.getElementById('riskMax')?.value = '';
    document.getElementById('filterMerchant')?.value = 'all';
    
    showNotification('Filters reset to defaults', 'info');
    searchCaseHistory();
}

/**
 * Export case history to CSV
 */
function exportCaseHistory() {
    showNotification('Generating CSV export...', 'info');
    
    // In production: trigger file download
    setTimeout(() => {
        showNotification('Case history exported successfully', 'success');
    }, 1500);
}

/**
 * Save case history search
 */
function saveCaseHistorySearch() {
    const searchName = prompt('Enter a name for this saved search:');
    if (searchName) {
        showNotification(`Search "${searchName}" saved successfully`, 'success');
        // In production: save to user preferences API
    }
}

/**
 * View case details modal
 */
function viewCaseDetails(caseId) {
    showNotification(`Opening case details for ${caseId}...`, 'info');
    // In production: open modal or navigate to case detail page
    // window.location.href = `/frontend/CaseManagement/caseDetail.html?case=${caseId}`;
}

/**
 * Update case history trends visualization
 */
function updateCaseHistoryTrends(timeRange) {
    showNotification(`Updating trends for: ${timeRange}`, 'info');
    // In production: fetch time-range specific analytics data
}

/**
 * Initialize when page is active
 */
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('page-case-history')?.classList.contains('active')) {
        initCaseHistoryPage();
    }
});

/**
 * Initialize Investigation Templates page
 */
function initInvestigationTemplatesPage() {
    // Set up search
    document.getElementById('templateSearch')?.addEventListener('input', (e) => {
        filterTemplates(e.target.value);
    });
    
    // Set up filters
    document.getElementById('filterCategory')?.addEventListener('change', applyTemplateFilters);
    document.getElementById('filterStatus')?.addEventListener('change', applyTemplateFilters);
    document.getElementById('templateSort')?.addEventListener('change', applyTemplateFilters);
    
    // Set up refresh
    document.getElementById('refreshTemplates')?.addEventListener('click', () => {
        refreshTemplates();
    });
    
    // Set up template actions
    document.querySelectorAll('[data-action]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const action = e.currentTarget.dataset.action;
            const templateItem = e.currentTarget.closest('.template-item');
            const templateId = templateItem?.dataset.templateId;
            handleTemplateAction(action, templateId);
        });
    });
    
    // Set up builder drag-and-drop (basic implementation)
    setupTemplateBuilderDragDrop();
}

/**
 * Filter templates by search term
 */
function filterTemplates(searchTerm) {
    const term = searchTerm.toLowerCase();
    document.querySelectorAll('.template-item').forEach(item => {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(term) ? 'flex' : 'none';
    });
}

/**
 * Apply category/status/sort filters
 */
function applyTemplateFilters() {
    const category = document.getElementById('filterCategory')?.value || 'all';
    const status = document.getElementById('filterStatus')?.value || 'all';
    const sortBy = document.getElementById('templateSort')?.value || 'usage';
    
    // In production: fetch filtered templates from API
    showNotification(`Filters applied: ${category}, ${status}, sorted by ${sortBy}`, 'info');
}

/**
 * Refresh templates list
 */
function refreshTemplates() {
    showNotification('Templates refreshed', 'success');
    // In production: fetch latest templates from API
}

/**
 * Handle template actions (preview, use, edit)
 */
function handleTemplateAction(action, templateId) {
    switch(action) {
        case 'preview':
            showTemplatePreview(templateId);
            break;
        case 'use':
            useTemplateForNewCase(templateId);
            break;
        case 'edit':
            editTemplate(templateId);
            break;
    }
}

/**
 * Show template preview modal
 */
function showTemplatePreview(templateId) {
    showNotification(`Previewing template: ${templateId}`, 'info');
    // In production: open modal with template details
}

/**
 * Use template to create new case
 */
function useTemplateForNewCase(templateId) {
    showNotification(`Creating new case with template: ${templateId}`, 'success');
    // In production: navigate to case creation with template pre-loaded
    // window.location.href = `/frontend/CaseManagement/newCase.html?template=${templateId}`;
}

/**
 * Edit template
 */
function editTemplate(templateId) {
    showNotification(`Editing template: ${templateId}`, 'info');
    // In production: open template builder with existing template
}

/**
 * Setup drag-and-drop for template builder
 */
function setupTemplateBuilderDragDrop() {
    const components = document.querySelectorAll('.builder-component');
    const canvas = document.querySelector('.builder-canvas');
    
    components.forEach(component => {
        component.addEventListener('dragstart', (e) => {
            e.dataTransfer.setData('component-type', component.dataset.type);
        });
    });
    
    canvas?.addEventListener('dragover', (e) => {
        e.preventDefault();
    });
    
    canvas?.addEventListener('drop', (e) => {
        e.preventDefault();
        const componentType = e.dataTransfer.getData('component-type');
        addBuilderComponent(componentType);
    });
}

/**
 * Add component to builder canvas
 */
function addBuilderComponent(componentType) {
    showNotification(`Added ${componentType} to workflow`, 'success');
    // In production: render component in builder canvas
}

/**
 * Initialize when page is active
 */
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('page-investigation-templates')?.classList.contains('active')) {
        initInvestigationTemplatesPage();
    }
});/**
 * Initialize Workflow Automation page
 */
private initWorkflowAutomationPage(): void {
    // Set up search
    document.getElementById('workflowSearch')?.addEventListener('input', (e) => {
        this.filterWorkflows((e.target as HTMLInputElement).value);
    });
    
    // Set up filters
    document.getElementById('filterWorkflowCategory')?.addEventListener('change', () => this.applyWorkflowFilters());
    document.getElementById('filterWorkflowStatus')?.addEventListener('change', () => this.applyWorkflowFilters());
    document.getElementById('workflowSort')?.addEventListener('change', () => this.applyWorkflowFilters());
    
    // Set up refresh
    document.getElementById('refreshWorkflows')?.addEventListener('click', () => {
        this.refreshWorkflows();
    });
    
    // Set up workflow actions
    document.querySelectorAll('[data-action]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const action = (e.currentTarget as HTMLElement).dataset.action;
            const workflowItem = (e.currentTarget as HTMLElement).closest('.workflow-item');
            const workflowId = workflowItem?.dataset.workflowId;
            this.handleWorkflowAction(action, workflowId);
        });
    });
    
    // Set up save workflow button
    document.getElementById('saveWorkflow')?.addEventListener('click', () => {
        this.saveWorkflow();
    });
    
    // Set up builder drag-and-drop (basic implementation)
    this.setupWorkflowBuilderDragDrop();
}

/**
 * Filter workflows by search term
 */
private filterWorkflows(searchTerm: string): void {
    const term = searchTerm.toLowerCase();
    document.querySelectorAll('.workflow-item').forEach(item => {
        const text = item.textContent?.toLowerCase() || '';
        (item as HTMLElement).style.display = text.includes(term) ? 'flex' : 'none';
    });
}

/**
 * Apply category/status/sort filters
 */
private applyWorkflowFilters(): void {
    const category = (document.getElementById('filterWorkflowCategory') as HTMLSelectElement)?.value || 'all';
    const status = (document.getElementById('filterWorkflowStatus') as HTMLSelectElement)?.value || 'all';
    const sortBy = (document.getElementById('workflowSort') as HTMLSelectElement)?.value || 'usage';
    
    // In production: fetch filtered workflows from API
    this.showNotification(`Filters applied: ${category}, ${status}, sorted by ${sortBy}`, 'info');
}

/**
 * Refresh workflows list
 */
private refreshWorkflows(): void {
    this.showNotification('Workflows refreshed', 'success');
    // In production: fetch latest workflows from API
}

/**
 * Handle workflow actions (preview, execute, edit, activate)
 */
private handleWorkflowAction(action: string | undefined, workflowId: string | undefined): void {
    if (!action || !workflowId) return;
    
    switch(action) {
        case 'preview':
            this.showWorkflowPreview(workflowId);
            break;
        case 'execute':
            this.testWorkflow(workflowId);
            break;
        case 'edit':
            this.editWorkflow(workflowId);
            break;
        case 'activate':
            this.activateWorkflow(workflowId);
            break;
    }
}

/**
 * Show workflow preview modal
 */
private showWorkflowPreview(workflowId: string): void {
    this.showNotification(`Previewing workflow: ${workflowId}`, 'info');
    // In production: open modal with workflow details
}

/**
 * Test workflow execution
 */
private testWorkflow(workflowId: string): void {
    this.showNotification(`Running test execution for: ${workflowId}`, 'info');
    // In production: trigger test run with sample data
    setTimeout(() => {
        this.showNotification('Test execution completed successfully', 'success');
    }, 1500);
}

/**
 * Edit workflow
 */
private editWorkflow(workflowId: string): void {
    this.showNotification(`Editing workflow: ${workflowId}`, 'info');
    // In production: open workflow builder with existing workflow
}

/**
 * Activate workflow
 */
private activateWorkflow(workflowId: string): void {
    if (confirm('Are you sure you want to activate this workflow?')) {
        this.showNotification(`Workflow ${workflowId} activated`, 'success');
        // In production: update workflow status via API
    }
}

/**
 * Save workflow from builder
 */
private saveWorkflow(): void {
    this.showNotification('Workflow saved successfully', 'success');
    // In production: save workflow configuration to backend
}

/**
 * Setup drag-and-drop for workflow builder
 */
private setupWorkflowBuilderDragDrop(): void {
    const components = document.querySelectorAll('.builder-component');
    const canvas = document.getElementById('workflowCanvas');
    
    components.forEach(component => {
        component.addEventListener('dragstart', (e) => {
            const componentType = (component as HTMLElement).dataset.type;
            e.dataTransfer?.setData('component-type', componentType || '');
        });
    });
    
    canvas?.addEventListener('dragover', (e) => {
        e.preventDefault();
    });
    
    canvas?.addEventListener('drop', (e) => {
        e.preventDefault();
        const componentType = e.dataTransfer?.getData('component-type');
        if (componentType) {
            this.addBuilderComponent(componentType);
        }
    });
}

/**
 * Add component to builder canvas
 */
private addBuilderComponent(componentType: string): void {
    this.showNotification(`Added ${componentType} to workflow`, 'success');
    // In production: render component in builder canvas
}/**
 * Initialize Advanced Search page
 */
private initAdvancedSearchPage(): void {
    // Set up search execution
    document.getElementById('executeSearch')?.addEventListener('click', () => {
        this.executeSearch();
    });
    
    // Set up reset
    document.getElementById('resetSearch')?.addEventListener('click', () => {
        this.resetSearchFilters();
    });
    
    // Set up save search
    document.getElementById('saveSearch')?.addEventListener('click', () => {
        this.saveSearchQuery();
    });
    
    // Set up export
    document.getElementById('exportResults')?.addEventListener('click', () => {
        this.exportSearchResults('csv');
    });
    
    document.getElementById('exportPDF')?.addEventListener('click', () => {
        this.exportSearchResults('pdf');
    });
    
    // Set up select all
    document.getElementById('selectAll')?.addEventListener('change', (e) => {
        this.toggleSelectAll((e.target as HTMLInputElement).checked);
    });
    
    // Set up row selection
    document.querySelectorAll('.row-select').forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            this.updateSelectedCount();
        });
    });
    
    // Set up bulk actions
    document.getElementById('bulkFlag')?.addEventListener('click', () => {
        this.bulkAction('flag');
    });
    
    document.getElementById('bulkBlock')?.addEventListener('click', () => {
        this.bulkAction('block');
    });
    
    document.getElementById('bulkExport')?.addEventListener('click', () => {
        this.bulkAction('export');
    });
    
    document.getElementById('bulkLinkCase')?.addEventListener('click', () => {
        this.bulkAction('linkCase');
    });
    
    // Set up view/flag buttons
    document.querySelectorAll('[data-txn]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const txnId = (e.currentTarget as HTMLElement).dataset.txn;
            const action = (e.currentTarget as HTMLElement).querySelector('i')?.classList.contains('fa-eye') 
                ? 'view' : 'flag';
            this.handleTransactionAction(txnId || '', action);
        });
    });
}

/**
 * Execute search query
 */
private executeSearch(): void {
    const startTime = Date.now();
    
    // Gather search criteria
    const searchCriteria = {
        txnId: (document.getElementById('searchTxnId') as HTMLInputElement)?.value,
        userId: (document.getElementById('searchUserId') as HTMLInputElement)?.value,
        dateFrom: (document.getElementById('dateFrom') as HTMLInputElement)?.value,
        dateTo: (document.getElementById('dateTo') as HTMLInputElement)?.value,
        amountMin: (document.getElementById('amountMin') as HTMLInputElement)?.value,
        amountMax: (document.getElementById('amountMax') as HTMLInputElement)?.value,
        riskMin: (document.getElementById('riskMin') as HTMLInputElement)?.value,
        riskMax: (document.getElementById('riskMax') as HTMLInputElement)?.value,
        country: (document.getElementById('filterCountry') as HTMLSelectElement)?.value,
        merchant: (document.getElementById('filterMerchant') as HTMLSelectElement)?.value,
        status: (document.getElementById('filterStatus') as HTMLSelectElement)?.value,
        device: (document.getElementById('filterDevice') as HTMLSelectElement)?.value,
        channel: (document.getElementById('filterChannel') as HTMLSelectElement)?.value,
        time: (document.getElementById('filterTime') as HTMLSelectElement)?.value,
        matchType: (document.getElementById('matchType') as HTMLSelectElement)?.value,
        sortBy: (document.getElementById('sortBy') as HTMLSelectElement)?.value
    };
    
    this.showNotification('Executing search...', 'info');
    
    // In production: fetch from API
    // fetch('/api/transactions/search', { method: 'POST', body: JSON.stringify(searchCriteria) })
    //   .then(response => response.json())
    //   .then(data => this.renderSearchResults(data));
    
    // Simulate search completion
    setTimeout(() => {
        const searchTime = ((Date.now() - startTime) / 1000).toFixed(2);
        document.getElementById('searchTime')!.textContent = `Search completed in ${searchTime}s`;
        document.getElementById('searchResultCount')!.textContent = '1,247';
        document.getElementById('totalAmount')!.textContent = '$2,847,500';
        document.getElementById('highRiskCount')!.textContent = '127';
        document.getElementById('flaggedCount')!.textContent = '43';
        
        this.showNotification('Search completed successfully', 'success');
        
        // Log search for audit trail
        this.logSearchActivity(searchCriteria);
    }, 800);
}

/**
 * Reset search filters
 */
private resetSearchFilters(): void {
    // Clear all input fields
    document.querySelectorAll('#page-advanced-search input[type="text"], #page-advanced-search input[type="number"]')
        .forEach(input => {
            (input as HTMLInputElement).value = '';
        });
    
    // Reset dates
    (document.getElementById('dateFrom') as HTMLInputElement).value = '2026-01-01';
    (document.getElementById('dateTo') as HTMLInputElement).value = '2026-02-18';
    
    // Reset selects
    document.querySelectorAll('#page-advanced-search select').forEach(select => {
        (select as HTMLSelectElement).selectedIndex = 0;
    });
    
    // Reset checkboxes
    document.querySelectorAll('#page-advanced-search input[type="checkbox"]').forEach(checkbox => {
        (checkbox as HTMLInputElement).checked = false;
    });
    
    this.showNotification('Search filters reset', 'info');
}

/**
 * Save search query
 */
private saveSearchQuery(): void {
    const searchName = prompt('Enter a name for this saved search:');
    if (searchName) {
        this.showNotification(`Search "${searchName}" saved successfully`, 'success');
        // In production: save to user preferences API
    }
}

/**
 * Export search results
 */
private exportSearchResults(format: 'csv' | 'pdf'): void {
    this.showNotification(`Generating ${format.toUpperCase()} export...`, 'info');
    
    // In production: trigger file download
    setTimeout(() => {
        this.showNotification(`Search results exported to ${format.toUpperCase()}`, 'success');
    }, 1500);
}

/**
 * Toggle select all checkboxes
 */
private toggleSelectAll(checked: boolean): void {
    document.querySelectorAll('.row-select').forEach(checkbox => {
        (checkbox as HTMLInputElement).checked = checked;
    });
    this.updateSelectedCount();
}

/**
 * Update selected transaction count
 */
private updateSelectedCount(): void {
    const count = document.querySelectorAll('.row-select:checked').length;
    document.getElementById('selectedCount')!.textContent = count.toString();
    
    // Show/hide bulk action bar
    const bulkActionBar = document.querySelector('.bulk-action-bar');
    if (bulkActionBar) {
        if (count > 0) {
            bulkActionBar.classList.add('active');
        } else {
            bulkActionBar.classList.remove('active');
        }
    }
}

/**
 * Perform bulk action on selected transactions
 */
private bulkAction(action: string): void {
    const selectedTxns = Array.from(document.querySelectorAll('.row-select:checked'))
        .map(checkbox => (checkbox as HTMLElement).dataset.txn);
    
    if (selectedTxns.length === 0) {
        this.showNotification('No transactions selected', 'warning');
        return;
    }
    
    switch(action) {
        case 'flag':
            if (confirm(`Flag ${selectedTxns.length} transaction(s) for review?`)) {
                this.showNotification(`${selectedTxns.length} transaction(s) flagged`, 'success');
            }
            break;
        case 'block':
            if (confirm(`Block ${selectedTxns.length} transaction(s)? This action cannot be undone.`)) {
                this.showNotification(`${selectedTxns.length} transaction(s) blocked`, 'success');
            }
            break;
        case 'export':
            this.showNotification(`Exporting ${selectedTxns.length} transaction(s)...`, 'info');
            break;
        case 'linkCase':
            this.showNotification(`Linking ${selectedTxns.length} transaction(s) to case...`, 'info');
            break;
    }
}

/**
 * Handle individual transaction action
 */
private handleTransactionAction(txnId: string, action: string): void {
    switch(action) {
        case 'view':
            this.showNotification(`Opening transaction details: ${txnId}`, 'info');
            // In production: navigate to transaction detail page
            // window.location.href = `/frontend/TransactionAnalysis/txnDetail.html?txn=${txnId}`;
            break;
        case 'flag':
            if (confirm(`Flag transaction ${txnId} for investigation?`)) {
                this.showNotification(`Transaction ${txnId} flagged`, 'success');
            }
            break;
    }


/**
 * Log search activity for audit trail
 */
private logSearchActivity(criteria: any): void {
    // In production: send to audit logging API
    console.log('Search activity logged:', {
        timestamp: new Date().toISOString(),
        user: (document.getElementById('currentUser') as HTMLElement)?.textContent,
        criteria: criteria,
        resultCount: document.getElementById('searchResultCount')?.textContent
    });
}

/**
 * Initialize Batch Processing page
 */
private initBatchProcessingPage(): void {
    // Set up method selection
    document.querySelectorAll('.method-card').forEach(card => {
        card.addEventListener('click', (e) => {
            this.selectProcessingMethod((e.currentTarget as HTMLElement).dataset.method || '');
        });
    });
    
    // Set up file upload
    document.getElementById('browseFiles')?.addEventListener('click', () => {
        document.getElementById('fileInput')?.click();
    });
    
    document.getElementById('fileInput')?.addEventListener('change', (e) => {
        this.handleFileSelect(e);
    });
    
    // Set up drag and drop
    this.setupDragAndDrop();
    
    // Set up processing buttons
    document.getElementById('startProcessing')?.addEventListener('click', () => {
        this.startBatchProcessing();
    });
    
    document.getElementById('clearUpload')?.addEventListener('click', () => {
        this.clearBatchUpload();
    });
    
    document.getElementById('downloadTemplate')?.addEventListener('click', () => {
        this.downloadTemplate();
    });
    
    // Set up API integration
    document.getElementById('testApiConnection')?.addEventListener('click', () => {
        this.testApiConnection();
    });
    
    document.getElementById('sendApiRequest')?.addEventListener('click', () => {
        this.sendApiRequest();
    });
    
    document.getElementById('validateApiPayload')?.addEventListener('click', () => {
        this.validateApiPayload();
    });
    
    // Set up manual entry
    document.getElementById('addMoreRows')?.addEventListener('click', () => {
        this.addManualEntryRow();
    });
    
    document.getElementById('processManualEntries')?.addEventListener('click', () => {
        this.processManualEntries();
    });
    
    document.getElementById('clearManualEntries')?.addEventListener('click', () => {
        this.clearManualEntries();
    });
    
    // Set up batch history actions
    document.querySelectorAll('[data-batch]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const batchId = (e.currentTarget as HTMLElement).dataset.batch;
            const action = (e.currentTarget as HTMLElement).querySelector('i')?.classList.contains('fa-eye') 
                ? 'view' : 'download';
            this.handleBatchAction(batchId || '', action);
        });
    });
}

/**
 * Select processing method
 */
private selectProcessingMethod(method: string): void {
    // Hide all sections
    document.getElementById('fileUploadSection')?.classList.add('d-none');
    document.getElementById('apiIntegrationSection')?.classList.add('d-none');
    document.getElementById('manualEntrySection')?.classList.add('d-none');
    
    // Remove selected class from all cards
    document.querySelectorAll('.method-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Show selected section
    switch(method) {
        case 'file-upload':
            document.getElementById('fileUploadSection')?.classList.remove('d-none');
            document.querySelector('.method-card[data-method="file-upload"]')?.classList.add('selected');
            break;
        case 'api-integration':
            document.getElementById('apiIntegrationSection')?.classList.remove('d-none');
            document.querySelector('.method-card[data-method="api-integration"]')?.classList.add('selected');
            break;
        case 'manual-entry':
            document.getElementById('manualEntrySection')?.classList.remove('d-none');
            document.querySelector('.method-card[data-method="manual-entry"]')?.classList.add('selected');
            break;
    }
    
    this.showNotification(`Processing method selected: ${method}`, 'info');
}

/**
 * Setup drag and drop for file upload
 */
private setupDragAndDrop(): void {
    const dropzone = document.getElementById('uploadDropzone');
    
    dropzone?.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('drag-over');
    });
    
    dropzone?.addEventListener('dragleave', () => {
        dropzone.classList.remove('drag-over');
    });
    
    dropzone?.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('drag-over');
        const files = (e.dataTransfer as DataTransfer).files;
        if (files.length > 0) {
            this.handleFileDrop(files[0]);
        }
    });
}

/**
 * Handle file selection
 */
private handleFileSelect(e: Event): void {
    const input = e.target as HTMLInputElement;
    if (input.files && input.files.length > 0) {
        this.handleFileDrop(input.files[0]);
    }
}

/**
 * Handle file drop
 */
private handleFileDrop(file: File): void {
    // Validate file type
    const validTypes = ['text/csv', 'application/json', 'text/xml', 'application/xml'];
    if (!validTypes.includes(file.type) && !file.name.match(/\.(csv|json|xml)$/)) {
        this.showNotification('Invalid file type. Please upload CSV, JSON, or XML.', 'error');
        return;
    }
    
    // Validate file size (500MB max)
    const maxSize = 500 * 1024 * 1024;
    if (file.size > maxSize) {
        this.showNotification('File too large. Maximum size is 500MB.', 'error');
        return;
    }
    
    this.showNotification(`File selected: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`, 'success');
    
    // Show progress section
    document.getElementById('uploadProgressSection')?.classList.remove('d-none');
    
    // In production: upload file and start processing
    // this.uploadFile(file);
}

/**
 * Start batch processing
 */
private startBatchProcessing(): void {
    const batchName = (document.getElementById('batchName') as HTMLInputElement)?.value || 'Unnamed Batch';
    const priority = (document.getElementById('processingPriority') as HTMLSelectElement)?.value || 'normal';
    
    this.showNotification(`Starting batch processing: ${batchName}`, 'info');
    
    // Simulate processing progress
    let progress = 0;
    const progressBar = document.getElementById('uploadProgressBar');
    const interval = setInterval(() => {
        progress += 5;
        if (progressBar) {
            progressBar.style.width = `${progress}%`;
            progressBar.textContent = `${progress}%`;
        }
        
        // Update counters
        if (progress % 20 === 0) {
            const totalRecords = document.getElementById('totalRecords');
            const processedRecords = document.getElementById('processedRecords');
            const flaggedRecords = document.getElementById('flaggedRecords');
            const errorRecords = document.getElementById('errorRecords');
            
            if (totalRecords) totalRecords.textContent = '5,247';
            if (processedRecords) processedRecords.textContent = Math.floor(5247 * progress / 100).toString();
            if (flaggedRecords) flaggedRecords.textContent = Math.floor(5247 * 0.05 * progress / 100).toString();
            if (errorRecords) errorRecords.textContent = Math.floor(5247 * 0.01 * progress / 100).toString();
        }
        
        if (progress >= 100) {
            clearInterval(interval);
            this.showNotification('Batch processing completed successfully', 'success');
        }
    }, 200);
}

/**
 * Clear batch upload
 */
private clearBatchUpload(): void {
    const fileInput = document.getElementById('fileInput') as HTMLInputElement;
    if (fileInput) fileInput.value = '';
    
    document.getElementById('uploadProgressSection')?.classList.add('d-none');
    
    // Reset progress bar
    const progressBar = document.getElementById('uploadProgressBar');
    if (progressBar) {
        progressBar.style.width = '0%';
        progressBar.textContent = '0%';
    }
    
    this.showNotification('Upload cleared', 'info');
}

/**
 * Download template file
 */
private downloadTemplate(): void {
    this.showNotification('Downloading template file...', 'info');
    
    // In production: trigger file download
    setTimeout(() => {
        this.showNotification('Template downloaded successfully', 'success');
    }, 1000);
}

/**
 * Test API connection
 */
private testApiConnection(): void {
    this.showNotification('Testing API connection...', 'info');
    
    // In production: make actual API call
    setTimeout(() => {
        this.showNotification('API connection successful', 'success');
    }, 1500);
}

/**
 * Send API request
 */
private sendApiRequest(): void {
    this.showNotification('Sending API request...', 'info');
    
    // Show response section
    document.getElementById('apiResponseSection')?.classList.remove('d-none');
    
    // In production: make actual API call
    setTimeout(() => {
        const responseElement = document.getElementById('apiResponse');
        if (responseElement) {
            responseElement.textContent = JSON.stringify({
                status: 'success',
                batch_id: 'BATCH-2026-02-18-002',
                records_submitted: 1,
                records_accepted: 1,
                message: 'Batch processing initiated'
            }, null, 2);
        }
        this.showNotification('API request sent successfully', 'success');
    }, 2000);
}

/**
 * Validate API payload
 */
private validateApiPayload(): void {
    const payload = (document.getElementById('apiRequestBody') as HTMLTextAreaElement)?.value;
    
    try {
        JSON.parse(payload || '{}');
        this.showNotification('Payload validation successful', 'success');
    } catch (e) {
        this.showNotification('Invalid JSON payload', 'error');
    }
}

/**
 * Add manual entry row
 */
private addManualEntryRow(): void {
    const table = document.getElementById('manualEntryTable');
    if (!table) return;
    
    const tbody = table.querySelector('tbody');
    if (!tbody) return;
    
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td><input type="text" class="form-control form-control-sm" placeholder="TXN-MANUAL-XXX"></td>
        <td><input type="number" class="form-control form-control-sm" placeholder="0"></td>
        <td>
            <select class="form-select form-select-sm">
                <option value="USD" selected>USD</option>
                <option value="EUR">EUR</option>
                <option value="GBP">GBP</option>
                <option value="PHP">PHP</option>
            </select>
        </td>
        <td>
            <select class="form-select form-select-sm">
                <option value="US" selected>United States</option>
                <option value="NG">Nigeria</option>
                <option value="TH">Thailand</option>
                <option value="PH">Philippines</option>
            </select>
        </td>
        <td><input type="text" class="form-control form-control-sm" placeholder="Merchant Name"></td>
        <td><input type="text" class="form-control form-control-sm" placeholder="USER-XXXXX"></td>
        <td><input type="datetime-local" class="form-control form-control-sm"></td>
        <td>
            <button class="btn btn-sm btn-outline" onclick="this.closest('tr').remove()">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    
    tbody.appendChild(newRow);
    this.showNotification('Row added', 'info');
}

/**
 * Process manual entries
 */
private processManualEntries(): void {
    const table = document.getElementById('manualEntryTable');
    if (!table) return;
    
    const rows = table.querySelectorAll('tbody tr');
    const count = rows.length;
    
    if (count === 0) {
        this.showNotification('No entries to process', 'warning');
        return;
    }
    
    this.showNotification(`Processing ${count} manual entries...`, 'info');
    
    // In production: submit entries for processing
    setTimeout(() => {
        this.showNotification(`${count} entries processed successfully`, 'success');
    }, 1500);
}

/**
 * Clear manual entries
 */
private clearManualEntries(): void {
    const table = document.getElementById('manualEntryTable');
    if (!table) return;
    
    const tbody = table.querySelector('tbody');
    if (!tbody) return;
    
    tbody.innerHTML = '';
    this.addManualEntryRow(); // Add one empty row
    
    this.showNotification('All entries cleared', 'info');
}

/**
 * Handle batch action (view/download)
 */
private handleBatchAction(batchId: string, action: string): void {
    switch(action) {
        case 'view':
            this.showNotification(`Viewing batch details: ${batchId}`, 'info');
            // In production: navigate to batch detail page
            break;
        case 'download':
            this.showNotification(`Downloading batch results: ${batchId}`, 'info');
            // In production: trigger file download
            break;
    }
}
/**
 * Initialize Behavioral Pattern Analysis page
 */
private initBehavioralAnalysisPage(): void {
    // Set up run analysis button
    document.getElementById('runBehavioralAnalysis')?.addEventListener('click', () => {
        this.runBehavioralAnalysis();
    });
    
    // Set up reset filters
    document.getElementById('resetBehavioralFilters')?.addEventListener('click', () => {
        this.resetBehavioralFilters();
    });
    
    // Set up export
    document.getElementById('exportBehavioralProfiles')?.addEventListener('click', () => {
        this.exportBehavioralProfiles();
    });
    
    // Set up user profile actions
    document.querySelectorAll('[data-user]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const userId = (e.currentTarget as HTMLElement).dataset.user;
            const action = (e.currentTarget as HTMLElement).querySelector('i')?.classList.contains('fa-eye') 
                ? 'view' : 'flag';
            this.handleBehavioralAction(userId || '', action);
        });
    });
    
    // Set up trend period change
    document.getElementById('behavioralTrendPeriod')?.addEventListener('change', (e) => {
        this.updateBehavioralTrends((e.target as HTMLSelectElement).value);
    });
}

/**
 * Run behavioral analysis
 */
private runBehavioralAnalysis(): void {
    const userId = (document.getElementById('behavioralUserId') as HTMLInputElement)?.value;
    const period = (document.getElementById('behavioralPeriod') as HTMLSelectElement)?.value;
    const category = (document.getElementById('behavioralCategory') as HTMLSelectElement)?.value;
    const riskThreshold = (document.getElementById('behavioralRiskThreshold') as HTMLSelectElement)?.value;
    
    this.showNotification('Running behavioral analysis...', 'info');
    
    // In production: fetch from API
    // fetch('/api/behavioral/analyze', { 
    //     method: 'POST', 
    //     body: JSON.stringify({ userId, period, category, riskThreshold }) 
    // })
    //   .then(response => response.json())
    //   .then(data => this.renderBehavioralResults(data));
    
    // Simulate analysis completion
    setTimeout(() => {
        this.showNotification('Behavioral analysis completed successfully', 'success');
        
        // Update summary cards
        document.getElementById('totalUsersAnalyzed')!.textContent = '2,847';
        document.getElementById('behavioralAnomalies')!.textContent = '127';
        document.getElementById('highRiskUsers')!.textContent = '23';
        
        // Log analysis for audit trail
        this.logBehavioralAnalysis({ userId, period, category, riskThreshold });
    }, 2000);
}

/**
 * Reset behavioral filters
 */
private resetBehavioralFilters(): void {
    (document.getElementById('behavioralUserId') as HTMLInputElement).value = '';
    (document.getElementById('behavioralPeriod') as HTMLSelectElement).value = '30d';
    (document.getElementById('behavioralCategory') as HTMLSelectElement).value = 'all';
    (document.getElementById('behavioralRiskThreshold') as HTMLSelectElement).value = 'medium';
    
    this.showNotification('Filters reset to defaults', 'info');
}

/**
 * Export behavioral profiles
 */
private exportBehavioralProfiles(): void {
    this.showNotification('Generating CSV export...', 'info');
    
    // In production: trigger file download
    setTimeout(() => {
        this.showNotification('Behavioral profiles exported successfully', 'success');
    }, 1500);
}

/**
 * Handle behavioral action (view/flag)
 */
private handleBehavioralAction(userId: string, action: string): void {
    switch(action) {
        case 'view':
            this.showNotification(`Opening behavioral profile: ${userId}`, 'info');
            // In production: navigate to user detail page
            // window.location.href = `/frontend/TransactionAnalysis/userProfile.html?user=${userId}`;
            break;
        case 'flag':
            if (confirm(`Flag user ${userId} for investigation?`)) {
                this.showNotification(`User ${userId} flagged for review`, 'success');
                // In production: create case or add to watchlist
            }
            break;
    }
}

/**
 * Update behavioral trends visualization
 */
private updateBehavioralTrends(period: string): void {
    this.showNotification(`Updating trends for: ${period}`, 'info');
    // In production: fetch time-range specific analytics data
}

/**
 * Log behavioral analysis for audit trail
 */
private logBehavioralAnalysis(criteria: any): void {
    // In production: send to audit logging API
    console.log('Behavioral analysis logged:', {
        timestamp: new Date().toISOString(),
        user: (document.getElementById('currentUser') as HTMLElement)?.textContent,
        criteria: criteria,
        resultCount: document.getElementById('behavioralAnomalies')?.textContent
    });
}

/**
 * Initialize Behavioral Pattern Analysis page
 */
private initBehavioralAnalysisPage(): void {
    // Set up run analysis button
    document.getElementById('runBehavioralAnalysis')?.addEventListener('click', () => {
        this.runBehavioralAnalysis();
    });
    
    // Set up reset filters
    document.getElementById('resetBehavioralFilters')?.addEventListener('click', () => {
        this.resetBehavioralFilters();
    });
    
    // Set up export
    document.getElementById('exportBehavioralProfiles')?.addEventListener('click', () => {
        this.exportBehavioralProfiles();
    });
    
    // Set up user profile actions
    document.querySelectorAll('[data-user]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const userId = (e.currentTarget as HTMLElement).dataset.user;
            const action = (e.currentTarget as HTMLElement).querySelector('i')?.classList.contains('fa-eye') 
                ? 'view' : 'flag';
            this.handleBehavioralAction(userId || '', action);
        });
    });
    
    // Set up trend period change
    document.getElementById('behavioralTrendPeriod')?.addEventListener('change', (e) => {
        this.updateBehavioralTrends((e.target as HTMLSelectElement).value);
    });
}

/**
 * Run behavioral analysis
 */
private runBehavioralAnalysis(): void {
    const userId = (document.getElementById('behavioralUserId') as HTMLInputElement)?.value;
    const period = (document.getElementById('behavioralPeriod') as HTMLSelectElement)?.value;
    const category = (document.getElementById('behavioralCategory') as HTMLSelectElement)?.value;
    const riskThreshold = (document.getElementById('behavioralRiskThreshold') as HTMLSelectElement)?.value;
    
    this.showNotification('Running behavioral analysis...', 'info');
    
    // In production: fetch from API
    // fetch('/api/behavioral/analyze', { 
    //     method: 'POST', 
    //     body: JSON.stringify({ userId, period, category, riskThreshold }) 
    // })
    //   .then(response => response.json())
    //   .then(data => this.renderBehavioralResults(data));
    
    // Simulate analysis completion
    setTimeout(() => {
        this.showNotification('Behavioral analysis completed successfully', 'success');
        
        // Update summary cards
        document.getElementById('totalUsersAnalyzed')!.textContent = '2,847';
        document.getElementById('behavioralAnomalies')!.textContent = '127';
        document.getElementById('highRiskUsers')!.textContent = '23';
        
        // Log analysis for audit trail
        this.logBehavioralAnalysis({ userId, period, category, riskThreshold });
    }, 2000);
}

/**
 * Reset behavioral filters
 */
private resetBehavioralFilters(): void {
    (document.getElementById('behavioralUserId') as HTMLInputElement).value = '';
    (document.getElementById('behavioralPeriod') as HTMLSelectElement).value = '30d';
    (document.getElementById('behavioralCategory') as HTMLSelectElement).value = 'all';
    (document.getElementById('behavioralRiskThreshold') as HTMLSelectElement).value = 'medium';
    
    this.showNotification('Filters reset to defaults', 'info');
}

/**
 * Export behavioral profiles
 */
private exportBehavioralProfiles(): void {
    this.showNotification('Generating CSV export...', 'info');
    
    // In production: trigger file download
    setTimeout(() => {
        this.showNotification('Behavioral profiles exported successfully', 'success');
    }, 1500);
}

/**
 * Handle behavioral action (view/flag)
 */
private handleBehavioralAction(userId: string, action: string): void {
    switch(action) {
        case 'view':
            this.showNotification(`Opening behavioral profile: ${userId}`, 'info');
            // In production: navigate to user detail page
            // window.location.href = `/frontend/TransactionAnalysis/userProfile.html?user=${userId}`;
            break;
        case 'flag':
            if (confirm(`Flag user ${userId} for investigation?`)) {
                this.showNotification(`User ${userId} flagged for review`, 'success');
                // In production: create case or add to watchlist
            }
            break;
    }
}

/**
 * Update behavioral trends visualization
 */
private updateBehavioralTrends(period: string): void {
    this.showNotification(`Updating trends for: ${period}`, 'info');
    // In production: fetch time-range specific analytics data
}

/**
 * Log behavioral analysis for audit trail
 */
private logBehavioralAnalysis(criteria: any): void {
    // In production: send to audit logging API
    console.log('Behavioral analysis logged:', {
        timestamp: new Date().toISOString(),
        user: (document.getElementById('currentUser') as HTMLElement)?.textContent,
        criteria: criteria,
        resultCount: document.getElementById('behavioralAnomalies')?.textContent
    });
}/**
 * Initialize Entity Network Analysis page
 */
private initNetworkAnalysisPage(): void {
    // Set up run analysis button
    document.getElementById('runNetworkAnalysis')?.addEventListener('click', () => {
        this.runNetworkAnalysis();
    });
    
    // Set up reset filters
    document.getElementById('resetNetworkFilters')?.addEventListener('click', () => {
        this.resetNetworkFilters();
    });
    
    // Set up network controls
    document.getElementById('zoomIn')?.addEventListener('click', () => {
        this.zoomNetwork(1.2);
    });
    
    document.getElementById('zoomOut')?.addEventListener('click', () => {
        this.zoomNetwork(0.8);
    });
    
    document.getElementById('resetView')?.addEventListener('click', () => {
        this.resetNetworkView();
    });
    
    document.getElementById('exportNetwork')?.addEventListener('click', () => {
        this.exportNetworkImage();
    });
    
    document.getElementById('exportNetworkData')?.addEventListener('click', () => {
        this.exportNetworkData();
    });
    
    // Set up action buttons
    document.getElementById('blockAllEntities')?.addEventListener('click', () => {
        this.blockAllEntities();
    });
    
    document.getElementById('flagForInvestigation')?.addEventListener('click', () => {
        this.flagNetworkForInvestigation();
    });
    
    document.getElementById('createCase')?.addEventListener('click', () => {
        this.createCaseFromNetwork();
    });
    
    // Set up entity search
    document.getElementById('searchEntity')?.addEventListener('click', () => {
        this.searchEntity();
    });
    
    // Set up fraud ring actions
    document.getElementById('refreshFraudRings')?.addEventListener('click', () => {
        this.refreshFraudRings();
    });
    
    document.getElementById('runFraudRingDetection')?.addEventListener('click', () => {
        this.runFraudRingDetection();
    });
    
    // Set up ring action buttons
    document.querySelectorAll('[data-ring]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const ringId = (e.currentTarget as HTMLElement).dataset.ring;
            const action = (e.currentTarget as HTMLElement).querySelector('i')?.classList.contains('fa-eye') 
                ? 'view' : 'flag';
            this.handleFraudRingAction(ringId || '', action);
        });
    });
    
    // Set up network node clicks
    document.querySelectorAll('.network-node').forEach(node => {
        node.addEventListener('click', (e) => {
            const entity = (e.currentTarget as HTMLElement).dataset.entity;
            const type = (e.currentTarget as HTMLElement).dataset.type;
            this.showEntityDetails(entity || '', type || '');
        });
    });
}

/**
 * Run network analysis
 */
private runNetworkAnalysis(): void {
    const seedEntity = (document.getElementById('networkSeedEntity') as HTMLInputElement)?.value;
    const depth = (document.getElementById('networkDepth') as HTMLSelectElement)?.value;
    const minStrength = (document.getElementById('networkMinStrength') as HTMLSelectElement)?.value;
    
    this.showNotification('Running network analysis...', 'info');
    
    // In production: fetch from API
    // fetch('/api/network/analyze', { 
    //     method: 'POST', 
    //     body: JSON.stringify({ seedEntity, depth, minStrength }) 
    // })
    //   .then(response => response.json())
    //   .then(data => this.renderNetworkGraph(data));
    
    // Simulate analysis completion
    setTimeout(() => {
        this.showNotification('Network analysis completed successfully', 'success');
        
        // Log analysis for audit trail
        this.logNetworkAnalysis({ seedEntity, depth, minStrength });
    }, 2000);
}

/**
 * Reset network filters
 */
private resetNetworkFilters(): void {
    (document.getElementById('networkSeedEntity') as HTMLInputElement).value = '';
    (document.getElementById('networkDepth') as HTMLSelectElement).value = '2';
    (document.getElementById('networkMinStrength') as HTMLSelectElement).value = '2';
    
    // Reset checkboxes
    document.querySelectorAll('#page-network-analysis input[type="checkbox"]').forEach(checkbox => {
        (checkbox as HTMLInputElement).checked = checkbox.id !== 'entityPhones' && checkbox.id !== 'entityEmails' && checkbox.id !== 'entityMerchants';
    });
    
    this.showNotification('Network filters reset', 'info');
}

/**
 * Zoom network graph
 */
private zoomNetwork(factor: number): void {
    this.showNotification(`Zooming network by ${factor * 100}%`, 'info');
    // In production: update graph visualization scale
}

/**
 * Reset network view
 */
private resetNetworkView(): void {
    this.showNotification('Network view reset', 'info');
    // In production: reset graph pan and zoom
}

/**
 * Export network as image
 */
private exportNetworkImage(): void {
    this.showNotification('Generating network image export...', 'info');
    
    // In production: capture canvas/SVG and trigger download
    setTimeout(() => {
        this.showNotification('Network image exported successfully', 'success');
    }, 1500);
}

/**
 * Export network data
 */
private exportNetworkData(): void {
    this.showNotification('Generating network data export...', 'info');
    
    // In production: export graph data as JSON/CSV
    setTimeout(() => {
        this.showNotification('Network data exported successfully', 'success');
    }, 1500);
}

/**
 * Block all entities in network
 */
private blockAllEntities(): void {
    if (confirm('Are you sure you want to block all 16 entities in this network? This action cannot be undone.')) {
        this.showNotification('Blocking all entities...', 'warning');
        
        // In production: call API to block entities
        setTimeout(() => {
            this.showNotification('All entities blocked successfully', 'success');
        }, 2000);
    }
}

/**
 * Flag network for investigation
 */
private flagNetworkForInvestigation(): void {
    this.showNotification('Network flagged for investigation', 'success');
    // In production: create investigation flag in database
}

/**
 * Create case from network
 */
private createCaseFromNetwork(): void {
    this.showNotification('Creating case from network...', 'info');
    
    // In production: navigate to case creation with network data
    setTimeout(() => {
        this.showNotification('Case created successfully', 'success');
        // window.location.href = `/frontend/CaseManagement/newCase.html?network=RING-001`;
    }, 1500);
}

/**
 * Search for entity
 */
private searchEntity(): void {
    const searchTerm = (document.getElementById('entitySearchInput') as HTMLInputElement)?.value;
    
    if (!searchTerm) {
        this.showNotification('Please enter an entity to search', 'warning');
        return;
    }
    
    this.showNotification(`Searching for: ${searchTerm}`, 'info');
    
    // In production: fetch entity data from API
    setTimeout(() => {
        this.showNotification(`Entity found: ${searchTerm}`, 'success');
    }, 1000);
}

/**
 * Refresh fraud rings
 */
private refreshFraudRings(): void {
    this.showNotification('Refreshing fraud rings...', 'info');
    
    // In production: fetch latest fraud ring data
    setTimeout(() => {
        this.showNotification('Fraud rings refreshed', 'success');
    }, 1000);
}

/**
 * Run fraud ring detection
 */
private runFraudRingDetection(): void {
    this.showNotification('Running fraud ring detection...', 'info');
    
    // In production: call ML model for ring detection
    setTimeout(() => {
        this.showNotification('Fraud ring detection completed - 3 rings identified', 'success');
    }, 3000);
}

/**
 * Handle fraud ring action
 */
private handleFraudRingAction(ringId: string, action: string): void {
    switch(action) {
        case 'view':
            this.showNotification(`Viewing fraud ring: ${ringId}`, 'info');
            // In production: open ring detail modal
            break;
        case 'flag':
            if (confirm(`Flag fraud ring ${ringId} for investigation?`)) {
                this.showNotification(`Fraud ring ${ringId} flagged`, 'success');
            }
            break;
    }
}

/**
 * Show entity details
 */
private showEntityDetails(entity: string, type: string): void {
    this.showNotification(`Opening entity details: ${entity} (${type})`, 'info');
    // In production: open entity detail modal or side panel
}

/**
 * Log network analysis for audit trail
 */
private logNetworkAnalysis(criteria: any): void {
    // In production: send to audit logging API
    console.log('Network analysis logged:', {
        timestamp: new Date().toISOString(),
        user: (document.getElementById('currentUser') as HTMLElement)?.textContent,
        criteria: criteria,
        resultCount: document.getElementById('fraudRingsTable')?.children.length
    });
}

/**
 * Initialize Watchlists & Blacklists page
 */
private initWatchlistsPage(): void {
    // Set up search
    document.getElementById('watchlistSearch')?.addEventListener('input', (e) => {
        this.filterWatchlists((e.target as HTMLInputElement).value);
    });
    
    // Set up filters
    document.getElementById('filterWatchlistType')?.addEventListener('change', () => this.applyWatchlistFilters());
    document.getElementById('filterWatchlistStatus')?.addEventListener('change', () => this.applyWatchlistFilters());
    document.getElementById('watchlistSort')?.addEventListener('change', () => this.applyWatchlistFilters());
    
    // Set up refresh
    document.getElementById('refreshWatchlists')?.addEventListener('click', () => {
        this.refreshWatchlists();
    });
    
    // Set up watchlist actions
    document.querySelectorAll('[data-action]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const action = (e.currentTarget as HTMLElement).dataset.action;
            const watchlistItem = (e.currentTarget as HTMLElement).closest('.watchlist-item');
            const watchlistId = watchlistItem?.dataset.watchlistId;
            this.handleWatchlistAction(action, watchlistId);
        });
    });
    
    // Set up entry actions
    document.querySelectorAll('[data-entry]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const entryId = (e.currentTarget as HTMLElement).dataset.entry;
            const action = (e.currentTarget as HTMLElement).querySelector('i')?.classList.contains('fa-eye') 
                ? 'view' : 'edit';
            this.handleEntryAction(entryId || '', action);
        });
    });
    
    // Set up select all
    document.getElementById('selectAllEntries')?.addEventListener('change', (e) => {
        this.toggleSelectAllEntries((e.target as HTMLInputElement).checked);
    });
    
    // Set up bulk actions
    document.getElementById('bulkAddEntries')?.addEventListener('click', () => {
        this.bulkAddEntries();
    });
    
    document.getElementById('exportWatchlistEntries')?.addEventListener('click', () => {
        this.exportWatchlistEntries();
    });
    
    // Set up matching config save
    document.getElementById('saveMatchingConfig')?.addEventListener('click', () => {
        this.saveMatchingConfiguration();
    });
}

/**
 * Filter watchlists by search term
 */
private filterWatchlists(searchTerm: string): void {
    const term = searchTerm.toLowerCase();
    document.querySelectorAll('.watchlist-item').forEach(item => {
        const text = item.textContent?.toLowerCase() || '';
        (item as HTMLElement).style.display = text.includes(term) ? 'flex' : 'none';
    });
}

/**
 * Apply watchlist filters
 */
private applyWatchlistFilters(): void {
    const type = (document.getElementById('filterWatchlistType') as HTMLSelectElement)?.value || 'all';
    const status = (document.getElementById('filterWatchlistStatus') as HTMLSelectElement)?.value || 'all';
    const sortBy = (document.getElementById('watchlistSort') as HTMLSelectElement)?.value || 'entries';
    
    // In production: fetch filtered watchlists from API
    this.showNotification(`Filters applied: ${type}, ${status}, sorted by ${sortBy}`, 'info');
}

/**
 * Refresh watchlists list
 */
private refreshWatchlists(): void {
    this.showNotification('Watchlists refreshed', 'success');
    // In production: fetch latest watchlists from API
}

/**
 * Handle watchlist actions (view, match, edit)
 */
private handleWatchlistAction(action: string | undefined, watchlistId: string | undefined): void {
    if (!action || !watchlistId) return;
    
    switch(action) {
        case 'view':
            this.showWatchlistEntries(watchlistId);
            break;
        case 'match':
            this.runWatchlistMatch(watchlistId);
            break;
        case 'edit':
            this.editWatchlist(watchlistId);
            break;
    }
}

/**
 * Show watchlist entries
 */
private showWatchlistEntries(watchlistId: string): void {
    this.showNotification(`Viewing entries for watchlist: ${watchlistId}`, 'info');
    // In production: navigate to entries view or open modal
}

/**
 * Run watchlist match
 */
private runWatchlistMatch(watchlistId: string): void {
    this.showNotification(`Running match against watchlist: ${watchlistId}`, 'info');
    // In production: trigger match engine with current transaction data
    setTimeout(() => {
        this.showNotification('Match completed - 3 potential matches found', 'success');
    }, 1500);
}

/**
 * Edit watchlist
 */
private editWatchlist(watchlistId: string): void {
    this.showNotification(`Editing watchlist: ${watchlistId}`, 'info');
    // In production: open watchlist editor modal
}

/**
 * Handle entry actions (view/edit)
 */
private handleEntryAction(entryId: string, action: string): void {
    switch(action) {
        case 'view':
            this.showEntryDetails(entryId);
            break;
        case 'edit':
            this.editEntry(entryId);
            break;
    }
}

/**
 * Show entry details
 */
private showEntryDetails(entryId: string): void {
    this.showNotification(`Viewing entry details: ${entryId}`, 'info');
    // In production: open entry detail modal
}

/**
 * Edit entry
 */
private editEntry(entryId: string): void {
    this.showNotification(`Editing entry: ${entryId}`, 'info');
    // In production: open entry editor modal
}

/**
 * Toggle select all entries
 */
private toggleSelectAllEntries(checked: boolean): void {
    document.querySelectorAll('.entry-select').forEach(checkbox => {
        (checkbox as HTMLInputElement).checked = checked;
    });
}

/**
 * Bulk add entries
 */
private bulkAddEntries(): void {
    this.showNotification('Opening bulk import wizard...', 'info');
    // In production: open bulk import modal
}

/**
 * Export watchlist entries
 */
private exportWatchlistEntries(): void {
    this.showNotification('Generating CSV export...', 'info');
    // In production: trigger file download
    setTimeout(() => {
        this.showNotification('Watchlist entries exported successfully', 'success');
    }, 1500);
}

/**
 * Save matching configuration
 */
private saveMatchingConfiguration(): void {
    const config = {
        matchThreshold: (document.getElementById('matchThreshold') as HTMLSelectElement)?.value,
        entityTypes: {
            users: (document.getElementById('checkUsers') as HTMLInputElement)?.checked,
            devices: (document.getElementById('checkDevices') as HTMLInputElement)?.checked,
            ips: (document.getElementById('checkIPs') as HTMLInputElement)?.checked,
            phones: (document.getElementById('checkPhones') as HTMLInputElement)?.checked,
            emails: (document.getElementById('checkEmails') as HTMLInputElement)?.checked,
            merchants: (document.getElementById('checkMerchants') as HTMLInputElement)?.checked
        },
        autoAction: (document.getElementById('autoAction') as HTMLSelectElement)?.value,
        notification: (document.getElementById('matchNotification') as HTMLSelectElement)?.value,
        realTime: (document.getElementById('realTimeMatching') as HTMLInputElement)?.checked,
        batch: (document.getElementById('batchMatching') as HTMLInputElement)?.checked,
        audit: (document.getElementById('auditAllMatches') as HTMLInputElement)?.checked
    };
    
    this.showNotification('Saving matching configuration...', 'info');
    // In production: save to API
    setTimeout(() => {
        this.showNotification('Matching configuration saved successfully', 'success');
    }, 1000);
}

/**
 * Run deep match analysis
 */
private runDeepMatchAnalysis(): void {
    this.showNotification('Running deep match analysis...', 'info');
    // In production: call AI/ML analysis engine
    setTimeout(() => {
        this.showNotification('Deep analysis completed - 3 risk patterns identified', 'success');
    }, 3000);
}

/**
 * Export match insights
 */
private exportMatchInsights(): void {
    this.showNotification('Generating insights report...', 'info');
    // In production: generate and download report
    setTimeout(() => {
        this.showNotification('Insights report exported successfully', 'success');
    }, 1500);
}
/**
 * Initialize Merchant Whitelists page
 */
private initWhitelistsPage(): void {
    // Set up search
    document.getElementById('whitelistSearch')?.addEventListener('input', (e) => {
        this.filterWhitelists((e.target as HTMLInputElement).value);
    });
    
    // Set up filters
    document.getElementById('filterWhitelistType')?.addEventListener('change', () => this.applyWhitelistFilters());
    document.getElementById('filterWhitelistStatus')?.addEventListener('change', () => this.applyWhitelistFilters());
    document.getElementById('whitelistSort')?.addEventListener('change', () => this.applyWhitelistFilters());
    
    // Set up refresh
    document.getElementById('refreshWhitelists')?.addEventListener('click', () => {
        this.refreshWhitelists();
    });
    
    // Set up whitelist actions
    document.querySelectorAll('[data-action]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const action = (e.currentTarget as HTMLElement).dataset.action;
            const whitelistItem = (e.currentTarget as HTMLElement).closest('.whitelist-item');
            const whitelistId = whitelistItem?.dataset.whitelistId;
            this.handleWhitelistAction(action, whitelistId);
        });
    });
    
    // Set up merchant actions
    document.querySelectorAll('[data-merchant]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const merchantId = (e.currentTarget as HTMLElement).dataset.merchant;
            const action = (e.currentTarget as HTMLElement).querySelector('i')?.classList.contains('fa-eye') 
                ? 'view' : 'edit';
            this.handleMerchantAction(merchantId || '', action);
        });
    });
    
    // Set up select all
    document.getElementById('selectAllMerchants')?.addEventListener('change', (e) => {
        this.toggleSelectAllMerchants((e.target as HTMLInputElement).checked);
    });
    
    // Set up bulk actions
    document.getElementById('bulkAddMerchants')?.addEventListener('click', () => {
        this.bulkAddMerchants();
    });
    
    document.getElementById('exportMerchantEntries')?.addEventListener('click', () => {
        this.exportMerchantEntries();
    });
    
    // Set up config save
    document.getElementById('saveWhitelistConfig')?.addEventListener('click', () => {
        this.saveWhitelistConfiguration();
    });
    
    // Set up analytics period change
    document.getElementById('whitelistAnalyticsPeriod')?.addEventListener('change', (e) => {
        this.updateWhitelistAnalytics((e.target as HTMLSelectElement).value);
    });
}

/**
 * Filter whitelists by search term
 */
private filterWhitelists(searchTerm: string): void {
    const term = searchTerm.toLowerCase();
    document.querySelectorAll('.whitelist-item').forEach(item => {
        const text = item.textContent?.toLowerCase() || '';
        (item as HTMLElement).style.display = text.includes(term) ? 'flex' : 'none';
    });
}

/**
 * Apply whitelist filters
 */
private applyWhitelistFilters(): void {
    const type = (document.getElementById('filterWhitelistType') as HTMLSelectElement)?.value || 'all';
    const status = (document.getElementById('filterWhitelistStatus') as HTMLSelectElement)?.value || 'all';
    const sortBy = (document.getElementById('whitelistSort') as HTMLSelectElement)?.value || 'transactions';
    
    // In production: fetch filtered whitelists from API
    this.showNotification(`Filters applied: ${type}, ${status}, sorted by ${sortBy}`, 'info');
}

/**
 * Refresh whitelists list
 */
private refreshWhitelists(): void {
    this.showNotification('Whitelists refreshed', 'success');
    // In production: fetch latest whitelists from API
}

/**
 * Handle whitelist actions (view, analyze, edit)
 */
private handleWhitelistAction(action: string | undefined, whitelistId: string | undefined): void {
    if (!action || !whitelistId) return;
    
    switch(action) {
        case 'view':
            this.showWhitelistMerchants(whitelistId);
            break;
        case 'analyze':
            this.analyzeWhitelist(whitelistId);
            break;
        case 'edit':
            this.editWhitelist(whitelistId);
            break;
    }
}

/**
 * Show whitelist merchants
 */
private showWhitelistMerchants(whitelistId: string): void {
    this.showNotification(`Viewing merchants for whitelist: ${whitelistId}`, 'info');
    // In production: navigate to merchants view or open modal
}

/**
 * Analyze whitelist performance
 */
private analyzeWhitelist(whitelistId: string): void {
    this.showNotification(`Running analysis for whitelist: ${whitelistId}`, 'info');
    // In production: call analytics engine
    setTimeout(() => {
        this.showNotification('Analysis completed - performance metrics updated', 'success');
    }, 1500);
}

/**
 * Edit whitelist
 */
private editWhitelist(whitelistId: string): void {
    this.showNotification(`Editing whitelist: ${whitelistId}`, 'info');
    // In production: open whitelist editor modal
}

/**
 * Handle merchant actions (view/edit)
 */
private handleMerchantAction(merchantId: string, action: string): void {
    switch(action) {
        case 'view':
            this.showMerchantDetails(merchantId);
            break;
        case 'edit':
            this.editMerchant(merchantId);
            break;
    }
}

/**
 * Show merchant details
 */
private showMerchantDetails(merchantId: string): void {
    this.showNotification(`Viewing merchant details: ${merchantId}`, 'info');
    // In production: open merchant detail modal
}

/**
 * Edit merchant
 */
private editMerchant(merchantId: string): void {
    this.showNotification(`Editing merchant: ${merchantId}`, 'info');
    // In production: open merchant editor modal
}

/**
 * Toggle select all merchants
 */
private toggleSelectAllMerchants(checked: boolean): void {
    document.querySelectorAll('.merchant-select').forEach(checkbox => {
        (checkbox as HTMLInputElement).checked = checked;
    });
}

/**
 * Bulk add merchants
 */
private bulkAddMerchants(): void {
    this.showNotification('Opening bulk import wizard...', 'info');
    // In production: open bulk import modal
}

/**
 * Export merchant entries
 */
private exportMerchantEntries(): void {
    this.showNotification('Generating CSV export...', 'info');
    // In production: trigger file download
    setTimeout(() => {
        this.showNotification('Merchant entries exported successfully', 'success');
    }, 1500);
}

/**
 * Save whitelist configuration
 */
private saveWhitelistConfiguration(): void {
    const config = {
        autoThreshold: (document.getElementById('autoWhitelistThreshold') as HTMLSelectElement)?.value,
        categories: {
            groceries: (document.getElementById('catGroceries') as HTMLInputElement)?.checked,
            utilities: (document.getElementById('catUtilities') as HTMLInputElement)?.checked,
            government: (document.getElementById('catGovernment') as HTMLInputElement)?.checked,
            electronics: (document.getElementById('catElectronics') as HTMLInputElement)?.checked,
            travel: (document.getElementById('catTravel') as HTMLInputElement)?.checked,
            luxury: (document.getElementById('catLuxury') as HTMLInputElement)?.checked
        },
        reviewFrequency: (document.getElementById('reviewFrequency') as HTMLSelectElement)?.value,
        monitoringLevel: (document.getElementById('monitoringLevel') as HTMLSelectElement)?.value,
        autoPromote: (document.getElementById('autoPromote') as HTMLInputElement)?.checked,
        alertOnSuspension: (document.getElementById('alertOnSuspension') as HTMLInputElement)?.checked,
        auditAll: (document.getElementById('auditAllChanges') as HTMLInputElement)?.checked
    };
    
    this.showNotification('Saving whitelist configuration...', 'info');
    // In production: save to API
    setTimeout(() => {
        this.showNotification('Whitelist configuration saved successfully', 'success');
    }, 1000);
}

/**
 * Update whitelist analytics visualization
 */
private updateWhitelistAnalytics(period: string): void {
    this.showNotification(`Updating analytics for: ${period}`, 'info');
    // In production: fetch time-range specific analytics data
}

/**
 * Run whitelist optimization analysis
 */
private runWhitelistOptimization(): void {
    this.showNotification('Running whitelist optimization analysis...', 'info');
    // In production: call AI/ML optimization engine
    setTimeout(() => {
        this.showNotification('Optimization analysis completed - 3 opportunities identified', 'success');
    }, 3000);
}

/**
 * Export whitelist insights
 */
private exportWhitelistInsights(): void {
    this.showNotification('Generating insights report...', 'info');
    // In production: generate and download report
    setTimeout(() => {
        this.showNotification('Insights report exported successfully', 'success');
    }, 1500);
}
/**
 * Initialize Fraud Risk Reports page
 */
private initRiskReportsPage(): void {
    // Set up report generation
    document.getElementById('generateReport')?.addEventListener('click', () => {
        this.generateFraudRiskReport();
    });
    
    document.getElementById('runReport')?.addEventListener('click', () => {
        this.runFraudRiskReport();
    });
    
    // Set up reset filters
    document.getElementById('resetReportFilters')?.addEventListener('click', () => {
        this.resetReportFilters();
    });
    
    // Set up save config
    document.getElementById('saveReportConfig')?.addEventListener('click', () => {
        this.saveReportConfiguration();
    });
    
    // Set up chart/map controls
    document.getElementById('toggleChartView')?.addEventListener('click', () => {
        this.toggleChartFullScreen();
    });
    
    document.getElementById('exportChart')?.addEventListener('click', () => {
        this.exportChartAsImage();
    });
    
    document.getElementById('toggleMapView')?.addEventListener('click', () => {
        this.toggleMapFullScreen();
    });
    
    document.getElementById('exportMap')?.addEventListener('click', () => {
        this.exportMapAsImage();
    });
    
    // Set up pattern analysis
    document.getElementById('runDeepPatternAnalysis')?.addEventListener('click', () => {
        this.runDeepPatternAnalysis();
    });
    
    document.getElementById('exportPatternReport')?.addEventListener('click', () => {
        this.exportPatternReport();
    });
}

/**
 * Generate fraud risk report
 */
private generateFraudRiskReport(): void {
    const reportType = (document.getElementById('reportType') as HTMLSelectElement)?.value;
    const period = (document.getElementById('reportPeriod') as HTMLSelectElement)?.value;
    
    this.showNotification(`Generating ${reportType} report for ${period}...`, 'info');
    
    // In production: call reporting API
    setTimeout(() => {
        this.showNotification('Report generated successfully', 'success');
    }, 2000);
}

/**
 * Run fraud risk report with current filters
 */
private runFraudRiskReport(): void {
    const config = {
        type: (document.getElementById('reportType') as HTMLSelectElement)?.value,
        period: (document.getElementById('reportPeriod') as HTMLSelectElement)?.value,
        riskCategory: (document.getElementById('riskCategory') as HTMLSelectElement)?.value,
        geoScope: (document.getElementById('geoScope') as HTMLSelectElement)?.value
    };
    
    this.showNotification('Running report with current filters...', 'info');
    
    // In production: fetch report data from API
    setTimeout(() => {
        this.showNotification('Report data loaded successfully', 'success');
        // Update charts and tables with new data
        this.updateReportVisualizations();
    }, 1500);
}

/**
 * Reset report filters to defaults
 */
private resetReportFilters(): void {
    (document.getElementById('reportType') as HTMLSelectElement).value = 'operational';
    (document.getElementById('reportPeriod') as HTMLSelectElement).value = '7d';
    (document.getElementById('riskCategory') as HTMLSelectElement).value = 'all';
    (document.getElementById('geoScope') as HTMLSelectElement).value = 'global';
    
    this.showNotification('Report filters reset to defaults', 'info');
}

/**
 * Save report configuration
 */
private saveReportConfiguration(): void {
    const configName = prompt('Enter a name for this report configuration:');
    if (configName) {
        this.showNotification(`Configuration "${configName}" saved successfully`, 'success');
        // In production: save to user preferences API
    }
}

/**
 * Toggle chart full screen view
 */
private toggleChartFullScreen(): void {
    this.showNotification('Toggling chart full screen view', 'info');
    // In production: implement full screen chart modal
}

/**
 * Export chart as image
 */
private exportChartAsImage(): void {
    this.showNotification('Exporting chart as PNG...', 'info');
    // In production: capture canvas and trigger download
    setTimeout(() => {
        this.showNotification('Chart exported successfully', 'success');
    }, 1000);
}

/**
 * Toggle map full screen view
 */
private toggleMapFullScreen(): void {
    this.showNotification('Toggling map full screen view', 'info');
    // In production: implement full screen map modal
}

/**
 * Export map as image
 */
private exportMapAsImage(): void {
    this.showNotification('Exporting map as PNG...', 'info');
    // In production: capture map container and trigger download
    setTimeout(() => {
        this.showNotification('Map exported successfully', 'success');
    }, 1000);
}

/**
 * Run deep pattern analysis
 */
private runDeepPatternAnalysis(): void {
    this.showNotification('Running deep pattern analysis...', 'info');
    // In production: call AI/ML analysis engine
    setTimeout(() => {
        this.showNotification('Deep analysis completed - 3 new patterns identified', 'success');
    }, 3000);
}

/**
 * Export pattern report
 */
private exportPatternReport(): void {
    this.showNotification('Generating pattern report...', 'info');
    // In production: generate and download report
    setTimeout(() => {
        this.showNotification('Pattern report exported successfully', 'success');
    }, 1500);
}

/**
 * Update report visualizations with new data
 */
private updateReportVisualizations(): void {
    // In production: re-render charts and tables with new data
    this.showNotification('Visualizations updated with latest data', 'success');
}

/**
 * Initialize Audit Logs Monitoring page
 */
private initAuditLogsPage(): void {
    // Set up report generation
    document.getElementById('generateAuditReport')?.addEventListener('click', () => {
        this.generateAuditReport();
    });
    
    document.getElementById('runAuditQuery')?.addEventListener('click', () => {
        this.runAuditQuery();
    });
    
    // Set up reset filters
    document.getElementById('resetAuditFilters')?.addEventListener('click', () => {
        this.resetAuditFilters();
    });
    
    // Set up save config
    document.getElementById('saveAuditConfig')?.addEventListener('click', () => {
        this.saveAuditConfiguration();
    });
    
    // Set up chart controls
    document.getElementById('toggleTimelineView')?.addEventListener('click', () => {
        this.toggleTimelineFullScreen();
    });
    
    document.getElementById('exportTimeline')?.addEventListener('click', () => {
        this.exportTimelineAsImage();
    });
    
    document.getElementById('toggleUserView')?.addEventListener('click', () => {
        this.toggleUserViewFullScreen();
    });
    
    document.getElementById('exportUserActivity')?.addEventListener('click', () => {
        this.exportUserActivityData();
    });
    
    // Set up anomaly analysis
    document.getElementById('runDeepAnomalyAnalysis')?.addEventListener('click', () => {
        this.runDeepAnomalyAnalysis();
    });
    
    document.getElementById('exportAnomalyReport')?.addEventListener('click', () => {
        this.exportAnomalyReport();
    });
    
    // Set up log actions
    document.querySelectorAll('[data-log]').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const logId = (e.currentTarget as HTMLElement).dataset.log;
            const action = (e.currentTarget as HTMLElement).querySelector('i')?.classList.contains('fa-eye') 
                ? 'view' : 'flag';
            this.handleLogAction(logId || '', action);
        });
    });
    
    // Set up select all
    document.getElementById('selectAllLogs')?.addEventListener('change', (e) => {
        this.toggleSelectAllLogs((e.target as HTMLInputElement).checked);
    });
    
    // Set up export
    document.getElementById('exportAuditLogs')?.addEventListener('click', () => {
        this.exportAuditLogs('csv');
    });
    
    document.getElementById('exportAuditPDF')?.addEventListener('click', () => {
        this.exportAuditLogs('pdf');
    });
}

/**
 * Generate audit report
 */
private generateAuditReport(): void {
    const logType = (document.getElementById('auditLogType') as HTMLSelectElement)?.value;
    const period = (document.getElementById('auditPeriod') as HTMLSelectElement)?.value;
    
    this.showNotification(`Generating ${logType} audit report for ${period}...`, 'info');
    
    // In production: call reporting API
    setTimeout(() => {
        this.showNotification('Audit report generated successfully', 'success');
    }, 2000);
}

/**
 * Run audit query with current filters
 */
private runAuditQuery(): void {
    const config = {
        logType: (document.getElementById('auditLogType') as HTMLSelectElement)?.value,
        period: (document.getElementById('auditPeriod') as HTMLSelectElement)?.value,
        user: (document.getElementById('auditUser') as HTMLSelectElement)?.value,
        severity: (document.getElementById('auditSeverity') as HTMLSelectElement)?.value
    };
    
    this.showNotification('Running audit query with current filters...', 'info');
    
    // In production: fetch audit data from API
    setTimeout(() => {
        this.showNotification('Audit data loaded successfully', 'success');
        // Update charts and tables with new data
        this.updateAuditVisualizations();
    }, 1500);
}

/**
 * Reset audit filters to defaults
 */
private resetAuditFilters(): void {
    (document.getElementById('auditLogType') as HTMLSelectElement).value = 'all';
    (document.getElementById('auditPeriod') as HTMLSelectElement).value = '24h';
    (document.getElementById('auditUser') as HTMLSelectElement).value = 'all';
    (document.getElementById('auditSeverity') as HTMLSelectElement).value = 'all';
    
    this.showNotification('Audit filters reset to defaults', 'info');
}

/**
 * Save audit configuration
 */
private saveAuditConfiguration(): void {
    const configName = prompt('Enter a name for this audit configuration:');
    if (configName) {
        this.showNotification(`Configuration "${configName}" saved successfully`, 'success');
        // In production: save to user preferences API
    }
}

/**
 * Toggle timeline full screen view
 */
private toggleTimelineFullScreen(): void {
    this.showNotification('Toggling timeline full screen view', 'info');
    // In production: implement full screen chart modal
}

/**
 * Export timeline as image
 */
private exportTimelineAsImage(): void {
    this.showNotification('Exporting timeline as PNG...', 'info');
    // In production: capture canvas and trigger download
    setTimeout(() => {
        this.showNotification('Timeline exported successfully', 'success');
    }, 1000);
}

/**
 * Toggle user activity view full screen
 */
private toggleUserViewFullScreen(): void {
    this.showNotification('Toggling user activity view full screen', 'info');
    // In production: implement full screen chart modal
}

/**
 * Export user activity data
 */
private exportUserActivityData(): void {
    this.showNotification('Exporting user activity data...', 'info');
    // In production: generate and download data file
    setTimeout(() => {
        this.showNotification('User activity data exported successfully', 'success');
    }, 1000);
}

/**
 * Run deep anomaly analysis
 */
private runDeepAnomalyAnalysis(): void {
    this.showNotification('Running deep anomaly analysis...', 'info');
    // In production: call AI/ML analysis engine
    setTimeout(() => {
        this.showNotification('Deep analysis completed - 3 anomalies identified', 'success');
    }, 3000);
}

/**
 * Export anomaly report
 */
private exportAnomalyReport(): void {
    this.showNotification('Generating anomaly report...', 'info');
    // In production: generate and download report
    setTimeout(() => {
        this.showNotification('Anomaly report exported successfully', 'success');
    }, 1500);
}

/**
 * Handle log action (view/flag)
 */
private handleLogAction(logId: string, action: string): void {
    switch(action) {
        case 'view':
            this.showLogDetails(logId);
            break;
        case 'flag':
            if (confirm(`Flag audit log ${logId} for investigation?`)) {
                this.showNotification(`Audit log ${logId} flagged`, 'success');
                // In production: create investigation flag in database
            }
            break;
    }
}

/**
 * Show log details
 */
private showLogDetails(logId: string): void {
    this.showNotification(`Viewing audit log details: ${logId}`, 'info');
    // In production: open log detail modal
}

/**
 * Toggle select all logs
 */
private toggleSelectAllLogs(checked: boolean): void {
    document.querySelectorAll('.log-select').forEach(checkbox => {
        (checkbox as HTMLInputElement).checked = checked;
    });
}

/**
 * Export audit logs
 */
private exportAuditLogs(format: 'csv' | 'pdf'): void {
    this.showNotification(`Generating ${format.toUpperCase()} export...`, 'info');
    // In production: trigger file download
    setTimeout(() => {
        this.showNotification(`Audit logs exported to ${format.toUpperCase()}`, 'success');
    }, 1500);
}

/**
 * Update audit visualizations with new data
 */
private updateAuditVisualizations(): void {
    // In production: re-render charts and tables with new data
    this.showNotification('Visualizations updated with latest audit data', 'success');
}
