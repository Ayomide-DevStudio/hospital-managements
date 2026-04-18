<?php 
include_once("connection.php");
include_once("functions.php");
sleep(2);


if (!isset($_SESSION['logged_in']) && $_SESSION['logged_in'] !== TRUE && !isset($_SESSION['staff_id']) && $_SESSION['name']!== $name) {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}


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
    <title>View Patients</title>
    <link rel="stylesheet" href="font-awesome-4.7.0/css/font-awesome.min.">
</head>
<body>
<a href="admin_welcome.php">&times;</a>
    <h2>View Patients</h2>
    <table border ="1">
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Address</th>
            <th>Admission Date</th>
        </tr>
        <?php
        //retrieve from source

        $query = "SELECT id, name, age, gender, address, admission_date FROM hospital";

        $result = mysqli_query($conn, $query);


        if (mysqli_num_rows($result) > 0){
            while ($row = mysqli_fetch_assoc($result)){
                echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['age']}</td>
            <td>{$row['gender']}</td>
            <td>{$row['address']}</td>
            <td>{$row['admission_date']}</td>
        
            </tr>";

            }
            
        }
        
        ?>

    </table>
    
</body>
</html>