<?php 
 session_start();

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


 //check if the user is logged in with the right credentials
//  if (!isset($_SESSION['is_logged_in_patient'])) && ($_SESSION['is_logged_in_patient'] !== TRUE) && (!isset($_SESSION['fname'])) && (!isset($_SESSION['lname'])) {
//     //admin not logged in redirect to the 404 page
//     header("HTTP/1.1 404 Not Found");
//     include('404.php');
//     exit();
// }
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'Patient') {
    // If the user is not of type 'Patient', redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
if ((!isset($_SESSION['is_logged_in_patient'])) && ($_SESSION['is_logged_in_patient'] !== TRUE) || (!isset($_SESSION['fname'])) || (!isset($_SESSION['lname']))) {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

    $fname = $_SESSION['fname'];
    $lname = $_SESSION['lname'];
    $email = $_SESSION['is_logged_in_patient'];

 //import database
 include("connection.php");
 include_once("functions.php");

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $pass = test_input($_POST['pass']);
    $hos_id = test_input($_POST['hos_id']);
    $emails = test_input( $_POST['email']);
    $secret = (test_input($_POST['secret']));

        //validation
    if (!filter_var($emails, FILTER_VALIDATE_EMAIL)){
        $msg = 'invalid email format!';
        exit();
    }

    $secreti = mysqli_real_escape_string($conn, password_hash($secret, PASSWORD_DEFAULT));

   

    $to_confirm = "SELECT patient.email, patient.password, generated_ids.patient_id 
                   FROM patient 
                   INNER JOIN generated_ids ON patient.email = generated_ids.email
                   WHERE patient.email = '$email'";
                   
    $confirm = mysqli_query($conn, $to_confirm);
   
    if (mysqli_num_rows($confirm) > 0) {
        $positive = mysqli_fetch_assoc($confirm);
        $patient_id = $positive['patient_id'];
        $password = $positive['password'];
    
        // Check if email matches
        if ($email == $emails) {
            // Verify the password
            if (password_verify($pass, $password)) {
               $show =  password_verify($pass, $password);
             

                $passy = password_hash($pass, PASSWORD_DEFAULT);
                
                if ($hos_id == $patient_id) {
                    // Go ahead to create a secret question
                    $create = "INSERT INTO secret_qs (hospital_id, email, password, secret_q) VALUES('$hos_id', '$emails', '$passy', '$secreti')";
                    $created = mysqli_query($conn, $create);
                    echo "SQL Insert Query: $create<br>"; 
                    
                    if ($created) {
                        header("LOCATION: form_success.php?type=created");
                        exit();
                    } else {
                        echo "Failed to create the secret question.";
                    }
                } else {
                    $msg = "Your hospital ID is wrong!";
                }
            } else {
                $msg = "Your password does not match!";
            }
        } else {
            $msg = "Your email is incorrect. Please try again!";
        }
    }
      else {
        $msg = "No matching records found!";
    }
}



if (isset($msg)) {
    $msg = urlencode($msg); // Encode the message for safe URL transmission
    header("Location: edit-user.php?error=" . $msg);
    exit(); // Ensure no further code is executed
} 


?>