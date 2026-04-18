<?php 
//sleep(2);
include("admin/connection.php");
include("admin/functions.php");

//session_start();

  //$user_data = check_login($conn);
  //if(isset($_SESSION['name'])){
    //$name = $_SESSION['name'];
  //}


?>











<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/index.css">
    <title>welcome Staff (Login)</title>
    <style>
        table{
            animation: transitionIn-Y-bottom 0.5s;
        }
    </style>
        
</head>
<body>
    
    <div class="full-height">
        <center>
        <table border="0">
            <tr>
                <td width="80%">
                    <font class="edoc-logo">Welcome to Staff login system </font>
                    <font class="edoc-logo-sub">Get started</font>
                </td>
                <td width="10%">
                   <a href="staff_login.php"  class="non-style-link"><p class="nav-item">LOGIN</p></a>
                </td>
                <!-- <td  width="10%">
                    <a href="admin_si.php" class="non-style-link"><p class="nav-item" style="padding-right: 10px;">REGISTER</p></a>
                </td> -->
            </tr>
            
            <tr>
                <td  colspan="3">
                    <p class="heading-text">Avoid Hassles & Delays.</p>

                </td>
            </tr>
            <tr>
                <td  colspan="3">
                    <p class="sub-text2"> Every time you are tempted<br> to react in the same old way,<br> ask if you want to be a prisoner<br> of the past or a pioneer of the future.</p>
                </td>
            </tr>
            <tr>
                
                <td colspan="3">
                    <center>
                    <a href="staff_login.php" >
                        <input type="button" value="Welcome, Staff" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">
                    </a>
                </center>
                </td>
                
            </tr>
            <tr>
                <td colspan="3">
                   
                </td>
            </tr>
        </table>
       
    </center>
    
    </div>
</body>
</html>