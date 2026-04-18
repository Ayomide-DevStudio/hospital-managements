<?php 
session_start();
sleep(2);
include("connection.php");
include("functions.php");

$user_data = check_login($conn);
// if(!isset($user_data)){
//     header("HTTP/1.1 404 Not Found");
//     include('404.php');
//     exit();
// }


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
$fname = $_SESSION['fname'];
$lname = $_SESSION['lname'];
$email = $_SESSION['is_logged_in_patient'];

$isOnline= "";
$result001= $conn->query("SELECT login_count,is_online FROM patient WHERE email ='$email'");
 ($patientrow = $result001->fetch_assoc()) ;
    $loginCount = $patientrow["login_count"];
    $isOnline = $patientrow["is_online"];

// $sql = "SELECT is_online FROM patient WHERE email = ?";
// $stmt = $conn->prepare($sql);
// $stmt->bind_param("i", $email);
// $stmt->execute();
// $stmt->bind_result($isOnline);
// $stmt->fetch();

if ($isOnline) {
    $online = '<div class="status online"><span class="tick">&#10004;</span>Online</div>';
} else {
    $offline = '<div class="status offline">Offline</div>';
}

//to check if user has not login on other devices

$d  = "SELECT is_online FROM patient WHERE email = '$email' ";
$q = mysqli_query($conn, $d);
if (mysqli_num_rows($q) > 0){
  $D = mysqli_fetch_assoc($q);
        if ($D['is_online'] === 1 ) {
            $_SESSION['message'] = "You have already logged in from another device. No more sessions allowed for $email now! ";
            header("Location: error.php");
            exit();
        }
    
}





//check to see if user has update 
$result001= $conn->query("SELECT login_count FROM patient WHERE email ='$email'");
 ($count = $result001->fetch_assoc())["login_count"];
 
 if ($count >= 3){
    $result002= $conn->query("SELECT * FROM profiles_upload WHERE email ='$email'");
    if (mysqli_num_rows($result002) == 0){
        echo "<script>alert('Upload your to unfreeze your account!')</script>";
        echo" <script>window.location.href = 'profile_upload.php' ;</script>";
        exit;
    }
 }


