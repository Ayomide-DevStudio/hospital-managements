<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../ss/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
        <style>
            body{
                background-color: #606060FF;
            }
           
        </style>
    <title>Reset Password</title>
    
</head>
<body style="margin-top: 100px;">
<?php
session_start();
sleep(2);
include_once("functions.php");
include_once("connection.php");


  //check if the user is logged in with the right credentials
  if (!isset($_SESSION['fname'])  || !isset($_SESSION['staff_id']) || $_SESSION['lname']!== 'Admin') {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

$user_data = check_login($conn);
if (!$user_data){
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
    


    


    if (isset($_POST['reset'])){
        $staff_id = test_input($_POST['staff_id']);
        $npass = test_input(($_POST['npassword']));
        
    

    
            
            //check if user input matches db
            $query = "SELECT * FROM admin WHERE staff_id = ? ";
    
            $stmt = mysqli_prepare($conn, $query);
    
            mysqli_stmt_bind_param($stmt, "s", $staff_id);
    
            mysqli_stmt_execute($stmt);
    
            $result = mysqli_stmt_get_result($stmt);
            
            
                if (mysqli_num_rows($result) > 0){
                    $rows = mysqli_fetch_assoc($result);


    
                                
                        //crosscheck if the email tally
                        if ($staff_id !== $rows['staff_id'] ){
                          echo "<center><h2><b>Staff id is wrong!</b></h2></center>";
                        } else{  
                            $password_hashed = password_hash($npass, PASSWORD_DEFAULT);
                          $sql = "UPDATE admin SET password = '$password_hashed' WHERE staff_id = '$staff_id' ";
      
                          $query = mysqli_query($conn, $sql);
      
                          echo '
                          <div id="popup1" class="overlay">
                                  <div class="popup">
                                  <center>
                                  <br><br><br><br>
                                      <h2>Password Successfully Changed!</h2>
                                      <a class="close" href="check.php">&times;</a>
                                      <div class="content">
                                          Logout to successfully complete task.
                                          
                                      </div>
                                      <div style="display: flex;justify-content: center;">
                                      
                                      <a href="index.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font></button></a>
      
                                      </div>
                                      <br><br>
                                  </center>
                          </div>
                          </div>
              ';
                          }
          
                      
    
                   
                         
            
                    
                  
    
                } else{
                    $msg  = "Password reset not successful!";
                } 
            
    
    
    
    
    
     }














        
     

      

  






// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');

$_SESSION["date"]=$date;

mysqli_close($conn);


?>


    <center>
    <div class="container">
        <table border="0">
        <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: red;" href="admin_welcome.php">&times;</a>
        
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Let's Get Started</p>
                    <p class="sub-text">Reset your password</p>
                </td>
            </tr>
            <tr>
                <form  method="POST" >
                
            </tr>
            <!-- <tr>
                <td class="label-td">
                    <input type="text" name="fname" class="input-text" placeholder="First Name" required>
                </td>
                <td class="label-td">
                    <input type="text" name="lname" class="input-text" placeholder="Last Name" required>
                </td>
            </tr> -->
            <tr>
                <td class="label-td" colspan="2">
                    <label for="email" class="form-label">Staff Id: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="staff_id" class="input-text" placeholder="Staff ID" value="MTU06VX000" required>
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
            <!-- <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Secret Question: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="secret" class="input-text" placeholder="Enter your secret question" required>
                </td>
            </tr> -->
       
            <tr>
                <td class="label-td" colspan="2">
                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit"  name="reset" value="Update Password" class="login-btn btn-primary btn">
                </td>

            </tr>
           

                    </form>
            </tr>
        </table>

    </div>
    <?php if (isset($msg)){echo $msg;} ?>
</center>
</body>
</html>