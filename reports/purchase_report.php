<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Purchase Report</h1>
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
          <th>Supplier</th>
          <th>Item</th>
          <th>Qty</th>
          <th>Total</th>
          <th>Paid</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (isset($_GET['from']) && isset($_GET['to'])) {
          $from = $_GET['from'];
          $to = $_GET['to'];
          $q = "SELECT p.*, s.supplier_name FROM purchases p
                JOIN suppliers s ON p.supplier_id = s.id
                WHERE p.purchase_date BETWEEN '$from' AND '$to'";
          $res = mysqli_query($conn, $q);
          $total = $paid = 0;
          while($r = mysqli_fetch_assoc($res)){
            echo "<tr>
                    <td>{$r['purchase_date']}</td>
                    <td>{$r['supplier_name']}</td>
                    <td>{$r['item_name']}</td>
                    <td>{$r['quantity']}</td>
                    <td>{$r['total_price']}</td>
                    <td>{$r['paid_amount']}</td>
                  </tr>";
            $total += $r['total_price'];
            $paid += $r['paid_amount'];
          }
          echo "<tr style='font-weight:bold'>
                  <td colspan='4'>Total</td>
                  <td>$total</td>
                  <td>$paid</td>
                </tr>";
        }
        ?>
      </tbody>
    </table>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
