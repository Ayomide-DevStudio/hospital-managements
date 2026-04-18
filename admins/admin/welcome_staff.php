<?php 
//sleep(2);
include("connection.php");
include("functions.php");

session_start();

  $user_data = check_login($conn);
  if(!isset($_SESSION['name'])){

    header("LOCATION: index.php");
    $name = $_SESSION['name'];
  }


?>




<!DOCTYPE html>
<html>
<head>
    <style>
                    body {
                margin: 0;
                font-family: roboto;
                background-image: url('pics/5.jpg.jpg');
                background-position: center;
                background-repeat: no-repeat;
                min-height: 330px;
                background-size: cover;
                
            }
                    * {
                padding: 0;
                margin: 0;
                box-sizing: border-box;
            }
            
            body {
                /* background-color: white; */
                color: #D6ED17FF;
                font-family: "Fira Sans", sans-serif;
                background-color: ##606060FF;
                margin: 0;
                padding: 0;
            }
            .container{
                max-width: 800px;
                margin: 0 auto;
                margin-top: 70px;
                padding: 20px;
                text-align: center;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0,1);
                transform: translateY(-50px);
                transition: transform 0.5s;
            }
            .hone{
                font-size: 2em;
            }
            .butt {
                padding: 10px 20px;
                font-size: 1em;
                border: none;
                cursor: pointer;
                transition: transform 0.5s;
                color: #D6ED17FF;
                background-color: ##606060FF;

            }
            .butt:hover {
                background-color: #2980b9;
            }
            @media screen and (max-width: 600px) {
                .container {
                    padding: 10px;
                
                }
                .hone {
                    font-size:1.5em;
                }
                .butt{
                    padding: 8px 16px;
                    font-size: 0.8em;
                }
            }
            
            nav {
                width: 100%;
                height: 80px;
                display: flex;
                justify-content: space-between;
                padding: 20px 5%;
                background-color: #606060FF;
            }
            
            nav .heading {
                font-size: 15px;
                font-weight: 700;
                color: #D6ED17FF;
            }
            
            nav ul {
                display: flex;
                list-style: none;
            }
            
            nav ul li {
                padding: 8px 15px;
                border-radius: 10px;
                transition: 0.2s ease-in;
            }
            
            nav ul li a {
                color: #D6ED17FF;
                font-size: 20px;
                font-weight: 500;
                text-decoration: none;
            
            }
            
            nav ul li:hover {
                background-color: #D6ED17FF;
            }
            
            nav ul li a:hover {
                color: white;
            }
            
            nav .sideMenuButton {
                font-size: 30px;
                font-weight: bolder;
                cursor: pointer;
                display: none;
            }
            
            /* responsive navbar css */
            @media screen and (max-width: 600px) {
                nav .sideMenuButton {
                    display: flex;
                }
            
                nav .navbar {
                    display: none;
                }
            
                .sideNavigationBar {
                    display: block !important;
                }
            }
            
            .sideNavigationBar {
                height: 100%;
                position: fixed;
                top: 0;
                right: 0%;
                background-color: green;
                overflow-x: hidden;
                transition: 0.3s ease-in;
                padding-top: 60px;
                display: none;
            }
            
            .sideNavigationBar a {
                padding: 8px 8px 8px 40px;
                display: block;
                font-size: 25px;
                font-weight: 500;
                color: #D6ED17FF;
                transition: 0.3s;
                text-decoration: none;
            }
            
            .sideNavigationBar a button {
                padding: 10px 20px;
                border-radius: 10px;
                color: #D6ED17FF;
                font-size: 16px;
                border-style: none;
                font-weight: 700;
            }
            
            .sideNavigationBar a:hover {
                color: white;
            }
            
            .sideNavigationBar .closeButton {
                position: absolute;
                top: 10px;
                right: 25px;
                font-size: 20px;
                margin-left: 50px;
            }
            
            .line {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin: 2% 5%;
            }
            
            .line .side1 {
                padding-right: 50px;
            }
            
            .side1 h1 {
                font-size: 60px;
                margin-bottom: 10px;
                color: green;
            }
            
            .side1 button {
                width: 200px;
                padding: 12px 20px;
                border-radius: 20px;
                border-style: none;
                color: black;
                font-size: 17px;
                font-weight: 600;
            }
            
            a {
                text-decoration: none;
                color: #D6ED17FF;
            }
            
            /* Header content responsive */
            @media screen and (max-width: 980px) {
                .side2 img {
                    width: 350px;
                }
            
                .side1 h1 {
                    font-size: 40px;
                }
            
                .side1 p {
                    font-size: 17px;
                }
            
                .line {
                    margin-top: 80px;
                }
            }
            
            @media screen and (max-width: 600px) {
                .side1 h1 {
                    font-size: 35px;
                }
            
                .line {
                    flex-direction: column;
                }
            
                .line .side1 {
                    padding: 30px;
                }
            }
            @media screen and (max-width: 1060px) {
                .side2 img {
                    width: 95%;
                    height: 90%;
                }
            }
            html {
            box-sizing: border-box;
            }

            *, *:before, *:after {
            box-sizing: inherit;
            }

            .column {
            float: left;
            width: 33.3%;
            margin-bottom: 16px;
            padding: 0 8px;
            }

            .card {
            box-shadow: 0 4px 8px 0;
            margin: 8px;
            color: #D6ED17FF;
            }
            .container {
            padding: 0 16px;
            }

            .container::after, .row::after {
            content: "";
            clear: both;
            display: table;
            }
            .about-section {
            padding: 50px;
            text-align: center;
            color: #D6ED17FF;
            }


    </style>
    <script>
                    function openNavbar() {
                document.getElementById("sideNavigationBar")
                    .style.width = "50%";
            }
            function closeNavbar() {
                document.getElementById("sideNavigationBar")
                    .style.width = "0%";
            }
    </script>
     <!-- <script src="https://ajax.googleapis.com/ajax/libs/ jquery/3.6.0/ jquery.min.js"></script> -->
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome</title>
</head>
<body>
<nav>
        <div class="heading"><p class="echo">Welcome, Admin</p></div>
        <span class="sideMenuButton"
            onclick="openNavbar()">
            ☰
        </span>
 
        <div class="navbar">
            <ul>
                
                <li><a href="admin_signup.php">Signup</a></li>
                <li><a href="admin_login.php">Login</a></li>
            </ul>
        </div>
    </nav>
      <!-- Side navigation bar for 
        responsive website -->
        <div class="sideNavigationBar"
        id="sideNavigationBar">
        <a href="#" class="closeButton"
            onclick="closeNavbar()">
            ❌
        </a>
            <a href="admin_signup.php">Signup</a>
            <a href="admin_login.php">Login</a>
              
    </div>

    <!-- <div class="side2">
        <img src= "pics/2.jpg.jpg" style="width:100%">
    </div> -->
   
    <div class="container">
        <h1 class="hone" style="margin: 40px;">Welcome to Admin login system</h1>
     
        <button class="butt" id="getStartedBtn"><a href="admin_signup.php">Get started</a></button>
    </div>
 





