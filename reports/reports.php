<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Reports</h1>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-md-3">
        <a href="sales_report.php" class="btn btn-block btn-info">Sales Report</a>
      </div>
      <div class="col-md-3">
        <a href="purchase_report.php" class="btn btn-block btn-primary">Purchase Report</a>
      </div>
      <div class="col-md-3">
        <a href="expense_report.php" class="btn btn-block btn-warning">Expense Report</a>
      </div>
      <div class="col-md-3">
        <a href="stock_report.php" class="btn btn-block btn-secondary">Stock Report</a>
      </div>
      <div class="col-md-3 mt-3">
        <a href="profit_loss.php" class="btn btn-block btn-success">Profit & Loss</a>
      </div>
    </div>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
