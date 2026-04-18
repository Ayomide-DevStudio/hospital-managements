<?php 
session_start();
sleep(2);
include("connection.php");
include("functions.php");



    //check if the user is logged in with the right credentials
    if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
        // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }
   // $name = $_SESSION['staff_name'];
   //$name = $_SESSION['real_name'];
   
   $user_data = check_login($conn);
   if(!isset($user_data)){
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
   }
  
   

   header('Content-Type: application/json');

   if ($_SERVER['REQUEST_METHOD'] == 'POST') {
       $input = json_decode(file_get_contents('php://input'), true);
       $email = isset($input['patient_email']) ? trim($input['patient_email']) : '';
   
       if ($email) {
           $check_name = "SELECT patient_id FROM generated_ids WHERE email LIKE ?";
           $stmt = $conn->prepare($check_name);
           $stmt->bind_param('s', $email);
           $stmt->execute();
           $result = $stmt->get_result();
   
           if ($result && $result->num_rows === 1) {
               $row = $result->fetch_assoc();
               echo json_encode(['success' => true, 'patient_id' => $row['patient_id']]);
           } else {
               echo json_encode(['success' => false]);
           }
   
           $stmt->close();
       } else {
           echo json_encode(['success' => false, 'message' => 'Invalid email input']);
       }
   }





?>