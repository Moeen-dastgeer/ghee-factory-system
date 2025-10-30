<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Profit & Loss Report</h1>
  </section>

  <section class="content">
    <form method="GET" class="form-inline mb-3">
      <label>From: </label>
      <input type="date" name="from" class="form-control mx-2" required>
      <label>To: </label>
      <input type="date" name="to" class="form-control mx-2" required>
      <button type="submit" class="btn btn-primary">Calculate</button>
    </form>

    <?php
    if (isset($_GET['from']) && isset($_GET['to'])) {
      $from = $_GET['from'];
      $to = $_GET['to'];

      $sale = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_price) AS total_sale FROM sales WHERE sale_date BETWEEN '$from' AND '$to'"))['total_sale'];
      $purchase = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_price) AS total_purchase FROM purchases WHERE purchase_date BETWEEN '$from' AND '$to'"))['total_purchase'];
      $expense = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) AS total_expense FROM expenses WHERE expense_date BETWEEN '$from' AND '$to'"))['total_expense'];

      $sale = $sale ?? 0;
      $purchase = $purchase ?? 0;
      $expense = $expense ?? 0;
      $profit = $sale - ($purchase + $expense);

      echo "<div class='alert alert-info'>
              <strong>Total Sale:</strong> Rs. $sale<br>
              <strong>Total Purchase:</strong> Rs. $purchase<br>
              <strong>Total Expense:</strong> Rs. $expense<br>
              <strong>Profit/Loss:</strong> <span style='font-weight:bold;color:" . ($profit >= 0 ? 'green' : 'red') . "'>Rs. $profit</span>
            </div>";
    }
    ?>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
