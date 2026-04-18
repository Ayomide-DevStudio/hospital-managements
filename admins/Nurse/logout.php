<?php

session_start();
sleep(2);
//include_once("functions.php");
include_once("connection.php");
// $user_data = check_login($conn);
// if (isset($user_data)){
//     ($_SESSION['email'] = $rows['email']);
//     $email = $_SESSION['email'];
// }
$name = $_SESSION['staff_name'];
// if (isset($_SESSION['user_id'])) {
//     $userId = $_SESSION['user_id'];

//     // Update the is_online status to 0
//     $updateSql = "UPDATE users SET is_online = 0 WHERE id = ?";
//     $updateStmt = $conn->prepare($updateSql);
//     $updateStmt->bind_param("i", $userId);
//     $updateStmt->execute();

//     // Destroy the session
//     session_destroy();
//     echo "Logout successful!";
// }

if($_POST){
    $red = $_POST['name'];
    $update = "UPDATE staffs_db SET logged_in = 'No' WHERE name = '$red'";
    mysqli_query($conn, $update);
   session_unset();
   session_destroy();
   header("LOCATION: ../staff_index.php");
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

                        <a href="welcome_nurse.php" class="non-style-link"><button type="submit"  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>

                        </div>
                        </form>
                    </center>
            </div>
            </div>



</div>


</body>
</html>