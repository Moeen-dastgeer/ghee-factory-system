<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php');

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM inventory WHERE id = $id");
$row = mysqli_fetch_assoc($res);
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Edit Inventory Item</h1>
  </section>

  <section class="content">
    <form action="update_inventory.php" method="POST">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
      <div class="box box-primary">
        <div class="box-body">

          <div class="form-group">
            <label>Item Name</label>
            <input type="text" name="item_name" class="form-control" value="<?php echo $row['item_name']; ?>" required>
          </div>

          <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" step="0.01" value="<?php echo $row['quantity']; ?>" required>
          </div>

          <div class="form-group">
            <label>Unit</label>
            <input type="text" name="unit" class="form-control" value="<?php echo $row['unit']; ?>">
          </div>

          <div class="form-group">
            <label>Minimum Stock Alert</label>
            <input type="number" name="min_stock_alert" class="form-control" step="0.01" value="<?php echo $row['min_stock_alert']; ?>">
          </div>

          <button type="submit" class="btn btn-primary">Update Item</button>
        </div>
      </div>
    </form>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
