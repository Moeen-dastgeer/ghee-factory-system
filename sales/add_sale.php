<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Add Sale</h1>
  </section>

  <section class="content">
    <form action="insert_sale.php" method="POST">
      <div class="box box-primary">
        <div class="box-body">

          <div class="form-group">
            <label>Sale Date</label>
            <input type="date" name="sale_date" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Customer</label>
            <select name="customer_id" class="form-control" required>
              <option value="">Select Customer</option>
              <?php
              $res = mysqli_query($conn, "SELECT id, customer_name FROM customers ORDER BY customer_name");
              while($row = mysqli_fetch_assoc($res)){
                echo "<option value='{$row['id']}'>{$row['customer_name']}</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label>Item Name</label>
            <input type="text" name="item_name" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" step="0.01" required>
          </div>

          <div class="form-group">
            <label>Unit Price</label>
            <input type="number" name="unit_price" class="form-control" step="0.01" required>
          </div>

          <div class="form-group">
            <label>Total Price</label>
            <input type="number" name="total_price" class="form-control" readonly>
          </div>

          <div class="form-group">
            <label>Payment Type</label>
            <select name="payment_type" class="form-control">
              <option value="Cash">Cash</option>
              <option value="Credit">Credit</option>
            </select>
          </div>

          <div class="form-group">
            <label>Received Amount</label>
            <input type="number" name="received_amount" class="form-control" step="0.01">
          </div>

          <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" class="form-control"></textarea>
          </div>

          <button type="submit" class="btn btn-success">Save Sale</button>

        </div>
      </div>
    </form>
  </section>
</div>

<?php include('../includes/footer.php'); ?>

<script>
document.querySelector('input[name="quantity"]').addEventListener('input', calcTotal);
document.querySelector('input[name="unit_price"]').addEventListener('input', calcTotal);

function calcTotal() {
  let qty = parseFloat(document.querySelector('input[name="quantity"]').value) || 0;
  let price = parseFloat(document.querySelector('input[name="unit_price"]').value) || 0;
  document.querySelector('input[name="total_price"]').value = (qty * price).toFixed(2);
}
</script>
