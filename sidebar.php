<div class="sidebar">
    <h4 class="text-center py-3">🌐 Cosmic Panel</h4>
    <a href="dashboard.php"><i class="fas fa-home me-2"></i> Dashboard</a>

    <?php if ($role == 'inventory'): ?>
        <a href="add_purchase.php"><i class="fas fa-truck me-2"></i> Purchase</a>
        <a href="purchase_list.php"><i class="fas fa-truck me-2"></i> Purchase List</a>

    <?php elseif ($role == 'sales'): ?>
        <a href="quotation.php"><i class="fas fa-file-invoice me-2"></i> Quotation</a>
        <a href="invoice.php"><i class="fas fa-file-invoice-dollar me-2"></i> Invoice</a>
        <a href="clients.php"><i class="fas fa-users me-2"></i> Clients</a>

    <?php elseif ($role == 'admin'): ?>
        <a href="add_purchase.php"><i class="fas fa-truck me-2"></i> Purchase</a>
        <a href="purchase_list.php"><i class="fas fa-truck me-2"></i> Purchase List</a>
        <a href="inventory_finalize.php"><i class="fas fa-boxes me-2"></i> Inventory Finalize</a>
        <a href="quotation.php"><i class="fas fa-file-invoice me-2"></i> Quotation</a>
        <a href="invoice.php"><i class="fas fa-file-invoice-dollar me-2"></i> Invoice</a>
        <a href="products.php"><i class="fas fa-cube me-2"></i> Products</a>
        <a href="clients.php"><i class="fas fa-users me-2"></i> Clients</a>
        <a href="reports.php"><i class="fas fa-chart-bar me-2"></i> Reports</a>
        <a href="admin_users.php"><i class="fas fa-user-cog me-2"></i> User Control</a>
    <?php endif; ?>

    <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
</div>