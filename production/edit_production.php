<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<?php
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM production WHERE id = $id");
$row = mysqli_fetch_assoc($res);
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Edit Production Entry</h1>
  </section>

  <section class="content">
    <form action="update_production.php" method="POST">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
      <div class="box box-primary">
        <div class="box-body">

          <div class="form-group">
            <label>Production Date</label>
            <input type="date" name="production_date" class="form-control" value="<?php echo $row['production_date']; ?>" required>
          </div>

          <div class="form-group">
            <label>Raw Material Used</label>
            <textarea name="raw_material_used" class="form-control" required><?php echo $row['raw_material_used']; ?></textarea>
          </div>

          <div class="form-group">
            <label>Quantity Produced</label>
            <input type="number" name="quantity_produced" class="form-control" step="0.01" value="<?php echo $row['quantity_produced']; ?>">
          </div>

          <div class="form-group">
            <label>Unit Cost</label>
            <input type="number" name="unit_cost" class="form-control" step="0.01" value="<?php echo $row['unit_cost']; ?>">
          </div>

          <div class="form-group">
            <label>Wastage</label>
            <input type="number" name="wastage" class="form-control" step="0.01" value="<?php echo $row['wastage']; ?>">
          </div>

          <div class="form-group">
            <label>Remarks</label>
            <textarea name="remarks" class="form-control"><?php echo $row['remarks']; ?></textarea>
          </div>

          <button type="submit" class="btn btn-primary">Update Production</button>
        </div>
      </div>
    </form>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
