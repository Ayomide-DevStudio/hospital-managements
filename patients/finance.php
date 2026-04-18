<?php
session_start();
include("connection.php");
include("functions.php");

sleep(2);


if (($_SESSION['type']) !== 'Patient' || ($_SESSION['type']) == ""){
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$user_data = check_login($conn);
// if(!$user_data){
//     header("HTTP/1.1 404 Not Found");
//     include('404.php');
//     exit();
// }
if ((!isset($_SESSION['is_logged_in_patient']))  || (!isset($_SESSION['fname'])) || (!isset($_SESSION['lname']))) {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

$fname = $_SESSION['fname'];
$email = $_SESSION['is_logged_in_patient'];
$search1 = "";
$search_query = null;


if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $search1 = (test_input($_POST['search']));
    $search = mysqli_real_escape_string($conn, $search1);
    //fetch base on search
    $search = "SELECT  payment_id, name, email, payment_method, amount_paid, payment_purpose, payment_date, is_paid FROM payment_records WHERE payment_id LIKE '%$search%' OR name LIKE '%$search%' OR email LIKE '%$search%' OR payment_date LIKE '%$search%' ";
    $search_query = mysqli_query($conn, $search);
}
else{
    $rand = "SELECT * FROM payment_records Where email = '$email' ";
    $rands = mysqli_query($conn, $rand);
}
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
// if ($isOnline) {
//     $online = '<div class="status online"><span class="tick">&#10004;</span>Online</div>';
// } else {
//     $offline = '<div class="status offline">Offline</div>';
// }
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
    <title>Payment Dashboard</title>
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
                                    <p class="profile-title"><?php echo "Hello<br>". $fname; ?></p>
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
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-home">
                        <a href="welcome.php" class="non-style-link-menu"><div><p class="menu-text">Home</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor menu-icon-doctor-active">
                        <a href="finance.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Payment history</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-schedule">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Scheduled Sessions</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="make_payments.php" class="non-style-link-menu"><div><p class="menu-text">Make Payment</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-settings">
                        <a href="settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></a></div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="dash-body" style="margin-top: 15px">
            <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;">
                <tr>
                    <td colspan="1" class="nav-bar">
                        <p style="font-size: 23px;padding-left:12px;font-weight: 600;margin-left:20px;">Payment Dashboard</p>
                    </td>
                    <td width="25%"></td>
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
                        <button class="btn-label" style="display: flex;justify-content: center;align-items: center;"><img src="img/calendar.svg" width="100%"></button>
                    </td>
                </tr>
                <tr>
                    <td colspan="4">
                        <center>
                            <table class="filter-container doctor-header patient-header" style="border: none;width:95%" border="0">
                                <tr>
                                    <td>
                                        <h3>Welcome!</h3>
                                        <h1><?php echo $fname; ?>.</h1>
                                        <p>Check your payment history and see your financial status.<br><br></p>
                                        <h3>Search for payment</h3>
                                        <form method="POST" style="display: flex">
                                            <input type="search" name="search" class="input-text" placeholder="search for payment" list="doctors" style="width:45%;">&nbsp;&nbsp;
                                            <input type="Submit" value="Search" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">
                                        </form>
                                    </td>
                                </tr>
                            </table>
                        </center>
                        <center>
                            <div class="abc scroll" style="height: 250px;padding: 0;margin: 0;">
                                <table width="85%" class="sub-table scrolldown" border="0">
                                    <thead>
                                        <tr>
                                            <th class="table-headin">Payment ID</th>
                                            <th class="table-headin">Payment method</th>
                                            <th class="table-headin">Amount paid</th>
                                            <th class="table-headin">Purpose</th>
                                            <th class="table-headin">Payment Date</th>
                                            <th class="table-headin">Payment Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (isset($search_query)){
                                                    
                                                if ($search_query && mysqli_num_rows($search_query) > 0) {
                                                    while ($rows = mysqli_fetch_assoc($search_query)) {
                                                        $payment_id = $rows["payment_id"];
                                                        $payment_method = $rows["payment_method"];
                                                        $amount_paid = $rows["amount_paid"];
                                                        $payment_purpose = $rows["payment_purpose"];
                                                        $payment_date = $rows["payment_date"];
                                                        $is_paid = $rows["is_paid"] == 1 ? "Paid" : "Outstanding";
                                                        echo "<tr>";
                                                        echo "<th>$payment_id</th>";
                                                        echo "<th>$payment_method</th>";
                                                        echo "<th>$amount_paid</th>";
                                                        echo "<th>$payment_purpose</th>";
                                                        echo "<th>$payment_date</th>";
                                                        echo "<th>$is_paid</th>";
                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='5'><center>No payment records found</center></td></tr>";
                                                }
                                        } else{

                                            if (mysqli_num_rows($rands) > 0) {
                                                $num = 1;
                                                while ($rows = mysqli_fetch_assoc($rands)) {
                                                    $payment_id = $rows["payment_id"];
                                                    $payment_method = $rows["payment_method"];
                                                    $amount_paid = $rows["amount_paid"];
                                                    $payment_purpose = $rows["payment_purpose"];
                                                    $payment_date = $rows["payment_date"];
                                                    $is_paid = $rows["is_paid"] == 1 ? "Paid" : "Outstanding";
                                                    echo "<tr>";
                                                    echo "<th>$payment_id</th>";
                                                    echo "<th>$payment_method</th>";
                                                    echo "<th>$amount_paid</th>";
                                                    echo "<th>$payment_purpose</th>";
                                                    echo "<th>$payment_date</th>";
                                                    echo "<th>$is_paid</th>";
                                                    echo "</tr>";
                                    
                                        }
                                    
                                      
                                    }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </center>
                        <center><?php if (isset($msg)){echo $msg;} ?></center>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
