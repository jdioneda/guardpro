/**
 * FraudGuard Pro Enterprise Suite - Heatmap Module
 * Risk Visualization and Analysis Component
 * 
 * @author Quantech AI Engineering
 * @version 3.2.1
 * @license Proprietary - Quantech International
 * @file HeatmapModule.js
 * @path /public/js/HeatmapModule.js
 * @dependencies FraudGuardApp.js, Bootstrap 5.3+, Font Awesome 6.5+
 */

class HeatmapModule {
    constructor(appInstance) {
        this.app = appInstance;
        this.currentConfig = {
            dimensionX: 'hour',
            dimensionY: 'country',
            metric: 'fraudRate',
            timeRange: '7d'
        };
        this.data = {
            heatmap: [],
            geographic: [],
            temporal: [],
            hotspots: []
        };
        this.chartInstances = {};
        this.init();
    }

    /**
     * Initialize the heatmap module
     */
    init() {
        this.bindEventListeners();
        this.loadSampleData();
        this.render();
    }

    /**
     * Bind event listeners for heatmap controls
     */
    bindEventListeners() {
        // Refresh button
        document.getElementById('refreshHeatmap')?.addEventListener('click', () => {
            this.refresh();
        });

        // Export button
        document.getElementById('exportHeatmap')?.addEventListener('click', () => {
            this.exportData();
        });

        // Configuration change handlers
        const configElements = ['heatmapDimensionX', 'heatmapDimensionY', 'heatmapMetric', 'heatmapTimeRange'];
        configElements.forEach(id => {
            document.getElementById(id)?.addEventListener('change', (e) => {
                this.updateConfig(id.replace('heatmap', '').toLowerCase(), e.target.value);
            });
        });
    }

    /**
     * Update configuration and re-render
     */
    updateConfig(key, value) {
        this.currentConfig[key] = value;
        this.render();
        this.app?.showNotification(`Heatmap updated: ${key} = ${value}`, 'info');
    }

    /**
     * Load sample data for demonstration
     */
    loadSampleData() {
        this.data.heatmap = this.generateHeatmapData();
        this.data.geographic = this.generateGeographicData();
        this.data.temporal = this.generateTemporalData();
        this.data.hotspots = this.generateHotspotData();
    }

    /**
     * Render all heatmap components
     */
    render() {
        this.renderMainHeatmap();
        this.renderGeographicRisk();
        this.renderTemporalRisk();
        this.renderHotspots();
    }

    /**
     * Render the main heatmap grid
     */
    renderMainHeatmap() {
        const container = document.getElementById('riskHeatmap');
        if (!container) return;

        const xLabels = this.getDimensionLabels(this.currentConfig.dimensionX);
        const yLabels = this.getDimensionLabels(this.currentConfig.dimensionY);
        const heatmapData = this.data.heatmap;

        let html = `
            <div class="heatmap-grid" style="grid-template-columns: 100px repeat(${xLabels.length}, 1fr);">
                <div></div>
                ${xLabels.map(label => `
                    <div class="fw-bold text-center text-muted small">${this.truncateLabel(label)}</div>
                `).join('')}
                ${heatmapData.map((row, rowIndex) => `
                    <div class="fw-bold text-muted small d-flex align-items-center">${yLabels[rowIndex]}</div>
                    ${row.map((cell, cellIndex) => {
                        const riskClass = this.getRiskClass(cell);
                        const tooltip = `${xLabels[cellIndex]} × ${yLabels[rowIndex]}: ${cell.toFixed(1)}%`;
                        return `
                            <div class="heatmap-cell ${riskClass}" 
                                 data-tooltip="${tooltip}"
                                 onclick="heatmapModule.onCellClick('${xLabels[cellIndex]}', '${yLabels[rowIndex]}', ${cell})">
                                ${cell.toFixed(0)}%
                            </div>
                        `;
                    }).join('')}
                `).join('')}
            </div>
            <div class="heatmap-legend">
                <div class="legend-item">
                    <span class="legend-color" style="background: #10b981;"></span>
                    <span>Low (0-20%)</span>
                </div>
                <div class="legend-item">
                    <span class="legend-color" style="background: #84cc16;"></span>
                    <span>Medium (20-40%)</span>
                </div>
                <div class="legend-item">
                    <span class="legend-color" style="background: #eab308;"></span>
                    <span>Elevated (40-60%)</span>
                </div>
                <div class="legend-item">
                    <span class="legend-color" style="background: #f97316;"></span>
                    <span>High (60-80%)</span>
                </div>
                <div class="legend-item">
                    <span class="legend-color" style="background: #ef4444;"></span>
                    <span>Critical (80-100%)</span>
                </div>
            </div>
        `;

        container.innerHTML = html;
    }

