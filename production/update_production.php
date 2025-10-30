<?php include('../includes/db.php');

$id = $_POST['id'];
$production_date = $_POST['production_date'];
$raw_material_used = $_POST['raw_material_used'];
$quantity_produced = $_POST['quantity_produced'];
$unit_cost = $_POST['unit_cost'];
$wastage = $_POST['wastage'];
$remarks = $_POST['remarks'];

$query = "UPDATE production SET 
          production_date = '$production_date',
          raw_material_used = '$raw_material_used',
          quantity_produced = '$quantity_produced',
          unit_cost = '$unit_cost',
          wastage = '$wastage',
          remarks = '$remarks'
          WHERE id = $id";

$result = mysqli_query($conn, $query);

if($result){
    echo "<script>alert('Production record updated'); window.location.href='view_production.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
