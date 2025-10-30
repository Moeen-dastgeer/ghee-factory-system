<?php
$base = '/ghee_factory_system/';
@session_start(); 
?>

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="<?= $base ?>dashboard.php" class="brand-link">
    <span class="brand-text font-weight-light ml-3">Ghee Factory</span>
  </a>

  <div class="sidebar">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column">

        <li class="nav-item">
          <a href="<?= $base ?>dashboard.php" class="nav-link">
            <i class="nav-icon fas fa-home"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <li class="nav-header">Raw Material</li>
        <li class="nav-item">
          <a href="<?= $base ?>supplier/add_supplier.php" class="nav-link"><p>Add Supplier</p></a>
        </li>
        <li class="nav-item">
          <a href="<?= $base ?>supplier/view_suppliers.php" class="nav-link"><p>View Suppliers</p></a>
        </li>
        <li class="nav-item">
          <a href="<?= $base ?>purchase/add_purchase.php" class="nav-link"><p>Add Purchase</p></a>
        </li>
        <li class="nav-item">
          <a href="<?= $base ?>purchase/view_purchases.php" class="nav-link"><p>View Purchases</p></a>
        </li>

        <?php if ($_SESSION['role'] == 'admin') { ?>
          <li class="nav-header">Production</li>
          <li class="nav-item">
            <a href="<?= $base ?>production/add_production.php" class="nav-link"><p>Add Production</p></a>
          </li>
          <li class="nav-item">
            <a href="<?= $base ?>production/view_production.php" class="nav-link"><p>View Production</p></a>
          </li>

          <li class="nav-header">Inventory</li>
          <li class="nav-item">
            <a href="<?= $base ?>inventory/add_inventory.php" class="nav-link"><p>Add Inventory</p></a>
          </li>
          <li class="nav-item">
            <a href="<?= $base ?>inventory/view_inventory.php" class="nav-link"><p>View Inventory</p></a>
          </li>
        <?php } ?>

        <li class="nav-header">Sales</li>
        <li class="nav-item">
          <a href="<?= $base ?>sales/add_sale.php" class="nav-link"><p>Add Sale</p></a>
        </li>
        <li class="nav-item">
          <a href="<?= $base ?>sales/view_sales.php" class="nav-link"><p>View Sales</p></a>
        </li>

        <li class="nav-header">Expenses</li>
        <li class="nav-item">
          <a href="<?= $base ?>expenses/add_expense.php" class="nav-link"><p>Add Expense</p></a>
        </li>
        <li class="nav-item">
          <a href="<?= $base ?>expenses/view_expenses.php" class="nav-link"><p>View Expenses</p></a>
        </li>

        <li class="nav-header">Accounting</li>
        <li class="nav-item">
          <a href="<?= $base ?>accounts/add_journal.php" class="nav-link"><p>Add Journal Entry</p></a>
        </li>
        <li class="nav-item">
          <a href="<?= $base ?>accounts/view_journals.php" class="nav-link"><p>View Journal Entries</p></a>
        </li>
        <li class="nav-item">
          <a href="<?= $base ?>accounts/ledger.php" class="nav-link"><p>Ledger</p></a>
        </li>
        <li class="nav-item">
          <a href="<?= $base ?>accounts/balance_sheet.php" class="nav-link"><p>Balance Sheet</p></a>
        </li>

        <li class="nav-header">Reports</li>
        <li class="nav-item">
          <a href="<?= $base ?>reports/reports.php" class="nav-link"><p>View Reports</p></a>
        </li>
        <?php if ($_SESSION['role'] == 'admin') { ?>
            <li class="nav-header">Admin</li>
            <li class="nav-item">
              <a href="<?= $base ?>users/manage_users.php" class="nav-link">
                <i class="fas fa-users"></i>
                <p>User Management</p>
              </a>
            </li>
        <?php } ?>


        <li class="nav-item">
          <a href="<?= $base ?>logout.php" class="nav-link">
            <i class="fas fa-sign-out-alt"></i>
            <p>Logout</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>

<div class="content-wrapper">