<!-- <!DOCTYPE html>
<html>
<head>
    <style>
                    body {
                margin: 0;
                font-family: roboto;
                background-image: url('pics/5.jpg.jpg');
                background-position: center;
                background-repeat: no-repeat;
                min-height: 330px;
                background-size: cover;
                color: #D6ED17FF;
                background-color: ##606060FF;
                margin: 0;
                padding: 0;
                
            }
                    * {
                padding: 0;
                margin: 0;
                box-sizing: border-box;
            }
            
            .container{
                max-width: 800px;
                margin: 0 auto;
                margin-top: 70px;
                padding: 20px;
                text-align: center;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0,1);
                transform: translateY(-50px);
                transition: transform 0.5s;
            }
            .hone{
                font-size: 2em;
            }
            .butt {
                padding: 10px 20px;
                font-size: 1em;
                border: none;
                cursor: pointer;
                transition: transform 0.5s;
                color: #D6ED17FF;
                background-color: ##606060FF;

            }
            .butt:hover {
                background-color: #2980b9;
            }
            @media screen and (max-width: 600px) {
                .container {
                    padding: 10px;
                
                }
                .hone {
                    font-size:1.5em;
                }
                .butt{
                    padding: 8px 16px;
                    font-size: 0.8em;
                }
            }
            
            nav {
                width: 100%;
                height: 100px;
                display: flex;
                justify-content: space-between;
                padding: 20px 0;
                background-color: #606060FF;
            }
            
            nav .heading {
                font-size: 11.35px;
                font-weight: 700;
                color: #D6ED17FF;
            }
            
            nav ul {
                display: flex;
                list-style: none;
            }
            
            nav ul li {
                padding: 8px 15px;
                border-radius: 10px;
                transition: 0.2s ease-in;
            }
            
            nav ul li a {
                color: #D6ED17FF;
                font-size: 11px;
                font-weight: 500;
                text-decoration: none;
            
            }
            
            nav ul li:hover {
                background-color: #D6ED17FF;
            }
            
            nav ul li a:hover {
                color: white;
            }
            
            nav .sideMenuButton {
                font-size: 30px;
                font-weight: bolder;
                cursor: pointer;
                display: none;
            }
            
            /* responsive navbar css */
            @media screen and (max-width: 600px) {
                nav .sideMenuButton {
                    display: flex;
                }
            
                nav .navbar {
                    display: none;
                }
            
                .sideNavigationBar {
                    display: block !important;
                }
            }
            
            .sideNavigationBar {
                height: 100%;
                position: fixed;
                top: 0;
                right: 0%;
                background-color: green;
                overflow-x: hidden;
                transition: 0.3s ease-in;
                padding-top: 60px;
                display: none;
            }
            
            .sideNavigationBar a {
                padding: 8px 8px 8px 40px;
                display: block;
                font-size: 25px;
                font-weight: 500;
                color: #D6ED17FF;
                transition: 0.3s;
                text-decoration: none;
            }
            
            .sideNavigationBar a button {
                padding: 10px 20px;
                border-radius: 10px;
                color: #D6ED17FF;
                font-size: 16px;
                border-style: none;
                font-weight: 700;
            }
            
            .sideNavigationBar a:hover {
                color: white;
            }
            
            .sideNavigationBar .closeButton {
                position: absolute;
                top: 10px;
                right: 25px;
                font-size: 20px;
                margin-left: 50px;
            }
            
            .line {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin: 2% 5%;
            }
            
            .line .side1 {
                padding-right: 50px;
            }
            
            .side1 h1 {
                font-size: 60px;
                margin-bottom: 10px;
                color: green;
            }
            
            .side1 button {
                width: 200px;
                padding: 12px 20px;
                border-radius: 20px;
                border-style: none;
                color: black;
                font-size: 17px;
                font-weight: 600;
            }
            
            a {
                text-decoration: none;
                color: #D6ED17FF;
            }
            
            /* Header content responsive */
            @media screen and (max-width: 980px) {
                .side2 img {
                    width: 350px;
                }
            
                .side1 h1 {
                    font-size: 40px;
                }
            
                .side1 p {
                    font-size: 17px;
                }
            
                .line {
                    margin-top: 80px;
                }
            }
            
            @media screen and (max-width: 600px) {
                .side1 h1 {
                    font-size: 35px;
                }
            
                .line {
                    flex-direction: column;
                }
            
                .line .side1 {
                    padding: 30px;
                }
            }
            @media screen and (max-width: 1060px) {
                .side2 img {
                    width: 95%;
                    height: 90%;
                }
            }
            html {
            box-sizing: border-box;
            }

            *, *:before, *:after {
            box-sizing: inherit;
            }

            .column {
            float: left;
            width: 33.3%;
            margin-bottom: 16px;
            padding: 0 8px;
            }

            .card {
            box-shadow: 0 4px 8px 0;
            margin: 8px;
            color: #D6ED17FF;
            }
            .container {
            padding: 0 16px;
            }

            .container::after, .row::after {
            content: "";
            clear: both;
            display: table;
            }
            .about-section {
            padding: 50px;
            text-align: center;
            color: #D6ED17FF;
            }


    </style>
    <script>
                    function openNavbar() {
                document.getElementById("sideNavigationBar")
                    .style.width = "50%";
            }
            function closeNavbar() {
                document.getElementById("sideNavigationBar")
                    .style.width = "0%";
            }
    </script>
     <!-- <script src="https://ajax.googleapis.com/ajax/libs/ jquery/3.6.0/ jquery.min.js"></script> -->
    <!-- <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome Admin</title>
