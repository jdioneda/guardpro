/**
 * FraudGuard Pro Enterprise Suite - Sidebar Navigation Module
 * Multi-Page Application (MPA) with Full URL Navigation Support
 * 
 * @author Quantech AI Engineering
 * @version 3.2.1
 * @license Proprietary - Quantech International
 * @file SidebarModule.js
 * @path /public/js/SidebarModule.js
 * @dependencies Bootstrap 5.3+, Font Awesome 6.5+
 */

class SidebarModule {
    constructor(appInstance) {
        this.app = appInstance;
        this.baseUrl = 'https://ai.quantech.international';
        this.menuStructure = this.getMenuStructure();
        this.containerId = 'sidebarMenu';
        this.currentPage = this.getCurrentPage();
        this.init();
    }

    /**
     * Initialize the sidebar module
     */
    init() {
        this.render();
        this.bindEventListeners();
        this.updateLastUpdateTime();
    }

    /**
     * Get current page from URL
     */
    getCurrentPage() {
        const path = window.location.pathname;
        const fileName = path.substring(path.lastIndexOf('/') + 1);
        
        // Map filenames to page IDs
        const pageMap = {
            'dashboard.php': 'alerts',
            'realtimechecks.html': 'alerts',
            'riskheatmap.html': 'risk-heatmap',
            'systemhealth.html': 'system-health',
            'activeCases.html': 'active-cases',
            'caseHistory.html': 'case-history',
            'rulesEngine.html': 'rules-engine',
            'auditLogs.html': 'audit-logs',
            'compliance.html': 'compliance-reports',
            'search.html': 'transaction-search',
            'batch.html': 'batch-processing',
            'behavioral.html': 'behavioral-analysis',
            'network.html': 'network-analysis',
            'thresholds.html': 'threshold-config',
            'watchlists.html': 'watchlists',
            'whitelists.html': 'whitelists',
            'users.html': 'user-management',
            'permissions.html': 'permissions',
            'system.html': 'system-config',
            'api.html': 'api-integration',
            'retention.html': 'data-retention',
            'help.html': 'help-center',
            'docs.html': 'documentation',
            'training.html': 'training',
            'contact.html': 'contact-support',
            'releases.html': 'release-notes',
            'profile.html': 'profile',
            'settings.html': 'settings'
        };
        
        return pageMap[fileName] || 'alerts';
    }

