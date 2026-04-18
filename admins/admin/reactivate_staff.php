<?php 
require_once("connection.php");
require_once("functions.php");
session_start();

sleep(2);

$user_data = check_login($conn);
if (!$user_data){
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

  //check if the user is logged in with the right credentials
  if (!isset($_SESSION['fname'])  || !isset($_SESSION['staff_id']) || $_SESSION['lname']!== 'Admin') {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}




if (isset($_POST['activate'])){
    $name = test_input($_POST['name']);
    $email = test_input($_POST['email']);
    
    $email = (filter_var($email, FILTER_VALIDATE_EMAIL));
    
    //validation
    if (empty($name) || empty($email) ){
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

                    //reset password
                    $update = "UPDATE staffs_db SET status = 'active'  WHERE email = ? AND name = ? limit 1 ";
    
                    $update_stmt = mysqli_prepare($conn, $update);
    
                    mysqli_stmt_bind_param($update_stmt, "ss", $email, $name);
    
                    mysqli_stmt_execute($update_stmt);
    
    
                     // redirect to sigin in with new pass.
                     header("LOCATION: success.php?type=activated");
                     die();
        
                
              

            } else{
                $msg  = "Activation not successful: invalid name or email!";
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
    <title>reactivate Staff Account</title>
</head>
<body >

        
<div id="popup1" class="overlay">
    <div class="popup">
        <a class="close" href="checkactive.php">&times;</a>
        <div class="content">
        <!-- <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0"> -->
            <h2 style="margin-left: 35%!important; padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">Reactivate Staff Account</h2>
            <form method="POST" class="add-new-form">
                <label for="name" class="form-label">Staff Name:</label>
                <input type="text" name="name" class="input-text" placeholder="Staff Name" style="padding-left: 5%!important;" required><br>
                
                <label for="email" class="form-label">Staff Email:</label>
                <input type="email"  name="email" class="input-text" placeholder="Email Address" style="padding-left: 5%!important;" required><br>
                
                <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                <input type="submit"  name="activate" value="Activate Staff Account" class="login-btn btn-primary btn">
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


