<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Add Inventory Item</h1>
  </section>

  <section class="content">
    <form action="insert_inventory.php" method="POST">
      <div class="box box-primary">
        <div class="box-body">
          <div class="form-group">
            <label>Item Name</label>
            <input type="text" name="item_name" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" step="0.01" required>
          </div>

          <div class="form-group">
            <label>Unit (kg/L/pcs)</label>
            <input type="text" name="unit" class="form-control">
          </div>

          <div class="form-group">
            <label>Minimum Stock Alert</label>
            <input type="number" name="min_stock_alert" class="form-control" step="0.01">
          </div>

          <button type="submit" class="btn btn-success">Save Item</button>
        </div>
      </div>
    </form>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
