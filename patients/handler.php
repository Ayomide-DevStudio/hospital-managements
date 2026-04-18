<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
        <style>
            body{
                background-color: #606060FF;
            }
           
        </style>
    <title>Reset Password</title>
  
    
</head>
<body>
<?php
session_start();
sleep(2);
include_once("functions.php");
include_once("connection.php");


    //check if the user is logged in with the right credentials
    // if ((!isset($_SESSION['is_logged_in_patient'])) || ($_SESSION['is_logged_in_patient'] !== TRUE) || (!isset($_SESSION['fname'])) || (!isset($_SESSION['lname']))) {
    //     //admin not logged in redirect to the 404 page
    //     header("HTTP/1.1 404 Not Found");
    //     include('404.php');
    //     exit();
    // }
    // $fname = $_SESSION['fname'];
    // $lname = $_SESSION['lname'];



    


    if (isset($_POST['reset'])){
        $fname = test_input($_POST['fname']);
        $lname = test_input($_POST['lname']);
        $email = test_input($_POST['email']);
        $npass = test_input($_POST['npassword']);
        $secret = test_input($_POST['secret']);
        
        $email = filter_var($email, FILTER_VALIDATE_EMAIL);
        $secrets = mysqli_real_escape_string($conn, $secret);
        
        // Validation
        if (empty($fname) || empty($lname) || empty($email) || empty($npass) || empty($secret)){
            echo "All fields required!";
        } else {
            // Check if user input matches the database
            $query = "SELECT * FROM patient WHERE email = ? AND lastname= ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ss", $email, $lname);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) > 0) {
                $rows = mysqli_fetch_assoc($result);
    
                $secret_q = "";
                $check = "SELECT secret_q FROM secret_qs WHERE email = '$email'";
                $checks = mysqli_query($conn, $check);
    
                if ($checks && mysqli_num_rows($checks) > 0) {
                    $checked = mysqli_fetch_assoc($checks);
                    $secret_q = $checked['secret_q'];
                    $secrety = password_verify($secrets, $secret_q);
    
                    // Cross-check if the email and secret question match
                    if ($email !== $rows['email'] || !$secrety) {
                        echo "Your email or secret question does not match!";
                    } else {  
                        $password_hashed = password_hash($npass, PASSWORD_DEFAULT);
                        $sql = "UPDATE patient SET password = '$password_hashed' WHERE email = '$email'";
                        $query = mysqli_query($conn, $sql);
    
                        echo '
                        <div id="popup1" class="overlay">
                            <div class="popup">
                                <center>
                                <br><br><br><br>
                                    <h2>Your password has been updated successfully</h2>
                                    <a class="close" href="check.php">&times;</a>
                                    <div class="content">
                                       You will be redirected automatically to the home page
                                    </div>
                                    <div style="display: flex;justify-content: center;">
                                        <a href="patient_login.php" class="non-style-link">
                                            <button class="btn-primary btn" style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;">
                                                <font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font>
                                            </button>
                                        </a>
                                    </div>
                                    <br><br>
                                </center>
                            </div>
                        </div>
                        ';
                    }
                } else {
                    $msg = "No secret question found for this email!";
                }
            } else {
                $msg  = "Password reset not successful!";
            } 
        }
    }
    








// if (isset($_POST['reset'])){
//     $fname = test_input($_POST['fname']);
//     $lname = test_input($_POST['lname']);
//     $email = test_input($_POST['email']);
//     $npass = test_input(($_POST['npassword']));
//     $secret = (test_input(($_POST['secret'])));

//     $email = (filter_var($email, FILTER_VALIDATE_EMAIL));
//    else{

        // $check = "SELECT secret_q FROM secret_q WHERE email = '$email' ";
        // $checks = mysqli_query($conn, $check);
        // $checked = mysqli_fetch_assoc($checks);
        // $secret_q = $checked['secret_q'];
        // $secrety = password_verify($secrets, $secret_q);
        // echo "SECRET Q:" .$secret;
        // if ($secret_q !== $secrety){
        //     echo "Your secret question is wrong....try again!";
        // }
        
        
        // //check if user input matches db
        // $query = "SELECT * FROM patients WHERE email = ? AND fname = ? AND lname = ? ";

        // $stmt = mysqli_prepare($conn, $query);

        // mysqli_stmt_bind_param($stmt, "sss", $email, $fname,$lname);

        // mysqli_stmt_execute($stmt);

        // $result = mysqli_stmt_get_result($stmt);
        
     

      
        //     if (mysqli_num_rows($result) > 0){
        //         $rows = mysqli_fetch_assoc($result);

        //         $password_hashed = password_hash($npass, PASSWORD_DEFAULT);
        //           //crosscheck if the email tally
        //           if ($email !== $rows['email'] && $fname !== $rows['fname']){
        //             echo "Info doesnot match!";
        //             } else{  
                        
        //                          //reset password
        //                          $update = "UPDATE patients SET password = ? WHERE email = ? AND fname = ? ";
                                        
        //                          $update_stmt = mysqli_prepare($conn, $update);

        //                          mysqli_stmt_bind_param($update_stmt, "sss", $password_hashed, $email, $name);

        //                          mysqli_stmt_execute($update_stmt);


        //                          // redirect to sigin in with new pass.
        //                          header("LOCATION: reset.php");
        //                          die();
                           
        //             }
        
                
              

        //     } else{
        //         $msg  = "Password reset not successful: invalid name or email!";
        //     } 
       


