<?php

    session_start();
    

    //check if the user is logged in with the right credentials
    if ((!isset($_SESSION['is_logged_in_patient'])) && ($_SESSION['is_logged_in_patient'] !== TRUE) && (!isset($_SESSION['fname'])) && (!isset($_SESSION['lname']))) {
       //admin not logged in redirect to the 404 page
       header("HTTP/1.1 404 Not Found");
       include('404.php');
       exit();
   }
       $fname = $_SESSION['fname'];
       $lname = $_SESSION['lname'];
       $email = $_SESSION['is_logged_in_patient'];

    //import database
    // include("connection.php");
    // $sqlmain= "select * from patients where email=?";
    // $stmt = $conn->prepare($sqlmain);
    // $stmt->bind_param("s",$useremail);
    // $stmt->execute();
    // $userrow = $stmt->get_result();
    // $userfetch=$userrow->fetch_assoc();
    // $userid= $userfetch["email"];
    // $username=$userfetch["fname"];

    
    if($_GET){
        //import database
        include("connection.php");
        $id=$_GET["id"];
        $sqlmain= "SELECT * FROM profile_uploads WHERE email=?";
        $stmt = $conn->prepare($sqlmain);
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $result001 = $stmt->get_result();
        $email=($result001->fetch_assoc())["email"];

        $sqlmain= "DELETE FROM profile_uploads WHERE email=?;";
        $stmt = $conn->prepare($sqlmain);
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();


        $sqlmain= "DELETE FROM patients WHERE email=?;";
        $stmt = $conn->prepare($sqlmain);
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();

        
        header("location: index.php");
    }


?>