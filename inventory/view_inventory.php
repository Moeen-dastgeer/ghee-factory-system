<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Inventory Stock</h1>
  </section>

  <section class="content">
    <div class="box box-primary">
      <div class="box-body">
        <table id="invTable" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Item</th>
              <th>Qty</th>
              <th>Unit</th>
              <th>Min Alert</th>
              <th>Last Updated</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM inventory ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($res)){
              $alert = ($row['quantity'] < $row['min_stock_alert']) ? ' style="color:red;font-weight:bold;"' : '';
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['item_name']}</td>
                      <td$alert>{$row['quantity']}</td>
                      <td>{$row['unit']}</td>
                      <td>{$row['min_stock_alert']}</td>
                      <td>{$row['last_updated']}</td>
                      <td>
                        <a href='edit_inventory.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='delete_inventory.php?id={$row['id']}' onclick=\"return confirm('Are you sure?')\" class='btn btn-danger btn-sm'>Delete</a>
                      </td>
                    </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>

<?php include('../includes/footer.php'); ?>

<script>
$(document).ready(function(){
  $('#invTable').DataTable();
});
</script>