    /**
     * Get complete menu structure with full URLs
     */
    getMenuStructure() {
        return [
            {
                section: 'Monitoring & Analytics',
                items: [
                    { 
                        id: 'dashboard', 
                        icon: 'fa-tachometer-alt', 
                        label: 'Executive Dashboard', 
                        url: `${this.baseUrl}/dashboard.php`,
                        active: true
                    },
              
                    
                    { 
                        id: 'alerts', 
                        icon: 'fa-bell', 
                        label: 'Real-time Alerts', 
                        url: `${this.baseUrl}/frontend/MonitoringAnalytics/realtimechecks.html`,
                        badge: { text: '3', class: 'bg-danger' }
                    },
                    { 
                        id: 'risk-heatmap', 
                        icon: 'fa-fire', 
                        label: 'Risk Heatmap', 
                        url: `${this.baseUrl}/frontend/MonitoringAnalytics/riskheatmap.html`
                    },
                    { 
                        id: 'system-health', 
                        icon: 'fa-heartbeat', 
                        label: 'System Health Monitor', 
                        url: `${this.baseUrl}/frontend/MonitoringAnalytics/systemhealth.html`
                    }
                ]
            },
            {
                section: 'Case Management',
                items: [
                    { 
                        id: 'active-cases', 
                        icon: 'fa-tasks', 
                        label: 'Active Cases', 
                        url: `${this.baseUrl}/frontend/CaseManagement/activeCases.html`,
                        badge: { text: '12', class: 'bg-warning text-dark' }
                    },
                    { 
                        id: 'case-history', 
                        icon: 'fa-history', 
                        label: 'Case History', 
                        url: `${this.baseUrl}/frontend/CaseManagement/caseHistory.html`
                    },
                    { 
                        id: 'templates', 
                        icon: 'fa-clipboard-list', 
                        label: 'Investigation Templates', 
                        url: `${this.baseUrl}/frontend/CaseManagement/templates.html`
                    },
                    { 
                        id: 'workflow-automation', 
                        icon: 'fa-robot', 
                        label: 'Workflow Automation', 
                        url: `${this.baseUrl}/frontend/CaseManagement/automation.html`
                    }
                ]
            },
            {
                section: 'Transaction Analysis',
                items: [
                    { 
                        id: 'transaction-search', 
                        icon: 'fa-search', 
                        label: 'Advanced Transaction Search', 
                        url: `${this.baseUrl}/frontend/TransactionAnalysis/search.html`
                    },
                    { 
                        id: 'batch-processing', 
                        icon: 'fa-file-csv', 
                        label: 'Batch Processing', 
                        url: `${this.baseUrl}/frontend/TransactionAnalysis/batch.html`
                    },
                    { 
                        id: 'behavioral-analysis', 
                        icon: 'fa-project-diagram', 
                        label: 'Behavioral Pattern Analysis', 
                        url: `${this.baseUrl}/frontend/TransactionAnalysis/behavioral.html`
                    },
                    { 
                        id: 'network-analysis', 
                        icon: 'fa-sitemap', 
                        label: 'Entity Network Analysis', 
                        url: `${this.baseUrl}/frontend/TransactionAnalysis/network.html`
                    }
                ]
            },
            {
                section: 'Rules & Configuration',
                items: [
                    { 
                        id: 'rules-engine', 
                        icon: 'fa-brain', 
                        label: 'Fraud Rules Engine', 
                        url: `${this.baseUrl}/frontend/Configuration/rulesEngine.html`
                    },
                    { 
                        id: 'risk-models', 
                        icon: 'fa-chart-line', 
                        label: 'Risk Models', 
                        url: `${this.baseUrl}/frontend/Configuration/riskModels.html`
                    },
                    { 
                        id: 'threshold-config', 
                        icon: 'fa-sliders-h', 
                        label: 'Threshold Configuration', 
                        url: `${this.baseUrl}/frontend/Configuration/thresholds.html`
                    },
                    { 
                        id: 'watchlists', 
                        icon: 'fa-list', 
                        label: 'Watchlists & Blacklists', 
                        url: `${this.baseUrl}/frontend/Configuration/watchlists.html`
                    },
                    { 
                        id: 'whitelists', 
                        icon: 'fa-check-circle', 
                        label: 'Merchant Whitelists', 
                        url: `${this.baseUrl}/frontend/Configuration/whitelists.html`
                    }
                ]
            },
            {
                section: 'Reporting & Compliance',
                items: [
                    { 
                        id: 'risk-reports', 
                        icon: 'fa-file-alt', 
                        label: 'Risk Reports', 
                        url: `${this.baseUrl}/frontend/Reporting/riskReports.html`
                    },
                    { 
                        id: 'audit-logs', 
                        icon: 'fa-clipboard-check', 
                        label: 'Audit Trail Logs', 
                        url: `${this.baseUrl}/frontend/Reporting/auditLogs.html`
                    },
                    { 
                        id: 'compliance-reports', 
                        icon: 'fa-balance-scale', 
                        label: 'Regulatory Compliance', 
                        url: `${this.baseUrl}/frontend/Reporting/compliance.html`,
                        subtitle: 'FFIEC, PCI DSS, GDPR'
                    },
                    { 
                        id: 'briefings', 
                        icon: 'fa-chart-bar', 
                        label: 'Executive Briefings', 
                        url: `${this.baseUrl}/frontend/Reporting/briefings.html`
                    },
                    { 
                        id: 'export', 
                        icon: 'fa-download', 
                        label: 'Data Export Center', 
                        url: `${this.baseUrl}/frontend/Reporting/export.html`
                    }
                ]
            },
            {
                section: 'Administration',
                items: [
                    { 
                        id: 'user-management', 
                        icon: 'fa-users', 
                        label: 'User Management', 
                        url: `${this.baseUrl}/frontend/Admin/users.html`
                    },
                    { 
                        id: 'permissions', 
                        icon: 'fa-user-shield', 
                        label: 'Role-Based Permissions', 
                        url: `${this.baseUrl}/frontend/Admin/permissions.html`
                    },
                    { 
                        id: 'system-config', 
                        icon: 'fa-cog', 
                        label: 'System Configuration', 
                        url: `${this.baseUrl}/frontend/Admin/system.html`
                    },
                    { 
                        id: 'api-integration', 
                        icon: 'fa-code', 
                        label: 'API Integration Hub', 
                        url: `${this.baseUrl}/frontend/Admin/api.html`
                    },
                    { 
                        id: 'data-retention', 
                        icon: 'fa-archive', 
                        label: 'Data Retention Policies', 
                        url: `${this.baseUrl}/frontend/Admin/retention.html`
                    }
                ]
            },
            {
                section: 'Support & Resources',
                items: [
                    { 
                        id: 'help-center', 
                        icon: 'fa-question-circle', 
                        label: 'Help Center', 
                        url: `${this.baseUrl}/frontend/Support/help.html`
                    },
                    { 
                        id: 'documentation', 
                        icon: 'fa-book', 
                        label: 'User Documentation', 
                        url: `${this.baseUrl}/frontend/Support/docs.html`
                    },
                    { 
                        id: 'training', 
                        icon: 'fa-video', 
                        label: 'Training Resources', 
                        url: `${this.baseUrl}/frontend/Support/training.html`
                    },
                    { 
                        id: 'contact-support', 
                        icon: 'fa-headset', 
                        label: 'Contact Support', 
                        url: `${this.baseUrl}/frontend/Support/contact.html`
                    },
                    { 
                        id: 'release-notes', 
                        icon: 'fa-sync-alt', 
                        label: 'Release Notes', 
                        url: `${this.baseUrl}/frontend/Support/releases.html`
                    }
                ]
            },
            {
                section: 'Account',
                isAccountSection: true,
                items: [
                    { 
                        id: 'profile', 
                        icon: 'fa-user', 
                        label: 'My Profile', 
                        url: `${this.baseUrl}/frontend/Account/profile.html`
                    },
                    { 
                        id: 'settings', 
                        icon: 'fa-cog', 
                        label: 'Account Settings', 
                        url: `${this.baseUrl}/frontend/Account/settings.html`
                    },
                    { 
                        id: 'logout', 
                        icon: 'fa-sign-out-alt', 
                        label: 'Logout', 
                        url: `${this.baseUrl}/logout.php`,
                        class: 'text-danger',
                        isLogout: true
                    }
                ]
            }
        ];
    }

