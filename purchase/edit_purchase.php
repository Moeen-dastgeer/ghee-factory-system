<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<?php
if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid Request'); window.location.href='view_purchases.php';</script>";
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM purchases WHERE id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Edit Purchase</h1>
  </section>

  <section class="content">
    <form action="update_purchase.php" method="POST">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
      <div class="box box-primary">
        <div class="box-body">

          <div class="form-group">
            <label>Purchase Date</label>
            <input type="date" name="purchase_date" class="form-control" value="<?php echo $row['purchase_date']; ?>" required>
          </div>

          <div class="form-group">
            <label>Supplier</label>
            <select name="supplier_id" class="form-control" required>
              <?php
              $res = mysqli_query($conn, "SELECT id, supplier_name FROM suppliers WHERE status=1");
              while ($sup = mysqli_fetch_assoc($res)) {
                $selected = ($sup['id'] == $row['supplier_id']) ? 'selected' : '';
                echo "<option value='{$sup['id']}' $selected>{$sup['supplier_name']}</option>";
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
            <input type="number" name="quantity" class="form-control" step="0.01" value="<?php echo $row['quantity']; ?>" required>
          </div>

          <div class="form-group">
            <label>Unit Price</label>
            <input type="number" name="unit_price" class="form-control" step="0.01" value="<?php echo $row['unit_price']; ?>" required>
          </div>

          <div class="form-group">
            <label>Total Price</label>
            <input type="number" name="total_price" class="form-control" step="0.01" value="<?php echo $row['total_price']; ?>" readonly>
          </div>

          <div class="form-group">
            <label>Payment Status</label>
            <select name="payment_status" class="form-control">
              <option value="Paid" <?php if ($row['payment_status'] == 'Paid') echo 'selected'; ?>>Paid</option>
              <option value="Partial" <?php if ($row['payment_status'] == 'Partial') echo 'selected'; ?>>Partial</option>
              <option value="Unpaid" <?php if ($row['payment_status'] == 'Unpaid') echo 'selected'; ?>>Unpaid</option>
            </select>
          </div>

          <div class="form-group">
            <label>Paid Amount</label>
            <input type="number" name="paid_amount" class="form-control" step="0.01" value="<?php echo $row['paid_amount']; ?>">
          </div>

          <div class="form-group">
            <label>Notes</label>
            <textarea name="notes" class="form-control"><?php echo $row['notes']; ?></textarea>
          </div>

          <button type="submit" class="btn btn-primary">Update Purchase</button>
        </div>
      </div>
    </form>
  </section>
</div>

<?php include('../includes/footer.php'); ?>

<script>
  document.querySelector('input[name="unit_price"]').addEventListener('input', calculateTotal);
  document.querySelector('input[name="quantity"]').addEventListener('input', calculateTotal);

  function calculateTotal() {
    let qty = parseFloat(document.querySelector('input[name="quantity"]').value) || 0;
    let price = parseFloat(document.querySelector('input[name="unit_price"]').value) || 0;
    document.querySelector('input[name="total_price"]').value = (qty * price).toFixed(2);
  }
</script>
