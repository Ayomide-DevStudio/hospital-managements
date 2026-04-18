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
           
                /* Adjustments for smaller screens */
@media (max-width: 768px) {
    .container {
        width: 90%;
        margin: 20px auto; /* Center the container with margin on both sides */
        padding: 20px;     /* Add more padding for better spacing */
    }

    .input-text {
        margin-bottom: 15px; /* Increase margin for better spacing between fields */
    }

    table {
        width: 100%;
    }

    .label-td {
        display: block;
        width: 100%;
        margin-bottom: 10px; /* Add margin for better spacing between labels */
    }

    .login-btn {
        margin-bottom: 15px; /* Increase margin for better spacing between buttons */
    }
}

/* Additional adjustments for very small screens (e.g., smartphones) */
@media (max-width: 480px) {
    .header-text {
        font-size: 20px;
        margin-bottom: 15px; /* Add margin for better spacing below header */
    }

    .sub-text {
        font-size: 12px;
        margin-bottom: 10px; /* Add margin for better spacing below subtext */
    }

    .input-text {
        padding: 10px;      /* Adjust padding for a more comfortable input size */
        font-size: 14px;
    }

    .login-btn {
        font-size: 14px;
        padding: 10px;     /* Adjust padding for a more comfortable button size */
        margin-bottom: 15px; /* Increase margin for better spacing between buttons */
    }
}

        </style>
    <title>Login</title>
    
</head>
<body>
<?php
//session settings for security and timeout
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_httponly', 1);
ini_set('secure.cookie_secure', 1);
ini_set('session.gc_maxlifetime', 60);
session_start();

include_once("functions.php");
include_once("connection.php");

// Set the session type
$_SESSION['type'] = 'Patient';

if (isset($_SESSION['message1'])) {
    $message = htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8');
    echo "<script>alert('$message');</script>";
    unset($_SESSION['message1']); // Clear the message after displaying
}


// if (isSessionExpired()) {
//     // Session expired
//     $_SESSION['message'] = "Your session has expired. Please log in again.";
//     header("Location: error.php");
//     exit();
// }

// Read from database
$fname = $lname = $email = $pass = "";
if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $fname = test_input($_POST['fname']);
    $lname = test_input($_POST['lname']);
    $email = test_input($_POST['email']);
    $pass = test_input($_POST['password']);
    
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (empty($fname) || empty($email) || empty($pass) || !filter_var($email, FILTER_VALIDATE_EMAIL)){
        $msg=  "Invalid format / field is empty";
    } else {
        $query = "SELECT * FROM patient WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $rows = mysqli_fetch_assoc($result);
           
             // Check for existing session
             if (isset($_SESSION['is_logged_in_patient']) && $_SESSION['is_logged_in_patient'] === $email) {
                $_SESSION['message'] = "You have already logged in , No more sessions allowed!.";
                header("Location: error.php"); // Redirect to an error page
                exit;
            }

            // Password verification
            $hashed_password = $rows['password'];
            if (password_verify($pass, $hashed_password)){
                echo "<script>alert('Password is correct: Login successful.');</script>";

                // Check if there's an active session for this user
                if ($rows['session_id'] && $rows['session_id'] !== session_id()) {
                    // User is already logged in from another device or browser
                    $_SESSION['message1'] = "Your login attempt failed. Please try again.";
                    header("Location: patient_login.php");
                    exit();
                }
                            // Update the is_online status
                    $updateSql = "UPDATE patient SET is_online = 1 WHERE email = ?";
                    $updateStmt = $conn->prepare($updateSql);
                    $updateStmt->bind_param("s", $email);
                    $updateStmt->execute();


                    if (isset($_SESSION['is_logged_in_patient'])) {
                        $current_session_id = session_id();
                        $email = $_SESSION['is_logged_in_patient'];
                        
                        // Query to check for existing sessions in the database
                        $query = "SELECT session_token FROM patient WHERE email = ? AND session_token  != ?";
                        $stmt = mysqli_prepare($conn, $query);
                        mysqli_stmt_bind_param($stmt, "ss", $email, $current_session_id);
                        mysqli_stmt_execute($stmt);
                        $result = mysqli_stmt_get_result($stmt);
                    
                        if (mysqli_num_rows($result) > 0) {
                            $_SESSION['message'] = "You have already logged in from another device. No more sessions allowed for now!";
                            header("Location: error.php");
                            exit();
                        }
                    }else{
                             // Update the session identifier and increment the login count in the database
                    $session_id = session_id();
                    $_SESSION['login_time'] = time();
                    $update_query = "UPDATE patient SET session_token = ?, login_count = login_count + 1 WHERE email = ?";
                    $update_stmt = mysqli_prepare($conn, $update_query);
                    mysqli_stmt_bind_param($update_stmt, "ss", $session_id, $email);
                    mysqli_stmt_execute($update_stmt);
                    }

                   


                // Set session variables or any other login success logic
                $_SESSION['is_logged_in_patient'] = $rows['email'];
                $_SESSION['fname'] = $rows['firstname'];
                $_SESSION['lname'] = $rows['lastname'];
                $_SESSION['login_count'] = $rows['login_count'];
                $_SESSION['type'] = 'Patient';
                
                // Redirect to welcome page
                header("Location: welcome.php");
                exit();
                

               
            } else {
                $msg = "Incorrect password.";
            }
        } else {
            $msg= "<center><span style='color: red;'>User does not exist!</span></center>";
        }
    }
}













