<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php');

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM sales WHERE id = $id");
$row = mysqli_fetch_assoc($res);
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Edit Sale</h1>
  </section>

  <section class="content">
    <form action="update_sale.php" method="POST">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
      <div class="box box-primary">
        <div class="box-body">

          <div class="form-group">
            <label>Sale Date</label>
            <input type="date" name="sale_date" class="form-control" value="<?php echo $row['sale_date']; ?>" required>
          </div>

          <div class="form-group">
            <label>Customer</label>
            <select name="customer_id" class="form-control" required>
              <?php
              $custs = mysqli_query($conn, "SELECT id, customer_name FROM customers");
              while($cust = mysqli_fetch_assoc($custs)){
                $sel = ($cust['id'] == $row['customer_id']) ? 'selected' : '';
                echo "<option value='{$cust['id']}' $sel>{$cust['customer_name']}</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label>Item Name</label>
            <input type="text" name="item_name" class="form-control" value="<?php echo $row['item_name']; ?>" required>
          </div>

          <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" step="0.01" value="<?php echo $row['quantity']; ?>">
          </div>

          <div class="form-group">
            <label>Unit Price</label>
            <input type="number" name="unit_price" class="form-control" step="0.01" value="<?php echo $row['unit_price']; ?>">
          </div>

          <div class="form-group">
            <label>Total Price</label>
            <input type="number" name="total_price" class="form-control" value="<?php echo $row['total_price']; ?>" readonly>
          </div>

          <div class="form-group">
            <label>Payment Type</label>
            <select name="payment_type" class="form-control">
              <option value="Cash" <?php if ($row['payment_type'] == 'Cash') echo 'selected'; ?>>Cash</option>
              <option value="Credit" <?php if ($row['payment_type'] == 'Credit') echo 'selected'; ?>>Credit</option>
            </select>
          </div>

          <div class="form-group">
            <label>Received Amount</label>
            <input type="number" name="received_amount" class="form-control" step="0.01" value="<?php echo $row['received_amount']; ?>">
          </div>

          <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" class="form-control"><?php echo $row['notes']; ?></textarea>
          </div>

          <button type="submit" class="btn btn-primary">Update Sale</button>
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
