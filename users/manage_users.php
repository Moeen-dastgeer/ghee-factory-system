<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php');

if ($_SESSION['role'] != 'admin') {
  echo "<script>alert('Access denied'); window.location.href='../dashboard.php';</script>";
  exit;
}
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Manage Users</h1>
  </section>

  <section class="content">
    <form action="insert_user.php" method="POST" class="mb-4">
      <div class="row">
        <div class="col-md-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="col-md-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="col-md-2">
          <select name="role" class="form-control" required>
            <option value="accountant">Accountant</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="col-md-2">
          <button class="btn btn-success">Add User</button>
        </div>
      </div>
    </form>

    <table class="table table-bordered table-striped">
      <thead>
        <tr>
        <th>#</th>
        <th>Username</th>
        <th>Role</th>
        <th>Status</th>
        <th>Created</th>
        <th>Last Login</th>
        <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($res)){
          echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['username']}</td>
                <td>{$row['role']}</td>
                <td>" . ($row['status'] ? 'Active' : 'Inactive') . "</td>
                <td>{$row['created_at']}</td>
                <td>" . ($row['last_login'] ?? 'Never') . "</td>
                <td>
                  <a href='edit_user.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                  <a href='delete_user.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure?')\">Deactivate</a>
                </td>
                </tr>";
        }
        ?>
      </tbody>
    </table>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
