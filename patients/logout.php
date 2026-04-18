<?php

session_start();
sleep(2);
include("connection.php");
 $fname = $_SESSION['fname'];
 $email = $_SESSION['is_logged_in_patient'];

//      //check if the user is logged in with the right credentials
//      if ((!isset($_SESSION['is_logged_in_patient'])) && ($_SESSION['is_logged_in_patient'] !== TRUE) && (!isset($_SESSION['fname'])) && (!isset($_SESSION['lname']))) {
//         //admin not logged in redirect to the 404 page
//         header("HTTP/1.1 404 Not Found");
//         include('404.php');
//         exit();
//     }
    
if(isset($_POST['logout'])){
        // Update the is_online status to 0
        $updateSql = "UPDATE patient SET is_online = 0 WHERE email = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("s", $email);
        $updateStmt->execute();

   session_unset();
   session_destroy();
   header("LOCATION: index.php");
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
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/admin.css">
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
                        
                        <h2> Are you sure?</h2>
                        <a class="close" href="welcome.php">&times;</a>
                        <div class="content">
                            You want to log out.
                            <h2><?php echo $fname?></h2>
                        </div>
                        <div style="display: flex;justify-content: center;">
                        <a class="non-style-link"><button type="submit" name="logout" class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"<font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;

                        <a href="welcome.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>

                        </div>
                        </form>
                    </center>
            </div>
            </div>

    <!-- <p>Are you sure you want to logout?</p>
    <button >Logout</button>
    <button type="submit" name="no" style="padding: 0;"><a href="" style="border: none; padding: 0; border-radius: 2px;">No</a></button> -->


<!-- <script>
function confirmlogout(){
    return confirm("Are you sure you want to logout?");
}
</script> -->

</div>


</body>
</html>