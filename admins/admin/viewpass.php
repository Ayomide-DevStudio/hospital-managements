<?php
session_start();
sleep(2);
if (!isset($_SESSION['fname'])  || !isset($_SESSION['staff_id']) || $_SESSION['lname']!== 'Admin') {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
// if (!isset($_SESSION['logged_in']) && $_SESSION['logged_in'] !== TRUE || !isset($_SESSION['staff_id']) || $_SESSION['name']!== $name) {
//     //admin not logged in redirect to the 404 page
//     header("HTTP/1.1 404 Not Found");
//     include('404.php');
//     exit();
// }
// //retrieve the randompassword from session
// $randompassword = isset($_SESSION['random_password']) ?
// $_SESSION['random_password'] : 'No temporary password available.';

// //display temporary password
// echo "<h2>Your temporary password is : <strong>$randompassword</strong></h2>";

//to display pass
require_once("connection.php");
include("functions.php");

$searchstaff = "";


    

if (isset($_POST['submit'])) {
    // Assuming $conn is your MySQL database connection

          
                // Sanitize input
    $searchstaff = test_input($_POST['searchstaff']);

    // Prepared statement to query database
    $search = "SELECT * FROM staffs_db WHERE name LIKE ?";
    $stmt = mysqli_prepare($conn, $search);

    // Bind the parameter
    $search_param = "%$searchstaff%";
    mysqli_stmt_bind_param($stmt, "s", $search_param);

    // Execute query
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        // Display results
        while ($row = mysqli_fetch_assoc($result)) {
            $name = $row['name'];
            $pass = $row['password'];

            // Display results using echo
            echo '<div id="popup1" class="overlay">
                    <div class="popup">
                        <center>
                            <br><br><br><br>
                            <h2>Search Results</h2>
                            <a class="close" href="doctors.php">&times;</a>
                            <div class="content">
                                NAME: ' . $name . '<br>
                                YOUR PASSWORD: ' . $pass . '
                            </div>
                              <div style="display: flex;justify-content: center;">
                                <!-- Button to copy password to clipboard -->
                                <button class="btn-primary btn" style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;" onclick="copyToClipboard(\'' . htmlspecialchars($pass) . '\')">Copy Password</button>
                            </div>
                            <div style="display: flex;justify-content: center;">
                                <a href="viewpass.php" class="non-style-link">
                                    <button class="btn-primary btn" style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;">
                                        <font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;
                                        </font>
                                    </button>
                                </a>
                            </div>
                            <br><br>
                        </center>
                    </div>
                </div>';
            echo "<br><br>";
        }
    } else {
        echo "No result found!";
    }
           // Close statement and connection
mysqli_stmt_close($stmt);
mysqli_close($conn);


    
}
    





// ?><script>
// setTimeout(function() {
//     window.location.href = 'register_staff.php';
// }, 18000);
// </script><?php

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="hospitals">
    <meta name="author" content="Ayomide John">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <!-- <link rel="stylesheet" href="css/admin.css"> -->
    <link rel="stylesheet" href="../css/signup.css">
        
    <title>Staff Search</title>
    <style>
         @media screen and (max-width: 600px) {
             .login {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }
      
    </style>
</head>
<body style="margin-top: 85px;">

<center>
    <div class="container">
    
    <a class="close" style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;"  href="register_staff.php">&times;</a>
   
        <table border="0">
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">View staff pass.</p>
                    <p class="sub-text">For only Admin (RESTRICTED)</p>
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Enter Staff name </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                <input type="text" name="searchstaff" placeholder="Enter your Staff name" class="input-text"  style="padding-left: 5%!important;" required><br>
                </td>
        
            <tr>
                <td>
                    <input type="reset" value="Reset" style="width:100px; margin-right: 1px!important;" class="login-btn btn-primary-soft btn" >
               
                    <input name="submit"  style="width:100px;" type="submit" value="View" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
            

                    </form>
            </tr>
        </table>

    </div>
</center>


<script>
        function copyToClipboard(text) {
            // Create a temporary element (textarea) to copy the password
            var tempInput = document.createElement("textarea");
            tempInput.value = text;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand("copy");
            document.body.removeChild(tempInput);
            alert("Password copied to clipboard: " + text);
        }
    </script>
</body>
</html>