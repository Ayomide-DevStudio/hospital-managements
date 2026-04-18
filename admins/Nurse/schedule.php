<?php 
include("connection.php");
include("functions.php");
session_start();
$user_data = check_login($conn);
if (!isset($user_data)){
    header("location: ../staff_index.php");
    exit;}

        //check if the user is logged in with the right credentials
        if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Nurse') {
            // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
            header("HTTP/1.1 404 Not Found");
            include('404.php');
            exit();
        }
        $name = $_SESSION['staff_name'];
//     $_POST['filter'] = "";

// if ($_POST['filter']){
//     echo '
//       <div id="popup1" class="overlay">
//                         <div class="popup">
//                         <center>
                        
//                             <h2>Enter Patient(s) Details</h2>
//                             <a class="close" href="schedule.php">&times;</a>
//                             <div class="content">
//                             <table border="0">
//                                 <form method="post">
//                                         <tr>
//                                             <td class="label-td" colspan="2">
//                                                 <label for="email" class="form-label">Patient(s) Name: </label>
//                                             </td>
//                                         </tr>
//                                         <tr>
//                                             <td class="label-td" colspan="2">
//                                                 <input type="text" name="name" class="input-text" placeholder="Patient(s) Name" required>
//                                             </td>
//                                         </tr>
//                                           <tr>
//                                             <td class="label-td" colspan="2">
//                                                 <label for="email" class="form-label">Patient(s) Email: </label>
//                                             </td>
//                                         </tr>
//                                         <tr>
//                                             <td class="label-td" colspan="2">
//                                                 <input type="email" name="email" class="input-text" placeholder="Patient(s) Email" required>
//                                             </td>
//                                         </tr>
//                                                <tr>
//                                                 <td>
//                                                     <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
//                                                 </td>
//                                                 <td>
//                                                     <input type="submit" name="next" value="Next" class="login-btn btn-primary btn">
//                                                 </td>

//                                             </tr>
//                                 </form>
//                                 </table>
                                
//                             </div>
                           
                            
    
//                             </div>
                         
//                         </center>
//                 </div>
//                 </div>';




// $_POST['next'] = "";

// if ($_POST['next']){
//     //function to generate schedule id
// function generateScheduleId($length = 5){
// $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890@';
// //store the id
// $randomID = "";
// //generate random characters and append them to string
// for ($i = 0; $i < $length; $i++){
// $randomID .= $characters[rand(0,strlen($characters) - 1)];
// }
// return $randomID;
// }
// if ($_SERVER['REQUEST_METHOD'] == "POST"){
//     $scheduledate = $_POST['scheduledate'];
//     $doctor_name = $_POST['doctor_name'];
//     $appointment = $_POST['appointment'];
//      $name= $_POST['name'];
//       $email= $_POST['email'];
//     $randomID = generateScheduleId(5);

//     $maxs = "SELECT  COUNT(*) AS doctor_name  FROM schedules WHERE   doctor_name = '$doctor_name' ";
//     $maxs_query = mysqli_query($conn, $maxs);
//     $maxis = mysqli_fetch_assoc($maxs_query);
//     if ($maxis['doctor_name'] >= 3){
//         echo "<center>Doctor is fully booked.<br></center>";
//     } 
//     //patient can only schedule a doctor once per day
//     $mas = "SELECT  COUNT(*) AS doctor_name, patient_email, date_chosen_by_patient  FROM schedules WHERE  patient_name = '$name' AND doctor_name = '$doctor_name' AND date_chosen_by_patient = '$scheduledate' ";
//     $mas_query = mysqli_query($conn, $mas);
//     $mais = mysqli_fetch_assoc($mas_query);
//     if ($mais['doctor_name'] && $mais['patient_name'] >= 1){
//         echo "<center>You have already scheduled a session with this doctor.<br></center>";
        
//     } elseif($mais['date_chosen_by_patient'] && $mais['patient_name'] == 1){
//         echo "<center>You have already scheduled session with this date.<br></center>";
//     }else{
//         $save = "INSERT INTO schedules (schedule_id, doctor_name, patient_name, patient_email, date_chosen_by_patient, event) VALUES ('$randomID', '$doctor_name', '$fname', '$email', '$scheduledate', '$appointment')";
//         $saves = mysqli_query($conn, $save);

