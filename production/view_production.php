<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Production Records</h1>
  </section>

  <section class="content">
    <div class="box box-primary">
      <div class="box-body">
        <table id="prodTable" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Date</th>
              <th>Raw Material</th>
              <th>Qty</th>
              <th>Unit Cost</th>
              <th>Wastage</th>
              <th>Remarks</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM production ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($res)){
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['production_date']}</td>
                      <td>{$row['raw_material_used']}</td>
                      <td>{$row['quantity_produced']}</td>
                      <td>{$row['unit_cost']}</td>
                      <td>{$row['wastage']}</td>
                      <td>{$row['remarks']}</td>
                      <td>
                        <a href='edit_production.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='delete_production.php?id={$row['id']}' onclick=\"return confirm('Are you sure?')\" class='btn btn-danger btn-sm'>Delete</a>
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
  $('#prodTable').DataTable();
});
</script>
