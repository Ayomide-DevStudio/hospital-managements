<?php

    session_start();
    if (!isset($_SESSION['logged_in']) && $_SESSION['logged_in'] !== TRUE && !isset($_SESSION['staff_id']) && $_SESSION['name']!== $name) {
        //admin not logged in redirect to the 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }
    
    
    
    if($_GET){
        //import database
        include("connection.php");
        $id=$_GET["id"];
        $result001= $conn->query("SELECT * FROM doctors WHERE doctor_name='$name';");
        $email=($result001->fetch_assoc())["email"];
        // $sql= $conn->query("delete from webuser where email='$email';");
        $sql= $conn->query("DELETE FROM doctors WHERE doctor_name='$name';");
        //print_r($email);
        header("LOCATION: doctors.php");
    }


?>