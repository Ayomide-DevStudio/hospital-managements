<?php
if (isset($_GET['id'])) {
    $payment_id = $_GET['id'];

    // Ensure the ID is safe to use in a query
    $payment_id = mysqli_real_escape_string($conn, $payment_id);

    // Delete the record from the database
    $query = "DELETE FROM payment_records WHERE payment_id = '$payment_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        // Redirect back to the page with a success message
        echo "<script>alert('Record deleted successfully!');</script>";
        echo "<script>window.location.href='make.php';</script>";
    } else {
        // Redirect back to the page with an error message
        echo "<script>alert('Error deleting record! Please try again.');</script>";
        echo "<script>window.location.href='make.php';</script>";
    }
} else {
    // Redirect if no ID is set
    header("Location: make.php");
    exit();
}


?>
