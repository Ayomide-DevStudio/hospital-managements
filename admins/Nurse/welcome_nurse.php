<?php 
sleep(2);
include("connection.php");
include("functions.php");

session_start();

  $user_data = check_login($conn);
  if(!isset($user_data)){
    header("location: ../staff_index.php");
    exit;
  }

        //check if the user is logged in with the right credentials
        if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Nurse') {
            // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
            header("HTTP/1.1 404 Not Found");
            include('404.php');
            exit();
        }
        $name = $_SESSION['staff_name'];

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
        } else {
            $offline = '<div class="status offline">You are offline</div>';
        }
?>





 
        <!-- <div class="navbar">
            <ul>
                
                <li><a href="schedule.php">Schedule Appointment</a></li> -->
                <!-- <li><a href="add_patient.php">Register Patient</a></li> -->
                <!-- <li><a href="view_patients.php">View Patients</a></li>
                <li><a href="admit_patient.php">Admit Patient</a></li>
                <li><a href="generate_id.php">Generate Patient ID</a></li>
                <li><a href="discharge.php">Patients due for discharge</a></li>
                <li><a href="treatment.php">Treatment Appointment</a></li>
                <li><a href="dr_refers.php">Doctor refers </a></li>
                <li><a href="logout.php">Logout</a></li> -->
            <!-- </ul>
        </div>
    </nav>
     -->










</body>
</html>



