//     }


// }






// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');

$_SESSION["date"]=$date;

mysqli_close($conn);


?>


    <center>
    <div class="container">
        <table border="0">
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Let's Get Started</p>
                    <p class="sub-text">Reset your password</p>
                </td>
            </tr>
            <tr>
                <form name="loginForm" action="" method="POST" onsubmit="return validateForm()" >
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Name: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="text" name="fname" class="input-text" placeholder="First Name" required>
                </td>
                <td class="label-td">
                    <input type="text" name="lname" class="input-text" placeholder="Last Name" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="email" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="email" class="input-text" placeholder="Email" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">New-Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="password" name="npassword" class="input-text" placeholder="Enter your new Password" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Secret Question: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="secret" class="input-text" placeholder="Enter your secret question" required>
                </td>
            </tr>
       
            <tr>
                <td class="label-td" colspan="2">
                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" name="reset" value="Next" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Dont have an account&#63; </label>
                    <a href="patient_signup.php" class="hover-link1 non-style-link">Signup</a>
                    
                </td>
            </tr>
                    <a href="index.php" class="hover-link1 non-style-link" style="position: absolute; top: 10px; left: 10px; font-size: 18px; text-decoration: none; color:#0A76D8;">Home</a>
                    </form>
                    <script>
        function validateForm() {
                    // Get form elements by their names
                    var fname = document.forms["loginForm"]["fname"].value.trim();
                    var lname = document.forms["loginForm"]["lname"].value.trim();
                    var email = document.forms["loginForm"]["email"].value.trim();
                    var npassword = document.forms["loginForm"]["npassword"].value.trim();
                    var secret = document.forms["loginForm"]["secret"].value.trim();

                    // Regular expression for email validation
                    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                    // Validate first name
                    if (fname === "") {
                        alert("First name is required.");
                        return false;
                    }

                    // Validate last name
                    if (lname === "") {
                        alert("Last name is required.");
                        return false;
                    }

                    // Validate email
                    if (email === "") {
                        alert("Email is required.");
                        return false;
                    } else if (!emailPattern.test(email)) {
                        alert("Please enter a valid email address.");
                        return false;
                    }

                    // Validate password
                    if (npassword === "") {
                        alert("Password is required.");
                        return false;
                    } else if (npassword.length < 8) {
                        alert("Password must be at least 8 characters long.");
                        return false;
                    } else if (!/[A-Z]/.test(npassword) || !/[a-z]/.test(npassword) || !/\d/.test(npassword)) {
                        alert("Password must contain at least one uppercase letter, one lowercase letter, and one number.");
                        return false;
                    }

                    // Validate secret question
                    if (secret === "") {
                        alert("Secret question is required.");
                        return false;
                    }

                    // Sanitize the inputs
                    document.forms["loginForm"]["fname"].value = sanitizeInput(fname);
                    document.forms["loginForm"]["lname"].value = sanitizeInput(lname);
                    document.forms["loginForm"]["email"].value = sanitizeInput(email);
                    document.forms["loginForm"]["npassword"].value = sanitizeInput(npassword);
                    document.forms["loginForm"]["secret"].value = sanitizeInput(secret);

                    return true; // Allow form submission if all validations pass
                }

                function sanitizeInput(input) {
                    var element = document.createElement('div');
                    element.innerText = input;
                    return element.innerHTML;
                }

    </script>
            </tr>
            <?php if (isset($msg)){ echo '<p style="color: red; font-size: 15px; font-family: fantasy;">' . $msg . '</p>';} ?>
        </table>

    </div>
    
</center>
</body>
</html>