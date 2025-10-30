<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>
<?php include('../includes/db.php');

if ($_SESSION['role'] != 'admin') {
  echo "<script>alert('Access denied'); window.location.href='../dashboard.php';</script>";
  exit;
}

$id = $_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $id"));
?>

<div class="content-wrapper">
  <section class="content-header">
    <h1>Edit User</h1>
  </section>

  <section class="content">
    <form action="update_user.php" method="POST">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">

      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" class="form-control" value="<?= $row['username'] ?>" required>
      </div>

      <div class="form-group">
        <label>Role</label>
        <select name="role" class="form-control">
          <option value="admin" <?= $row['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
          <option value="accountant" <?= $row['role'] == 'accountant' ? 'selected' : '' ?>>Accountant</option>
        </select>
      </div>

      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="1" <?= $row['status'] == 1 ? 'selected' : '' ?>>Active</option>
          <option value="0" <?= $row['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
        </select>
      </div>

      <div class="form-group">
        <label>Change Password (optional)</label>
        <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep existing">
      </div>

      <button type="submit" class="btn btn-primary">Update User</button>
    </form>
  </section>
</div>

<?php include('../includes/footer.php'); ?>
