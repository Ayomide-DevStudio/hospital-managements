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
 
    
    if($_GET){
        //import database
        include("connection.php");
        $id=$_GET["id"];
        //$result001= $database->query("select * from schedule where scheduleid=$id;");
        //$email=($result001->fetch_assoc())["docemail"];
        $sql=("DELETE FROM bookings_history WHERE schedule_id=?");
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();
        //$sql= $database->query("delete from doctor where docemail='$email';");
        //print_r($email);
        if (isset($sql) && ($sql)){
            echo '
                    <div id="popup1" class="overlay">
                            <div class="popup">
                            <center>
                            <br><br>
                                <h2>Deleted Successfully.</h2>
                                <a class="close" href="appointment.php">&times;</a>
                                <div class="content">
                                Your Appointment number  '.$id.' has been deleted successfully.<br>(NB: After deletion you cant retrive this details again. )<br><br>
                                    
                                </div>
                                <div style="display: flex;justify-content: center;">
                                
                                <a href="bookings.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font></button></a>
                                <br><br><br><br>
                                </div>
                            </center>
                    </div>
                    </div>
                    ';
        }
            echo "  <script>
                        setTimeout(function() {
                            window.location.href = 'bookings.php';
                        }, 25000);
                    </script>";
        header("location: bookings.php");
    }


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deleted</title>
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
</head>
<body>
    
</body>
</html>