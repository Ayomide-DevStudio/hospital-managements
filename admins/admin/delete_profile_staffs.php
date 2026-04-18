<?php 
session_start();
include("connection.php");


if (!isset($_SESSION['logged_in']) && $_SESSION['logged_in'] !== TRUE && !isset($_SESSION['staff_id']) && $_SESSION['name']!== $name) {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}


$name = $_SESSION['name'];

$query = "DELETE FROM staffs_db WHERE name = '$name' ";
if (mysqli_query($conn, $query)){
    echo "User  deleted successfully";
    session_destroy();
} else {
    echo  "Error deleting  user profile:" .mysqli_error($conn);
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesheet.css">
</head>
<body>
<button>DeLeTe</button>    


<body>