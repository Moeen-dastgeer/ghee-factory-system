<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Balance Sheet</h1>
  </section>

  <section class="content">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Account</th>
          <th>Debit</th>
          <th>Credit</th>
          <th>Balance</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $accounts = [];
        $q = "SELECT debit_account AS acc FROM journal_entries
              UNION 
              SELECT credit_account AS acc FROM journal_entries";
        $res = mysqli_query($conn, $q);

        while($r = mysqli_fetch_assoc($res)) {
          $acc = $r['acc'];

          $debit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) AS total FROM journal_entries WHERE debit_account = '$acc'"))['total'] ?? 0;
          $credit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) AS total FROM journal_entries WHERE credit_account = '$acc'"))['total'] ?? 0;
          $balance = $debit - $credit;

          echo "<tr>
                  <td>$acc</td>
                  <td>$debit</td>
                  <td>$credit</td>
                  <td style='color:" . ($balance >= 0 ? 'green' : 'red') . "'>$balance</td>
                </tr>";
        }
        ?>
      </tbody>
    </table>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
