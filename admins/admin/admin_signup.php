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
    <script src="password_validation.js"></script>
        <style>
            body{
                background-color: #606060FF;
            }
           
        </style>
   <title>Admin registration</title>
    
</head>
<body>
<?php
session_start();
include_once("functions.php");
include_once("connection.php");

//create into db
$staff_id = $pass = $pass1 = "";

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $staff_id = test_input($_POST['staff_id']);
    $pass = test_input(($_POST['password']));
    $pass1 = test_input(($_POST['retype_password']));


    //validation processs
     if (empty($staff_id) ){
            echo "field empty / name cannot be numeric!";
        }

     

    
     if (!preg_match("/(.|\s)*\S(.|\s)*/", $pass || $pass1)) {

        echo "Error: Password cannot have blank or white spaces.";

        die();
        if (empty($pass) && empty($pass1)){
            echo "password empty!";
            die();
        }
        

    }
    if ($pass !== $pass1){
        echo "Error: password  does not match";
        die();
    }

    // to check if the staff id is valid
    $quest = "SELECT * FROM staff_ids WHERE staff_id = '$staff_id' AND designation = 'Admin' ";
    $r_quest = mysqli_query($conn, $quest);

    if (mysqli_num_rows($r_quest) > 0){

        echo "Staff Id is valid!";

         // hash password first
         $hashed = password_hash($pass, PASSWORD_DEFAULT);
        
         // insert to db
         $sql = "INSERT INTO admin (staff_id, password) VALUES ('$staff_id', '$hashed')";
      
             $query = mysqli_query($conn, $sql);

             if ($query){
                echo '<script>
                
                    alert ("You have successfully signed up!");
                </script>';
             }
             //redirect to login page
             header("LOCATION: admin_login.php");
             die();
     



    } else{
        echo "Staff Id not found!.";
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
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">For only Admin(RESTRICTED)</p>
                    <p class="sub-text">Admin Signup</p>
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Staff Id: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input name="staff_id" class="input-text" placeholder="Enter your Staff Id" value="MTU06VX000" type="text" required>
                </td>
                <!-- <td class="label-td">
                    <input type="text" name="lname" class="input-text" placeholder="Last Name" required>
                </td> -->
            </tr>
            <!-- <tr>
                <td class="label-td" colspan="2">
                    <label for="email" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="email" name="email" class="input-text" placeholder="Email" required>
                </td>
            </tr> -->
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input name="password"placeholder="password"class="input-text" id="psw" type="password" pattern="(?=.*[a-z]) (?=.*[A-Z]).{8,}" title="Must contain atleast one uppercase and lowercaseletter and not less than 8 characters" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass1" class="form-label">Retype Password </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input name="retype_password" class="input-text" placeholder="Retype password"type="password" required>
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
                    <input type="submit"  value="Next" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Already have an account&#63; </label>
                    <a href="admin_login.php" class="hover-link1 non-style-link">Login</a>
                    <br><br><br>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <!-- <label for="" class="sub-text" style="font-weight: 280;">Home</label> -->
                    <a href="index.php" class="hover-link1 non-style-link">Home</a>
                    <br><br><br>
                </td>
            </tr>
                    </form>
            </tr>
        </table>
<?php include("passwordError.html");?>
    </div>
</center>
</body>
</html>