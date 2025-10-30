<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Add Journal Entry</h1>
  </section>

  <section class="content">
    <form action="insert_journal.php" method="POST">
      <div class="box box-primary">
        <div class="box-body">
          <div class="form-group">
            <label>Date</label>
            <input type="date" name="entry_date" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" required></textarea>
          </div>

          <div class="form-group">
            <label>Debit Account</label>
            <input type="text" name="debit_account" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Credit Account</label>
            <input type="text" name="credit_account" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Amount</label>
            <input type="number" name="amount" class="form-control" step="0.01" required>
          </div>

          <button type="submit" class="btn btn-success">Add Entry</button>
        </div>
      </div>
    </form>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
