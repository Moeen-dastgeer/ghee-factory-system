<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Inventory Stock Report</h1>
  </section>

  <section class="content">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Item</th>
          <th>Qty</th>
          <th>Unit</th>
          <th>Min Alert</th>
          <th>Last Updated</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM inventory ORDER BY item_name");
        while($r = mysqli_fetch_assoc($res)){
          $alert = ($r['quantity'] < $r['min_stock_alert']) ? ' style="color:red;font-weight:bold;"' : '';
          echo "<tr>
                  <td>{$r['item_name']}</td>
                  <td$alert>{$r['quantity']}</td>
                  <td>{$r['unit']}</td>
                  <td>{$r['min_stock_alert']}</td>
                  <td>{$r['last_updated']}</td>
                </tr>";
        }
        ?>
      </tbody>
    </table>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
