<!DOCTYPE html>
<html lang="en">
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
    <title>Sign Up</title>
    <!-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('password').addEventListener('input', showLastCharacter);

            let timeout;

            function showLastCharacter() {
                clearTimeout(timeout);

                let passwordField = document.getElementById('password');
                let passwordValue = passwordField.value;

                if (passwordValue.length > 1) {
                    let hiddenPassword = '*'.repeat(passwordValue.length - 1);
                    let visibleLastChar = passwordValue.slice(-1);
                    passwordField.value = hiddenPassword + visibleLastChar;
                }

                timeout = setTimeout(() => {
                    passwordField.value = '*'.repeat(passwordValue.length);
                }, 1000);
            }
        });
    </script> -->
</head>
<body>
<?php
session_start();

include_once("functions.php");
include_once("connection.php");

//create into db
$fname = $lname = $email = $pass = $pass1 = "";

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $fname = test_input($_POST['fname']);
    $lname = test_input($_POST['lname']);
    $email = test_input($_POST['email']);
    $pass = test_input(($_POST['password']));
    $pass1 = test_input(($_POST['retype_password']));


    //validation processs
     if (empty($fname) && is_numeric($fname) && is_numeric($lname) && empty($lname) ){
            echo "field empty / name cannot be numeric!";
        }

     

     $email = filter_var($email, FILTER_SANITIZE_EMAIL);
     // check if email already exists
     $patient = $conn->query("SELECT * FROM patient WHERE email = '$email'");
     if (mysqli_num_rows($patient) == 1){
        echo "<script> alert('Email has beene used, Pls use another valid email.');</script>";
        echo" <script>window.location.href = 'patient_signup.php' ;</script>";
        exit;
     }
     if (!filter_var($email, FILTER_VALIDATE_EMAIL)){

        echo "Error: Invalid email format";
        die();

        if (empty($email) && is_numeric($email)){
            echo "field empty / email cannot be numeric";
        }

     }

     if (!preg_match("/(.|\s)*\S(.|\s)*/", $pass || $pass1)) {

        echo "Error: Password cannot have blank or white spaces.";

        die();
        if (empty($pass) && empty($pass1)){
            echo "password empty!";
            die();
        }
        

    }
    if ($pass !== $pass1){
        echo "Error: password  does not match";
        die();
    }

    // to check if the email already exits
    

    $select = "SELECT * FROM patient WHERE email = '$email' ";

    $result = mysqli_query($conn, $select);
    
    if ( mysqli_num_rows($result) > 0) {
         echo "Email has been used, pls try a different email.";
        
    } else {
           // hash password first
           $hashed = password_hash($pass, PASSWORD_DEFAULT);
        
           // insert to db
           $sql = "INSERT INTO patient(firstname, lastname, email, password) VALUES ('$fname', '$lname', '$email', '$hashed')";
        
               $query = mysqli_query($conn, $sql);
       
               //redirect to login page
               header("LOCATION: patient_login.php");
               die();
       
    }
        
     
}



// Set the new timezone
date_default_timezone_set('Africa/Lagos');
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
                    <p class="sub-text">Please signup to Continue</p>
                </td>
            </tr>
            <tr>
                <form name="loginForm" action="" method="POST" onsubmit="return validateForm()">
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
                    <input type="email" name="email" class="input-text" placeholder="Email" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="password" id="password" name="password" class="input-text" placeholder="Enter your Password" required>

                </td>
            </tr>
            <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        console.log('Script loaded'); // This should appear in the console
                        document.getElementById('password').addEventListener('input', showLastCharacter);

                        let timeout;

                        function showLastCharacter() {
                            console.log('Function called'); // This should appear in the console when typing
                            clearTimeout(timeout);

                            let passwordField = document.getElementById('password');
                            let passwordValue = passwordField.value;

                            if (passwordValue.length > 1) {
                                let hiddenPassword = '*'.repeat(passwordValue.length - 1);
                                let visibleLastChar = passwordValue.slice(-1);
                                passwordField.value = hiddenPassword + visibleLastChar;
                            }

                            timeout = setTimeout(() => {
                                passwordField.value = '*'.repeat(passwordValue.length);
                            }, 1000);
                        }
                    });
    </script>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass1" class="form-label">Retype Password </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="password" id="password1" name="retype_password" class="input-text"  placeholder="Retype your Password"required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <button class="login-btn btn-primary btn" style="width:50%;" type="button" onclick="generatePassword()">Suggest Password</button>
                    <br>
                    <p id="suggestion" style="font-size: 14px; color: green;"></p>
                </td>
            </tr>
            <script>
                    function generatePassword() {
                        var length = 12; // Password length
                        var charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+~`|}{[]:;?><,./-=";
                        var password = "";
                        for (var i = 0; i < length; i++) {
                            var randomIndex = Math.floor(Math.random() * charset.length);
                            password += charset[randomIndex];
                        }
                        
                        // Display the suggested password
                        document.getElementById('password').value = password;
                        document.getElementById('password1').value = password;
                        document.getElementById('suggestion').textContent = "Suggested Password: " + password;
                    }
            </script>

            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" value="Next" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Already have an account&#63; </label>
                    <a href="patient_login.php" class="hover-link1 non-style-link">Login</a>
                    <br>
                </td>
            </tr>
           <tr>
            
                    
                    <!-- <label for="" class="sub-text" style="font-weight: 280;">Home</label> -->
                    <a href="index.php" class="hover-link1 non-style-link" style="position: absolute; top: 10px; left: 10px; font-size: 18px; text-decoration: none; color:#0A76D8;">Home</a>
               

                    </form>
                    <script>
                        function validateForm() {
                                // Get the form values
                                var fname = document.forms["loginForm"]["fname"].value.trim();
                                var lname = document.forms["loginForm"]["lname"].value.trim();
                                var email = document.forms["loginForm"]["email"].value.trim();
                                var password = document.forms["loginForm"]["password"].value;
                                var retypePassword = document.forms["loginForm"]["password1"].value;

                                
                                // Validate first and last name (not empty and not numeric)
                                if (fname === "" || lname === "") {
                                    alert("First Name and Last Name cannot be empty.");
                                    return false;
                                }
                                if (!isNaN(fname) || !isNaN(lname)) {
                                    alert("First Name and Last Name cannot be numeric.");
                                    return false;
                                }

                                // Validate email format
                                var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                                if (!emailPattern.test(email)) {
                                    alert("Please enter a valid email address.");
                                    return false;
                                }

                                // Validate password (no whitespace and must match)
                                var passwordPattern = /\S/;
                                if (!passwordPattern.test(password) || !passwordPattern.test(retypePassword)) {
                                    alert("Password cannot contain whitespace.");
                                    return false;
                                }
                                if (password !== retypePassword) {
                                    alert("Passwords do not match.");
                                    return false;
                                }

                                // Everything is good, form can be submitted
                                return true;
                            }

                    </script>
            </tr>
        </table>

    </div>
</center>
</body>
</html>