    /**
     * Render the sidebar HTML
     */
    render() {
        const container = document.getElementById(this.containerId);
        if (!container) {
            console.error('Sidebar container not found:', this.containerId);
            return;
        }

        container.innerHTML = `
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="sidebarMenuLabel">
                    <i class="fas fa-shield-alt me-2"></i>FraudGuard Pro Navigation
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                ${this.renderMenuSections()}
                ${this.renderFooter()}
            </div>
        `;

        this.setActiveMenuItem();
    }

    /**
     * Render all menu sections
     */
    renderMenuSections() {
        return this.menuStructure.map(section => `
            <div class="menu-section ${section.isAccountSection ? 'mt-3' : ''}">
                ${section.section}
            </div>
            <div class="list-group list-group-flush ${section.isAccountSection ? 'mb-4' : ''}">
                ${section.items.map(item => this.renderMenuItem(item, section.isAccountSection)).join('')}
            </div>
        `).join('');
    }

    /**
     * Render individual menu item with full URL
     */
    renderMenuItem(item, isAccountSection) {
        const activeClass = item.id === this.currentPage ? 'active' : '';
        const customClass = item.class || '';
        const badgeHtml = item.badge ? `<span class="badge ${item.badge.class} ms-2">${item.badge.text}</span>` : '';
        const subtitleHtml = item.subtitle ? `<small class="d-block mt-1 text-muted">${item.subtitle}</small>` : '';
        const targetAttr = item.isLogout ? '' : 'target="_self"';
        const idAttr = item.isLogout ? 'id="logoutBtn"' : '';

        return `
            <a href="${item.url}" class="list-group-item ${activeClass} ${customClass}" ${targetAttr} ${idAttr}>
                <i class="fas ${item.icon}"></i> ${item.label}
                ${badgeHtml}
                ${subtitleHtml}
            </a>
        `;
    }

