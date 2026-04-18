<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
        
    <title>Doctor Dashboard</title>
    <style>
        .dashbord-tables,.doctor-heade{
            animation: transitionIn-Y-over 0.5s;
        }
        .filter-container{
            animation: transitionIn-Y-bottom  0.5s;
        }
        .sub-table,#anim{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .doctor-heade{
            animation: transitionIn-Y-over 0.5s;
        }
    </style>
    <style>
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

    
    
</head>
<body>
    <?php

    //learn from w3schools.com
        sleep(2);
    session_start();
    include("connection.php");
    include("functions.php");
    $user_data = check_login($conn);
    if(!isset($user_data)){
      header("location: ../staff_index.php");
      exit;
    }
        //check if the user is logged in with the right credentials
        if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Doctor') {
            // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
            header("HTTP/1.1 404 Not Found");
            include('404.php');
            exit();
        }
       // $name = $_SESSION['staff_name'];
       $name = $_SESSION['real_name'];
       $staff_id = $_SESSION['staff-id'];
       //echo $_SESSION['emailers'];
    // if(isset($_SESSION["user"])){
    //     if(($_SESSION["user"])=="" or $_SESSION['usertype']!='d'){
    //         header("location: ../login.php");
    //     }else{
    //         $useremail=$_SESSION["user"];
    //     }

    // }else{
    //     header("location: ../login.php");
    // }
    
    $isOnline= "";
$result001= $conn->query("SELECT is_online FROM staffs_db WHERE name ='$name'");
 ($staffrow = $result001->fetch_assoc()) ;
    //$loginCount = $patientrow["login_count"];
    $isOnline = $staffrow["is_online"];
   

// $sql = "SELECT is_online FROM patient WHERE email = ?";
// $stmt = $conn->prepare($sql);
// $stmt->bind_param("i", $email);
// $stmt->execute();
// $stmt->bind_result($isOnline);
// $stmt->fetch();

