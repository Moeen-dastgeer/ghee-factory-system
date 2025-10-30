<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Add New Expense</h1>
  </section>

  <section class="content">
    <form action="insert_expense.php" method="POST">
      <div class="box box-primary">
        <div class="box-body">

          <div class="form-group">
            <label>Date</label>
            <input type="date" name="expense_date" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Category</label>
            <select name="category" class="form-control" required>
              <option value="">Select Category</option>
              <option>Electricity</option>
              <option>Gas</option>
              <option>Labor</option>
              <option>Transport</option>
              <option>Maintenance</option>
              <option>Miscellaneous</option>
            </select>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" required></textarea>
          </div>

          <div class="form-group">
            <label>Amount</label>
            <input type="number" name="amount" class="form-control" step="0.01" required>
          </div>

          <button type="submit" class="btn btn-success">Save Expense</button>
        </div>
      </div>
    </form>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
