<?php 
require_once("connection.php");
require_once("functions.php");
session_start();

sleep(2);

$user_data = check_login($conn);
if (isset($user_data)){
    ($_SESSION['name'] = $rows['name']);}








if (isset($_POST['reset'])){
    $prv_pass = test_input($_POST['previous_pass']);
    $email = test_input($_POST['email']);
    $npass = test_input(($_POST['npassword']));

    $email = (filter_var($email, FILTER_VALIDATE_EMAIL));
    
    //validation
    if (empty($prv_pass) || empty($email) || empty($npass)){
        echo "All fields required!";
    } else{

      

        
        //check if user input matches db
        $query = "SELECT * FROM staff_db WHERE email = ? AND password = ? ";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param($stmt, "ss", $email, $prv_pass);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        
        

        if($result){
            if (mysqli_num_rows($result) > 0){
                $rows = mysqli_fetch_assoc($result);
                
             
                    $password_hashed = password_hash($npass, PASSWORD_DEFAULT);
                    //crosscheck if the email tally
                    if ($email !== $rows['email'] && $prv_pass !== $rows['password']){
                      echo "data does not match!";
                    } else{  
  
                      $sql = "UPDATE staff_db SET password = '$password_hashed', first_login = 0 WHERE email = '$email' ";
  
                      $query = mysqli_query($conn, $sql);
  
                         // redirect to welcome page with new pass.
                         header("LOCATION: select_designation.php");
                         die();
                      }
      
                  

               
                     
        
                
              

            } else{
                $msg  = "Password reset not successful: invalid Temporary password or email!";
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
    <link rel="stylesheet" href="stylesheet.css">
    <title>Reset password</title>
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
     <!-- <script>
        setTimeout(function() {
            window.location.href = 'staff_login.php';
        }, 8000);
    </script> -->
</head>
<body style="margin-top: 50px;">
<a href="staff_login.php" style="margin-left: 90%; border: none;">&times;</a>
<h1>Reset  Password</h1>
<div class="container">
<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <label>GENERATED PASSWORD</label>
        <input name="previous_pass" placeholder="previous password" type="text" required>

        <label>Email</label>
        <input name="email" placeholder="email" type="text" required autofocus>

        <label>New-Password</label>
        <input name="npassword"placeholder="new-password" type="password" required>

        <button name="reset">Reset</button>
    </form>
        
   <?php if (isset($msg)){echo $msg;} ?>
</div>
   
</body>
