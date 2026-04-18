<?php
session_start();
sleep(2);
include("connection.php");
include("functions.php");



   
    //check if the user is logged in with the right credentials
    if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
        // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }
   // $name = $_SESSION['staff_name'];
   $name = $_SESSION['real_name'];
   
   $user_data = check_login($conn);
   if(!isset($user_data)){
     header("location: ../staff_index.php");
     exit;
   }

    $search1 = "";
    if ($_SERVER['REQUEST_METHOD'] == "POST"){
        $search1 = (test_input($_POST['search']));
        $search = mysqli_real_escape_string($conn, $search1);
        //fetch base on search
        $search = "SELECT  payment_id, name, email, payment_method, amount_paid, payment_purpose, payment_date, is_paid FROM payment_records WHERE payment_id LIKE '%$search%' OR name LIKE '%$search%' OR email LIKE '%$search%' OR payment_date LIKE '%$search%' ";
        $search_query = mysqli_query($conn, $search);
    } else{
        $rand = "SELECT * FROM payment_records";
        $rands = mysqli_query($conn, $rand);
    }



// $select = "SELECT * FROM  payment_records WHERE email = '$email' ORDER BY payment_date DESC";

// $result = mysqli_query($conn, $select);


    



      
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
        
    <title>Finance Dashboard</title>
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
    </style>
    <style>
        @media (max-width: 768px) {
    .container {
        flex-direction: column; /* Stack elements vertically */
    }
    .menu {
        width: 100%; /* Full width for menu */
    }
    .dash-body {
        padding: 10px; /* Reduce padding on small screens */
    }
    .profile-title, .profile-subtitle {
        text-align: center; /* Center align text */
    }
}

/* Additional adjustments for very small screens */
@media (max-width: 480px) {
    .table-headin {
        font-size: 12px; /* Smaller font size for table headings */
    }
    .input-text {
        margin-bottom: 10px; /* Space between input and button */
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
                                    <p class="profile-title"><?php echo "Hello<br>". $name;  ?>..</p>
                                    <p class="profile-subtitle">Pharmacist</p>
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
                    <td class="menu-btn menu-icon-home " >
                        <a href="welcome_pharmacist.php" class="non-style-link-menu non-style-link-menu"><div><p class="menu-text">Home</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-active menu-icon-appoinment  menu-icon-appoinment-active">
                        <a href="finance.php" class="non-style-link-menu-active"><div><p class="menu-text">Finance</p></a></div>
                    </td>
                </tr>
                
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-session">
                        <a href="report.php" class="non-style-link-menu"><div><p class="menu-text">Reports</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="make.php" class="non-style-link-menu"><div><p class="menu-text">Make Payment</p></a></div>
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
                            <p style="font-size: 23px;padding-left:12px;font-weight: 600;margin-left:20px;">Finance Dashboard</p>
                          
                            </td>
                            <td width="25%">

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
                        
                    <center>
                    <table class="filter-container doctor-header patient-header" style="border: none;width:95%" border="0" >
                    <tr>
                        <td >
                            <h3>Welcome!</h3>
                            <!-- <h1><?php echo $fname ; ?>.</h1> -->
                            <p>Check for 
                                patient payment history and see  financial status.<br><br>
                            </p>
                            
                            <h3>Search for payment history</h3>
                            <form method="post" style="display: flex">

                                <input type="search" name="search" class="input-text " placeholder="search for payment" list="doctors" style="width:45%;">&nbsp;&nbsp;
                               
                               
                                <input type="Submit" value="Search" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">

                            </form>
                                            </tbody>
                
                                        </table>
                                        </div>
                                        </center>
                                        <center>
                                        <div class="abc scroll" style="height: 250px;padding: 0;margin: 0;">
                                        <table width="85%" class="sub-table scrolldown" border="0" >
                                        <thead>
                                            
                                        <tr>
                                        <th class="table-headin">
                                                    
                                                
                                                    Sn
                                                        
                                                        </th>
                                        <th class="table-headin">
                                                    
                                                
                                                    Payment Id
                                                        
                                                        </th>
                                        <th class="table-headin">
                                                    
                                                
                                                    P.name
                                                        
                                                        </th>
                                        <th class="table-headin">
                                                    
                                                
                                                Payment method
                                                    
                                                    </th>
                                                <th class="table-headin">
                                                    
                                                
                                                Amount paid
                                                
                                                </th>
                                                
                                                <th class="table-headin">
                                                Purpose
                                                </th>
                                                <th class="table-headin">
                                                    
                                                Payment Date
                                                    
                                                </th>
                                                <th class="table-headin">
                                                    
                                                   Payment Status
                                                        
                                                    </th>
                                                    
                                                </tr>
                                        </thead>
                                        <tbody>
                                <?php
                                if (isset($search_query)){
                                        if (mysqli_num_rows($search_query) > 0) {
                                            $num = 1;
                                        while ($rows = mysqli_fetch_assoc($search_query)) {
                                            $payment_method = $rows["payment_method"];
                                            $payment_id = $rows["payment_id"];
                                            $name = $rows["name"];
                                            $amount_paid = $rows["amount_paid"];
                                            $payment_purpose = $rows["payment_purpose"];
                                            $payment_date = $rows["payment_date"];
                                            $is_paid = $rows["is_paid"] == 1 ? "Paid" : "Outstanding";
                                           
                                                echo "<tr>";
                                                echo "<th>$num</th>";
                                                echo "<th>$payment_id</th>";
                                                echo "<th>$name</th>";
                                                echo "<th>$payment_method</th>";
                                                echo "<th>$amount_paid</th>";
                                                echo "<th>$payment_purpose</th>";
                                                echo "<th>$payment_date</th>";
                                                echo "<th>$is_paid</th>";
                                                echo "</tr>";
                                 
                                            $num ++;
                                }
                            
                              
                            } else{
                                echo  "<center><h2>No payment found for [$search1]</h2></center>";
                            }
                        }else{

                            if (mysqli_num_rows($rands) > 0) {
                                $num = 1;
                                while ($rows = mysqli_fetch_assoc($rands)) {
                                    $payment_id = $rows["payment_id"];
                                    $name = $rows["name"];
                                    $payment_method = $rows["payment_method"];
                                    $amount_paid = $rows["amount_paid"];
                                    $payment_purpose = $rows["payment_purpose"];
                                    $payment_date = $rows["payment_date"];
                                    $is_paid = $rows["is_paid"] == 1 ? "Paid" : "Outstanding";
                                   
                                        echo "<tr>";
                                        echo "<th>$num</th>";
                                        echo "<th>$payment_id</th>";
                                        echo "<th>$name</th>";
                                        echo "<th>$payment_method</th>";
                                        echo "<th>$amount_paid</th>";
                                        echo "<th>$payment_purpose</th>";
                                        echo "<th>$payment_date</th>";
                                        echo "<th>$is_paid</th>";
                                        echo "</tr>";
                                        $num ++;
                    
                        }
                    
                      
                    }
                        }
                                
                     ?>
                 
                                            </tbody>
                
                                        </table>
                                        </div>
                                        </center>

                                         <center>   <?php if (isset($msg)){echo $msg;} ?> </center>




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










