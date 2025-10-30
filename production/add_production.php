<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Add Production Entry</h1>
  </section>

  <section class="content">
    <form action="insert_production.php" method="POST">
      <div class="box box-primary">
        <div class="box-body">

          <div class="form-group">
            <label>Production Date</label>
            <input type="date" name="production_date" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Raw Material Used</label>
            <textarea name="raw_material_used" class="form-control" placeholder="e.g. 100L sunflower oil, 50kg packing material" required></textarea>
          </div>

          <div class="form-group">
            <label>Quantity Produced (kg or L)</label>
            <input type="number" name="quantity_produced" class="form-control" step="0.01" required>
          </div>

          <div class="form-group">
            <label>Unit Cost</label>
            <input type="number" name="unit_cost" class="form-control" step="0.01" required>
          </div>

          <div class="form-group">
            <label>Wastage (kg/L)</label>
            <input type="number" name="wastage" class="form-control" step="0.01">
          </div>

          <div class="form-group">
            <label>Remarks</label>
            <textarea name="remarks" class="form-control"></textarea>
          </div>

          <button type="submit" class="btn btn-success">Save Production</button>
        </div>
      </div>
    </form>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
