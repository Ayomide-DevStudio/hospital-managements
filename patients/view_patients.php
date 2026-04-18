<?php 
 session_start();

 // Enable error reporting
 ini_set('display_errors', 1);
 ini_set('display_startup_errors', 1);
 error_reporting(E_ALL);
 
 
  //check if the user is logged in with the right credentials
  if ((!isset($_SESSION['is_logged_in_patient'])) && ($_SESSION['is_logged_in_patient'] !== TRUE) && (!isset($_SESSION['fname'])) && (!isset($_SESSION['lname']))) {
     //admin not logged in redirect to the 404 page
     header("HTTP/1.1 404 Not Found");
     include('404.php');
     exit();
 }
     $fname = $_SESSION['fname'];
     $lname = $_SESSION['lname'];
     $email = $_SESSION['is_logged_in_patient'];
include_once("connection.php");
include_once("functions.php");


if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $fname = test_input($_POST['fname']);
    $lname = test_input($_POST['lname']);
    $emaily = test_input($_POST['email']);
    $old = test_input($_POST['old-pass']);
    $npass = test_input(($_POST['npassword']));
    $secret = test_input(($_POST['secret']));

    $email = (filter_var($email, FILTER_VALIDATE_EMAIL));
    
    //validation
    if (empty($fname) || empty($lname) || empty($email) || empty($npass) || empty($old) || empty($secret)){
        echo "All fields required!";
    } else{

        $secreti = mysqli_real_escape_string($conn, $secret);
        $emails = mysqli_real_escape_string($conn, $emaily);
        $npassy = mysqli_real_escape_string($conn, password_hash($npass, PASSWORD_DEFAULT));

        
        //check if user input matches db
        $query = "SELECT patients.email, patients.password, secret_q.secret_q 
        FROM patients 
        INNER JOIN secret_q ON patients.email = secret_q.email
        WHERE patients.email = ? AND  patients.fname = ?"; 

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param($stmt, "sss", $email, $fname,$lname);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        
        

        if($result){
            if (mysqli_num_rows($result) > 0){
                $rows = mysqli_fetch_assoc($result);
                $s_q = $rows['secret_q']; 
                $password = $rows['password']; 
                $passed = (password_verify($old, $password));
                  //crosscheck if the email tally
                  if ($emails !== $rows['email'] && $fname !== $rows['fname']){
                    echo "input data does not match!";
                  } else{  
                    //check if secret question is correct
                    if ($s_q == $secreti ){
                        if ($passed == TRUE){
                            $passy = password_hash($pass, PASSWORD_DEFAULT);
                                     //reset password
                    $update = "UPDATE patients SET password = ? WHERE email = ? AND fname = ? ";
    
                    $update_stmt = mysqli_prepare($conn, $update);
    
                    mysqli_stmt_bind_param($update_stmt, "sss", $passy, $email, $name);
    
                    mysqli_stmt_execute($update_stmt);
    
    
                     // redirect to sigin in with new pass.
                     header("LOCATION: reset.php");
                     die();
                        }else{
                            echo "Incorrect Old password";
                        }
                 }else {
                    echo "Your secret question is wrong....try again!";
                }
                    } 
                  
                
              

            } else{
                $msg  = "Password reset not successful: invalid name or email!";
            } 
        }else{
            echo "<center>user doesn't exit!</center>";
        }


    }


}



?>







