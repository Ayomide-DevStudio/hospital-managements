<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/admin.css">
        
    <title>My Appointment history</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
</style>
</head>
<body>
    <?php

    //learn from w3schools.com

    session_start();
    //import database
    include("connection.php");

    sleep(2);

    //check if the user is logged in with the right credentials
    if ((!isset($_SESSION['is_logged_in_patient'])) && ($_SESSION['is_logged_in_patient'] !== TRUE) && (!isset($_SESSION['fname'])) && (!isset($_SESSION['lname']))) {
        //admin not logged in redirect to the 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
        }
        $f_name = $_SESSION['fname'];
        $l_name = $_SESSION['lname'];
        $email = ($_SESSION['is_logged_in_patient']);
       
    //TODO
    // $sqlmain= "SELECT generated_id.patient_id,generated_id.email,booking_history.schedule_id,profile_uploads.firstname,profile_uploads.middlename,profile_uploads.lastname,profile_uploads.email, booking_history.schedule_date,booking_history.event FROM booking_history INNER JOIN  generated_id  INNER JOIN profile_uploads INNER JOIN doctors  WHERE  profile_uploads.email='$email' ";
   
    //     $result = mysqli_query($conn, $sqlmain);
        
     
        //display booking history
        $select = "
        SELECT 
            bookings_history.schedule_id, 
            bookings_history.doctor_name, 
            bookings_history.patient_name, 
            bookings_history.patient_email, 
            bookings_history.schedule_date, 
            bookings_history.event, 
            bookings_history.timestamp, 
            generated_ids.patient_id AS gen_patient_id,  
            generated_ids.email, 
            schedules.time_selected 
        FROM 
            bookings_history 
        INNER JOIN 
            generated_ids 
        ON 
            bookings_history.patient_email = generated_ids.email 
        INNER JOIN 
            schedules 
        ON 
            bookings_history.schedule_id = schedules.schedule_id 
        WHERE 
            bookings_history.patient_email = '$email' 
        ORDER BY 
            bookings_history.timestamp ASC";
    
    
    $sel = mysqli_query($conn, $select);
    
    if (!$sel) {
        // Query failed, handle the error
        echo "Error: " . mysqli_error($conn);
        exit();
    }
    
    // Fetch the first row if the query was successful
    $row = $sel->fetch_assoc();
    
    if ($row) {
        $patient_id = $row['gen_patient_id']; 
       
    } 
    

        // // select for appointment cancel
        // $sqli = "SELECT generated_id.patient_id,generated_id.email,booking_history.schedule_id,booking_history.doctor_name, booking_history.patient_name, booking_history.patient_email, booking_history.schedule_date, booking_history.event, booking_history.date_created FROM booking_history INNER JOIN booking_history ON booking_history.patient_email = generated_id.email WHERE generated_id.email='$email'";
        // $query = mysqli_query($conn, $sqli);
       
        if ($_POST) {
            $schedule_id = $_POST['schedule_id'] ?? '';
            $date_range = $_POST['date_range'] ?? '';
            $start_date = $_POST['start_date'] ?? '';
            $end_date = $_POST['end_date'] ?? '';
        
            // Validate and sanitize input
            $schedule_id = mysqli_real_escape_string($conn, $schedule_id);
            $start_date = mysqli_real_escape_string($conn, $start_date);
            $end_date = mysqli_real_escape_string($conn, $end_date);
        
            // Build the SQL query based on the selected search criteria
            $search_conditions = [];
        
            if (!empty($schedule_id)) {
                $search_conditions[] = "schedule_id = '$schedule_id'";
            }
        
            switch ($date_range) {
                case 'start_end':
                    if (!empty($start_date) && !empty($end_date)) {
                        $search_conditions[] = "schedule_date BETWEEN '$start_date' AND '$end_date'";
                    }
                    break;
                case 'today':
                    $today = date('Y-m-d');
                    $search_conditions[] = "schedule_date = '$today'";
                    break;
                case 'this_week':
                    $start_of_week = date('Y-m-d', strtotime('monday this week'));
                    $end_of_week = date('Y-m-d', strtotime('sunday this week'));
                    $search_conditions[] = "schedule_date BETWEEN '$start_of_week' AND '$end_of_week'";
                    break;
                case 'this_month':
                    $start_of_month = date('Y-m-01');
                    $end_of_month = date('Y-m-t');
                    $search_conditions[] = "schedule_date BETWEEN '$start_of_month' AND '$end_of_month'";
                    break;
            }
        
            // Combine conditions into a single SQL query
            $search_conditions_str = implode(' AND ', $search_conditions);
            $search_query = "SELECT * FROM bookings_history WHERE $search_conditions_str AND patient_email='$email' ORDER BY timestamp ASC";
        
            // Execute the query
            $ans = mysqli_query($conn, $search_query);
        
            if (mysqli_num_rows($ans) > 0) {
                while ($cal = mysqli_fetch_assoc($ans)) {
                    $sch_id = $cal['schedule_id'];
                    $doc = $cal['doctor_name'];
                    $my = $cal['patient_email'];
                    $sch_date = $cal['schedule_date'];
                    $event = $cal['event'];
                    //$sch_time = $cal['date_created'];
        
                    // Output the results in a popup
                    echo '<div id="popup1" class="overlay">
                    <div class="popup" style="height: 600px;margin-top: 10px;">
                    <center>
                        <h2>Booking History</h2>
                        <a class="close" href="bookings.php">&times;</a>
                        <div class="content">
                          Booking History
                        </div>
                        <div style="display: flex; justify-content: center;">
                        <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                            <tr>
                                <td>
                                    <p style="padding: 0; margin: 0; text-align: left; font-size: 25px; font-weight: 500;">Search Result</p><br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="schedule_id" class="form-label">Schedule ID:</label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <b>'.$sch_id.'</b><br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="doctor_name" class="form-label">Doctor:</label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <b>'.$doc.'</b><br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="patient_email" class="form-label">Patient Email:</label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <b>'.$my.'</b><br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="schedule_date" class="form-label">Schedule Date:</label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <b>'.$sch_date.'</b><br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="event" class="form-label">Event:</label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <b>'.$event.'</b><br><br>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <a href="bookings.php"><input type="button" value="OK" class="login-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                        </table>
                        </div>
                    </center>
                    <br><br>
                    </div>
                    </div>';
                }
            } else {
                echo "<script>alert('No results found.')</script>";
                echo "<script>window.location.href = 'bookings.php';</script>";
                exit;
            }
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
                                    <p class="profile-title"><?php echo $f_name ; ?>..</p>
                                    <p class="profile-subtitle"><?php echo  $email;?></p>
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
                    <td class="menu-btn menu-icon-home" >
                        <a href="welcome.php" class="non-style-link-menu "><div><p class="menu-text">Home</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor">
                        <a href="doctors.php" class="non-style-link-menu"><div><p class="menu-text">All Doctors</p></a></div>
                    </td>
                </tr>
                
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-schedule">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Schedule Session</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-appoinment  menu-active menu-icon-appoinment-active">
                        <a href="bookings.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">My Bookings</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-settings">
                        <a href="settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></a></div>
                    </td>
                </tr>
                
            </table>
        </div>
        <div class="dash-body">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; ">
                <tr >
                    <td width="13%" >
                    <a href="welcome.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td>
                        <p style="font-size: 23px;padding-left:12px;font-weight: 600;">My Bookings history</p>
                                           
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
                        <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="img/calendar.svg" width="100%"></button>
                    </td>


                </tr>
               
                <tr>
                <!-- ?action=add-session&id=none&error=0 -->
                    <td colspan="4" >
                        <div style="display: flex;margin-top: 40px;">
                        <div class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49);margin-top: 5px;">Schedule a Session</div>
                        <a href="schedule.php" class="non-style-link"><button  class="login-btn btn-primary btn button-icon"  style="margin-left:25px;background-image: url('img/icons/add.svg');">Add a Session</font></button>
                        </a>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="4" style="padding-top:10px;width: 100%;" >
                    
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">My Bookings (<?php echo $sel->num_rows; ?>)</p>
                    </td>
                    
                </tr>
                <tr>
                    <td colspan="4" style="padding-top:0px;width: 100%;" >
                        <center>
                        <table class="filter-container" border="0" >
                        <tr>
                           <!-- <td width="10%">

                           </td>  -->
                        <!-- <td width="5%" style="text-align: center;">
                        Date:
                        </td> -->
                        <td width="30%">
                        <form action="" method="POST" style="display: flex; flex-wrap: wrap; gap: 10px;">

                                        <!-- Input for Schedule ID -->
                                        <div style="flex: 1;">
                                            <label for="schedule_id">Schedule ID:</label>
                                            <input type="text" name="schedule_id" id="schedule_id" class="input-text filter-container-items" style="width: 50%;">
                                        </div>

                                        <!-- Dropdown for Date Range Option -->
                                        <div style="flex: 1;">
                                            <label for="date_range">Select Date Range:</label>
                                            <select name="date_range" id="date_range" class="input-text filter-container-items" style="width: 50%;">
                                                <option value="none">-- Select Date Range --</option>
                                                <option value="start_end">Start Date - End Date</option>
                                                <option value="today">Today</option>
                                                <option value="this_week">This Week</option>
                                                <option value="this_month">This Month</option>
                                            </select>
                                        </div>

                                        <!-- Start Date and End Date Inputs (hidden by default) -->
                                        <div id="date_range_fields" style="display: none; flex: 1; gap: 10px; flex-direction: column;">
                                            <div>
                                                <label for="start_date">Start Date:</label>
                                                <input type="date" name="start_date" id="start_date" class="input-text filter-container-items" style="width: 70%;">
                                            </div>
                                            <div>
                                                <label for="end_date">End Date:</label>
                                                <input type="date" name="end_date" id="end_date" class="input-text filter-container-items" style="width: 70%;">
                                            </div>
                                        </div>
                                        </td>&nbsp;

                                        <td width="5%" >
                                        <!-- Submit Button -->
                                        <div style="flex: 1;">
                                            <input type="submit" name="search" value="Search" class="btn-primary-soft btn button-icon btn-filter" style="padding: 15px; width: 100%;">
                                        </div>

                                    </form>

                                    <script>
                                        document.getElementById('date_range').addEventListener('change', function() {
                                            var value = this.value;
                                            var dateRangeFields = document.getElementById('date_range_fields');

                                            if (value === 'start_end') {
                                                dateRangeFields.style.display = 'flex';
                                            } else {
                                                dateRangeFields.style.display = 'none';
                                            }
                                        });
                                    </script>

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
                <table width="93%" class="sub-table scrolldown" border="0" style="border:none">
                    <tbody>
                    <?php
                    $anoda = "SELECT * FROM bookings_history WHERE
                                patient_email = '$email' 
                              ORDER BY 
                                bookings_history.timestamp ASC";
                // $anoda = "
                //     SELECT
                //         bookings_history.schedule_id AS id1, 
                //         bookings_history.doctor_name AS dn, 
                //         bookings_history.patient_name AS pn, 
                //         bookings_history.patient_email AS pe, 
                //         bookings_history.schedule_date AS sd, 
                //         bookings_history.event AS e1, 
                //         bookings_history.timestamp AS t1, 
                //         schedules.time_selected AS time1,
                //         generated_ids.patient_id AS gen_patient_id,  
                //         generated_ids.email AS gen_em
                //     FROM
                //         bookings_history 
                //     INNER JOIN 
                //         schedules 
                //     ON 
                //         bookings_history.schedule_id = schedules.schedule_id 
                //     INNER JOIN 
                //         generated_ids 
                //     ON 
                //         bookings_history.patient_email = generated_ids.email
                //     WHERE 
                //         bookings_history.patient_email = '$email' 
                //     ORDER BY 
                //         bookings_history.timestamp ASC;
                // ";

                // Execute the query
                $anodas = mysqli_query($conn, $anoda);

                if ($anodas->num_rows == 0) {
                    echo '
                    <tr>
                        <td colspan="7">
                            <br><br><br><br>
                            <center>
                                <img src="img/notfound.svg" width="25%">
                                <br>
                                <p class="heading-main12" style="margin-left: 45px; font-size: 20px; color: rgb(49, 49, 49);">
                                    We couldn\'t find anything related to your keywords!
                                </p>
                                <a class="non-style-link" href="schedule.php">
                                    <button class="login-btn btn-primary-soft btn" style="display: flex; justify-content: center; align-items: center; margin-left: 20px;">
                                        &nbsp; Show all Appointments &nbsp;
                                    </button>
                                </a>
                            </center>
                            <br><br><br><br>
                        </td>
                    </tr>';
                } else {
                    while ($rows = $anodas->fetch_assoc()) {
                        $scheduleid = $rows["schedule_id"];
                        $docname = $rows["doctor_name"];
                        $event = $rows["event"];
                        $scheduletime = $rows["time_selected"];
                        $appodate = $rows["schedule_date"];
                        $appoid1 = $conn->query("select * from generated_ids where email = '$email'");
                        $appoid = ($appoid1->fetch_assoc())["patient_id"];

                        if (empty($scheduleid)) {
                            continue;
                        }
                        echo '
                        <td style="width: 25%;">
                                <div  class="dashboard-items search-items"  >
                                
                                    <div style="width:100%;">
                                    <div class="h3-search">
                                                Booking Date: '.substr($appodate,0,30).'<br>
                                                Reference Number: '.$appoid.'
                                            </div>
                                            <div class="h1-search">
                                                '.substr($event,0,41).'<br>
                                            </div>
                                            <div class="h3-search">
                                                Appointment Number:<div class="h1-search">'.$scheduleid.'</div>
                                            </div>
                                            <div class="h3-search">
                                                Dr '.substr($docname,0,30).'
                                            </div>
                                            
                                            
                                            <div class="h4-search">
                                                Scheduled Date: '.$appodate.'<br>Starts: <b>@'.substr($scheduletime,0,5).'</b> (24h)
                                            </div>
                                            <br>
                                            <a href="?action=drop&id='.$appoid.'&title='.$event.'&doc='.$docname.'" ><button  class="login-btn btn-primary-soft btn "  style="padding-top:11px;padding-bottom:11px;width:100%"><font class="tn-in-text">Delete Booking</font></button></a>
                                    </div>
                                            
                                </div>
                            </td>';

                    }
                    echo "</tr>";
        
                    if($_GET){
                        $id=$_GET["id"];
                        $action=$_GET["action"];
                       if($action=='drop'){
                            $title=$_GET["title"];
                            $docname=$_GET["doc"];
                            
                            echo '
                            <div id="popup1" class="overlay">
                                    <div class="popup">
                                    <center>
                                        <h2>Are you sure?</h2>
                                        <a class="close" href="bookings.php">&times;</a>
                                        <div class="content">
                                            You want to permanently delete this Appointment?<br><br>
                                            Session Name: &nbsp;<b>'.substr($title,0,40).'</b><br>
                                            Doctor name&nbsp; : <b>'.substr($docname,0,40).'</b><br><br>
                                            
                                        </div>
                                        <div style="display: flex;justify-content: center;">
                                        <a href="delete-appointment.php?id='.$scheduleid.'" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"<font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                                        <a href="bookings.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>
                
                                        </div>
                                    </center>
                            </div>
                            </div>
                            '; 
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
 
                          
 
                            </tbody>

                        </table>
                        </div>
                        </center>
                   </td> 
                </tr>
                       
                        
                        
            </table>
        </div>
    </div>
    <?php
    
    // if($_GET){
    //     $id=$_GET["id"];
    //     $action=$_GET["action"];
    //     if($action=='booking-added'){
            
    //         echo '
    //         <div id="popup1" class="overlay">
    //                 <div class="popup">
    //                 <center>
    //                 <br><br>
    //                     <h2>Booking Successfully.</h2>
    //                     <a class="close" href="appointment.php">&times;</a>
    //                     <div class="content">
    //                     Your Appointment number is '.$id.'.<br><br>
                            
    //                     </div>
    //                     <div style="display: flex;justify-content: center;">
                        
    //                     <a href="appointment.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font></button></a>
    //                     <br><br><br><br>
    //                     </div>
    //                 </center>
    //         </div>
    //         </div>
    //         ';
    //     }elseif($action=='drop'){
    //         $title=$_GET["title"];
    //         $docname=$_GET["doc"];
            
    //         echo '
    //         <div id="popup1" class="overlay">
    //                 <div class="popup">
    //                 <center>
    //                     <h2>Are you sure?</h2>
    //                     <a class="close" href="appointment.php">&times;</a>
    //                     <div class="content">
    //                         You want to Cancel this Appointment?<br><br>
    //                         Session Name: &nbsp;<b>'.substr($title,0,40).'</b><br>
    //                         Doctor name&nbsp; : <b>'.substr($docname,0,40).'</b><br><br>
                            
    //                     </div>
    //                     <div style="display: flex;justify-content: center;">
    //                     <a href="delete-appointment.php?id='.$id.'" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"<font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
    //                     <a href="appointment.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>

    //                     </div>
    //                 </center>
    //         </div>
    //         </div>
    //         '; 
    //     }elseif($action=='view'){
    //         $sqlmain= "select * from doctor where docid=?";
    //         $stmt = $database->prepare($sqlmain);
    //         $stmt->bind_param("i",$id);
    //         $stmt->execute();
    //         $result = $stmt->get_result();
    //         $row=$result->fetch_assoc();
    //         $name=$row["docname"];
    //         $email=$row["docemail"];
    //         $spe=$row["specialties"];
            
    //         $sqlmain= "select sname from specialties where id=?";
    //         $stmt = $database->prepare($sqlmain);
    //         $stmt->bind_param("s",$spe);
    //         $stmt->execute();
    //         $spcil_res = $stmt->get_result();
    //         $spcil_array= $spcil_res->fetch_assoc();
    //         $spcil_name=$spcil_array["sname"];
    //         $nic=$row['docnic'];
    //         $tele=$row['doctel'];
            //echo '
            // <div id="popup1" class="overlay">
            //         <div class="popup">
            //         <center>
            //             <h2></h2>
            //             <a class="close" href="doctors.php">&times;</a>
            //             <div class="content">
            //                 eDoc Web App<br>
                            
            //             </div>
            //             <div style="display: flex;justify-content: center;">
            //             <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                        
            //                 <tr>
            //                     <td>
            //                         <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">View Details.</p><br><br>
            //                     </td>
            //                 </tr>
                            
            //                 <tr>
                                
            //                     <td class="label-td" colspan="2">
            //                         <label for="name" class="form-label">Name: </label>
            //                     </td>
            //                 </tr>
            //                 <tr>
            //                     <td class="label-td" colspan="2">
            //                         '.$name.'<br><br>
            //                     </td>
                                
            //                 </tr>
            //                 <tr>
            //                     <td class="label-td" colspan="2">
            //                         <label for="Email" class="form-label">Email: </label>
            //                     </td>
            //                 </tr>
            //                 <tr>
            //                     <td class="label-td" colspan="2">
            //                     '.$email.'<br><br>
            //                     </td>
            //                 </tr>
            //                 <tr>
            //                     <td class="label-td" colspan="2">
            //                         <label for="nic" class="form-label">NIC: </label>
            //                     </td>
            //                 </tr>
            //                 <tr>
            //                     <td class="label-td" colspan="2">
            //                     '.$nic.'<br><br>
            //                     </td>
            //                 </tr>
            //                 <tr>
            //                     <td class="label-td" colspan="2">
            //                         <label for="Tele" class="form-label">Telephone: </label>
            //                     </td>
            //                 </tr>
            //                 <tr>
            //                     <td class="label-td" colspan="2">
            //                     '.$tele.'<br><br>
            //                     </td>
            //                 </tr>
            //                 <tr>
            //                     <td class="label-td" colspan="2">
            //                         <label for="spec" class="form-label">Specialties: </label>
                                    
            //                     </td>
            //                 </tr>
            //                 <tr>
            //                 <td class="label-td" colspan="2">
            //                 '.$spcil_name.'<br><br>
            //                 </td>
            //                 </tr>
            //                 <tr>
            //                     <td colspan="2">
            //                         <a href="bookings.php"><input type="button" value="OK" class="login-btn btn-primary-soft btn" ></a>
                                
                                    
            //                     </td>
                
            //                 </tr>
                           

            //             </table>
            //             </div>
            //         </center>
            //         <br><br>
            // </div>
            // </div>
            //';  
    //}
//}

    ?>
    </div>

</body>
</html>



<?php
// for reference

// include 'config.php';

// $doctor_id = $_GET['doctor_id'];

// // Fetch all booked dates for the doctor
// $sql = "SELECT booking_date FROM bookings WHERE doctor_id = ?";
// $stmt = $conn->prepare($sql);
// $stmt->bind_param("i", $doctor_id);
// $stmt->execute();
// $result = $stmt->get_result();

// $booked_dates = [];
// while ($row = $result->fetch_assoc()) {
//     $booked_dates[] = $row['booking_date'];
// }

// $stmt->close();
// $conn->close();

// // Assuming we want to check availability for the next 30 days
// $today = new DateTime();
// $end_date = (new DateTime())->modify('+30 days');
// $interval = new DateInterval('P1D');
// $daterange = new DatePeriod($today, $interval, $end_date);

// $free_dates = [];
// foreach ($daterange as $date) {
//     if (!in_array($date->format("Y-m-d"), $booked_dates)) {
//         $free_dates[] = $date->format("Y-m-d");
//     }
// }

// echo json_encode($free_dates);
?>
