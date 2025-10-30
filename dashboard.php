<?php include('session_check.php'); ?>
<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>
<?php include('includes/db.php'); ?>

<div class="content-wrapper">
  <section class="content-header">
    <h1 class="text-center mb-4">
      Welcome, <?php echo $_SESSION['username']; ?> 👋
    </h1>
    <h5 class="text-center text-muted">You are logged in as <strong><?php echo ucfirst($_SESSION['role']); ?></strong></h5>
  </section>

  <section class="content">
    <div class="row">
      <!-- Total Users -->
      <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box bg-info">
          <span class="info-box-icon"><i class="fas fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Users</span>
            <span class="info-box-number">
              <?php
              $u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE status = 1"));
              echo $u['total'];
              ?>
            </span>
          </div>
        </div>
      </div>

      <!-- Total Sales -->
      <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box bg-success">
          <span class="info-box-icon"><i class="fas fa-dollar-sign"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Sales</span>
            <span class="info-box-number">
              <?php
              $s = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_price) AS total FROM sales"));
              echo 'Rs. ' . number_format($s['total'] ?? 0, 2);
              ?>
            </span>
          </div>
        </div>
      </div>

      <!-- Total Purchases -->
      <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box bg-warning">
          <span class="info-box-icon"><i class="fas fa-shopping-cart"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Total Purchases</span>
            <span class="info-box-number">
              <?php
              $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_price) AS total FROM purchases"));
              echo 'Rs. ' . number_format($p['total'] ?? 0, 2);
              ?>
            </span>
          </div>
        </div>
      </div>

      <!-- Total Expenses -->
      <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box bg-danger">
          <span class="info-box-icon"><i class="fas fa-receipt"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Expenses</span>
            <span class="info-box-number">
              <?php
              $e = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) AS total FROM expenses"));
              echo 'Rs. ' . number_format($e['total'] ?? 0, 2);
              ?>
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Optional message or announcement -->
    <div class="card mt-4">
      <div class="card-body text-center">
        <h4>📊 Ghee Factory Management System</h4>
        <p class="text-muted">Stay on top of your production, sales and accounts.</p>
      </div>
    </div>
  </section>
</div>

<?php include('includes/footer.php'); ?>
