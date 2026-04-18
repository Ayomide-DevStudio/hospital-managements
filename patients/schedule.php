<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="400000">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/admin.css">
        
    <title>Schedule</title>
    <script>
        window.addEventListener('load', function(){
            console.log('Entire page is fully loaded');
            fetch('api.php?function=deleteAll')
            .then(response => response.text())
            .then(data => {
                console.log('Function executed:', data);
            })
            .catch(error=> console.error('Error:', error));
        //     setTimeout(function() {
        //     window.location.href = 'schedule.php';
        // }, 15000);
        });
    </script>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .status {
                font-family: Arial, sans-serif;
                font-size: 16px;
                margin-top: 10px;
            }

            .online {
                color: green;
                display: flex;
                align-items: center;
            }

            .online .tick {
                margin-right: 8px;
                color: green;
            }

            .offline {
                color: red;
            }
</style>
<style>
            @media screen and (max-width: 600px) {
                    .container {
                        width: calc(100% - 20px);
                    } 
                    body {
                        padding: 10px;
                    }
        
                }
    </style>
</head>
<body>
    <div class="container">
    <?php

    //learn from w3schools.com

    session_start();
                sleep(2);
    include("functions.php");

       //check if the user is logged in with the right credentials
       if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'Patient') {
        // If the user is not of type 'Patient', redirect to the 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }
    if ((!isset($_SESSION['is_logged_in_patient']))  || (!isset($_SESSION['fname'])) || (!isset($_SESSION['lname']))) {
        //admin not logged in redirect to the 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }
    $fname = trim($_SESSION['fname']);
    $lname = trim($_SESSION['lname']);
    $email = trim($_SESSION['is_logged_in_patient']);
    
    //function to generate schedule id
    function generateScheduleId($length = 5){
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890@';
        //store the id
        $randomID = "";
        //generate random characters and append them to string
        for ($i = 0; $i < $length; $i++){
            $randomID .= $characters[rand(0,strlen($characters) - 1)];
        }
        return $randomID;
    }
   

    //import database
    include("connection.php");
               
                
                     //maximum booking is 5
                    $max = "SELECT  COUNT(*) AS count FROM schedules WHERE patient_email = '$email'  ";
                    $max_query = mysqli_query($conn, $max);
                    if (mysqli_num_rows($max_query) > 0){
                        $maxi = mysqli_fetch_assoc($max_query);
                        if ($maxi['count'] >= 5){
                            echo "You have reached the maximum limit of appointment, You cannot schedule more appointments.";
                        } else {
                            if ($_SERVER['REQUEST_METHOD'] == "POST"){
                                $scheduledate = $_POST['scheduledate'];
                                $doctor_name = $_POST['doctor_name'];
                                $appointment = $_POST['appointment'];
                                $time = $_POST['time'];
                                $randomID = generateScheduleId(5);

                                 //to get doctor id
                                $sql = "SELECT * FROM doctorss WHERE doctor_name = '$doctor_name' ";
                                $sqls = mysqli_query($conn, $sql);
                                $got = mysqli_fetch_assoc($sqls);
                                $docid = $got['doctor_id'];
                                //check if day is today and time is past-6pm
                                if ($scheduledate == date('Y-m-d')){
                                    echo "<script>alert('No  appointment slot  for today again, Try another date');</script>";
                                }
                                function checkTime($time){
                                    $startTime = "09:00:00";
                                    $endTime   = "16:00:00";
                                    //convert the time to timestamps
                                    $timeStamp = strtotime($time);
                                    $startTimeStamp = strtotime($startTime);
                                    $endTimeStamp = strtotime($endTime);

                                    //check id input time is within the allowed range
                                    if ($timeStamp >= $startTimeStamp && $timeStamp <= $endTimeStamp ){
                                        return true;
                                    } else{
                                        return false;
                                    }
                                }

                                echo checkTime($time);
                                if (checkTime($time)){

                               

                                $maxs = "SELECT  COUNT(*) AS doctor_name  FROM schedules WHERE   doctor_name = '$doctor_name' ";
                                $maxs_query = mysqli_query($conn, $maxs);
                                $maxis = mysqli_fetch_assoc($maxs_query);
                                if ($maxis['doctor_name'] >= 3){
                                    echo "<center>Doctor is fully booked.<br></center>";
                                } 
                                //patient can only schedule a doctor once per day
                                $mas = "SELECT  COUNT(*) AS doctor_name, patient_email, date_chosen_by_patient  FROM schedules WHERE  patient_email = '$email' AND doctor_name = '$doctor_name' AND date_chosen_by_patient = '$scheduledate' ";
                                $mas_query = mysqli_query($conn, $mas);
                                $mais = mysqli_fetch_assoc($mas_query);
                                if ($mais['doctor_name'] && $mais['patient_email'] >= 1){
                                    echo "You have already scheduled a session with this doctor.<br>";
                                    
                                } elseif($mais['date_chosen_by_patient'] && $mais['patient_email'] == 1){
                                    echo "<center>You have already scheduled session with this date.<br></center>";
                                }else{
                                    $save = "INSERT INTO schedules (schedule_id, doctor_name, doctor_id,  patient_name, patient_email, date_chosen_by_patient,time_selected, event) VALUES ('$randomID', '$doctor_name','$docid', '$fname', '$email', '$scheduledate','$time', '$appointment')";
                                    $saves = mysqli_query($conn, $save);
        
                                    if ($saves) {
                                        $saver = "INSERT INTO bookings_history (schedule_id, doctor_name, patient_name, patient_email, schedule_date,time_selected, event) VALUES ('$randomID', '$doctor_name','$fname', '$email', '$scheduledate', '$time', '$appointment')";
                                        $savers = mysqli_query($conn, $saver);
                                        if ($savers && $saves) {
                                            echo "<center><script>alert('Appointment scheduled successfully');</script></center>";
                                        } else {
                                            echo "<center>Failed to save booking history. Please try again later.</center>";
                                        }
                                    }
                                }
                            } else {
                                echo "<script>alert('Time allowed is from 9:00am - 4:00pm');</script>";
                                echo" <script>window.location.href = 'schedule.php' ;</script>";
                                exit();
                            }
                
                              
                            }
                                                 
                        } 
                        
                    }      
                
                  
                //    function clearExpiredAppointment($conn){
                //     $checker = $conn->query("SELECT  * FROM schedules");
                //     $date=($checker->fetch_assoc())["date_chosen_by_patient"];
                //     $today = date('Y-m-d');
                //     if ($date <= $today){
                //         $delete = "DELETE FROM schedules";
                //         $deleted = mysqli_query($conn, $delete);
                //         if (($deleted)){
                //             echo" <script>window.location.href = 'schedule.php' ;</script>";
                //             exit;
                //         }
                //     }
                //    }
                clearExpiredAppointments($conn);

                  
               

                       
                   
                    
                $isOnline= "";
                $result001= $conn->query("SELECT is_online FROM patient WHERE email ='$email'");
                 ($patientrow = $result001->fetch_assoc()) ;
                    //$loginCount = $patientrow["login_count"];
                    $isOnline = $patientrow["is_online"];
                
                
                if ($isOnline) {
                    $online = '<div class="status online"><span class="tick">&#10004;</span>Online</div>';
                } else {
                    $offline = '<div class="status offline">Offline</div>';
                }

        
    

    ?>
    <div class="container">
        <div class="menu">
            <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px" >
                                    <img src="img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title"><?php echo $fname;?></p>
                                    <p class="profile-subtitle">patient</p>
                                    <p class="profile-subtitle"><?php echo $online ;?></p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                <a href="logout.php" ><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                    </table>
                    </td>
                
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-dashbord" >
                        <a href="welcome.php" class="non-style-link-menu"><div><p class="menu-text">Dashboard</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor ">
                        <a href="doctors.php" class="non-style-link-menu "><div><p class="menu-text">Doctors</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-schedule menu-active menu-icon-schedule-active">
                        <a href="schedule.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Schedule</p></div></a>
                    </td>
                </tr>
                <!-- <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="appointment.php" class="non-style-link-menu"><div><p class="menu-text">Appointments</p></a></div>
                    </td>
                </tr> -->
                <!-- <tr class="menu-row" >
                    <td class="menu-btn menu-icon-patient">
                        <a href="patient.php" class="non-style-link-menu"><div><p class="menu-text">Patients</p></a></div>
                    </td>
                </tr> -->

            </table>
        </div>
        <div class="dash-body">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; ">
                <tr >
                    <td width="13%" >
                    <a href="book.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td>
                        <p style="font-size: 23px;padding-left:12px;font-weight: 600;">Schedule Manager</p>
                                           
                    </td>
                    <td width="15%">
                        <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">
                            Today's Date
                        </p>
                        <p class="heading-sub12" style="padding: 0;margin: 0;">
                            <?php 

                        date_default_timezone_set('Africa/Lagos');

                        $today = date('Y-m-d');
                        echo $today;

                        
                        ?>
                        </p>
                    </td>
                    <td width="10%">
                        <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="img/calendar.svg" width="100%"></button>
                    </td>


                </tr>
               
                <tr>
                    <td colspan="4" >
                        <div style="display: flex;margin-top: 40px;">
                        <div class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49);margin-top: 5px;">Schedule a Session</div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="4" style="padding-top:0px;width: 100%;" >
                        <center>
                        <table class="filter-container" border="0" >
                        <tr>
                        <td width="5%" style="text-align: center;">
                        Time:
                        </td>
                        <td width="25%">
                        <form action="" method="post">
                        <input type="time" name="time" class="input-text filter-container-items" style="margin-left: 5px;width: 90%;" required>
                        </td>
                        <td width="5%" style="text-align: center;">
                        Date:
                        </td>
                        <td width="30%">
                             
                            <input type="date" name="scheduledate" id="date" class="input-text filter-container-items" style="margin-left: 5px;width: 95%;" required>

                        </td>
                        <td width="5%" style="text-align: center;margin-right: 0px;">
                        Doctor:
                        </td>
                        <td width="30%">
                
                        <select name="doctor_name" id="" class="box filter-container-items" style="width:90% ;height: 37px;margin-right: 160px;margin-left: 5px;" required>
                            <?php
                            error_reporting(E_ALL);
                            ini_set('display_errors', 1);
                             include 'get_doctors.php';
                            ?>
                        
                        </select>
                    </td>
                    <td width="5%" style="text-align: center;">
                        Event:
                        </td>
                    <td >
                     <select name="appointment" id="" class="box filter-container-items" style="width:70% ;height: 37px;margin-right: 200px;"  required>
                        <option value="Initial consultation visit">Initial consultation visit</option>
                        <option value="Follow-up visit">Follow-up visit</option>
                    </select>
                    </td>
                    <td width="32%">
                        <input type="submit"  name="filter" value=" Filter" class=" btn-primary-soft btn button-icon btn-filter"  style="padding: 15px; margin-right:40px;width:100%">
                        </form>
                    </td>

                    </tr>
                            </table>

                        </center>
                    </td>
                    
                </tr>
                
            
                  
                <tr>
                   <td colspan="4">
                       <center>
                        <div class="abc scroll">
                        <table width="100%" class="sub-table scrolldown" border="0">
                        <thead>
                        <tr>
                                <th class="table-headin">
                                    
                                
                                Session Id
                                
                                </th>
                                
                                <th class="table-headin">
                                    Doctor
                                </th>
                                <th class="table-headin">
                                    
                                    Scheduled Date & Time
                                    
                                </th>
                              
                                
                                <th class="table-headin">
                                    
                                    Events
                                    
                                </th>
                                <th class="table-headin">
                                    
                                    Status
                                </th>
                                </tr>
                        </thead>
                        <tbody>
                        
                            <?php
                            //select from db to display
                                $sqlmain = "SELECT * FROM schedules WHERE patient_email = '$email' ORDER BY timestamp ASC";
                            
                                $result= $conn->query($sqlmain);

                                if($result->num_rows==0){
                                    echo '<tr>
                                    <td colspan="4">
                                    <br><br><br><br>
                                    <center>
                                    <img src="img/notfound.svg" width="25%">
                                    
                                    <br>
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">We  couldnt find anything related to you !</p>
                                    <a class="non-style-link" href="schedule.php">
                                    </a>
                                    </center>
                                    <br><br><br><br>
                                    </td>
                                    </tr>';
                                    
                                }
                                else{
                                for ( $x=0; $x<$result->num_rows;$x++){
                                    $row=$result->fetch_assoc();
                                    $scheduleid=$row["schedule_id"];
                                    $docname=$row["doctor_name"];
                                    $scheduledate=$row["date_chosen_by_patient"];
                                    $scheduletime=$row["time_selected"];
                                    $event=$row["event"];
                                    $status=$row["status"];
                                    echo '<tr>
                                        <th> &nbsp;'.
                                        substr($scheduleid,0,30)
                                        .'</th>
                                        <th>
                                        Dr '.substr($docname,0,20).'
                                        </th>
                                        <th style="text-align:center;">
                                            '.substr($scheduledate,0,10).' '.substr($scheduletime,0,5).'
                                        </th>
                                        <th style="text-align:center;">
                                            '.$event.'
                                        </th>
                                        <th style="text-align:center;">
                                            '.$status.'
                                        </th>

                                        <td>
                                        <div style="display:flex;justify-content: center;">
                                        
                                    <form method="GET" action="">
                                       <a class="non-style-link"><button name="delete" class="btn-primary-soft btn button-icon btn-delete"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">Cancel</font></button></a>
                                    </form>
                                    
                                 
                                        </div>
                                        </td>
                                   
                                    ';
                                    $checker = $conn->query("SELECT  * FROM schedules WHERE schedule_id = '$scheduleid' && patient_email = '$email' ");
                                    $status_email=($checker->fetch_assoc())["status"];
                                    if ($status_email == 'approved'){
                                        echo '
                                         <td>
                                        <div style="display:flex;justify-content: center;">
                                           <a href="make_payments.php?id='.$email.'&&scheduleid='.$scheduleid.'" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"<font class="tn-in-text">Proceed payment</font></button></a>&nbsp;&nbsp;&nbsp;
                                        </div>
                                        </td>
                                        </tr>';
                                    }
                                    
                                }
                                         //delete query
                                if (isset($_GET['delete'])){

                            
                                    //   $check = "";
                                    //  = mysqli_query($conn, $check);
                                     $checker = $conn->query("SELECT  * FROM schedules WHERE schedule_id = '$scheduleid' && patient_name = '$fname' ");
                                      $status=($checker->fetch_assoc())["status"];
                                    if ( isset($checker) && $status !== 'completed'){

                                        $delete = "DELETE FROM schedules WHERE schedule_id = '$scheduleid' && patient_name = '$fname'";
                                    $deleted = mysqli_query($conn, $delete);
                                    if (($deleted)){
                                        echo" <script>window.location.href = 'schedule.php' ;</script>";
                                        exit;
                                    }
                                   
                             
                                  
                                    }else{
                                        echo "<script>alert('Unable to delete appointment!')</script>";
                                        exit;
                                        echo" <script>window.location.href = 'schedule.php' ;</script>";
                                        exit;
                                    }
                                    
                                 }
                            }
                          
            
                            ?>
 
                            </tbody>

                        </table>
                        </div>
                        </center>
                   </td> 
                </tr>
                       
                        
                        
            </table>
        </div>
    </div>
                        </div>
                        </body>
                        </head>
                        </html>