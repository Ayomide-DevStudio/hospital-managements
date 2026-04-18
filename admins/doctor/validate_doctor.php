<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <title>Validation</title>
</head>
<body >
<?php 
session_start();

require_once("connection.php");
include_once("functions.php");



$user_data = check_login($conn);
// if (!isset($user_data)){
//     //redirect to login page
//     header("LOCATION: ../staff_login.php");
// } 

if ($_SESSION['staff_id']){
    echo '
    <div id="popup1" class="overlay">
        <div class="popup">
            <center>
                <h2>Validation Process</h2>
                <div class="content">
                    <form method="POST">
                        
                            <table border="0">
                                <tr>
                                    <td class="label-td" colspan="2">
                                        <label for="email" class="form-label">Email: </label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2">
                                        <input type="text" name="email" class="input-text" placeholder="Email" required>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2">
                                        <label for="pass" class="form-label">Password: </label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2">
                                        <input type="password" name="pass" class="input-text" placeholder="Enter your Password" required>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2">
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                                    </td>
                                    <td>
                                        <input type="submit" value="Next" class="login-btn btn-primary btn">
                                    </td>
                                </tr>
                            </table>
                         
                       
                    </form>
                </div>
            </center>
        </div>
    </div>';


    $name = $pass = "";

    if ($_SERVER['REQUEST_METHOD'] == "POST"){
        $email = test_input($_POST['email']);
        $pass = test_input($_POST['pass']);
        $staffer = $_SESSION['originals'];
    
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
             $msg= "Invalid email format!";
            }
        if (!empty($email) && !empty($pass)){
       
            //perform the magic oya now....
    //echo $staffer;
            //confirm designation 
            $confirm_designation = "SELECT designation FROM staff_ids WHERE email = '$email' AND staff_id =  '$staffer' limit 1 ";
            $query_confirm = mysqli_query($conn, $confirm_designation);
    
            if ($query_confirm && mysqli_num_rows($query_confirm) > 0 ) {
                $designation = mysqli_fetch_assoc($query_confirm);
                //cross check role
                $actual_designation = $designation['designation'];
                $_SESSION['role'] = $designation['designation'];
                $_SESSION['staff-id'] = $designation['staff_id'];
                
                switch($actual_designation){
                    case 'Doctor';
                                
                                $save = "SELECT * FROM staffs_db WHERE email = '$email 'limit 1";
                                
                                $result = mysqli_query($conn, $save);
                                
                                if ($result && mysqli_num_rows($result)) {
                                    $rows = mysqli_fetch_assoc($result);
                                    
                                   
                                // if ($_SESSION['staff_id'] !== $rows['email']){
                                //     $msg = "Doctor designation, but staff ID does not match the session.";
                                // }
                                        //password verification
                                        $hashed_password = $rows['password'];
                                
                                    if ((password_verify($pass, $hashed_password))){
    
                                         //check if email is correct
                                    if ($email !== $rows['email']){
                                        $msg =  "Your email is not correct!";
                                    } else {
                                        
                                        $_SESSION['emailers'] = $email;
                                        $_SESSION['name'] = $rows['name'];
                                                 //update db
                                            $update = "UPDATE staffs_db SET logged_in = 'Yes' WHERE email = '$email'";
                                            mysqli_query($conn, $update);
                                                //then user is welcomed else le were danu!
                                            header("LOCATION: welcome_doctor.php");
                                            die;
                                            
                                          
                                         
                                         
                                         }
                                    
                                        
                                      
                                    } else {
                                        $msg =  'Incorrect password';
                                    }
                                
                                
                                } else{
                                    echo "user not found!.";
                                }
                    break;
                    case 'Nurse' ;  
                        $msg = "Invalid designation for user";
                    break;
                    case 'Pharmacist';
                        $msg = "Invalid designation for user";
                    break;
                    case '': 
                        $msg = "Designation not provided";
                        break;
                    default:
                        $msg = "User does not exist or is not a staff member";
                        break;
                } 
    
            }
    
        
        } else {
            echo "field is empty";
        }
    }
    
}


?>

<?php if(isset($msg)){echo "<script>alert('$msg');</script>";} ?>

</body>
</html>






