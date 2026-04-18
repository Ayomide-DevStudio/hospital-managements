<?php 
require_once("connection.php");
require_once("functions.php");
session_start();

sleep(2);

 $user_data = check_login($conn);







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
        $query = "SELECT * FROM staffs_db WHERE email = ? AND password = ? ";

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
  
                      $sql = "UPDATE staffs_db SET password = '$password_hashed', first_login = 0, status = 'active', logged_in  = 'yes' WHERE email = '$email' ";
  
                      $query = mysqli_query($conn, $sql);
                      //to save to session
                      $save = "SELECT staff_id FROM staffs_db WHERE email = '$email'";
                      $save_query = mysqli_query($conn, $save);
                      mysqli_num_rows($save_query);
                      $results = mysqli_fetch_assoc($save_query);
                      $staff_id = $results['staff_id'];

                      $_SESSION['logged_in_staff_id'] = $staff_id;
                        

                      $sql = "SELECT designation FROM staff_ids WHERE staff_id = '$staff_id'";
                      $result = mysqli_query($conn, $sql);

                      if ($result && mysqli_num_rows($result) > 0) {
                          $row = mysqli_fetch_assoc($result);
                          $actual_designation = $row['designation'];

                            // Redirect based on role
                            switch ($actual_designation) {
                                case 'Doctor':
                                    header("LOCATION: doctor/validate_doctor.php");
                                    exit();
                                case 'Nurse':
                                    header("LOCATION: nurse/validate_nurse.php");
                                    exit();
                                case 'Pharmacist':
                                    header("LOCATION: pharmacist/validate_pharmacist.php");
                                    exit();
                                default:
                                    echo "Invalid designation.";
                                    exit();
                            }


                        }

                         
                         
                      }
      
                  

               
                     
        
                
              

            } else{
              echo  "<h2><center>Password reset not successful: invalid Temporary password or email!</center></h2>";
            } 
        }


    }


}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
        <style>
            body{
                background-color: #606060FF;
            }
           
        </style>
   <title>Password Reset</title>
    
</head>
<body style="margin-top:100px;">
<?php

// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');

$_SESSION["date"]=$date;

mysqli_close($conn);


?>


    <center>
    <div class="container">
        <table border="0">
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Reset Password </p>
                    <p class="sub-text">Today's <?php echo $date;?></p>
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Generated Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input  class="input-text" name="previous_pass" placeholder="previous password" required>
                </td>
            
            </tr>
          
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input name="email"placeholder="your valid email"class="input-text" type="email" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass1" class="form-label">New-Password </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input name="npassword" class="input-text" placeholder="Input your new password"type="password" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" name="reset" value="Change password" class="login-btn btn-primary btn">
                </td>

            </tr>
         

                    </form>
            </tr>
        </table>

    </div>
</center>
</body>
</html>