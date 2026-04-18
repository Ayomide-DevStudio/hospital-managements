<?php
session_start();

sleep(4);
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

//$userid = $_SESSION['logged_in_staff_id'];
$name = $_SESSION['logged_in_staff_id'];

echo $name."<br>";
//import database
include("connection.php");
include("functions.php");
$userrow = $conn->query("select * from staff_ids where staff_id='$name'");
$userfetch=$userrow->fetch_assoc();
$userid= $userfetch["staff_id"];
$useremail= $userfetch["email"];
$username=$userfetch["name"];
echo $userid;
echo $useremail;

   //echo $userid;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pass = test_input($_POST['password']);
    $npass = test_input($_POST['npassword']);
   
    if($pass == $npass){
        $msg = "<center><h4 style='color: red;'>You cannot use previous password again!</h4></center>";
    }

   if (strlen($npass) < 7){
    $msg = "<center><h4 style='color: red;'>Your password is too short</h4></center>";
   }else{

   
            // Verify old password
            $stmt_verify = $conn->prepare("SELECT password FROM staffs_db WHERE staff_id = ? AND name = ?");
            $stmt_verify->bind_param("ss", $userid, $name);
            $stmt_verify->execute();
            $verified = $stmt_verify->get_result();

            if ($verified->num_rows > 0) {
                $old = $verified->fetch_assoc();
                $oldpass = $old['password'];
                // Verify password using password_verify
                if (password_verify($pass, $oldpass)) {
                    // Passwords match, proceed to update new password
                    $password_hashed = password_hash($npass, PASSWORD_DEFAULT);
                    $update = "UPDATE staffs_db SET password = ? WHERE  staff_id = ? AND name = ?";

                    // Prepare the update statement
                    $stmt_update = $conn->prepare($update);
                    $stmt_update->bind_param("sss", $password_hashed, $userid, $name);

                    // Execute the update statement
                    if ($stmt_update->execute()) {
                        echo "<script>alert('Your password has been changed successfully!');</script>";
                        echo "<script>window.location.href='../staff_index.php';</script>";
                        //use emailer
                        exit;
                    } else {
                        echo "Error: " . $stmt_update->error;
                    }
                } else {
                    $msg = "<center><b><h4 style='color: red;'>Incorrect password...</h4></b></center>";
                }
            } else {
                echo "<center><b><h2>User does not exist!</h2></b></center>";
            }
                // Close statement
                $stmt_verify->close();
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <title>Change Password</title>
</head>
<body>
    <div id="popup1" class="overlay">
        <div class="popup">
            <center>
                <div style="display: flex;justify-content: center;">
                    <div class="abc" style="height: 450px;">
                        <table width="50%" class="sub-table scrolldown add-doc-form-container" border="0">
                            <br><br><br><br>
                            <h2>Change Your Password</h2>
                            <a class="close" href="settings.php">&times;</a>
                            <div class="content">
                                <form method="POST">
                                    <tr>
                                        <td class="label-td" colspan="2">
                                            <label for="password" class="form-label">Password: </label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="label-td" colspan="2">
                                            <input type="password" name="password" class="input-text" placeholder="Previous Password" required><br>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="label-td" colspan="2">
                                            <label for="cpassword" class="form-label">New Password: </label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="label-td" colspan="2">
                                            <input type="password" name="npassword" id="cpass" class="input-text" placeholder="New Password" required><br>
                                            <input type="checkbox" id="show" onclick="toggleVisibility()">
                                            <label for="show" class="form-label">Show Password</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <a href="settings.php" class="non-style-link">
                                                <button class="btn-primary btn" style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;">
                                                    <font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font>
                                                </button>
                                            </a>
                                            <?php if (isset($msg)) { echo $msg; } ?>
                                        </td>
                                    </tr>
                                </form>
                            </div> 
                        </table>
                    </div>
                </div>
                <br><br>
            </center>
        </div>
    </div>

    <script>
        function toggleVisibility() {
            var cpass = document.getElementById("cpass");
            var show = document.getElementById("show");

            if (cpass.type === "password") {
                cpass.type = "text";
                show.textContent = "Hide";
            } else {
                cpass.type = "password";
                show.textContent = "Show";
            }
        }
    </script>
</body>
</html>
