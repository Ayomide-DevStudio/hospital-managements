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
    <?php

    //learn from w3schools.com

    session_start();
                sleep(2);
    include("functions.php");
    include("connection.php");


            //check if the user is logged in with the right credentials
        if (!isset($_SESSION['fname'])  || !isset($_SESSION['staff_id']) || $_SESSION['lname']!== 'Admin') {
            //admin not logged in redirect to the 404 page
            header("HTTP/1.1 404 Not Found");
            include('404.php');
            exit();
        }
        $name = $_SESSION['fname'];

        $user_data = check_login($conn);
        if (!$user_data){
            header("HTTP/1.1 404 Not Found");
            include('404.php');
            exit();
        }
    $fname = trim($_SESSION['fname']);
    $lname = trim($_SESSION['lname']);
    //$email = trim($_SESSION['is_logged_in_patient']);

   

    
                   
   

  

// Initialize session variables if not already set
if (!isset($_SESSION['search_results'])) {
    $_SESSION['search_results'] = [];
    $_SESSION['current_index'] = 0;
}

// Handle form submission
if ($_POST) {
    $scheduledate = $_POST['scheduledate'];
    $doctor_name = $_POST['doctor_name'];
    $appointment = $_POST['appointment'];


    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Prepare the SQL query
    $sql = "SELECT * FROM schedules WHERE date_chosen_by_patient = ? AND doctor_name = ? AND event = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        // Bind the parameters
        mysqli_stmt_bind_param($stmt, "sss", $scheduledate, $doctor_name, $appointment);

        // Execute the statement
        mysqli_stmt_execute($stmt);

        // Get the result
        $result = mysqli_stmt_get_result($stmt);

        // Check if any results are found
        if (mysqli_num_rows($result) > 0) {
            // Store results in the session
            $_SESSION['search_results'] = mysqli_fetch_all($result, MYSQLI_ASSOC);
            $_SESSION['current_index'] = 0;
        } 
        // else {
        //     echo '<script>alert("No records found.");</script>';
        // }

        // Free the result and close the statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing statement: " . mysqli_error($conn);
    }

}

// Handle "Next" button click
if (isset($_POST['next'])) {
    $_SESSION['current_index']++;
    if ($_SESSION['current_index'] >= count($_SESSION['search_results'])) {
        $_SESSION['current_index'] = 0; // Loop back to the first result
    }
}