if ($isOnline) {
    $online = '<div class="status online"><span class="tick">&#10004;</span>Online</div>';
    $_SESSION['isOnline'] = $online;
} else {
    $offline = '<div class="status offline">You are offline</div>';
    $_SESSION['isOffline'] = $offline;
}

    //reminder
    $reminder = "SELECT * FROM schedules WHERE doctor_name ='$name' && doctor_id = '$staff_id'";
    $reminder1 = mysqli_query($conn, $reminder);

    if ($reminder1 && mysqli_num_rows($reminder1) > 0 ){
        while ($gotten = mysqli_fetch_assoc($reminder1)){
            $today = date('Y-m-d');
            $scheduleid = $gotten["schedule_id"];
            $docname = $gotten["doctor_name"];
            $Pname = $gotten["patient_name"];
            $Pemail = $gotten["patient_email"];
            $event = $gotten["event"];
            $scheduletime = $gotten["time_selected"];
            $scheduledate = $gotten["date_chosen_by_patient"];
             if ($scheduledate === $today){
                echo ' <td style="width: 25%;">
                                        <div  class="dashboard-items search-items"  >
                                        
                                            <div style="width:100%;">
                                            <div class="h3-search">
                                                        Booking Date: '.substr($scheduledate,0,30).'<br>
                                                        Patient Name: '.$Pname.'
                                                        Patient Email: '.$Pemail.'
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
                                                        Scheduled Date: '.$scheduledate.'<br>Starts: <b>@'.substr($scheduletime,0,5).'</b> (24h)
                                                    </div>
                                                    <br>
                                                    <a href="?" ><button  class="login-btn btn-primary-soft btn "  style="padding-top:11px;padding-bottom:11px;width:100%"><font class="tn-in-text">Ok</font></button></a>
                                            </div>
                                                    
                                        </div>
                                    </td>';
             }
        
        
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
                                    <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title"><?php echo substr($name,0,43)  ?></p>
                                    <p class="profile-subtitle"><?php echo "Doctor" ;?></p>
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
                    <td class="menu-btn menu-icon-dashbord menu-active menu-icon-dashbord-active" >
                        <a href="welcome_doctor.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Dashboard</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">My Appointments</p></a></div>
                    </td>
                </tr>
                
                <!-- <tr class="menu-row" >
                    <td class="menu-btn menu-icon-session">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">My Sessions</p></div></a>
                    </td>
                </tr> -->
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-patient">
                        <a href="patient.php" class="non-style-link-menu"><div><p class="menu-text">My Patients</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-settings">
                        <a href="settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></a></div>
                    </td>
                </tr>
                
            </table>
        </div>
        <div class="dash-body" style="margin-top: 15px">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;" >
                        
                        <tr >
                            
                            <td colspan="1" class="nav-bar" >
                            <p style="font-size: 23px;padding-left:12px;font-weight: 600;margin-left:20px;">     Dashboard</p>
                          
                            </td>
                            <td width="25%">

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


                                 $patientrow = $conn->query("select  * from  profiles_upload;");
                                 $doctorrow = $conn->query("select  * from  doctorss;");
                                $appointmentrow = $conn->query("select  * from schedules where date_chosen_by_patient>='$today';");
                                 $schedulerow = $conn->query("select  * from  schedules where date_chosen_by_patient='$today';");


                                ?>
                                </p>
                            </td>
                            <td width="10%">
                                <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="../img/calendar.svg" width="100%"></button>
                            </td>
        
        
                        </tr>
                <tr>
                    <td colspan="4" >
                        
                    <center>
                    <table class="filter-container doctor-header" style="border: none;width:95%" border="0" >
                    <tr>
                        <td >
                            <h3>Welcome!</h3>
                            <h1><?php echo $name  ?>.</h1>
                            <p>Thanks for joinnig with us. We are always trying to get you a complete service<br>
                            You can view your dailly schedule, Reach Patients Appointment at home!<br><br>
                            </p>
                            <!-- <a href="treatment.php" class="non-style-link"><button class="btn-primary btn" style="width:30%">Refer for treatment</button></a> -->
                            <a href="referralone.php" class="non-style-link"><button class="btn-primary btn" style="width:30%">Refer for drugs</button></a>
                            <br>
                            <br>
                        </td>
                    </tr>
                    </table>
                    </center>
                    
                </td>
                </tr>
                <tr>
                    <td colspan="4">
                        <table border="0" width="100%"">
                            <tr>
                                <td width="50%">

                                    




                                    <center>
                                        <table class="filter-container" style="border: none;" border="0">
                                            <tr>
                                                <td colspan="4">
                                                    <p style="font-size: 20px;font-weight:600;padding-left: 12px;">Status</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="width: 25%;">
                                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex">
                                                        <div>
                                                                <div class="h1-dashboard">
                                                                    <?php    echo $doctorrow->num_rows  ?>
                                                                </div><br>
                                                                <div class="h3-dashboard">
                                                                    All Doctors &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                </div>
                                                        </div>
                                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('../img/icons/doctors-hover.svg');"></div>
                                                    </div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex;">
                                                        <div>
                                                                <div class="h1-dashboard">
                                                                    <?php   echo $patientrow->num_rows  ?>
                                                                </div><br>
                                                                <div class="h3-dashboard">
                                                                    All Patients &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                </div>
                                                        </div>
                                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('../img/icons/patients-hover.svg');"></div>
                                                    </div>
                                                </td>
                                                </tr>
                                                <tr>
                                                <td style="width: 25%;">
                                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex; ">
                                                        <div>
                                                                <div class="h1-dashboard" >
                                                                    <?php   echo $appointmentrow ->num_rows  ?>
                                                                </div><br>
                                                                <div class="h3-dashboard" >
                                                                    NewBooking &nbsp;&nbsp;
                                                                </div>
                                                        </div>
                                                                <div class="btn-icon-back dashboard-icons" style="margin-left: 0px;background-image: url('../img/icons/book-hover.svg');"></div>
                                                    </div>
                                                    
                                                </td>

                                                <td style="width: 25%;">
                                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex;padding-top:21px;padding-bottom:21px;">
                                                        <div>
                                                                <div class="h1-dashboard">
                                                                    <?php    echo $schedulerow ->num_rows  ?>
                                                                </div><br>
                                                                <div class="h3-dashboard" style="font-size: 15px">
                                                                    Today Sessions
                                                                </div>
                                                        </div>
                                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('../img/icons/session-iceblue.svg');"></div>
                                                    </div>
                                                </td>
                                                
                                            </tr>
                                        </table>
                                    </center>








                                </td>
                                <td>


                            
                                    <p id="anim" style="font-size: 20px;font-weight:600;padding-left: 40px;">Your Up Coming Sessions until Next week</p>
                                    <center>
                                        <div class="abc scroll" style="height: 250px;padding: 0;margin: 0;">
                                        <table width="85%" class="sub-table scrolldown" border="0" >
                                        <thead>
                                            
                                        <tr>
                                        <th class="table-headin">
                                                    
                                                
                                                   Schedule ID.
                                                    
                                                    </th>
                                        <th class="table-headin">
                                                    
                                                
                                                 Patient's Name
                                                    
                                                    </th>
                                                <th class="table-headin">
                                                    
                                                
                                                Session Title
                                                
                                                </th>
                                                
                                                <th class="table-headin">
                                                Scheduled Date
                                                </th>
                                                <th class="table-headin">
                                                    
                                                     Time
                                                    
                                                </th>
                                                    
                                                </tr>
                                        </thead>
                                        <tbody>
                                        
                                            <?php
                                            $nextweek=date("Y-m-d",strtotime("+1 week"));
                                            $sqlmain= "select *from schedules  where date_chosen_by_patient>='$today' and date_chosen_by_patient<='$nextweek' "; 
                                                $result= $conn->query($sqlmain);
                
                                                if($result->num_rows==0){
                                                    echo '<tr>
                                                    <td colspan="4">
                                                    <br><br><br><br>
                                                    <center>
                                                    <img src="../img/notfound.svg" width="25%">
                                                    
                                                    <br>
                                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">We  couldnt find anything related to your keywords !</p>
                                                    <a class="non-style-link" href="schedule.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Show all Sessions &nbsp;</font></button>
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
                                                    $title=$row["event"];
                                                    $docname=$row["doctor_name"];
                                                    $scheduledate=$row["date_chosen_by_patient"];
                                                    $scheduletime=$row["time_selected"];
                                                    $pn=$row["patient_name"];
                                                    echo '
                                                    <tr>
                                                    <td style="padding:20px;"> &nbsp;'.
                                                        substr($scheduleid,0,30)
                                                        .'</td>
                                                    <td style="padding:20px;"> &nbsp;'.
                                                        substr($pn,0,30)
                                                        .'</td>
                                                        <td style="padding:20px;"> &nbsp;'.
                                                        substr($title,0,30)
                                                        .'</td>
                                                        <td style="padding:20px;font-size:13px;">
                                                        '.substr($scheduledate,0,10).'
                                                        </td>
                                                        <td style="text-align:center;">
                                                            '.substr($scheduletime,0,5).'
                                                        </td>

                
                                                       
                                                    </tr>';
                                                    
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
                    </td>
                <tr>
            </table>
        </div>
    </div>


</body>
</html>