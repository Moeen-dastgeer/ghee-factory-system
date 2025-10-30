<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Add Raw Material Purchase</h1>
  </section>

  <section class="content">
    <form action="insert_purchase.php" method="POST">
      <div class="box box-primary">
        <div class="box-body">

          <div class="form-group">
            <label>Purchase Date</label>
            <input type="date" name="purchase_date" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Supplier</label>
            <select name="supplier_id" class="form-control" required>
              <option value="">Select Supplier</option>
              <?php
              $res = mysqli_query($conn, "SELECT id, supplier_name FROM suppliers WHERE status=1 ORDER BY supplier_name");
              while($sup = mysqli_fetch_assoc($res)){
                echo "<option value='".$sup['id']."'>".$sup['supplier_name']."</option>";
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
            <input type="number" name="total_price" class="form-control" step="0.01" readonly>
          </div>

          <div class="form-group">
            <label>Payment Status</label>
            <select name="payment_status" class="form-control">
              <option value="Paid">Paid</option>
              <option value="Partial">Partial</option>
              <option value="Unpaid">Unpaid</option>
            </select>
          </div>

          <div class="form-group">
            <label>Paid Amount</label>
            <input type="number" name="paid_amount" class="form-control" step="0.01">
          </div>

          <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" class="form-control"></textarea>
          </div>

          <button type="submit" class="btn btn-success">Save Purchase</button>
        </div>
      </div>
    </form>
  </section>
</div>

<?php include('../includes/footer.php'); ?>

<script>
  // Auto-calculate total price
  document.querySelector('input[name="unit_price"]').addEventListener('input', calculateTotal);
  document.querySelector('input[name="quantity"]').addEventListener('input', calculateTotal);

  function calculateTotal() {
    let qty = parseFloat(document.querySelector('input[name="quantity"]').value) || 0;
    let price = parseFloat(document.querySelector('input[name="unit_price"]').value) || 0;
    document.querySelector('input[name="total_price"]').value = (qty * price).toFixed(2);
  }
</script>
