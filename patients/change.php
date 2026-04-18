<?php 
 session_start();
 include_once("connection.php");
 include_once("functions.php");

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

//before anything atall
$check_profile = "SELECT * FROM profile_uploads WHERE email = '$email' ";
$query_profile = mysqli_query($conn, $check_profile);


   

if (mysqli_num_rows($query_profile) > 0){

    if ($_SERVER['REQUEST_METHOD'] == "POST"){
        $fnames = test_input($_POST['fname']);
        $lnames = test_input($_POST['lname']);
        $emaily = test_input($_POST['email']);
        $old = test_input($_POST['old-pass']);
        $npass = test_input(($_POST['npassword']));
        $secret = test_input(($_POST['secret']));
    
        $emaily = (filter_var($emaily, FILTER_VALIDATE_EMAIL));
        
        //validation
        if (empty($fnames) || empty($lnames) || empty($emaily) || empty($npass) || empty($old) || empty($secret)){
            echo "All fields required!";
            exit();
        } 
    
            $secreti = mysqli_real_escape_string($conn, $secret);
            $emails = mysqli_real_escape_string($conn, $emaily);
            $npassy = mysqli_real_escape_string($conn, password_hash($npass, PASSWORD_DEFAULT));
    
            
            //check if user input matches db
            $query = "SELECT patients.email, patients.password, secret_q.secret_q 
            FROM patients 
            INNER JOIN secret_q ON patients.email = secret_q.email
            WHERE patients.email = '$emails' AND  patients.fname = '$fname'"; 

       
            $result  = mysqli_query($conn, $query);
                           
                

            if($result){
                if (mysqli_num_rows($result) > 0){
                    $rows = mysqli_fetch_assoc($result);
                    $s_q = $rows['secret_q']; 
                    $password = $rows['password']; 
    
                    //compare and contrast
                    $passed = (password_verify($old, $password));
                    $secreted = (password_verify($secreti, $s_q));
                    
    
                      //crosscheck if the email tally
                      if ($emails !== $rows['email'] && $fname !== $rows['fname']){
                        echo "input data does not match!";
                      } else{  
                        //check if secret question is correct
                        if ($secreted){
                            if ($passed){
                                $passy = password_hash($pass, PASSWORD_DEFAULT);
                                         //reset password
                        $update = "UPDATE patients SET password = ? WHERE email = ? AND fname = ? ";
        
                        $update_stmt = mysqli_prepare($conn, $update);
        
        
                        if ($update_stmt) {
                            mysqli_stmt_bind_param($update_stmt, "sss", $passy, $email, $fname);
                            mysqli_stmt_execute($update_stmt);

                            // Redirect to sign in with new pass.
                            header("LOCATION: index.php");
                            exit();
                        } else {
                            echo "Failed to prepare update statement.";
                        }
                        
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
    
    
        
    
    
    } else{
        echo "Error looms!!!";
    }
    

} else{
    header("LOCATION: profile_upload.php");
    exit();
}




?>