// Display the current search result
if (!empty($_SESSION['search_results'])) {
    $current_result = $_SESSION['search_results'][$_SESSION['current_index']];
    $scheduleid1 = $current_result['schedule_id'];
    $pat_name = $current_result['patient_name'];
    $docname1 = $current_result['doctor_name'];
    $date_sel = $current_result['date_chosen_by_patient'];
    $event1 = $current_result['event'];

    echo '<div id="popup1" class="overlay">
            <div class="popup">
                <center>
                    <br><br><br><br>
                    <h2>Record found!</h2>
                    <a class="close" href="admin_welcome.php">&times;</a>
                    <div class="content">
                        <p>Schedule ID: ' . $scheduleid1 . '</p>
                        <p>Patient Name: ' . $pat_name . '</p>
                        <p>Doctor Name: ' . $docname1 . '</p>
                        <p>Date: ' . $date_sel . '</p>
                        <p>Event: ' . $event1 . '</p>
                        <hr>
                    </div>
                    <div style="display: flex; justify-content: center;">
                    <form method="GET" action="">
                        <a href="schedule.php" id="okay" class="non-style-link">
                            <button type="submit" class="btn-primary btn" style="margin: 10px; padding: 10px;">
                                <font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font>
                            </button>
                        </a></form>';

    if (count($_SESSION['search_results']) > 1) {
        echo '<form action="" method="post" style="margin: 10px;">
                <button type="submit" name="next" class="btn-primary btn" style="padding: 10px;">
                    <font class="tn-in-text">&rarr; Next</font>
                </button>
              </form>';
    }

    echo '   </div>
            <br><br>
            </center>
          </div>
        </div>';
}         
                //    if($_GET){
                //     if(isset($_GET['id'])){
                //         session_unset();
                //         session_destroy();
                //         header("LOCATION: schedule.php");
                //         die;
                //     }
                   
                //    }

    // Close the connection
    mysqli_close($conn);  
               

                       
                   
                    
     

        
    

    ?>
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
                                    <p class="profile-title"><?php echo $fname;?></p>
                                    <p class="profile-subtitle">Admin</p>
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
                        <a href="admin_welcome.php" class="non-style-link-menu"><div><p class="menu-text">Dashboard</p></a></div></a>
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
                        <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="../img/calendar.svg" width="100%"></button>
                    </td>


                </tr>
               
                <tr>
    <td colspan="4">
        <div style="display: flex; justify-content: center; margin-top: 40px;">
            <div class="heading-main12" style="font-size: 20px; color: rgb(49, 49, 49);">
                Schedule a Session (Note: As an admin, you can't schedule an appointment)
            </div>
        </div>
    </td>
</tr>
<tr>
    <td colspan="4" style="padding-top: 0px; width: 100%;">
        <center>
            <table class="filter-container" border="0" style="width: 90%; margin: auto;">
                <tr>
                    <td width="10%" style="text-align: center;">
                        Date:
                    </td>
                    <td width="25%">
                        <form action="" method="post" id="scheduleForm">
                            <input type="date" name="scheduledate" id="date" class="input-text filter-container-items" style="width: 100%;" required>
                    </td>
                    <td width="10%" style="text-align: center;">
                        Doctor:
                    </td>
                    <td width="25%">
                        <select name="doctor_name" class="box filter-container-items" style="width: 90%; height: 37px;" required>
                            <option>Select option----</option>
                            <?php
                                error_reporting(E_ALL);
                                ini_set('display_errors', 1);
                                include 'get_doctors.php';
                            ?>
                        </select>
                    </td>
                    <td width="10%" style="text-align: center;">
                        Event:
                    </td>
                    <td width="25%">
                        <select name="appointment" class="box filter-container-items" style="width: 100%; height: 37px;" required>
                            <option>Select option----</option>
                            <option value="Initial consultation visit">Initial consultation visit</option>
                            <option value="Follow-up visit">Follow-up visit</option>
                        </select>
                    </td>
                </tr>
            </table>
        </center>
    </td>
</tr>

<script>
    document.getElementById('date').addEventListener('change', function() {
        document.getElementById('scheduleForm').submit();
    });

    document.querySelector('select[name="doctor_name"]').addEventListener('change', function() {
        document.getElementById('scheduleForm').submit();
    });

    document.querySelector('select[name="appointment"]').addEventListener('change', function() {
        document.getElementById('scheduleForm').submit();
    });
</script>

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
                                $sqlmain = "SELECT * FROM schedules  ORDER BY timestamp ASC";
                            
                                $result= $conn->query($sqlmain);

                                if($result->num_rows==0){
                                    echo '<tr>
                                    <td colspan="4">
                                    <br><br><br><br>
                                    <center>
                                    <img src="../img/notfound.svg" width="25%">
                                    
                                    <br>
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">We  couldnt find anything for you !</p>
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
                                    $patient_email=$row["patient_email"];
                                    $docname=$row["doctor_name"];
                                    $scheduledate=$row["date_chosen_by_patient"];
                                    $scheduletime=$row["timestamp"];
                                    $event=$row["event"];
                                    $status=$row["status"];
                                    echo '<tr>
                                        <th> &nbsp;'.
                                        substr($scheduleid,0,30)
                                        .'</th>
                                        <th>
                                        '.substr($docname,0,20).'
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
                                       <a class="non-style-link"><button name="delete" class="btn-primary-soft btn button-icon btn-delete"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">Remove</font></button></a>
                                    </form>
                                        </div>
                                        </td>
                                   
                                    </tr>';
                                    
                                }
                                         //delete query
                                if (isset($_GET['delete'])){
                            
                                      $check = "SELECT  * FROM schedules WHERE schedule_id = '$scheduleid' ";
                                      $checker = mysqli_query($conn, $check);
                                    if ( isset($checker)){

                                        $save = "INSERT INTO user_notifications (email,message,is_read) VALUES('$patient_email','Your scheduled appointment has been cancelled by the admin ......contact the admin for more info',0)";
                                        $query_save = mysqli_query($conn, $save);
                                        $delete = "DELETE FROM schedules WHERE schedule_id = '$scheduleid' ";
                                    $deleted = mysqli_query($conn, $delete);
                                    if (($deleted)){
                                        echo" <script>window.location.href = 'schedule.php' ;</script>";
                                        exit;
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