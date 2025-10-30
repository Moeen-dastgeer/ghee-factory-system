<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>All Journal Entries</h1>
  </section>

  <section class="content">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Date</th>
          <th>Description</th>
          <th>Debit</th>
          <th>Credit</th>
          <th>Amount</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM journal_entries ORDER BY entry_date DESC");
        while($row = mysqli_fetch_assoc($res)){
          echo "<tr>
                  <td>{$row['entry_date']}</td>
                  <td>{$row['description']}</td>
                  <td>{$row['debit_account']}</td>
                  <td>{$row['credit_account']}</td>
                  <td>{$row['amount']}</td>
                </tr>";
        }
        ?>
      </tbody>
    </table>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
