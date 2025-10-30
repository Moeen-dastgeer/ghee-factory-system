<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Purchase Records</h1>
  </section>

  <section class="content">
    <div class="box box-primary">
      <div class="box-body">
        <table id="purchaseTable" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Date</th>
              <th>Supplier</th>
              <th>Item</th>
              <th>Qty</th>
              <th>Unit Price</th>
              <th>Total</th>
              <th>Status</th>
              <th>Paid</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT p.*, s.supplier_name FROM purchases p 
                    JOIN suppliers s ON p.supplier_id = s.id 
                    ORDER BY p.id DESC";
            $res = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($res)){
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['purchase_date']}</td>
                      <td>{$row['supplier_name']}</td>
                      <td>{$row['item_name']}</td>
                      <td>{$row['quantity']}</td>
                      <td>{$row['unit_price']}</td>
                      <td>{$row['total_price']}</td>
                      <td>{$row['payment_status']}</td>
                      <td>{$row['paid_amount']}</td>
                      <td>
                      <a href='purchase_invoice.php?id={$row['id']}' class='btn btn-sm btn-info'>Invoice</a>
                        <a href='delete_purchase.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure?')\">Delete</a>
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
  $('#purchaseTable').DataTable();
});
</script>
