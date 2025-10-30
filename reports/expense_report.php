<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Expense Report</h1>
  </section>

  <section class="content">
    <form method="GET" class="form-inline mb-3">
      <label>From: </label>
      <input type="date" name="from" class="form-control mx-2" required>
      <label>To: </label>
      <input type="date" name="to" class="form-control mx-2" required>
      <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Date</th>
          <th>Category</th>
          <th>Description</th>
          <th>Amount</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (isset($_GET['from']) && isset($_GET['to'])) {
          $from = $_GET['from'];
          $to = $_GET['to'];
          $q = "SELECT * FROM expenses WHERE expense_date BETWEEN '$from' AND '$to'";
          $res = mysqli_query($conn, $q);
          $total = 0;
          while($r = mysqli_fetch_assoc($res)){
            echo "<tr>
                    <td>{$r['expense_date']}</td>
                    <td>{$r['category']}</td>
                    <td>{$r['description']}</td>
                    <td>{$r['amount']}</td>
                  </tr>";
            $total += $r['amount'];
          }
          echo "<tr style='font-weight:bold'>
                  <td colspan='3'>Total</td>
                  <td>$total</td>
                </tr>";
        }
        ?>
      </tbody>
    </table>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