// Set the new timezone
date_default_timezone_set('Africa/Lagos');
$date = date('Y-m-d');

$_SESSION["date"]=$date;

mysqli_close($conn);

// echo "Today is <b>".$date."</b>";
?>


    <center>
    <div class="container">
        <table border="0">
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Let's Get Started</p>
                    <p class="sub-text">Please Login to Continue</p>
                </td>
            </tr>
            <tr>
                <form action="" method="POST" onsubmit="return validateForm()" name="loginForm">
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
                    <label for="pass" class="form-label">Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="password" id="password" name="password" class="input-text" placeholder="Enter your Password" required>
                    <input type="checkbox" id="togglePassword"> Show Password
                </td>
            </tr>
       
            <!-- <tr>
                <td class="label-td" colspan="2">
                </td>
            </tr> -->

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
                    <label for="" class="sub-text" style="font-weight: 280;">Dont have an account&#63; </label>
                    <a href="patient_signup.php" class="hover-link1 non-style-link">Signup</a>
                    <br>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Reset  Password</label>
                    <a href="handler.php" class="hover-link1 non-style-link">Reset</a>
                    <br>
                </td>
            </tr>
            <a href="index.php" class="hover-link1 non-style-link" style="position: absolute; top: 10px; left: 10px; font-size: 18px; text-decoration: none; color:#0A76D8;">Home</a>

                    </form>
                    <script>
    function validateForm() {
        // Get form values
        var fname = document.forms["loginForm"]["fname"].value;
        var lname = document.forms["loginForm"]["lname"].value;
        var email = document.forms["loginForm"]["email"].value;
        var password = document.forms["loginForm"]["password"].value;

        // Regular expression for email validation
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // Validate first name
        if (fname == "") {
            alert("First name is required.");
            return false;
        }

        // Validate last name
        if (lname == "") {
            alert("Last name is required.");
            return false;
        }

        // Validate email
        if (email == "") {
            alert("Email is required.");
            return false;
        } else if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            return false;
        }

        // Validate password
        if (password == "") {
            alert("Password is required.");
            return false;
        } else if (password.length < 6) {
            alert("Password must be at least 6 characters long.");
            return false;
        }

        // If all validations pass, allow the form to be submitted
        return true;
    }
</script>
<script>
        const passwordField = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('change', function() {
            if (this.checked) {
                passwordField.type = 'text';
            } else {
                passwordField.type = 'password';
            }
        });
</script>
            </tr>
            <?php if (isset($msg)){ echo '<p style="color: red; font-size: 15px; font-family: fantasy;">' . $msg . '</p>';} ?>
        </table>

    </div>
</center>
</body>
</html>