<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
        
    <title>Nurse Dashboard</title>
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
                                    <p class="profile-subtitle">Nurse</p>
                                    <p class="profile-subtitle"><?php echo $online ;?></p>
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
                        <a href="welcome_nurse.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Dashboard</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor ">
                        <a href="dr_refers.php" class="non-style-link-menu "><div><p class="menu-text">Doctor-refer</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-schedule">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Schedule</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="discharge.php" class="non-style-link-menu"><div><p class="menu-text">Discharge</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-patient">
                        <a href="patient.php" class="non-style-link-menu"><div><p class="menu-text">Patients</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    
                    <td class="menu-btn menu-icon-profile  menu-icon-profile-active" >
                        
                        <a href="edit.php" class="non-style-link-menu "><div><p class="menu-text">Edit</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-session ">
                        <a href="admit_patient.php" class="non-style-link-menu "><div><p class="menu-text">Admit Patient</p></a></div>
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
                            
                            <td colspan="2" class="nav-bar" >
                                
                                <form  method="POST" class="header-search">
        
                                    <input type="search" name="search" class="input-text header-searchbar" placeholder="Search Doctor name " list="doctors">&nbsp;&nbsp;
                                    
                                    <?php
                                           
                                if ($_POST){
                                    $searchi = "";
                                    $searchi = $_POST['search'];
                                    $sele ="SELECT title,doctor_name,specialities FROM doctorss WHERE doctor_name LIKE '%$searchi%'";
                                    $query = mysqli_query($conn, $sele);
                                    while($sr = mysqli_fetch_assoc($query)){
                                    $doct = $sr['title'];
                                    $docname = $sr['doctor_name'];
                                    $special = $sr['specialities'];
                                    echo '   <div id="popup1" class="overlay">
                                    <div class="popup">
                                    <center>
                                    
                                        <h2>Search Result</h2>
                                        <a class="close" href="welcome_nurse.php">&times;</a>
                                        <div class="content">
                                    
                                        <b>Doctor Name: '.$doct.' '.$docname.'<br></b>
                                        <b>Specialities: '.$special.'<br></b>
                                        <p>Hi <a href="">Doctor</a></p>
                                     
                                            
                                        </div>
                                       
                                        
                
                                        </div>
                                     
                                    </center>
                            </div>
                            </div>';}

                                }
                                    ?>
                                    
                               
                                    <input type="Submit" value="Search" class="login-btn btn-primary-soft btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">
                                
                                </form>
                                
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


                                $patientrow = $conn->query("SELECT  * FROM patient;");
                                 $doctorrow = $conn->query("SELECT  * FROM  admitted WHERE discharge <= '$today';");
                                 $appointmentrow = $conn->query("SELECT * FROM admitted" );
                                 $schedulerow = $conn->query("SELECT * FROM  schedules WHERE date_chosen_by_patient ='$today';");
                                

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
                                                    Due for Discharge 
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
                                                    Admitted patient &nbsp;&nbsp;
                                                </div>
                                        </div>
                                                <div class="btn-icon-back dashboard-icons" style="margin-left: 0px;background-image: url('../img/icons/book-hover.svg');"></div>
                                    </div>
                                </td>
                                <td style="width: 25%;">
                                    <div  class="dashboard-items"  style="padding:20px;margin:auto;width:95%;display: flex;padding-top:26px;padding-bottom:26px;">
                                        <div>
                                                <div class="h1-dashboard">
                                                    <?php  echo $schedulerow ->num_rows  ?>
                                                </div><br>
                                                <div class="h3-dashboard" >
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
                </tr>






                <tr>
                    <td colspan="4">
                        <table width="100%" border="0" class="dashbord-tables">
                            <tr>
                                <td>
                                    <p style="padding:10px;padding-left:48px;padding-bottom:0;font-size:23px;font-weight:700;color:var(--primarycolor);">
                                        Upcoming Appointments until Next <?php  
                                        echo date("l",strtotime("+1 week"));
                                        ?>
                                    </p>
                                    <p style="padding-bottom:19px;padding-left:50px;font-size:15px;font-weight:500;color:#212529e3;line-height: 20px;">
                                        Here's Quick access to Upcoming Appointments until 7 days<br>
                                        More details available in @Appointment section.
                                    </p>

                                </td>
                                <td>
                                    <p style="text-align:right;padding:10px;padding-right:48px;padding-bottom:0;font-size:23px;font-weight:700;color:var(--primarycolor);">
                                        Upcoming Discharge  until Next <?php  
                                        echo date("l",strtotime("+1 week"));
                                        ?>
                                    </p>
                                    <p style="padding-bottom:19px;text-align:right;padding-right:50px;font-size:15px;font-weight:500;color:#212529e3;line-height: 20px;">
                                        Here's Quick access to Upcoming discharge Sessions that Scheduled until 7 days<br>
                                        Add,Remove and Many features available in @Discharge section.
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
                                            </tr>
                                        </thead>
                                        <tbody>
                                        
                                            <?php
                                            $nextweek=date("Y-m-d",strtotime("+1 week"));
                                            $sqlmain="SELECT * FROM schedules  INNER JOIN patient  INNER JOIN generated_ids WHERE schedules.date_chosen_by_patient >='$today' ORDER BY schedules.timestamp ASC";

                                                $result= $conn->query($sqlmain);
                
                                                if($result->num_rows==0){
                                                    echo '<tr>
                                                    <td colspan="3">
                                                    <br><br><br><br>
                                                    <center>
                                                    <img src="../img/notfound.svg" width="25%">
                                                    
                                                    <br>
                                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">We  couldnt find anything related to your keywords !</p>
                                                    <a class="non-style-link" href="appointment.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Show all Appointments &nbsp;</font></button>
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
                                                    $pat_id=$row["patient_id"];
                                                    $pat_name=$row["patient_name"];
                                                    $pat_email=$row["patient_email"];
                                                    $docname=$row["doctor_name"];
                                                    $event=$row["event"];
                                                    $scheduledate=$row["date_chosen_by_patient"];
                                                    $scheduletime=$row["timestamp"];
                                                    echo '<tr>


                                                        <td style="text-align:center;font-size:23px;font-weight:500; color: var(--btnnicetext);padding:20px;">
                                                            '.$scheduleid.'
                                                            
                                                        </td>
                                                        <td style="font-weight:600;"> &nbsp;'.
                                                        
                                                        substr($pat_id,0,25)
                                                        .'</td >
                                                        <td style="font-weight:600;"> &nbsp;'.
                                                        
                                                        substr($pat_name,0,25)
                                                        .'</td >
                                                        <td style="font-weight:600;"> &nbsp;'.
                                                        
                                                            substr($docname,0,25)
                                                            .'</td >
                                                           
                                                        
                                                        <td>
                                                        '.substr($event,0,15).'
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
                                <td width="50%" style="padding: 0;">
                                    <center>
                                        <div class="abc scroll" style="height: 200px;padding: 0;margin: 0;">
                                        <table width="85%" class="sub-table scrolldown" border="0" >
                                        <thead>
                                        <tr>
                                                <th class="table-headin">
                                                    
                                                
                                                Patient Id
                                                
                                                </th>
                                                
                                                <th class="table-headin">
                                                    Name
                                                </th>
                                                <th class="table-headin">
                                                    
                                                    Discharge date
                                                    
                                                </th>
                                                    
                                                </tr>
                                        </thead>
                                        <tbody>
                                        
                                            <?php
                                            $nextweek=date("Y-m-d",strtotime("+1 week"));
                                            $sqlmain="SELECT * FROM admitted  WHERE discharge >='$today'AND discharge <='$nextweek' ORDER BY discharge DESC";
                                                $result= $conn->query($sqlmain);
                
                                                if($result->num_rows==0){
                                                    echo '<tr>
                                                    <td colspan="4">
                                                    <br><br><br><br>
                                                    <center>
                                                    <img src="../img/notfound.svg" width="25%">
                                                    
                                                    <br>
                                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">Couldnt find anything related to you !</p>
                                                    <a class="non-style-link" href="discharge.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Show all discharge date &nbsp;</font></button>
                                                    </a>
                                                    </center>
                                                    <br><br><br><br>
                                                    </td>
                                                    </tr>';
                                                    
                                                }
                                                else{
                                                for ( $x=0; $x<$result->num_rows;$x++){
                                                    $row=$result->fetch_assoc();
                                                    $hos_id=$row["hospital_id"];
                                                    $fname=$row["fullname"];
                                                    $email=$row["email"];
                                                    $scheduledate=$row["discharge"];
                                                 
                                                    echo '<tr>
                                                        <th style="padding:20px;"> &nbsp;'.
                                                        substr($hos_id,0,30)
                                                        .'</th>
                                                        <th>
                                                        '.substr($fname,0,20).'
                                                        </th>
                                                        <td style="text-align:center;">
                                                            '.substr($scheduledate,0,10).' 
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
                                        <a href="schedule.php" class="non-style-link"><button class="btn-primary btn" style="width:85%">Show all Schedule</button></a>
                                    </center>
                                </td>
                                <td>
                                    <center>
                                        <a href="discharge.php" class="non-style-link"><button class="btn-primary btn" style="width:85%">Show all Discharge</button></a>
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