<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php');

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM expenses WHERE id = $id");
$row = mysqli_fetch_assoc($res);
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Edit Expense</h1>
  </section>

  <section class="content">
    <form action="update_expense.php" method="POST">
      <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
      <div class="box box-primary">
        <div class="box-body">

          <div class="form-group">
            <label>Date</label>
            <input type="date" name="expense_date" class="form-control" value="<?php echo $row['expense_date']; ?>" required>
          </div>

          <div class="form-group">
            <label>Category</label>
            <select name="category" class="form-control" required>
              <?php
              $categories = ["Electricity","Gas","Labor","Transport","Maintenance","Miscellaneous"];
              foreach ($categories as $cat) {
                $selected = ($row['category'] == $cat) ? 'selected' : '';
                echo "<option value='$cat' $selected>$cat</option>";
              }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control"><?php echo $row['description']; ?></textarea>
          </div>

          <div class="form-group">
            <label>Amount</label>
            <input type="number" name="amount" class="form-control" step="0.01" value="<?php echo $row['amount']; ?>">
          </div>

          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </div>
    </form>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
