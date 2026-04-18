<?php 
require_once("connection.php");
require_once("functions.php");
session_start();

sleep(2);

// $user_data = check_login($conn);


if (!isset($_SESSION['fname'])  || !isset($_SESSION['staff_id']) || $_SESSION['lname']!== 'Admin') {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}


if (isset($_POST['reset'])){
    $name = test_input($_POST['name']);
    $email = test_input($_POST['email']);
    $npass = test_input(($_POST['npassword']));

    $email = (filter_var($email, FILTER_VALIDATE_EMAIL));
    
    //validation
    if (empty($name) || empty($email) || empty($npass)){
        echo "All fields required!";
    } else{

      

        
        //check if user input matches db
        $query = "SELECT * FROM staffs_db WHERE email = ? AND name = ? ";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param($stmt, "ss", $email, $name);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        
        

        if($result){
            if (mysqli_num_rows($result) > 0){
                $rows = mysqli_fetch_assoc($result);

                $password_hashed = password_hash($npass, PASSWORD_DEFAULT);
                  //crosscheck if the email tally
                  if ($email !== $rows['email'] && $name !== $rows['name']){
                    echo "data does not match!";
                  } else{  
                    //reset password
                    $update = "UPDATE staffs_db SET password = ? WHERE email = ? AND name = ? ";
    
                    $update_stmt = mysqli_prepare($conn, $update);
    
                    mysqli_stmt_bind_param($update_stmt, "sss", $password_hashed, $email, $name);
    
                    mysqli_stmt_execute($update_stmt);
    
    
                     // redirect to sigin in with new pass.
                     header("LOCATION: success.php?type=password_reset");
                     die();}
        
                
              

            } else{
                $msg  = "Password reset not successful: invalid name or email!";
            } 
        }


    }


}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <title>change password</title>
</head>
<body >

<div id="popup1" class="overlay">
    <div class="popup">
        <a class="close" href="checkactive.php">&times;</a>
        <div class="content">
        <!-- <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0"> -->
            <h2 style="margin-left: 35%!important; padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">Change Staff Password</h2>
            <form method="POST" class="add-new-form">
                <label for="name" class="form-label">Staff Name:</label>
                <input type="text" name="name" class="input-text" placeholder="Staff Name" style="padding-left: 5%!important;" required><br>
                
                <label for="email" class="form-label">Staff Email:</label>
                <input type="email" name="email" class="input-text" placeholder="Email Address" style="padding-left: 5%!important;" required><br>
                
                <label for="staff_id" class="form-label">Staff New-Password:</label>
                <input  type="password"  name="npassword" class="input-text" placeholder="new-password"  style="padding-left: 5%!important;" required><br>
                
                <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                <input type="submit" name="reset" value="Save changes" class="login-btn btn-primary btn">
            </form>
      
     
            </table>               
        </div>
        
      
    </div>
</div>
<center>
    <b>
        <h2>
            <?php if (isset($msg)){echo $msg;} ?>
        </h2>
    </b>
<center>
</body>
</html>
