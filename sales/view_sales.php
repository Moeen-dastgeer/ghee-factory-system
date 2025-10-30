<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Sales Records</h1>
  </section>

  <section class="content">
    <div class="box box-primary">
      <div class="box-body">
        <table id="salesTable" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Date</th>
              <th>Customer</th>
              <th>Item</th>
              <th>Qty</th>
              <th>Total</th>
              <th>Paid</th>
              <th>Type</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT s.*, c.customer_name FROM sales s 
                    LEFT JOIN customers c ON s.customer_id = c.id 
                    ORDER BY s.id DESC";
            $res = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($res)){
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['sale_date']}</td>
                      <td>{$row['customer_name']}</td>
                      <td>{$row['item_name']}</td>
                      <td>{$row['quantity']}</td>
                      <td>{$row['total_price']}</td>
                      <td>{$row['received_amount']}</td>
                      <td>{$row['payment_type']}</td>
                      <td>
                        <a href='edit_sale.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                        <a href='sale_invoice.php?id={$row['id']}' class='btn btn-sm btn-info'>Invoice</a>
                        <a href='delete_sale.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Delete this sale?')\">Delete</a>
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
  $('#salesTable').DataTable();
});
</script>