    /**
     * Render geographic risk distribution
     */
    renderGeographicRisk() {
        const container = document.getElementById('geoRiskList');
        if (!container) return;

        const geoData = this.data.geographic;

        container.innerHTML = geoData.map(item => `
            <div class="geo-risk-item">
                <div style="width: 60px; font-weight: bold;">${item.code}</div>
                <div class="geo-risk-bar">
                    <div class="geo-risk-fill" 
                         style="width: ${item.risk}%; background: ${this.getRiskColor(item.risk)};"></div>
                </div>
                <div style="width: 120px; text-align: right;">
                    <span class="badge ${this.getRiskBadgeClass(item.risk)}">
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
     * Render temporal risk patterns (24h × 7d)
     */
    renderTemporalRisk() {
        const container = document.getElementById('temporalRiskGrid');
        if (!container) return;

        const temporalData = this.data.temporal;
        const dayNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        let html = '';
        for (let day = 0; day < 7; day++) {
            for (let hour = 0; hour < 24; hour++) {
                const risk = temporalData[day][hour];
                const riskClass = this.getRiskClass(risk);
                const tooltip = `${dayNames[day]} ${hour}:00 - Risk: ${risk.toFixed(1)}%`;
                html += `
                    <div class="temporal-cell ${riskClass}" 
                         data-tooltip="${tooltip}"
                         onclick="heatmapModule.onTemporalClick(${day}, ${hour}, ${risk})">
                    </div>
                `;
            }
        }

        container.innerHTML = html;
    }

    /**
     * Render risk hotspots cards
     */
    renderHotspots() {
        const hotspotsContainer = document.querySelector('.content-grid.mt-3 .panel');
        if (!hotspotsContainer) return;

        const hotspots = this.data.hotspots;

        const hotspotCards = hotspots.map(hotspot => `
            <div class="hotspot-card ${hotspot.severity}">
                <div class="hotspot-header">
                    <h5>
                        <i class="fas ${this.getHotspotIcon(hotspot.severity)} text-${this.getHotspotColor(hotspot.severity)}"></i>
                        ${hotspot.title}
                    </h5>
                    <span class="badge badge-${hotspot.severity}">${hotspot.risk}% Risk</span>
                </div>
                <div class="hotspot-details">
                    <div><strong>Location:</strong> ${hotspot.location}</div>
                    <div><strong>Time Window:</strong> ${hotspot.timeWindow}</div>
                    <div><strong>Transaction Type:</strong> ${hotspot.transactionType}</div>
                    <div><strong>Fraud Rate:</strong> ${hotspot.fraudRate}% (${hotspot.fraudCount} of ${hotspot.totalCount} transactions)</div>
                    <div><strong>Total Value:</strong> $${hotspot.totalValue.toLocaleString()}</div>
                </div>
                <div class="hotspot-actions mt-3">
                    <button class="btn btn-sm btn-${this.getHotspotButtonClass(hotspot.severity)} w-100"
                            onclick="heatmapModule.onHotspotAction('${hotspot.id}', '${hotspot.severity}')">
                        <i class="fas ${this.getHotspotActionIcon(hotspot.severity)}"></i> ${this.getHotspotActionText(hotspot.severity)}
                    </button>
                </div>
            </div>
        `).join('');

        // Update hotspot section if it exists
        const existingHotspots = document.querySelectorAll('.hotspot-card');
        if (existingHotspots.length > 0) {
            existingHotspots.forEach((el, index) => {
                if (hotspots[index]) {
                    el.outerHTML = hotspotCards.split('</div>').join('</div>').split('<div class="hotspot-card')[index];
                }
            });
        }
    }

    /**
     * Generate heatmap data based on current configuration
     */
    generateHeatmapData() {
        const rows = this.getDimensionSize(this.currentConfig.dimensionY);
        const cols = this.getDimensionSize(this.currentConfig.dimensionX);
        const data = [];

        for (let i = 0; i < rows; i++) {
            const row = [];
            for (let j = 0; j < cols; j++) {
                let baseRate = Math.random() * 30 + 5;

                // Add realistic patterns
                if (this.currentConfig.dimensionX === 'hour' && j >= 2 && j <= 5) {
                    baseRate += 25; // Higher fraud at night
                }
                if (this.currentConfig.dimensionY === 'country' && i < 3) {
                    baseRate += 20; // High-risk countries
                }
                if (this.currentConfig.metric === 'fraudRate') {
                    baseRate = Math.min(baseRate, 95);
                }

                row.push(baseRate);
            }
            data.push(row);
        }

        return data;
    }

    /**
     * Generate geographic risk data
     */
    generateGeographicData() {
        return [
            { country: 'Nigeria', code: 'NG', risk: 87, transactions: 234, fraud: 203 },
            { country: 'Thailand', code: 'TH', risk: 72, transactions: 456, fraud: 328 },
            { country: 'Philippines', code: 'PH', risk: 64, transactions: 389, fraud: 249 },
            { country: 'Vietnam', code: 'VN', risk: 51, transactions: 278, fraud: 142 },
            { country: 'Indonesia', code: 'ID', risk: 43, transactions: 312, fraud: 134 },
            { country: 'Malaysia', code: 'MY', risk: 38, transactions: 198, fraud: 75 },
            { country: 'Singapore', code: 'SG', risk: 22, transactions: 445, fraud: 98 },
            { country: 'United States', code: 'US', risk: 18, transactions: 1247, fraud: 224 }
        ];
    }

    /**
     * Generate temporal risk data (7 days × 24 hours)
     */
    generateTemporalData() {
        const data = [];
        for (let day = 0; day < 7; day++) {
            const dayData = [];
            for (let hour = 0; hour < 24; hour++) {
                let risk = Math.random() * 40 + 10;
                // Higher risk during night hours (2 AM - 5 AM)
                if (hour >= 2 && hour <= 5) {
                    risk += 35;
                }
                // Higher risk on weekends
                if (day === 0 || day === 6) {
                    risk += 10;
                }
                dayData.push(Math.min(risk, 95));
            }
            data.push(dayData);
        }
        return data;
    }

    /**
     * Generate hotspot data
     */
    generateHotspotData() {
        return [
            {
                id: 'HS-001',
                severity: 'critical',
                title: 'Critical Hotspot',
                location: 'Lagos, Nigeria',
                timeWindow: '2:00 AM - 5:00 AM UTC',
                transactionType: 'High-value electronics',
                fraudRate: 67,
                fraudCount: 23,
                totalCount: 34,
                totalValue: 487500,
                risk: 94
            },
            {
                id: 'HS-002',
                severity: 'warning',
                title: 'High Risk Zone',
                location: 'Bangkok, Thailand',
                timeWindow: 'Card testing pattern',
                transactionType: 'Multiple small amounts',
                fraudRate: 45,
                fraudCount: 89,
                totalCount: 198,
                totalValue: 12450,
                risk: 78
            },
            {
                id: 'HS-003',
                severity: 'elevated',
                title: 'Emerging Pattern',
                location: 'Manila, Philippines',
                timeWindow: 'After-hours (10 PM - 2 AM)',
                transactionType: 'Jewelry & luxury goods',
                fraudRate: 38,
                fraudCount: 15,
                totalCount: 39,
                totalValue: 87300,
                risk: 62
            }
        ];
    }

    /**
     * Get dimension labels based on type
     */
    getDimensionLabels(dimension) {
        switch (dimension) {
            case 'hour':
                return Array.from({ length: 24 }, (_, i) => `${i}:00`);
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
     * Get dimension size
     */
    getDimensionSize(dimension) {
        const sizes = {
            'hour': 24,
            'day': 7,
            'country': 8,
            'merchant': 6,
            'amount': 6,
            'risk': 5,
            'channel': 4,
            'device': 3
        };
        return sizes[dimension] || 5;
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
     * Get risk badge class
     */
    getRiskBadgeClass(value) {
        if (value > 70) return 'badge-critical';
        if (value > 50) return 'badge-warning';
        if (value > 30) return 'badge-elevated';
        return 'badge-info';
    }

    /**
     * Get hotspot icon
     */
    getHotspotIcon(severity) {
        const icons = {
            'critical': 'fa-fire',
            'warning': 'fa-exclamation-triangle',
            'elevated': 'fa-chart-line'
        };
        return icons[severity] || 'fa-exclamation-circle';
    }

    /**
     * Get hotspot color
     */
    getHotspotColor(severity) {
        const colors = {
            'critical': 'danger',
            'warning': 'warning',
            'elevated': 'warning'
        };
        return colors[severity] || 'secondary';
    }

    /**
     * Get hotspot button class
     */
    getHotspotButtonClass(severity) {
        const classes = {
            'critical': 'danger',
            'warning': 'warning',
            'elevated': 'outline'
        };
        return classes[severity] || 'outline';
    }

    /**
     * Get hotspot action icon
     */
    getHotspotActionIcon(severity) {
        const icons = {
            'critical': 'fa-ban',
            'warning': 'fa-flag',
            'elevated': 'fa-search'
        };
        return icons[severity] || 'fa-info-circle';
    }

    /**
     * Get hotspot action text
     */
    getHotspotActionText(severity) {
        const texts = {
            'critical': 'Block Region Temporarily',
            'warning': 'Flag for Investigation',
            'elevated': 'Analyze Pattern'
        };
        return texts[severity] || 'View Details';
    }

    /**
     * Truncate long labels
     */
    truncateLabel(label) {
        if (label.length > 8) {
            return label.substring(0, 6) + '..';
        }
        return label;
    }

    /**
     * Handle heatmap cell click
     */
    onCellClick(x, y, value) {
        this.app?.showNotification(`Drilling down: ${x} × ${y} - Risk: ${value.toFixed(1)}%`, 'info');
        // In production: open detailed view or filter other visualizations
    }

    /**
     * Handle temporal cell click
     */
    onTemporalClick(day, hour, value) {
        const dayNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        this.app?.showNotification(`${dayNames[day]} ${hour}:00 - Risk: ${value.toFixed(1)}%`, 'info');
    }

    /**
     * Handle hotspot action
     */
    onHotspotAction(hotspotId, severity) {
        const actions = {
            'critical': 'Block Region Temporarily',
            'warning': 'Flag for Investigation',
            'elevated': 'Analyze Pattern'
        };
        this.app?.showNotification(`${actions[severity]} initiated for ${hotspotId}`, 'success');
    }

    /**
     * Refresh heatmap data
     */
    refresh() {
        this.loadSampleData();
        this.render();
        this.app?.showNotification('Heatmap data refreshed', 'success');
        this.updateLastRefreshTime();
    }

    /**
     * Export heatmap data to CSV
     */
    exportData() {
        const csvContent = this.generateCSV();
        this.downloadCSV(csvContent, `fraud-heatmap-${Date.now()}.csv`);
        this.app?.showNotification('Heatmap data exported to CSV', 'success');
    }

    /**
     * Generate CSV content from heatmap data
     */
    generateCSV() {
        const xLabels = this.getDimensionLabels(this.currentConfig.dimensionX);
        const yLabels = this.getDimensionLabels(this.currentConfig.dimensionY);
        const heatmapData = this.data.heatmap;

        let csv = `${this.currentConfig.metric},${xLabels.join(',')}\n`;
        heatmapData.forEach((row, index) => {
            csv += `${yLabels[index]},${row.join(',')}\n`;
        });

        return csv;
    }

    /**
     * Download CSV file
     */
    downloadCSV(content, filename) {
        const blob = new Blob([content], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', filename);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    /**
     * Update last refresh time
     */
    updateLastRefreshTime() {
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
     * Set new data from API
     */
    setData(newData) {
        this.data = { ...this.data, ...newData };
        this.render();
    }

    /**
     * Get current configuration
     */
    getConfig() {
        return { ...this.currentConfig };
    }

    /**
     * Destroy module and clean up
     */
    destroy() {
        // Remove event listeners
        const configElements = ['heatmapDimensionX', 'heatmapDimensionY', 'heatmapMetric', 'heatmapTimeRange'];
        configElements.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.replaceWith(el.cloneNode(true));
            }
        });

        // Clear chart instances
        this.chartInstances = {};

        // Clear data
        this.data = {
            heatmap: [],
            geographic: [],
            temporal: [],
            hotspots: []
        };
    }
}

// Initialize global heatmap module instance when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Wait for app instance to be available
    if (window.app) {
        window.heatmapModule = new HeatmapModule(window.app);
    } else {
        // Fallback: create standalone instance
        window.heatmapModule = new HeatmapModule(null);
    }
});