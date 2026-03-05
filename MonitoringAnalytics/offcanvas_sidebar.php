<!-- OFFCANVAS SIDEBAR -->
<div class="offcanvas offcanvas-start" tabindex="+1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="sidebarMenuLabel">Navigation</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body bg-light" style="overflow-y: auto; padding: 1rem;">
    <h6 class="text-uppercase text-muted mb-3">Main</h6>
    <a href="taking_order.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-shopping-cart me-2"></i> Taking Order</a>
    <a href="sales_reports.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-chart-line me-2"></i> Sales Reports</a>
    <a href="index.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-home me-2"></i> Dashboard</a>
    
    <a href="items.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-box me-2"></i> Items</a>
    <a href="purchases.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-truck me-2"></i> Purchases</a>
    <a href="Delivery.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-truck-loading me-2"></i> Delivery</a>
    <a href="DeliveryReport.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-file-invoice me-2"></i> Delivery Report</a>
    
    <a href="purchase_reports.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-chart-bar me-2"></i> Purchase Reports</a>
    <a href="SIReport.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-balance-scale me-2"></i> SI Report</a>

    <h6 class="text-uppercase text-muted mb-3 mt-4">Setup</h6>
    <a href="categories.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-tags me-2"></i> Categories</a>
    <a href="modifiers.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-sliders-h me-2"></i> Modifiers</a>
    <a href="shifts.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-clock me-2"></i> Shifts</a>
    <a href="roles.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-user-shield me-2"></i> Roles</a>
    <a href="users.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-users me-2"></i> Users</a>
      <a href="login_attempts.php" class="d-block py-2 text-decoration-none text-dark"><i class="fas fa-users me-2"></i> LAM</a>
  </div>
</div>
<!-- Custom CSS to shrink sidebar -->
<style>
  .offcanvas-start {
    width: 200px !important;
  }

  .offcanvas-body {
    padding: 0.5rem !important;
  }

  .offcanvas-body h6,
  .offcanvas-body a {
    font-size: 0.82rem !important;
  }

  .offcanvas-body a i {
    font-size: 0.85rem !important;
  }

  /* Optional: Reduce spacing between items */
  .offcanvas-body a {
    padding: 0.35rem 0.5rem !important;
  }
</style>

