<?php

    session_start();
    include("connection.php");
    include("functions.php");
    $user_data = check_login($conn);
    if(!isset($user_data)){
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }
        //check if the user is logged in with the right credentials
        if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
            // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
            header("HTTP/1.1 404 Not Found");
            include('404.php');
            exit();
        }
       // $name = $_SESSION['staff_name'];
       $name = $_SESSION['real_name'];
    
    
    if($_GET){
        //import database
        include("../connection.php");
        $id=$_GET["id"];
        $result001= $conn->query("select * from staffs_db where staff_id='$id';");
        $email=($result001->fetch_assoc())["email"];
        $sql= $conn->query("UPDATE staffs_db SET status='Not active' where email='$email';");
        header("location: ../staff_index.php");
        exit();
    }


?>