<?php include('../includes/db.php'); ?>

<?php
if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid Invoice'); window.history.back();</script>";
    exit;
}

$id = $_GET['id'];
$query = "SELECT p.*, s.supplier_name, s.phone, s.address, s.company_name 
          FROM purchases p 
          JOIN suppliers s ON p.supplier_id = s.id 
          WHERE p.id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) != 1) {
    echo "<script>alert('Purchase not found'); window.history.back();</script>";
    exit;
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Purchase Invoice</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    .invoice-box {
      max-width: 800px;
      margin: auto;
      padding: 30px;
      border: 1px solid #eee;
    }
    .invoice-box table {
      width: 100%;
    }
    .text-right {
      text-align: right;
    }
    @media print {
      .no-print {
        display: none;
      }
    }
  </style>
</head>
<body>

<div class="invoice-box">
  <h2 class="text-center">Purchase Invoice</h2>
  <hr>

  <div class="row">
    <div class="col-sm-6">
      <h5>Supplier Info:</h5>
      <p>
        <strong><?php echo $row['supplier_name']; ?></strong><br>
        <?php echo $row['company_name']; ?><br>
        <?php echo $row['phone']; ?><br>
        <?php echo $row['address']; ?>
      </p>
    </div>
    <div class="col-sm-6 text-right">
      <h5>Invoice Info:</h5>
      <p>
        Invoice #: <?php echo $row['id']; ?><br>
        Date: <?php echo $row['purchase_date']; ?><br>
        Status: <?php echo $row['payment_status']; ?>
      </p>
    </div>
  </div>

  <table class="table table-bordered mt-4">
    <thead>
      <tr>
        <th>Item</th>
        <th>Qty</th>
        <th>Unit Price</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><?php echo $row['item_name']; ?></td>
        <td><?php echo $row['quantity']; ?></td>
        <td><?php echo $row['unit_price']; ?></td>
        <td><?php echo $row['total_price']; ?></td>
      </tr>
    </tbody>
  </table>

  <div class="row">
    <div class="col-sm-6">
      <h6>Notes:</h6>
      <p><?php echo $row['notes']; ?></p>
    </div>
    <div class="col-sm-6 text-right">
      <h5>Payment:</h5>
      <p>
        Total: <strong><?php echo number_format($row['total_price'],2); ?></strong><br>
        Paid: <strong><?php echo number_format($row['paid_amount'],2); ?></strong><br>
        Balance: <strong><?php echo number_format($row['total_price'] - $row['paid_amount'],2); ?></strong>
      </p>
    </div>
  </div>

  <div class="text-center mt-4">
    <button class="btn btn-primary no-print" onclick="window.print()">Print Invoice</button>
    <a href="view_purchases.php" class="btn btn-secondary no-print">Back</a>
  </div>
</div>

</body>
</html>