// Check if the reminder has already been shown
if (!isset($_SESSION['reminder_shown'])) {
    $reminder = "SELECT * FROM schedules WHERE (patient_name ='$fname' OR patient_name ='$lname') AND patient_email= '$email'";
    $reminder1 = mysqli_query($conn, $reminder);

    if ($reminder1 && mysqli_num_rows($reminder1) > 0) {
        while ($gotten = mysqli_fetch_assoc($reminder1)) {
            $today = date('Y-m-d');
            $scheduleid = $gotten["schedule_id"];
            $docname = $gotten["doctor_name"];
            $Pname = $gotten["patient_name"];
            $Pemail = $gotten["patient_email"];
            $event = $gotten["event"];
            $scheduletime = $gotten["time_selected"];
            $scheduledate = $gotten["date_chosen_by_patient"];
            if ($scheduledate === $today) {
                echo '
                <div id="popup' . $scheduleid . '" class="overlay">
                    <div class="popup">
                        <center>
                            <div style="width: 25%;">
                                <div class="dashboard-items search-items">
                                    <div style="width:100%;">
                                        <div class="h3-search">
                                            Booking Date: ' . substr($scheduledate, 0, 30) . '<br>
                                        </div>
                                        <div class="h1-search">
                                            ' . substr($event, 0, 41) . '<br>
                                        </div>
                                        <div class="h3-search">
                                            Appointment Number:<div class="h1-search">' . $scheduleid . '</div>
                                        </div>
                                        <div class="h3-search">
                                            Dr ' . substr($docname, 0, 30) . '
                                        </div>
                                        <div class="h4-search">
                                            Scheduled Date: ' . $scheduledate . '<br>Starts: <b>@' . substr($scheduletime, 0, 5) . '</b> (24h)
                                        </div>
                                        <br>
                                        <a href="javascript:void(0);" onclick="closePopup(' . $scheduleid . ');">
                                            <button class="login-btn btn-primary-soft btn" style="padding-top:11px;padding-bottom:11px;width:100%">
                                                <font class="tn-in-text">Ok</font>
                                            </button>
                                        </a>
                                    </div>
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






    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/admin.css">
        
    <title>Dashboard</title>
    <style>
        .dashbord-tables{
            animation: transitionIn-Y-over 0.5s;
        }
        .filter-container{
            animation: transitionIn-Y-bottom  0.5s;
        }
        .sub-table,.anime{
            animation: transitionIn-Y-bottom 0.5s;
        }
        /* .popup{
           display: none;
           position: fixed;
           top: 0;
           left: 0;
           width: 100%;
           height: 100%;
           z-index: 1;
           cursor: pointer;
        } */
        /* .popup .popuptext{
            background-color: white;
            color: darkcyan;
            text-align: center;
            min-height: 200px;
            padding: 20px;
            margin: 100px auto;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0.0.0.0.5);
            
        } */
        /* .popup .popuptext ::after{
            content: "";
            position:absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: transparent ;
           
        }
        .popup .show {
            visibilty: visible;
            -webkit-animation: fadeIn 1s;
            animation: fadeIn 1s;
        }
        @-webkit-keyframes fadeIn{
            from {opacity: 0;}
            to{opacity: 1;}
        }
        @keyframes fadeIn{
            from{opacity:0;}
            to{opacity: 1;}
        } */
       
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
    <script>
        // Function to close the popup and redirect to the dashboard
        function closePopup(scheduleId) {
            // Hide the popup with the given ID
            document.getElementById('popup' + scheduleId).style.display = 'none';
            
            <?php $_SESSION['reminder_shown'] = true; ?>
            // Optionally, you can redirect to the dashboard or reload the page
            window.location.href = 'welcome.php';
        }
    </script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Check if the reminder has already been dismissed
        if (!localStorage.getItem('reminderDismissed')) {
            // If not dismissed, show the popup
            document.querySelectorAll('.overlay').forEach(function(popup) {
                popup.style.display = 'block';
            });
        }
    });

    function closePopup(scheduleId) {
        document.getElementById('popup' + scheduleId).style.display = 'none';
        
        // Set a flag in local storage to prevent the popup from appearing again
        localStorage.setItem('reminderDismissed', 'true');
        
        // Redirect to the dashboard
        window.location.href = 'welcome.php';
    }
</script>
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
                                    <img src="img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title"><?php echo "Hello<br>". $lname;  ?>..</p>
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
                    
                    <td class="menu-btn menu-icon-profile menu-active menu-icon-profile-active" >
                        
                        <a href="profile.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Profile</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor">
                        <a href="finance.php" class="non-style-link-menu"><div><p class="menu-text">Payment history</p></a></div>
                    </td>
                </tr>
                
                <tr class="menu-row" >
                <td class="menu-btn menu-icon-schedule ">
                        <a href="schedule.php" class="non-style-link-menu "><div><p class="menu-text">Schedule</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="bookings.php" class="non-style-link-menu"><div><p class="menu-text">My Bookings</p></a></div>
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
                            <p style="font-size: 23px;padding-left:12px;font-weight: 600;margin-left:20px;">Dashboard</p>
                          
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


                                 $doctorrow = $conn->query("SELECT  * FROM  doctorss");
                                 $appointmentrow = $conn->query("SELECT * FROM schedules WHERE date_chosen_by_patient>='$today';");
                                 $schedulerow = $conn->query("SELECT * FROM  schedules WHERE date_chosen_by_patient ='$today';");
                                 $notification = $conn->query("SELECT * FROM  user_notifications WHERE email ='$email';");


                                ?>
                                </p>
                            </td>
                            <td width="10%">
                                <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="img/calendar.svg" width="100%"></button>
                            </td>
        
        
                        </tr>
                <tr>
                    <td colspan="4" >
                        
                    <center>
                    <table class="filter-container doctor-header patient-header" style="border: none;width:95%" border="0" >
                    <tr>
                        <td >
                            <h3>Welcome!</h3>
                            <h1><?php echo $fname ; ?>.</h1>


                            <form method="GET">
                            <a class="non-style-link"><button type="submit" name="info" class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;margin-left: 900px;padding:10px;"<font class="tn-in-text">&nbsp;<img src="img/info.svg">&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                            </form>
                            <?php 
                            if ($_GET){
                                $info = $_GET['info'];
                                
                                    echo '
                                    <div id="popup1" class="overlay">
                                    <div class="popup">
                                    <center>
                                    
                                        <h2>Registration info.</h2>
                                        <a class="close" href="welcome.php">&times;</a>
                                        <div class="content">
                                        
                                        After a successfully login you are expected to upload your profile which after you generate your hospital id to further enhance you to use your account for it purpose and the create a a secret security question to strengthen your account for it use and all must be done between 3 successfull login.thank you!
                                            
                                        </div>
                                       
                                        
                
                                        </div>
                                     
                                    </center>
                            </div>
                            </div>';
                                
                            }
                            

                            
                            ?>

                            <p>Haven't any idea about doctors? no problem let's jump in to 
                                <a href="doctors.php" class="non-style-link"><b>"All Doctors"</b></a> section or 
                                <a href="schedule.php" class="non-style-link"><b>"Sessions"</b> </a><br>
                                Track your past and future appointments history.<br>Also find out the expected arrival time of your doctor or medical consultant.<br><br>
                                
                                <a href="viewid.php" class="non-style-link"><b>"View Hos. Id"</b> </a>
                            </p>
                            
                            <h3>Channel a Doctor Here</h3>
                            <form  method="post" style="display: flex">

                                <input type="search" name="search" class="input-text " placeholder="Search Doctor and We will Find The Session Available" list="doctors" style="width:45%;">&nbsp;&nbsp;
                                
                                <?php
                                   
                                if ($_POST){
                                    $searchi = $_POST['search'];
                                    $sele ="SELECT title,doctor_name,doctor_email,phone,specialities FROM doctorss WHERE doctor_name LIKE '%$searchi%'";
                                    $query = mysqli_query($conn, $sele);
                                    $sr = mysqli_fetch_assoc($query);
                                    $doct = $sr['title'];
                                    $docname = $sr['doctor_name'];
                                    $special = $sr['specialities'];
                                    $demail = $sr['doctor_email'];
                                    $phone = $sr['phone'];
                                    echo '   <div id="popup1" class="overlay">
                                    <div class="popup">
                                    <center>
                                    
                                        <h2>Search Result</h2>
                                        <a class="close" href="welcome.php">&times;</a>
                                        <div class="content">
                                    
                                        <b>Doctor Name:     '.$doct.' '.$docname.'<br></b>
                                        <b>Specialities:    '.$special.'<br></b>
                                        <b>Email:           '.$demail.'<br></b>
                                        <b>Telephone:       '.$phone.'<br></b>
                                        <form method="POST">
                                        <input type="checkbox" name="fav" id="check" value="favorite">
                                        <label for="check"><b>My doctor</b></label> <br>
                                        <div style="display: flex;justify-content: center;">
                                            <a  class="non-style-link">
                                                <button name="ok" class="btn-primary btn" style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;">
                                                    <font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;
                                                    </font>
                                                </button>
                                            </a>
                                        </div>
                                        </form>
                                            
                                        </div>
                                       
                                        
                
                                        </div>
                                     
                                    </center>
                            </div>
                            </div>';

                                }
                               if ($_POST){
                                $_POST['ok']="";
                                $fav='NULL';
                                 $fav = $_POST['fav'];
                                 if ($_POST['ok'] && !empty($_POST['ok'])){
                                    $insert = "INSERT INTO fav_doctor(patient_name,patient_email,doctor_name,doctor_email,fav) VALUES('$fname$lname','$email','$docname','$demail','$fav')";
                                    $querys=mysqli_query($conn, $insert);
                                    if($querys){
                                        echo "<script>alert('Congratulations! Dr.$docname. is now your personal doctor.');</script>";
                                        echo "<script>window.location.href='welcome.php';</script>";
                                        exit; 
                                    }else{
                                        echo "WARNINGS: Couldnt complete task!!";
                                    }
                                 }else{
                                    echo "field is empty";
                                 }
                               }
                                ?>
                                
                           
                                <input type="Submit" value="Search" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">
                            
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
                                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('img/icons/doctors-hover.svg');"></div>
                                                    </div>
                                                </td>
                                                <td style="width: 25%;">
                                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex;">
                                                        <div>
                                                                <div class="h1-dashboard">
                                                                    <?php    echo $loginCount  ?>
                                                                </div><br>
                                                                <div class="h3-dashboard">
                                                                    Login times &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                </div>
                                                        </div>
                                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('img/icons/patients-hover.svg');"></div>
                                                    </div>
                                                </td>
                                                </tr>
                                                <tr>
                                                <td style="width: 25%;">
                                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex; ">
                                                        <div>
                                                                <div class="h1-dashboard" >
                                                                    <?php    echo $appointmentrow ->num_rows  ?>
                                                                </div><br>
                                                                <div class="h3-dashboard" >
                                                                    NewBooking &nbsp;&nbsp;
                                                                </div>
                                                        </div>
                                                                <div class="btn-icon-back dashboard-icons" style="margin-left: 0px;background-image: url('img/icons/book-hover.svg');"></div>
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
                                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('img/icons/session-iceblue.svg');"></div>
                                                    </div>
                                                </td>
                                                
                                            </tr>
                                            <td style="width: 25%;">
                                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex;padding-top:21px;padding-bottom:21px;">
                                                        <div>
                                                                <div class="h1-dashboard">
                                                                    <?php   echo $notification ->num_rows  ?>
                                                                </div><br>
                                                                <div class="h3-dashboard" style="font-size: 15px">
                                                                    New Notifications
                                                                </div>
                                                        </div>
                                                        <a href='viewnotifications.php'><div class="btn-icon-back dashboard-icons" style="background-image: url('img/icons/view-iceblue.svg');"></div></a>
                                                    </div>
                                                </td>
                                        </table>
                                    </center>








                                </td>
                                <td>


                            
                                    <p style="font-size: 20px;font-weight:600;padding-left: 40px;" class="anime">Your Upcoming Booking</p>
                                    <center>
                                        <div class="abc scroll" style="height: 250px;padding: 0;margin: 0;">
                                        <table width="85%" class="sub-table scrolldown" border="0" >
                                        <thead>
                                            
                                        <tr>
                                        <th class="table-headin">
                                                    
                                                
                                                    Appoint. Number
                                                    
                                                    </th>
                                                <th class="table-headin">
                                                    
                                                
                                                My Hos.Id
                                                
                                                </th>
                                                
                                                <th class="table-headin">
                                                    Doctor
                                                </th>
                                                <th class="table-headin">
                                                    
                                                    Sheduled Date 
                                                    
                                                </th>
                                                    
                                                </tr>
                                        </thead>
                                        <tbody>
                                        
                                            <?php
                                            $to = "SELECT * FROM generated_ids WHERE email = '$email'";
                                            $todo = mysqli_query($conn, $to);
                                            if ($todo->num_rows > 0){
                                                $todos=$todo->fetch_assoc();
                                                $pat_id = $todos['patient_id'];
                                            }else{
                                                echo "<h3><b>You have no hospital id yet!,create your profile now.</b></h3>";
                                            }
                                           

                                                $pat_id = "";
                                                $nextweek=date("Y-m-d",strtotime("+1 week"));
                                                $sqlmain= "SELECT * FROM schedules  WHERE  patient_email='$email' AND date_chosen_by_patient >='$today' ORDER BY schedules.timestamp ASC";
                                                
                                                $result= $conn->query($sqlmain);
                
                                                if($result->num_rows==0){
                                                    echo '<tr>
                                                    <td colspan="4">
                                                    <br><br><br><br>
                                                    <center>
                                                    <img src="img/notfound.svg" width="25%">
                                                    
                                                    <br>
                                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">Nothing to show here!</p>
                                                    <a class="non-style-link" href="schedule.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Channel a Doctor &nbsp;</font></button>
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
                                                    $event=$row["event"];
                                                    $scheduledate=$row["date_chosen_by_patient"];
                                                    $scheduletime=$row["time_selected"];
                                                   
                                                    echo '<tr>
                                                        <td style="padding:30px;font-size:25px;font-weight:700;"> &nbsp;'.
                                                        $scheduleid
                                                        .'</td>
                                                        <td style="padding:20px;"> &nbsp;'.
                                                        substr($todos['patient_id'],0,30)
                                                        .'</td>
                                                        <td>
                                                        '.substr($docname,0,20).'
                                                        </td>
                                                        <td style="text-align:center;">
                                                            '.substr($scheduledate,0,10).' '.substr($scheduletime,0,5).'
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

    <script>
        function closePopup(scheduleId) {
            document.getElementById('popup' + scheduleId).style.display = 'none';
            window.location.href = 'welcome.php';
        }
    </script>

</body>
</html>










