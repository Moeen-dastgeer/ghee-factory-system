<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Add New Supplier</h1>
    </section>

    <section class="content">
        <form action="insert_supplier.php" method="POST">
            <div class="box box-primary">
                <div class="box-body">

                    <div class="form-group">
                        <label>Supplier Name</label>
                        <input type="text" name="supplier_name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Company Name</label>
                        <input type="text" name="company_name" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Bank Details</label>
                        <textarea name="bank_details" class="form-control"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Opening Balance</label>
                        <input type="number" name="opening_balance" class="form-control" step="0.01">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Add Supplier</button>

                </div>
            </div>
        </form>
    </section>
</div>

<?php include('../includes/footer.php'); ?>