    /**
     * Render sidebar footer
     */
    renderFooter() {
        const currentTime = new Date().toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });

        return `
            <div class="menu-footer">
                <div class="mb-2">
                    <strong>FraudGuard Pro v3.2.1</strong><br>
                    Quantech AI Architecture
                </div>
                <div class="version">
                    <i class="fas fa-shield-alt me-1"></i> SOC 2 Type II | ISO 27001:2022
                </div>
                <div class="mt-2 pt-2 border-top">
                    <span class="status-dot"></span> All systems operational
                    <div class="mt-1">
                        <small><i class="fas fa-clock me-1"></i> Last updated: <span id="lastUpdate">${currentTime}</span></small>
                    </div>
                </div>
            </div>
        `;
    }

    /**
     * Bind event listeners for menu navigation
     */
    bindEventListeners() {
        // Handle external page links (close sidebar on mobile after click)
        document.querySelectorAll('.list-group-item:not(#logoutBtn)').forEach(item => {
            item.addEventListener('click', (e) => {
                // Close sidebar on mobile after navigation
                this.closeSidebarOnMobile();
            });
        });

        // Logout handler with confirmation
        document.getElementById('logoutBtn')?.addEventListener('click', (e) => {
            e.preventDefault();
            this.handleLogout();
        });
    }

    /**
     * Close sidebar on mobile devices
     */
    closeSidebarOnMobile() {
        const sidebar = document.getElementById(this.containerId);
        if (sidebar) {
            const bsOffcanvas = bootstrap.Offcanvas.getInstance(sidebar);
            if (bsOffcanvas) {
                bsOffcanvas.hide();
            }
        }
    }

    /**
     * Set active menu item based on current URL
     */
    setActiveMenuItem() {
        // Remove active class from all items
        document.querySelectorAll('.list-group-item').forEach(el => {
            el.classList.remove('active');
        });
        
        // Add active class to current page
        const currentPageItems = document.querySelectorAll(`.list-group-item`);
        currentPageItems.forEach(item => {
            const href = item.getAttribute('href');
            if (href && (href.includes(this.currentPage) || this.isCurrentPage(href))) {
                item.classList.add('active');
            }
        });
    }

    /**
     * Check if URL matches current page
     */
    isCurrentPage(url) {
        const path = window.location.pathname;
        return url.includes(path) || path.includes(url.substring(url.lastIndexOf('/')));
    }

    /**
     * Handle logout action
     */
    handleLogout() {
        if (confirm('Are you sure you want to log out?')) {
            if (this.app && typeof this.app.showNotification === 'function') {
                this.app.showNotification('You have been logged out', 'info');
            }
            // Redirect to logout
            window.location.href = `${this.baseUrl}/logout.php`;
        }
    }

    /**
     * Update the last updated timestamp
     */
    updateLastUpdateTime() {
        setInterval(() => {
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
        }, 1000);
    }

    /**
     * Update badge count for a menu item
     */
    updateBadge(itemId, count, badgeClass = 'bg-danger') {
        const menuItem = Array.from(document.querySelectorAll('.list-group-item')).find(item => {
            const href = item.getAttribute('href');
            return href && href.includes(itemId);
        });
        
        if (menuItem) {
            let badge = menuItem.querySelector('.badge');
            if (count > 0) {
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = `badge ${badgeClass} ms-2`;
                    menuItem.appendChild(badge);
                }
                badge.textContent = count.toString();
                badge.className = `badge ${badgeClass} ms-2`;
            } else if (badge) {
                badge.remove();
            }
        }
    }

    /**
     * Get menu item by ID
     */
    getMenuItemById(itemId) {
        for (const section of this.menuStructure) {
            const item = section.items.find(i => i.id === itemId);
            if (item) return item;
        }
        return null;
    }

    /**
     * Update menu item URL dynamically
     */
    updateMenuItemUrl(itemId, newUrl) {
        const item = this.getMenuItemById(itemId);
        if (item) {
            item.url = newUrl;
            this.render();
            this.bindEventListeners();
        }
    }

    /**
     * Destroy module and clean up
     */
    destroy() {
        const container = document.getElementById(this.containerId);
        if (container) {
            container.innerHTML = '';
        }
    }
}

// Initialize global sidebar module instance when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Wait for app instance to be available
    if (window.app) {
        window.sidebarModule = new SidebarModule(window.app);
    } else {
        // Fallback: create standalone instance
        window.sidebarModule = new SidebarModule(null);
    }
});