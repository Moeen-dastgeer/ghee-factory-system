<?php include('../includes/db.php');

$production_date = $_POST['production_date'];
$raw_material_used = $_POST['raw_material_used'];
$quantity_produced = $_POST['quantity_produced'];
$unit_cost = $_POST['unit_cost'];
$wastage = $_POST['wastage'];
$remarks = $_POST['remarks'];

if(empty($wastage)) $wastage = 0;

$query = "INSERT INTO production (production_date, raw_material_used, quantity_produced, unit_cost, wastage, remarks)
          VALUES ('$production_date', '$raw_material_used', '$quantity_produced', '$unit_cost', '$wastage', '$remarks')";

$result = mysqli_query($conn, $query);

if($result){
    echo "<script>alert('Production record saved'); window.location.href='view_production.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
