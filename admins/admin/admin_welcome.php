<?php 
session_start();

sleep(2);
include("connection.php");
include("functions.php");

  //check if the user is logged in with the right credentials
  if (!isset($_SESSION['fname'])  || !isset($_SESSION['staff_id']) || $_SESSION['lname']!== 'Admin') {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$name = $_SESSION['fname'];
$StaffID = $_SESSION['staff_id'];

  $user_data = check_login($conn);
  if (!$user_data){
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
  }

                // ob_start();
                // // List of settings and their corresponding pages
                // $settingsPages = [
                //     'add new staff' => 'register_staff.php',
                //     'view password' => 'viewpass.php',
                //     'check account if active' => 'checkactive.php',
                //     'reactivate account' => 'reactivate_staff.php',
                //     'patient bio' => 'view_bio.php',
                //     'delete patient profile' => 'delete_patient_profile.php',
                //     'manage staff ' => 'staffdelete.php',
                //     'payment history' => 'view_finance.php',
                //     'settings' => 'check.php',
                //     'change my password' => 'check.php',
                //     'change staff password' => 'forgot_password.php',
                //     // Add more settings as needed
                // ];


                // if ($_SERVER["REQUEST_METHOD"] == "POST") {
                //     // Retrieve the search query
                //     $searchQuery = isset($_POST['search']) ? test_input($_POST['search']) : '';

                //     // Convert the search query to lowercase for case-insensitive comparison
                //     $searchQuery = strtolower($searchQuery);

                //     // Check if the search query matches any setting
                //     if (array_key_exists($searchQuery, $settingsPages)) {
                //         // Redirect to the corresponding page
                //         header("Location: " . $settingsPages[$searchQuery]);
                //         exit();
                //     } else {
                //         // If no match found, redirect to a default page or show an error
                //         echo "<script>alert('No matching settings found. Please try again.');</script>";
                //         // header("Location: admin_welcome.php"); 
                //         // exit();
                //     }
                // }
                // ob_end_flush();

                // List of settings and their corresponding pages
                    $settingsPages = [
                        'add new staff' => 'register_staff.php',
                        'view password' => 'viewpass.php',
                        'check account if active' => 'checkactive.php',
                        'reactivate account' => 'reactivate_staff.php',
                        'patient bio' => 'view_bio.php',
                        'delete patient profile' => 'delete_patient_profile.php',
                        'manage staff ' => 'staffdelete.php',
                        'payment history' => 'view_finance.php',
                        'settings' => 'check.php',
                        'change my password' => 'check.php',
                        'change staff password' => 'forgot_password.php',
                        'make payment' => 'make.php',
                        'report' => 'report.php',
                        'reset patient account' => 'reset_pAccount.php',
                        // Add more settings as needed
                    ];

                   

                    $suggestions = [];

                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        // Retrieve the search query
                        $searchQuery = isset($_POST['search']) ? test_input($_POST['search']) : '';

                        // Convert the search query to lowercase for case-insensitive comparison
                        $searchQuery = strtolower($searchQuery);

                        // Find all pages that match the search query
                        foreach ($settingsPages as $key => $page) {
                            if (strpos($key, $searchQuery) !== false) {
                                $suggestions[$key] = $page;
                            }
                        }

                        // If only one match is found, redirect to that page
                        if (count($suggestions) == 1) {
                            $onlyMatch = array_values($suggestions)[0];
                            header("Location: " . $onlyMatch);
                            exit();
                        } elseif (count($suggestions) > 1) {
                            // If multiple matches are found, display them as suggestions
                            echo "<p>Did you mean:</p>";
                            echo "<ul>";
                            foreach ($suggestions as $key => $page) {
                                echo "<li><a href='" . $page . "'>" . ucwords($key) . "</a></li>";
                            }
                            echo "</ul>";
                        } else {
                            // If no matches found, display an error
                            echo "<script>alert('No matching settings found. Please try again.');</script>";
                        }
                    }

                    $isOnline= "";
                    $result001= $conn->query("SELECT is_online FROM admin WHERE staff_id ='$StaffID'");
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
                        $_SESSION['isOnline'] = $offline;
                    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <!-- <script src="restrict.js"><script> -->
        
    <title>Admin Dashboard</title>
    <style>
        .dashbord-tables{
            animation: transitionIn-Y-over 0.5s;
        }
        .filter-container{
            animation: transitionIn-Y-bottom  0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }

        @media screen and (max-width: 600px) {
             .login {
                width: calc(100% - 20px);
             
            } 
          
            .container {
                flex-direction: column;
                padding: 5px;
            }
            
            .menu {
                width: 100%;
                margin-bottom: 15px;
            }
            
            .dash-body {
                width: 100%;
                margin-top: 15px;
            }
            
            .profile-container td {
                text-align: center;
            }
            
            .header-search {
                flex-direction: column;
                align-items: center;
            }
            
            .header-searchbar {
                margin-bottom: 5px;
            }
            
            .filter-container {
                padding: 5px;
            }
            
            .sub-table {
                margin-top: 5px;
            }
   
        }
        
        /* Responsive Design */
        /* @media screen and (max-width: 600px) {
            .container {
                flex-direction: column;
                padding: 10px;
            }
            
            .menu {
                width: 100%;
                margin-bottom: 15px;
            }
            
            .dash-body {
                width: 100%;
                margin-top: 15px;
            }
            
            .profile-container td {
                text-align: center;
            }
            
            .header-search {
                flex-direction: column;
                align-items: center;
            }
            
            .header-searchbar {
                margin-bottom: 10px;
            }
            
            .filter-container {
                padding: 10px;
            }
            
            .sub-table {
                margin-top: 10px;
            }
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
    
    
</head>
<body>
  <div class="login">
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
                                    <a href="check.php"><p class="profile-subtitle">admin</p></a>
                                    <p class="profile-subtitle"><?php echo $isOnline ;?></p>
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
                        <a href="admin_welcome.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Dashboard</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor ">
                        <a href="doctors.php" class="non-style-link-menu "><div><p class="menu-text">Doctors</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-schedule">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Schedule</p></div></a>
                    </td>
                </tr>
                <!-- <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="appointment.php" class="non-style-link-menu"><div><p class="menu-text">Appointment</p></a></div>
                    </td>
                </tr> -->
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-patient">
                        <a href="patient.php" class="non-style-link-menu"><div><p class="menu-text">Patients</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="finance.php" class="non-style-link-menu"><div><p class="menu-text">Finance</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    
                    <td class="menu-btn menu-icon-profile  menu-icon-profile-active" >
                        
                        <a href="edit.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Edit</p></a></div></a>
                    </td>
                </tr>
            </table>
        </div>
    
        <div class="dash-body" style="margin-top: 15px">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;" >
                        
                        <tr >
                            
                            <td colspan="2" class="nav-bar" >
                                
                                <form  method="POST" class="header-search">
                                    <!-- <label class="label-td" id="search">SEARCH PAGE:</label> -->
                                    <input type="search" name="search" class="input-text header-searchbar" placeholder="Search any page / settings..." list="doctors">&nbsp;&nbsp;

                                    <input type="Submit" value="Search" class="login-btn btn-primary-soft btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">
                                
                                </form>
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


                                $total_drugs= 0;
                                 $patientrow = $conn->query("SELECT  * FROM patient;");
                                 $doctorrow = $conn->query("SELECT  * FROM  doctorss;");
                                 $appointmentrow = $conn->query("SELECT * FROM schedules WHERE date_chosen_by_patient>='$today';");
                                 $schedulerow = $conn->query("SELECT * FROM  schedules WHERE date_chosen_by_patient ='$today';");
                                 $query = "SELECT * FROM drug_inventory";
                                 $result = mysqli_query($conn, $query);
                                 if(mysqli_num_rows($result) > 0 ){
                                   while( $row = mysqli_fetch_assoc($result)){
                                        $batch = (int)$row['quantity']; // Assuming 'quantity' holds the total number of drugs in stock
                                    
                                        $total_drugs += $batch;
                                    }
                                 }
                                 $totalstaff = $conn->query("SELECT  * FROM staffs_db;");

                                 //for available doctor
                        

                                 $doctorOnlineQuery = $conn->query("SELECT COUNT(*) as online_count FROM staffs_db WHERE is_online = 1 AND designation = 'doctor'");
                                 $doctorOnline = $doctorOnlineQuery->fetch_assoc();

                                ?>
                                </p>
                            </td>
                            <td width="10%">
                                <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="../img/calendar.svg" width="100%"></button>
                            </td>
        
        
                        </tr>
                <tr>
                    <td colspan="4">
                        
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
                                                    Doctors &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                </div>
                                        </div>
                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('../img/icons/doctors-hover.svg');"></div>
                                    </div>
                                </td>
                                <td style="width: 25%;">
                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex;">
                                        <div>
                                                <div class="h1-dashboard">
                                                    <?php    echo $patientrow->num_rows  ?>
                                                </div><br>
                                                <div class="h3-dashboard">
                                                    Patients &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                </div>
                                        </div>
                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('../img/icons/patients-hover.svg');"></div>
                                    </div>
                                </td>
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
                                                <div class="btn-icon-back dashboard-icons" style="margin-left: 0px;background-image: url('../img/icons/book-hover.svg');"></div>
                                    </div>
                                </td>
                                <td style="width: 25%;">
                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex;padding-top:26px;padding-bottom:26px;">
                                        <div>
                                                <div class="h1-dashboard">
                                                    <?php    echo $schedulerow ->num_rows  ?>
                                                </div><br>
                                                <div class="h3-dashboard" >
                                                    Today Sessions
                                                </div>
                                        </div>
                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('../img/icons/session-iceblue.svg');"></div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                            <td style="width: 25%;">
                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex;padding-top:26px;padding-bottom:26px;">
                                        <div>
                                                <div class="h1-dashboard">
                                                    <?php    echo $total_drugs  ?>
                                                </div><br>
                                                <div class="h3-dashboard" style="font-size: 15px">
                                                    Total Drugs
                                                </div>
                                        </div>
                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('../img/icons/doctors-hover.svg');"></div>
                                    </div>
                                </td>
                                <td style="width: 25%;">
                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex;padding-top:26px;padding-bottom:26px;">
                                        <div>
                                                <div class="h1-dashboard">
                                                    <?php    echo $totalstaff  ->num_rows  ?>
                                                </div><br>
                                                <div class="h3-dashboard" style="font-size: 15px">
                                                    Total Staffs
                                                </div>
                                        </div>
                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('../img/icons/patients-hover.svg');"></div>
                                    </div>
                                </td>
                                <td style="width: 25%;">
                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex;padding-top:26px;padding-bottom:26px;">
                                        <div>
                                                <div class="h1-dashboard">
                                                    <?php  echo  $doctorOnline['online_count']; ?>
                                                </div><br>
                                                <div class="h3-dashboard" style="font-size: 15px">
                                                   Available Doctor 
                                                </div>
                                        </div>
                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('../img/icons/session-iceblue.svg');"></div>
                                    </div>
                                </td>
                                <td style="width: 25%;">
                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex;padding-top:26px;padding-bottom:26px;">
                                        <div>
                                                <div class="h1-dashboard">
                                                    <?php    //echo $schedulerow ->num_rows  ?>
                                                </div><br>
                                                <div class="h3-dashboard" style="font-size: 15px">
                                                    not yet
                                                </div>
                                        </div>
                                                <div class="btn-icon-back dashboard-icons" style="background-image: url('../img/icons/session-iceblue.svg');"></div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </center>
                    </td>
                </tr>






                <tr>
                    <td colspan="4">
                        <table width="100%" border="0" class="dashbord-tables">
                            <tr>
                                <td>
                                    <p style="padding:10px;padding-left:48px;padding-bottom:0;font-size:23px;font-weight:700;color:var(--primarycolor);">
                                        Upcoming Appointments 
                                    </p>
                                    <p style="padding-bottom:19px;padding-left:50px;font-size:15px;font-weight:500;color:#212529e3;line-height: 20px;">
                                        Here's are the Upcoming Appointments <br>
                                        More details available in @Appointment section.
                                    </p>

                                </td>
                                <td>
                                    <p style="text-align:right;padding:10px;padding-right:48px;padding-bottom:0;font-size:23px;font-weight:700;color:var(--primarycolor);">
                                        Upcoming Sessions  until Next <?php  
                                        echo date("l",strtotime("+1 week"));
                                        ?>
                                    </p>
                                    <p style="padding-bottom:19px;text-align:right;padding-right:50px;font-size:15px;font-weight:500;color:#212529e3;line-height: 20px;">
                                        Here's Quick access to Upcoming Sessions that Scheduled until 7 days<br>
                                        Add,Remove and Many features available in @Schedule section.
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <td width="50%">
                                    <center>
                                        <div class="abc scroll" style="height: 200px;">
                                        <table width="85%" class="sub-table scrolldown" border="0">
                                        <thead>
                                        <tr>    
                                                <th class="table-headin" style="font-size: 12px;">
                                                        
                                                    Appointment number
                                                    
                                                </th>
                                                <th class="table-headin">
                                                    Patient Id
                                                </th>
                                                <th class="table-headin">
                                                    Patient Name
                                                </th>
                                                <th class="table-headin">
                                                    
                                                
                                                    Doctor
                                                    
                                                </th>
                                                <th class="table-headin">
                                                    
                                                
                                                    Session
                                                    
                                                </th>
                                                <th class="table-headin">
                                                    
                                                
                                                    Date
                                                    
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        
                                            <?php
                                            $nextweek=date("Y-m-d",strtotime("+1 week"));
                                            $sqlmain = "SELECT * FROM schedules 
                                            INNER JOIN patient ON schedules.patient_email = patient.email
                                            INNER JOIN generated_ids ON schedules.patient_email = generated_ids.email
                                            WHERE schedules.date_chosen_by_patient >= '$today' 
                                            ORDER BY schedules.timestamp ASC";
                                
                                $result = $conn->query($sqlmain);
                                
                                if ($result->num_rows == 0) {
                                    echo '<tr>
                                            <td colspan="3">
                                            <br><br><br><br>
                                            <center>
                                            <img src="../img/notfound.svg" width="25%">
                                            <br>
                                            <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">No appointment </p>
                                            <a class="non-style-link" href="appointment.php">
                                                <button class="login-btn btn-primary-soft btn" style="display: flex;justify-content: center;align-items: center;margin-left:20px;">
                                                    &nbsp; Show all Appointments &nbsp;
                                                </button>
                                            </a>
                                            </center>
                                            <br><br><br><br>
                                            </td>
                                          </tr>';
                                } else {
                                    for ($x = 0; $x < $result->num_rows; $x++) {
                                        $row = $result->fetch_assoc();
                                        $scheduleid = $row["schedule_id"];
                                        $pat_id = $row["patient_id"];
                                        $pat_name = $row["patient_name"];
                                        $pat_email = $row["patient_email"];
                                        $docname = $row["doctor_name"];
                                        $event = $row["event"];
                                        $scheduledate = $row["date_chosen_by_patient"];
                                        $scheduletime = $row["timestamp"];
                                
                                        echo '<tr>
                                                <td style="text-align:center;font-size:23px;font-weight:500; color: var(--btnnicetext);padding:20px;">
                                                    ' . $scheduleid . '
                                                </td>
                                                <td style="font-weight:600;"> &nbsp;' . substr($pat_id, 0, 25) . '</td>
                                                <td style="font-weight:600;"> &nbsp;' . substr($pat_name, 0, 25) . '</td>
                                                <td style="font-weight:600;"> &nbsp;' . substr($docname, 0, 25) . '</td>
                                                <td>' . substr($event, 0, 15) . '</td>
                                                <td>'.substr($scheduledate,0,10).'</td>
                                              </tr>';
                                    }
                                }
                                
                                                 
                                            ?>
                 
                                            </tbody>
                
                                        </table>
                                        </div>
                                        </center>
                                </td>
                                <td width="50%" style="padding: 0;">
                                    <center>
                                        <div class="abc scroll" style="height: 200px;padding: 0;margin: 0;">
                                        <table width="85%" class="sub-table scrolldown" border="0" >
                                        <thead>
                                        <tr>
                                                <th class="table-headin">
                                                    
                                                
                                                Session Title
                                                
                                                </th>
                                                
                                                <th class="table-headin">
                                                    Doctor
                                                </th>
                                                <th class="table-headin">
                                                    
                                                    Sheduled Date & Time
                                                    
                                                </th>
                                                    
                                                </tr>
                                        </thead>
                                        <tbody>
                                        
                                            <?php
                                            $nextweek=date("Y-m-d",strtotime("+1 week"));
                                            $sqlmain="SELECT * FROM schedules  INNER JOIN doctorss ON schedules.doctor_name=doctorss.doctor_name  WHERE schedules.date_chosen_by_patient >='$today'AND schedules.date_chosen_by_patient<='$nextweek' ORDER BY schedules.timestamp DESC";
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
                                                    $docname=$row["doctor_name"];
                                                    $event=$row["event"];
                                                    $scheduledate=$row["date_chosen_by_patient"];
                                                    $scheduletime=$row["timestamp"];
                                                    echo '<tr>
                                                        <td style="padding:20px;"> &nbsp;'.
                                                        substr($event,0,30)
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
                            <tr>
                                <td>
                                    <center>
                                        <a href="appointment.php" class="non-style-link"><button class="btn-primary btn" style="width:85%">Show all Appointments</button></a>
                                    </center>
                                </td>
                                <td>
                                    <center>
                                        <a href="schedule.php" class="non-style-link"><button class="btn-primary btn" style="width:85%">Show all Sessions</button></a>
                                    </center>
                                </td>
                            </tr>
                        </table>
                    </td>

                </tr>
                        </table>
                        </center>
                        </td>
                </tr>
            </table>
        </div>
    </div>

    </div>
</body>
</html>