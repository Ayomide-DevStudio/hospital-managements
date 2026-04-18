<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Schedule</title>
    <style>
        .popup {
            animation: transitionIn-Y-bottom 0.5s;
        }

        .sub-table {
            animation: transitionIn-Y-bottom 0.5s;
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
    $userrow = $conn->query("SELECT * FROM doctorss WHERE doctor_name='$name'");
    $userfetch = $userrow->fetch_assoc();
    $userid = $userfetch["doctor_id"];
    $username = $userfetch["doctor_name"];

    if (isset($_SESSION['isOnline'])) {
        $isOnlined = $_SESSION['isOnline'];
    } else {
        $isOnlined= $_SESSION['isOffline'];
    }

    
    ?>
    <div class="container">
        <div class="menu">
            <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px">
                                    <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title"><?php echo substr($username, 0, 13) ?>..</p>
                                    <p class="profile-subtitle">Doctor</p>
                                    <p class="profile-title"><?php echo $isOnlined ?></p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <a href="logout.php"><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-dashbord ">
                        <a href="welcome_doctor.php" class="non-style-link-menu"><div><p class="menu-text">Dashboard</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                <td class="menu-btn menu-icon-appoinment  menu-active menu-icon-appoinment-active">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">My Appointments</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-patient">
                        <a href="patient.php" class="non-style-link-menu"><div><p class="menu-text">My Patients</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-settings">
                        <a href="settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></div></a>
                    </td>
                </tr>
            </table>
        </div>
        <div class="dash-body">
            <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;margin-top:25px;">
                <tr>
                    <td width="13%">
                        <a href="welcome_doctor.php"><button class="login-btn btn-primary-soft btn btn-icon-back" style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td>
                        <p style="font-size: 23px;padding-left:12px;font-weight: 600;">My Sessions</p>
                    </td>
                    <td width="15%">
                        <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">Today's Date</p>
                        <p class="heading-sub12" style="padding: 0;margin: 0;">
                            <?php 
                            date_default_timezone_set('Africa/Lagos');
                            $today = date('Y-m-d');
                            echo $today;
                            ?>
                        </p>
                    </td>
                    <td width="10%">
                        <button class="btn-label" style="display: flex;justify-content: center;align-items: center;"><img src="../img/calendar.svg" width="100%"></button>
                    </td>
                </tr>
                <?php
                                        $sqlmainz = "SELECT * FROM schedules WHERE doctor_name='$name' OR doctor_id='$userid'";
                                        $list110 = mysqli_query($conn, $sqlmainz);
                                        ?>
                <tr>
                    <td colspan="4" style="padding-top:10px;width: 100%;">
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">My Sessions (<?php echo $list110->num_rows; ?>) </p>
                    </td>
                </tr>
                <tr>
                    <td colspan="4">
                        <center>
                            <div class="abc scroll">
                                <table width="93%" class="sub-table scrolldown" border="0">
                                    <thead>
                                        <tr>
                                            <th class="table-headin">Schedule Id</th>
                                            <th class="table-headin">Patient Email</th>
                                            <th class="table-headin">Patient Name</th>
                                            <th class="table-headin">Scheduled Date & Time</th>
                                            <th class="table-headin">Events</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sqlmain = "SELECT * FROM schedules WHERE doctor_name='$name' OR doctor_id='$userid'";
                                        $result = $conn->query($sqlmain);

                                        if ($result->num_rows == 0) {
                                            echo '<tr>
                                                    <td colspan="5">
                                                        <br><br><br><br>
                                                        <center>
                                                            <img src="../img/notfound.svg" width="25%">
                                                            <br>
                                                            <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">No schedule available yet... !</p>
                                                            <a class="non-style-link" href="schedule.php">
                                                                <button class="login-btn btn-primary-soft btn" style="display: flex;justify-content: center;align-items: center;margin-left:20px;">
                                                                    &nbsp; Show all Sessions &nbsp;
                                                                </button>
                                                            </a>
                                                        </center>
                                                        <br><br><br><br>
                                                    </td>
                                                </tr>';
                                        } else {
                                            while ($row = $result->fetch_assoc()) {
                                                $scheduleidz = $row["schedule_id"];
                                                $pn = $row["patient_name"];
                                                $pe = $row["patient_email"];
                                                $scheduledate = $row["date_chosen_by_patient"];
                                                $scheduletime = $row["time_selected"];
                                                $nop = $row["event"];

                                                echo '<tr>
                                                        <td>' . substr($scheduleidz, 0, 30) . '</td>
                                                        <td>' . substr($pe, 0, 30) . '</td>
                                                        <td>' . substr($pn, 0, 30) . '</td>
                                                        <td style="text-align:center;">' . substr($scheduledate, 0, 10) . ' ' . substr($scheduletime, 0, 5) . '</td>
                                                        <td style="text-align:center;">' . $nop . '</td>
                                                        <td>
                                                            <div style="display:flex;justify-content: center;">
                                                                <a href="?action=view&id=' . $scheduleidz . '" class="non-style-link">
                                                                    <button class="btn-primary-soft btn button-icon btn-view" style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;">
                                                                        <font class="tn-in-text">View</font>
                                                                    </button>
                                                                </a>
                                                                &nbsp;&nbsp;&nbsp;
                                                                <a href="?action=drop&id=' . $scheduleidz . '&name=' . $pn . '" class="non-style-link">
                                                                    <button class="btn-primary-soft btn button-icon btn-delete" style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;">
                                                                        <font class="tn-in-text">Cancel</font>
                                                                    </button>
                                                                </a>
                                                            </div>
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
        </div>
    </div>

    <?php
    if ($_GET) {
        $id = $_GET["id"];
        $action = $_GET["action"];
        if ($action == 'drop') {
            $nameget = $_GET["name"];
            echo '
                <div id="popup1" class="overlay">
                    <div class="popup">
                        <center>
                            <h2>Are you sure?</h2>
                            <a class="close" href="schedule.php">&times;</a>
                            <div class="content">
                                You want to cancel this appointment<br>(' . substr($nameget, 0, 40) . ')
                            </div>
                            <div style="display: flex;justify-content: center;">
                                <a href="delete-session.php?id=' . $id . '" class="non-style-link">
                                    <button class="btn-primary btn" style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;">
                                        <font class="tn-in-text">&nbsp;Yes&nbsp;</font>
                                    </button>
                                </a>
                                &nbsp;&nbsp;&nbsp;
                                <a href="schedule.php" class="non-style-link">
                                    <button class="btn-primary btn" style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;">
                                        <font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font>
                                    </button>
                                </a>
                            </div>
                        </center>
                    </div>
                </div>
            ';
        } elseif ($action == 'view') {
            $scheduleidz = $_GET['id'];
            $sql = "SELECT * FROM schedules WHERE schedule_id ='$scheduleidz'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $docname = $row["doctor_name"];
                $scheduleid = $row["schedule_id"];
                $pn = $row["patient_name"];
                $pe = $row["patient_email"];
                $scheduledate = $row["date_chosen_by_patient"];
                $scheduletime = $row["time_selected"];
                $confirm = $row['status'];
                $event = $row['event'];

                echo '
                    <div id="popup1" class="overlay" style="display: block;">
                        <div class="popup" style="width: 70%; max-width: 1200px; margin: 20px auto; height: 600px; padding: 20px; border-radius: 8px; box-shadow: 0 0 20px; display: block;">
                            <center>
                                <h2>Schedule Details</h2>
                                <a class="close" href="schedule.php">&times;</a>
                                <div class="content">
                                    <div class="abc scroll" style="overflow-x: auto;">
                                        <table width="100%" class="sub-table scrolldown add-doc-form-container" border="0">
                                            <tr>
                                                <td>
                                                    <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">View Details.</p><br><br>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="4">
                                                    <center>
                                                        <div class="abc scroll">
                                                            <table width="100%" class="sub-table scrolldown" border="0">
                                                                <thead>
                                                                    <tr>   
                                                                        <th class="table-headin">Patient Name</th>
                                                                        <th class="table-headin">Patient Email</th>
                                                                        <th class="table-headin">Appointment number</th>
                                                                        <th class="table-headin">Appointment Confirmation</th>
                                                                        <th class="table-headin">Confirm Appointment</th>
                                                                        <th class="table-headin">Reschedule Appointment</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr style="text-align:center;">
                                                                        <th>' . substr($pn, 0, 45) . '</td>
                                                                        <td style="font-weight:600;padding:25px;">' . substr($pe, 0, 45) . '</th>
                                                                        <th style="text-align:center;font-size:23px;font-weight:500; color: var(--btnnicetext);">' . $scheduleid . '</th>
                                                                        <th style="font-weight:600;padding:25px;">' . substr($confirm, 0, 45) . '</th>
                                                                        <th>
                                                                            <form method="POST">
                                                                                <a class="non-style-link">
                                                                                    <button  name="confirm" class="btn-primary btn" style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;">
                                                                                        <span class="tn-in-text">&nbsp;Confirm&nbsp;</span>
                                                                                    </button>
                                                                                </a>
                                                                            </form>
                                                                        </th>
                                                                        <th>
                                                                                <a href="reschedule.php?action=change&id='.$scheduleid .'&pe='.$pe.'" ><button  class="login-btn btn-primary-soft btn "  style="padding-top:11px;padding-bottom:11px;width:100%"><font class="tn-in-text">Reschedule</font></button></a>
                                                                        </th>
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
                            </center>
                            <br><br>
                        </div>
                    </div>';
            } else {
                echo '
                    <div id="popup1" class="overlay" style="display: block;">
                        <div class="popup" style="width: 70%; max-width: 1200px; margin: 20px auto; height: 600px; padding: 20px; border-radius: 8px; box-shadow: 0 0 20px; display: block;">
                            <center>
                                <h2>No Schedule Found</h2>
                                <a class="close" href="schedule.php">&times;</a>
                                <div class="content">
                                    <br><br><br><br>
                                    <center>
                                        <img src="../img/notfound.svg" width="25%">
                                        <br>
                                        <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">Nothing is here !</p>
                                        <a class="non-style-link" href="schedule.php">
                                            <button class="login-btn btn-primary-soft btn" style="display: flex;justify-content: center;align-items: center;margin-left:20px;">
                                                &nbsp; Show all Appointments &nbsp;
                                            </button>
                                        </a>
                                    </center>
                                    <br><br><br><br>
                                </div>
                            </center>
                        </div>
                    </div>';
            }
        }
    }
            $completed = $conn->query("SELECT status FROM schedules WHERE schedule_id='$scheduleid' AND patient_email = '$pe' ");
            $Dstatus = $completed->fetch_assoc()['status'];
            if ($Dstatus == 'completed'){
                echo "<script> alert('Appointment has been completed and no changes can be made !')</script>";
            } else{
                if ($_POST && isset($_POST['confirm'])){
                    $con = 'approved';
                    $update = "UPDATE schedules SET status ='$con' WHERE schedule_id='$scheduleid' AND patient_email = '$pe' ";
                    $queryz = mysqli_query($conn, $update);
                    $msg = "Your Appointment($scheduleid) has been confirmed, you can now proceed to make payments.";

                    $send = "INSERT INTO  `user_notifications` (email,message,notification_date, is_read) VALUES('$pe','$msg','$today','Unread')";
                    $zend = mysqli_query($conn, $send);

                    if ($queryz){
                        echo "<script>alert('Appointment confirmed!');</script>";
                        echo "<script>window.location.href='schedule.php';</script>";
                        exit; 
                    }
                }
            }
                    
    ?>
    
<?php  if (isset($_GET['msg'] )){
    $msg = htmlspecialchars($_GET['msg']);
    echo $msg;
}; 
// if (isset($_SESSION['msg'])){
//     echo $_SESSION['msg'];
// }

?>
    
</body>
</html>
