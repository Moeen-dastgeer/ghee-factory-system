<?php include('../includes/db.php');

$id = $_GET['id'];
$query = "SELECT s.*, c.customer_name, c.phone, c.address FROM sales s 
          LEFT JOIN customers c ON s.customer_id = c.id 
          WHERE s.id = $id";
$res = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Sale Invoice</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; }
    .text-right { text-align: right; }
    @media print { .no-print { display: none; } }
  </style>
</head>
<body>

<div class="invoice-box">
  <h2 class="text-center">Sale Invoice</h2>
  <hr>

  <div class="row">
    <div class="col-sm-6">
      <strong>Customer:</strong><br>
      <?php echo $row['customer_name']; ?><br>
      <?php echo $row['phone']; ?><br>
      <?php echo $row['address']; ?>
    </div>
    <div class="col-sm-6 text-right">
      <strong>Invoice #:</strong> <?php echo $row['id']; ?><br>
      <strong>Date:</strong> <?php echo $row['sale_date']; ?><br>
      <strong>Payment:</strong> <?php echo $row['payment_type']; ?>
    </div>
  </div>

  <table class="table table-bordered mt-4">
    <thead>
      <tr>
        <th>Item</th><th>Qty</th><th>Unit Price</th><th>Total</th>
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
      <strong>Notes:</strong><br>
      <?php echo $row['notes']; ?>
    </div>
    <div class="col-sm-6 text-right">
      <strong>Received:</strong> <?php echo $row['received_amount']; ?><br>
      <strong>Balance:</strong> <?php echo number_format($row['total_price'] - $row['received_amount'],2); ?>
    </div>
  </div>

  <div class="text-center mt-4">
    <button class="btn btn-primary no-print" onclick="window.print()">Print</button>
    <a href="view_sales.php" class="btn btn-secondary no-print">Back</a>
  </div>
</div>

</body>
</html>
