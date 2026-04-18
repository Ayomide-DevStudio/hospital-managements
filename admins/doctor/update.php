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

  include("connection.php");
  include("functions.php");



if ($_GET){
    $pe = $_GET['pe'];
    $id = $_GET['idy'];
    $date = $_GET['date'];
     if($_GET['idy'] && isset($_GET['idy'])){
        date_default_timezone_set('Africa/Lagos');
        $today = date('Y-m-d');
        $check = $conn->query("SELECT status FROM schedules WHERE patient_email = '$pe' AND schedule_id = '$id'");
        $status = $check->fetch_assoc()['status'];
        if ($status == 'completed'){
            $msg = "Oops sorry cannot reschedule this appointment, Appointment is completed...";
             
             echo "<script>alert(' $msg');</script>";
             echo "<script>window.location.href='schedule.php';</script>";
                exit; 
        }else{
            $update = $conn->query("UPDATE schedules SET date_chosen_by_patient = '$date' WHERE patient_email = '$pe' AND schedule_id = '$id'");
            if ($update){
                $msg = "Your Appointment($id) has been rescheduled to $date.";
    
                $zend = $conn->query( "INSERT INTO  `user_notifications` (email,message,notification_date, is_read) VALUES('$pe','$msg','$today','Unread')");
                
    
                if ($zend){
                    echo "<script>alert('Appointment has been rescheduled!');</script>";
                    echo "<script>window.location.href='schedule.php';</script>";
                    exit; 
                }
            }
        }
      
    }
}
?>