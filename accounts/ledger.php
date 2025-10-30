<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Ledger Report</h1>
  </section>

  <section class="content">
    <form method="GET" class="form-inline mb-3">
      <label>Account Name:</label>
      <input type="text" name="account" class="form-control mx-2" required>
      <button type="submit" class="btn btn-primary">View Ledger</button>
    </form>

    <?php
    if (isset($_GET['account'])) {
      $account = $_GET['account'];
      echo "<h4>Ledger for: <strong>$account</strong></h4>";

      $query = "SELECT * FROM journal_entries 
                WHERE debit_account = '$account' OR credit_account = '$account'
                ORDER BY entry_date ASC";
      $res = mysqli_query($conn, $query);

      $balance = 0;

      echo "<table class='table table-bordered table-striped'>
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Description</th>
                  <th>Debit</th>
                  <th>Credit</th>
                  <th>Balance</th>
                </tr>
              </thead><tbody>";

      while($row = mysqli_fetch_assoc($res)){
        $debit = ($row['debit_account'] == $account) ? $row['amount'] : 0;
        $credit = ($row['credit_account'] == $account) ? $row['amount'] : 0;

        $balance += ($debit - $credit);

        echo "<tr>
                <td>{$row['entry_date']}</td>
                <td>{$row['description']}</td>
                <td>" . ($debit ? $debit : '-') . "</td>
                <td>" . ($credit ? $credit : '-') . "</td>
                <td>$balance</td>
              </tr>";
      }

      echo "</tbody></table>";
    }
    ?>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
