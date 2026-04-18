<?php

session_start();
sleep(2);
include_once("functions.php");
include_once("connection.php");

$email = $_SESSION['emailers'];
//echo $email;

if ($_POST) {
    $No = 'No';
    $off = 0;

    $updateSql = "UPDATE staffs_db SET is_online = ?, logged_in = ? WHERE email = ?";
    $updateStmt = $conn->prepare($updateSql);

    // Bind parameters in the correct order (integer, string, string)
    $updateStmt->bind_param("iss", $off, $No, $email);

    // Execute the statement and check if it was successful
    if ($updateStmt->execute()) {
        echo "<script>alert('Logout successful!');</script>";
    } else {
        echo "<script>alert('Failed to logout.');</script>";
    }

    // Close the statement
    $updateStmt->close();

    // Destroy the session and redirect
    session_unset();
    session_destroy();
    header("Location: ../staff_index.php");
    die;
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="400000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <title>Are you sure you want to logout!</title>
    <style>
         @media screen and (max-width: 600px) {
             .container {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }
    </style>
</head>
<body>
<div class="container">
<h2>Proceed  to logout</h2>

<div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                    <form method="POST"  >
                        <h2>Are you sure?</h2>
                        <a class="close" href="welcome_nurse.php">&times;</a>
                        <div class="content">
                            You want to log out.
                            
                        </div>
                        <div style="display: flex;justify-content: center;">
                        <a class="non-style-link"><button type="submit" name="logout" class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"<font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;

                        <a href="welcome_nurse.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>

                        </div>
                        </form>
                    </center>
            </div>
            </div>



</div>


</body>
</html>