</head>
<body>
<nav>
        <div class="heading" style="margin-left:5px"><p class="echo">Welcome <br> <?php //echo $name; ?></p></div>
        <span class="sideMenuButton"
            onclick="openNavbar()">
            ☰
        </span>
 
        <div class="navbar">
            <ul>
                
                <li><a href="register_staff.php">Register Staff</a></li>
                <li><a href="request_askdoctor.php">Request on Ask a doctor</a></li>
                <li><a href="view_finance.php">View Patients Payment history</a></li>
                <li><a href="request_book.php">Request to Book an Appointment</a></li>
                <li><a href="notify_patients.php">Notify Patients</a></li>
                <li><a href="view_patients.php">View Patients</a></li>
                <li><a href="viewbio.php">View  Patients Bio</a></li>
                <li><a href="delete_patient.php">Delete Patients </a></li>
                <li><a href="staffdelete.php">Delete  Staff Profile</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
      <!-- Side navigation bar for 
        responsive website -->
        <!-- <div class="sideNavigationBar"
        id="sideNavigationBar">
        <a href="#" class="closeButton"
            onclick="closeNavbar()">
            ❌
        </a>
        <a href="register_staff.php">Register Staff</a>
        <a href="askdoctor.php">Request on Ask a doctor</a>
        <a href="view_finance.php">View Patients Payment history</a>
        <a href="request_book.php">Request to Book an Appointment</a>
        <a href="notify_patients.php">Notify Patients</a>
        <a href="view_patients.php">View Patients</a>
        <a href="viewbio.php">View  Patients Bio</a>
        <a href="delete_patient.php">Delete Patients </a>
        <a href="delete_profile_staffs.php">Delete  Staff Profile</a>
        <a href="logout.php">Logout</a>

    </div> -->














