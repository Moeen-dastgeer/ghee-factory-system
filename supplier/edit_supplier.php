<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<?php
// ID چیک کریں
if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid Request'); window.location.href='view_suppliers.php';</script>";
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM suppliers WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) != 1) {
    echo "<script>alert('Supplier not found'); window.location.href='view_suppliers.php';</script>";
    exit;
}

$row = mysqli_fetch_assoc($result);
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Edit Supplier</h1>
    </section>

    <section class="content">
        <form action="update_supplier.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <div class="box box-primary">
                <div class="box-body">

                    <div class="form-group">
                        <label>Supplier Name</label>
                        <input type="text" name="supplier_name" class="form-control" required value="<?php echo $row['supplier_name']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo $row['phone']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control"><?php echo $row['address']; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Company Name</label>
                        <input type="text" name="company_name" class="form-control" value="<?php echo $row['company_name']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Bank Details</label>
                        <textarea name="bank_details" class="form-control"><?php echo $row['bank_details']; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Opening Balance</label>
                        <input type="number" name="opening_balance" class="form-control" step="0.01" value="<?php echo $row['opening_balance']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1" <?php if ($row['status'] == 1) echo 'selected'; ?>>Active</option>
                            <option value="0" <?php if ($row['status'] == 0) echo 'selected'; ?>>Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Supplier</button>

                </div>
            </div>
        </form>
    </section>
</div>

<?php include('../includes/footer.php'); ?>
