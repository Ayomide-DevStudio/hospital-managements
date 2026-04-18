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
    <title> ?</title>
    
</head>
<body>
<?php
session_start();
include ("functions.php");
include ("connection.php");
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
//read from database
 $pass = "";
if ($_SERVER['REQUEST_METHOD'] == "POST"){
    
    // $staff_id = test_input($_POST['staff_id']);
    $pass = test_input(($_POST['pass']));
    
    $staff_id = $_SESSION['logged_in'];

    if ( empty($staff_id) && empty($pass) ){
        echo "Invalid format / field is empty";
    } else {
        $query = "SELECT  * FROM admin WHERE staff_id = '$staff_id' ";
    
        $result= mysqli_query($conn, $query);
        
      
            if ($result && mysqli_num_rows($result) > 0){

                $rows = mysqli_fetch_assoc($result);
    
                //password verification
              $hashed_password = $rows['password'];

              //$hashed = password_hash($pass, PASSWORD_DEFAULT);
              //verify pass entered against db pass.
              if (password_verify($pass, $hashed_password)){
                echo "Password is Correct: ";

                
                
                 
              
                //proceed to welcome page
                header("LOCATION: settings.php");
              }else {
                echo "<center><b><h2>Incorrect password.</h2></b></center>";
                
              }
            
                
        }

    }
}





// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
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
                    <p class="sub-text">This is a confidential area</p>
                </td>
            </tr>
            <tr>
            <a class="close" style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: white;"  href="admin_welcome.php">&times;</a>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
                <!-- <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Staff Id: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="text" name="staff_id" class="input-text" placeholder="Enter your email" value="MTU06VX000" required>
                </td> -->
                <!-- <td class="label-td">
                    <input type="text" name="lname"  placeholder="Last Name" required>
                </td> -->
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Enter your Password to Proceed: </label>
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
          

                    </form>
            </tr>
        </table>

    </div>
</center>
</body>
</html>