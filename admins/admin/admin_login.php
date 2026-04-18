<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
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
    <title> Admin Login</title>
    
</head>
<body>
<?php
session_start();
include ("functions.php");
include ("connection.php");

$user_data = check_login($conn);

//read from database
 $staff_id = $pass = "";
if ($_SERVER['REQUEST_METHOD'] == "POST"){
    
    $staff_id = test_input($_POST['staff_id']);
    $pass = test_input(($_POST['pass']));
    


    if ( empty($staff_id) && empty($pass) ){
        echo "Invalid format / field is empty";
    } else {
        $query = "SELECT  * FROM admin INNER JOIN staff_ids ON admin.staff_id=staff_ids.staff_id WHERE designation = 'Admin' limit 1";
    
        $result= mysqli_query($conn, $query);
        
      
            if ($result && mysqli_num_rows($result) > 0){

                $rows = mysqli_fetch_assoc($result);
    
                //password verification
              $hashed_password = $rows['password'];
              $staff = $rows['staff_id'];
              //$hashed = password_hash($pass, PASSWORD_DEFAULT);
              //verify pass entered against db pass.
              if (password_verify($pass, $hashed_password) && $staff == $staff_id){
                echo "<script>alert('Password is Correct: Login successful.')</script>";
               

                $updateSql = "UPDATE admin SET is_online = 1 AND is_logged_in = 'Yes' WHERE staff_id = ?";
                $updateStmt = $conn->prepare($updateSql);
                $updateStmt->bind_param("i", $$staff_id);
                $updateStmt->execute();
    
                //check if name and email matches
                
                 
                //check if to start session
                $_SESSION['staff_id'] = $rows['staff_id'];
                $_SESSION['email'] = $rows['email'];
                $_SESSION['fname'] = $rows['name'];
                $_SESSION['lname'] = $rows['designation'];
                $_SESSION['logged_in'] = $staff_id;
                $_SESSION['role'] = 'Admin';
                //proceed to welcome page
                header("LOCATION: admin_welcome.php");
                exit;
              }else {
                $msg ="<h4 style='color:red;'><b>incorrect password or wrong staff Id.</b></h4>";
                
              }
            
                
        }

    }
}





// Set the new timezone
date_default_timezone_set('Africa/Lagos');
$date = date('Y-m-d');

$_SESSION["date"]=$date;

mysqli_close($conn);

echo "Today is <b>".$date."</b>";
?>


    <center>
    <div class="container">
        <table border="0">
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">For only Admin(RESTRICTED)</p>
                    <p class="sub-text">Admin Login</p>
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Staff Id: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input  type="text" name="staff_id" class="input-text" placeholder="Enter your staff id" value="MTU06VX000" required>
                </td>
                <!-- <td class="label-td">
                    <input type="text" name="lname"  placeholder="Last Name" required>
                </td> -->
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="password" name="pass" class="input-text" placeholder="Enter a valid password" required>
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
                    <input type="submit" value="Next" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Dont have an account&#63; </label>
                    <a href="admin_signup.php" class="hover-link1 non-style-link">Signup</a>
                    <br><br><br>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Reset  Password</label>
                    <a href="handler.php" class="hover-link1 non-style-link">Reset</a><br><br>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <!-- <label for="" class="sub-text" style="font-weight: 280;">Home</label> -->
                    <a href="index.php" class="hover-link1 non-style-link">Home</a>
                </td>
            </tr>
                    </form>
                    
            </tr>
            
                
            
        </table>
        <?php if (isset($msg)) { echo $msg; } ?>
    </div>
</center>
</body>
</html>