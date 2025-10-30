<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>All Expenses</h1>
  </section>

  <section class="content">
    <div class="box box-primary">
      <div class="box-body">
        <table id="expenseTable" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Date</th>
              <th>Category</th>
              <th>Description</th>
              <th>Amount</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM expenses ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($res)){
              echo "<tr>
                      <td>{$row['id']}</td>
                      <td>{$row['expense_date']}</td>
                      <td>{$row['category']}</td>
                      <td>{$row['description']}</td>
                      <td>{$row['amount']}</td>
                      <td>
                        <a href='edit_expense.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                        <a href='delete_expense.php?id={$row['id']}' onclick=\"return confirm('Are you sure?')\" class='btn btn-sm btn-danger'>Delete</a>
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
  $('#expenseTable').DataTable();
});
</script>
