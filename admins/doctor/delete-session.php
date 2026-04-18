<?php

    session_start();

     //check if the user is logged in with the right credentials
  if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Doctor') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

    $name = $_SESSION['real_name'];
    
    if($_GET){
        //import database
        include("connection.php");
        $id=$_GET["id"];
        
        $_SESSION['msg'] = "";
        //$result001= $database->query("select * from schedule where scheduleid=$id;");
        //$email=($result001->fetch_assoc())["docemail"];
        $completed = $conn->query("SELECT status FROM schedules WHERE schedule_id='$scheduleid' AND patient_email = '$pe' ");
        $Dstatus = $completed->fetch_assoc()['status'];
        if ($Dstatus == 'completed'){
            $msh = "<script> alert('Appointment has been completed and no changes can be made !')</script>";
        } else{
        $sql= $conn->query("delete from schedules where schedule_id='$id' && status != 'completed'");
        if (!$sql){
            $msg = "<script>alert('Couldnt delete appointment....Appointment is still valid');</script>";
            //$_SESSION['msg'] = $msg;
            header("LOCATION: schedule.php?status=".urldecode($msg));
            exit();
        }
        //$sql= $database->query("delete from doctor where docemail='$email';");
        //print_r($email);
        header("location: schedule.php");
        $msg = "Your Appointment($scheduleid) has been declined, contact your doctor to select when to re-schedule.";

        $send = "INSERT INTO  `user_notifications` (email,message,notification_date, is_read) VALUES('$pe','$msg','$today','Unread')";
        $zend = mysqli_query($conn, $send);

        if ($queryz){
            echo "<script>alert('Appointment confirmed!');</script>";
            echo "<script>window.location.href='schedule.php';</script>";
            exit; 
        }
        }
    }


?>