<!-- </body>
</html> --> 















</body>
</html>
// // Enable error reporting
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// if ($_SERVER['REQUEST_METHOD'] == "POST") {
//     $name = $_POST['search_term']; // Assuming you're searching by name
//     $name = $conn->real_escape_string($name); // Prevent SQL injections

//     // SQL query to search for the patient by name
//     $search_query = "SELECT secret_q FROM secret_qs WHERE email LIKE '%$name%'";

//     $result = mysqli_query($conn, $search_query);

//     if ($result) {
//         if (mysqli_num_rows($result) > 0) {
//             // User exists, display the form
//             echo '
//             <div id="popup1" class="overlay">
//                 <div class="popup">
//                     <center>
//                         <br><br><br><br>
//                         <h2>Search Results</h2>
//                         <a class="close" href="delete_profile_patients.php">&times;</a>
//                         <div class="content">
//                             <h1><b>User Exists!</b></h1>
//                             <form method="POST" class="add-new-form">
//                                 <label for="email" class="form-label">Patient Email:</label>
//                                 <input type="email" name="email" class="input-text" placeholder="Patient Email" style="padding-left: 5%!important;" required><br>
                                
//                                 <label for="secret_q" class="form-label">New-Secret Question:</label>
//                                 <input type="text" name="secret_q" class="input-text" placeholder="Patient secret question" style="padding-left: 5%!important;" required><br>
                                
//                                 <label for="npassword" class="form-label">Patient New-Password:</label>
//                                 <input type="password" name="npassword" class="input-text" placeholder="new-password" id="pass" style="padding-left: 5%!important;" required><br>
                                
//                                 <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
//                                 <input type="submit" name="reset" value="Save changes" class="login-btn btn-primary btn">
//                             </form>
//                         </div>
//                         <br><br>
//                     </center>
//                 </div>
//             </div>';
//         } else {
//             // No user found with that name
//             echo '
//             <div id="popup1" class="overlay">
//                 <div class="popup">
//                     <center>
//                         <br><br><br><br>
//                         <h2>Search Results</h2>
//                         <a class="close" href="search_page.php">&times;</a>
//                         <div class="content">
//                             <h1><b>No user found with that name!</b></h1>
//                             <a href="search_page.php" class="login-btn btn-primary-soft btn">Try Again</a>
//                         </div>
//                         <br><br>
//                     </center>
//                 </div>
//             </div>';
//         }
//     } else {
//         // Query failed
//         echo "Error: " . mysqli_error($conn);
//     }
// }