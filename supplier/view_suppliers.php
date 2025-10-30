<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php'); ?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Supplier List</h1>
    </section>

    <section class="content">
        <div class="box box-primary">
            <div class="box-body">
                <table id="suppliersTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Supplier Name</th>
                            <th>Phone</th>
                            <th>Company</th>
                            <th>Opening Balance</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM suppliers ORDER BY id DESC";
                        $result = mysqli_query($conn, $query);

                        while($row = mysqli_fetch_assoc($result)){
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['supplier_name'] . "</td>";
                            echo "<td>" . $row['phone'] . "</td>";
                            echo "<td>" . $row['company_name'] . "</td>";
                            echo "<td>" . number_format($row['opening_balance'], 2) . "</td>";
                            echo "<td>" . ($row['status'] == 1 ? 'Active' : 'Inactive') . "</td>";
                            echo "<td>
                                    <a href='edit_supplier.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                    <a href='delete_supplier.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure?')\">Delete</a>
                                  </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<?php include('../includes/footer.php'); ?>

<!-- DataTables Script -->
<script>
$(document).ready(function(){
    $('#suppliersTable').DataTable();
});
</script>
