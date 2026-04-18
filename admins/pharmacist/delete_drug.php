<?php
include 'connection.php';



$id = (int)$_GET['id'];
$sql = "DELETE FROM drug_inventory WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Drug deleted successfully! ');</script>";
    echo "<script>window.location.href='read.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);

?>