//         if ($saves) {
//             $saver = "INSERT INTO bookings_history (schedule_id, doctor_name, patient_name, patient_email, schedule_date, event) VALUES ('$randomID', '$doctor_name', '$fname', '$email', '$scheduledate', '$appointment')";
//             $savers = mysqli_query($conn, $saver);
//             if ($savers) {
//                 echo "<center><script>alert('Appointment scheduled successfully');</script></center>";
//             } else {
//                 echo "<center>Failed to save booking history. Please try again later.</center>";
//             }
//         }
//     }

// }
// }

  
// }
if ($_POST){


$scheduledate = $doctor_name = $appointment = "";
$scheduledate = $_POST['scheduledate'];  
$doctor_name = $_POST['doctor_name'];    
$appointment = $_POST['appointment']; 

// Check if the filter button is clicked
if (isset($_POST['filter'])) {
    echo '
    <div id="popup1" class="overlay">
        <div class="popup">
            <center>
                <h2>Enter Patient(s) Details</h2>
                <a class="close" href="schedule.php">&times;</a>
                <div class="content">
                    <form method="post">
                        <table border="0">
                        <input type="hidden" name="doctor_name" value="'.$doctor_name.'">
                        <input type="hidden" name="scheduledate" value="'.$scheduledate.'">
                        <input type="hidden" name="appointment" value="'.$appointment.'">
                       
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="name" class="form-label">Patient(s) Name: </label>
                                    <input type="text" name="name" class="input-text" placeholder="Patient(s) Name" required>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="email" class="form-label">Patient(s) Email: </label>
                                    <input type="email" name="email" class="input-text" placeholder="Patient(s) Email" required>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                                </td>
                                <td >
                                    <input type="submit" name="next" value="Next" class="login-btn btn-primary btn">
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>
            </center>
        </div>
    </div>';
}

// Handle form submission for scheduling appointment
if (isset($_POST['next'])) {
    // Ensure proper connection to your database ($conn assumed to be defined elsewhere)
    // Check for SQL injection vulnerability in your queries, consider using prepared statements

    function generateScheduleId($length = 5) {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890@';
        $randomID = "";
        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, strlen($characters) - 1)];
        }
        return $randomID;
    }

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $scheduledate = $_POST['scheduledate'];  
        $doctor_name = $_POST['doctor_name'];    
        $appointment = $_POST['appointment'];    
        $time = $_POST['time'];  
        $name = test_input($_POST['name']);
        $email = test_input( $_POST['email']);

        // Check if the doctor is fully booked
        $maxs = "SELECT COUNT(*) AS count FROM schedules WHERE doctor_name = '$doctor_name'";
        $maxs_query = mysqli_query($conn, $maxs);
        $maxis = mysqli_fetch_assoc($maxs_query);
        
        if ($maxis['count'] >= 3) {
            echo "<center>Doctor is fully booked.<br></center>";
        } else {
            // Check if the patient has already scheduled with this doctor on this date
            $mas = "SELECT COUNT(*) AS count FROM schedules WHERE patient_name = '$name' AND doctor_name = '$doctor_name' AND date_chosen_by_patient = '$scheduledate'";
            $mas_query = mysqli_query($conn, $mas);
            $mais = mysqli_fetch_assoc($mas_query);

            if ($mais['count'] > 0) {
                echo "<center>You have already scheduled a session with this doctor on this date.<br></center>";
            } else {
                // Generate a unique schedule_id
                $randomID = generateScheduleId(5);
                $sql = "SELECT * FROM doctorss WHERE doctor_name = '$doctor_name' ";
                $sqls = mysqli_query($conn, $sql);
                $got = mysqli_fetch_assoc($sqls);
                $docid = $got['doctor_id'];
                // Insert appointment into schedules table
                $save = "INSERT INTO schedules (schedule_id, doctor_name,doctor_id, patient_name, patient_email, date_chosen_by_patient,time_selected, event) 
                         VALUES ('$randomID', '$doctor_name','$docid', '$name', '$email', '$scheduledate','$time','$appointment')";
                $saves = mysqli_query($conn, $save);

                if ($saves) {
                    // Insert appointment into bookings_history table
                    $saver = "INSERT INTO bookings_history (schedule_id, doctor_name, patient_name, patient_email, schedule_date, event) 
                              VALUES ('$randomID', '$doctor_name', '$name', '$email', '$scheduledate', '$appointment')";
                    $savers = mysqli_query($conn, $saver);

                    if ($savers) {
                        echo "<center><script>alert('Appointment scheduled successfully');</script></center>";
                    } else {
                        echo "<center>Failed to save booking history. Please try again later.</center>";
                    }
                }
            }
        }
    }
}


}
?>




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
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
        
    <title>Schedule</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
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
        <div class="menu">
            <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px" >
                                    <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title"><?php echo $name;?></p>
                                    <p class="profile-subtitle">Nurse</p>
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
                        <a href="welcome_nurse.php" class="non-style-link-menu"><div><p class="menu-text">Dashboard</p></a></div></a>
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
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-patient">
                        <a href="patient.php" class="non-style-link-menu"><div><p class="menu-text">Patients</p></a></div>
                    </td>
                </tr>

            </table>
        </div>
        <div class="dash-body">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; ">
                <tr >
                    <td width="13%" >
                    <a href="welcome_nurse.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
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

                        date_default_timezone_set('Asia/Kolkata');

                        $today = date('Y-m-d');
                        echo $today;

                        
                        ?>
                        </p>
                    </td>
                    <td width="10%">
                        <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="../img/calendar.svg" width="100%"></button>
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
                    <td colspan="5" style="padding-top:0px;width: 100%;" >
                        <center>
                        <table class="filter-container" border="0" >
                        <tr>
                        <td width="5%" style="text-align: center;">
                        Time:
                        </td>
                        <td width="30%">
                        <form  method="post">
                            <input type="time" name="time" id="date" class="input-text filter-container-items" style="margin: 0;width: 90%;" required>
                        </td>
                        <td width="5%" style="text-align: center;">
                        Date:
                        </td>
                        <td width="30%">
                       
                            
                            <input type="date" name="scheduledate" id="date" class="input-text filter-container-items" style="margin-left: 5px;width: 95%;" required>

                        </td>
                        <td width="5%" style="text-align: center;">
                        Doctor:
                        </td>
                        <td width="20%">
                           
                        <select name="doctor_name" id="" class="box filter-container-items" style="width:90% ;height: 37px;margin-left: 5px;margin-right: 160px;" required>
                            <option value="Sarah johnson">Dr Sarah johnson</option>
                            <option value="Marta Stewart">Dr Marta Stewart</option>
                            <option value="Irewole Kola">Dr Irewole Kola</option>
                            <option value="James Ibori">Dr James Ibori</option>
                            <option value="kenny Adunlaye">Dr kenny Adunlaye</option>
                            <option value="Abigeal fagbuyi">Dr Abigeal fagbuyi</option>
                            <option value="John Oladinmu">Dr(Prof) John Oladinmu</option>
                            <option value="Mary Kite">Dr(prof) Mary Kite</option>
                            <option value="oche novelas">Dr(prof) oche novelas</option>
                            <option value="Kayode Ayenuso">Dr(prof) Kayode Ayenuso</option>
                            <option value="Precious Val.">Dr(prof) Precious Val.</option>
                            <option value="Magret james">Dr Magret james</option>
                            <option value="Ibidun Oyeyemi">Dr Ibidun Oyeyemi</option>
                        
                        </select>
                    </td>
                 
                    <td width="5%" style="text-align: center;">
                        Event:
                        </td>
                    <td >
                     <select name="appointment" id="" class="box filter-container-items" style="width:80% ;height: 37px;margin-right: 200px;margin-left: 5px;"  required>
                        <option value="Initial consultation visit">Initial consultation visit</option>
                        <option value="Follow-up visit">Follow-up visit</option>
                    </select>
                    </td>
                    <td width="12%">
                        <input type="submit"  name="filter" value=" Filter" class=" btn-primary-soft btn button-icon btn-filter"  style="padding: 15px; margin-right :40px;width:95%">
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
                        <table width="93%" class="sub-table scrolldown" border="0">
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
                                    
                                </tr>
                              
                        </thead>
                        <tbody>
                        
                            <?php
                            //select from db to display
                                $sqlmain = "SELECT * FROM schedules  ORDER BY timestamp ASC";
                            
                                $result= $conn->query($sqlmain);

                                if($result->num_rows==0){
                                    echo '<tr>
                                    <td colspan="4">
                                    <br><br><br><br>
                                    <center>
                                    <img src="../img/notfound.svg" width="25%">
                                    
                                    <br>
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)"> couldnt find anything !</p>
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
                                    $schedule_id=$row["schedule_id"];
                                    $docname=$row["doctor_name"];
                                    $scheduledate=$row["date_chosen_by_patient"];
                                    $scheduletime=$row["time_selected"];
                                    $event=$row["event"];
                                    $p_name=$row["patient_name"];
                                    $p_email=$row["patient_email"];
                                    echo '<tr>
                                        <th> &nbsp;'.
                                        substr($schedule_id,0,30)
                                        .'</th>
                                        <th>
                                        '.substr($docname,0,30).'
                                        </th>
                                        <th style="text-align:center;">
                                            '.substr($scheduledate,0,10).' '.substr($scheduletime,0,5).'
                                        </th>
                                        <th style="text-align:center;">
                                            '.$event.'
                                        </th>
                                       

                                        <td>
                                        <div style="display:flex;justify-content: center;">
                                        
                                    <form method="GET">
                                       <a class="non-style-link"><button name="delete" value="'.$schedule_id.'" class="btn-primary-soft btn button-icon btn-delete"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">Remove</font></button></a>
                                        <a class="non-style-link"><button name="view" value="'.$schedule_id.'"  class="btn-primary-soft btn button-icon btn-view"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">View</font></button></a>
                                    </form>
                                        </div>
                                        </td>
                                   
                                    </tr>';
                                    
                                }
                                         //delete query
                                if (isset($_GET['delete'])){
                            
                                      $check = "SELECT  * FROM schedules WHERE schedule_id = '$schedule_id' && date_chosen_by_patient = '$scheduledate'  ";
                                      $checker = mysqli_query($conn, $check);
                                    if ( isset($checker)){

                                        $delete = "DELETE FROM schedules WHERE schedule_id = '$schedule_id' && date_chosen_by_patient = '$scheduledate' || patient_name = '$name'  ";
                                    $deleted = mysqli_query($conn, $delete);
                                    if (($deleted)){
                                        echo" <script>window.location.href = 'schedule.php' ;</script>";
                                        exit;
                                    }
                                   
                             
                                  
                                    }
                                    
                                 }

                                if ($_GET){
                                    $schedule = $_GET['view'];
                                    $check = "SELECT  schedule_id,doctor_name,date_chosen_by_patient,TIME_FORMAT(time_selected,'%r'),event,patient_name,patient_email,confirm FROM schedules WHERE schedule_id = '$schedule' ";
                                    $checker = mysqli_query($conn, $check);
                                    for ( $x=0; $x<$checker->num_rows;$x++){
                                        
                                    
                                        while($row=$checker->fetch_assoc()){
                                        $scheduleid=$row["schedule_id"];
                                        $docname=$row["doctor_name"];
                                        $scheduledate=$row["date_chosen_by_patient"];
                                        $scheduletime=$row["time_selected"];
                                        $event=$row["event"];
                                        $p_name=$row["patient_name"];
                                        $p_email=$row["patient_email"];
                                        $confirm=$row["confirm"];
                                        
                                        //if ($schedule_id == $scheduleid){

                                       
                                    echo '   <div id="popup1" class="overlay">
                                    <div class="popup">
                                    <center>
                                    
                                        <h2>View Result</h2>
                                        <a class="close" href="schedule.php">&times;</a>
                                        <div class="content">
                                    
                                        <h1>Patient Name: <b>'.$p_name.'<br></b></h1>
                                        <h1>Patient Email:<b> '.$p_email.'<br></b></h1>
                                        <h1>Schedule Id:<b> '.$scheduleid.'<br></b></h1>
                                        <h1>Doctor Name: <b> '.$docname.'<br></b></h1>
                                        <h1>Event:<b> '.$event.'<br></b></h1>
                                        <h1>Date: <b>'.$scheduledate.'<br></b></h1>
                                         <h1>Time: <b>'.$scheduledtime.'<br></b></h1>
                                             <h1>Appointment-Confirmed: <b>'.$confirm.'<br></b></h1>
                                            
                                        </div>
                                       
                                        
                
                                        </div>
                                     
                                    </center>
                            </div>
                            </div>'; 
                                        }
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