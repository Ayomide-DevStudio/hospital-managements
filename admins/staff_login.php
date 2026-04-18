<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
        <style>
            body{
                background-color: #606060FF;
            }
           
        </style>
   <title>Staff Login</title>
    
</head>
<body style="margin-top: 100px;">
<?php


//session settings for security and timeout
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_httponly', 1);
ini_set('secure.cookie_secure', 1);
ini_set('session.gc_maxlifetime', 60);
session_start();



include ("admin/functions.php");
include ("admin/connection.php");




//read from database
//  $staff_id = $name = $select = "";
// if ($_SERVER['REQUEST_METHOD'] == "POST"){
    
//     $staff_id = test_input($_POST['staff_id']);
//     $name = test_input(($_POST['name']));
//     $select = test_input(($_POST['select']));
    

 
//     if ( empty($staff_id) && empty($name) ){
//         echo "Invalid format / field is empty";
//     } else {
//         //check first if the staff has a valid staff id

//         $check_staffid = "SELECT * FROM staff_ids where staff_id = '$staff_id'";

//         $id_result = mysqli_query($conn, $check_staffid);

//         mysqli_num_rows ($id_result);

//         $rows = mysqli_fetch_assoc($id_result);
        

//         if ($rows['staff_id'] == $staff_id && $rows['name'] == $name){
//             //that means the id is valid
//             $query = "SELECT * FROM staffs_db WHERE staff_id = '$staff_id' AND name = '$name' ";
    
//             $result= mysqli_query($conn, $query);
        
      
//             if ($result && mysqli_num_rows($result) > 0){
                    
//                 $rows = mysqli_fetch_assoc($result);
    
                 
                    
//                                 //check for existing session and handle multiple login
//                       if (isset($_SESSION['logged_in_staff_id']) && $_SESSION['logged_in_staff_id'] === $staff_id){
//                                 //user already logged in
//                                 echo "You have already logged in from another device, no more session allowed!";
//                                 exit;}
                                      
//                             if ($rows['first_login'] == 0 ) {
                                    
                                    
//                                                         //set session for user
//                                         $_SESSION['logged_in_staff_id'] = $staff_id;

//                                         //set current time stamp
//                                         $_SESSION['last_activity'] = time();
                            
//                                         // //redirect to welcome page
//                                         // header("LOCATION: select_designation.php");
//                                         // die;
//                                          //check if session name match designation
//     $sql = "SELECT designation FROM staff_ids WHERE staff_id = '$staff_id' ";
//     $result = mysqli_query($conn, $sql);
     
//      if ($result && mysqli_num_rows($result) > 0 ) {
//          $rows = mysqli_fetch_assoc($result);
 
//          $actual_designation = $rows['designation'];
            
           
//                  if ($select ===  $actual_designation ) {
//                      $check_status = "SELECT status FROM staffs_db WHERE staff_id = '$staff_id'";
//                      $check_status_result = mysqli_query($conn, $check_status);
//                      mysqli_num_rows($check_status_result);
//                      $row = mysqli_fetch_assoc($check_status_result);
 
//                      //check if status id active
//                          $status = $row['status'];
//                          if ( $status == 'active'){
//                              //reset login attempt
//                              unset($_SESSION['login_attempts'][$staff_id]);
 
//                              //check use session staff_id to check if id is correct
//                               $session_id = $_SESSION['logged_in_staff_id'];
 
//                               $check = "SELECT * FROM staffs_db WHERE staff_id = '$staff_id'";
//                               $checking = mysqli_query($conn, $check);
//                               mysqli_num_rows($checking);
//                               $rows = mysqli_fetch_assoc($checking);
//                               if ($session_id === $rows['staff_id']){
//                                       //determine redirect based on role
//                              switch($actual_designation){
//                                  case 'Doctor':
//                                      header("LOCATION:doctor/validate_doctor.php");
//                                      exit();
//                                  case 'Nurse':
//                                      header("LOCATION:Nurse/validate_nurse.php");
//                                      exit();
//                                  case 'Pharmacist':
//                                      header("LOCATION:pharmacist/validate_pharmacist.php");
//                                      exit();
//                                  default:
//                                      echo "Invalid designation.";
     
                                    
     
//                              }
//                               } else{
//                                  $msg = "Your staff_id doesn't match the previous entered staff id!";
//                               }
 
                            
                             
     
                         
//                          }
//                              else{
//                          $msg = "Your account is not active!";
//                          }
                     
                     
//                  } else {
//                      $staff_id = ($_POST['staff_id']);
//                      $_SESSION['login_attempts'][$staff_id]++;
 
//                      if($_SESSION['login_attempts'][$staff_id] >= 1){
//                          //suspend account 
//                          $update_sql = "UPDATE staffs_db SET status = 'suspended' WHERE staff_id = '$staff_id' limit 1";
//                          // $update_stmt = $conn->prepare($update_sql);
//                          // $update_stmt ->bind_param("i",$staff_id);
//                          // $update_stmt->execute();
//                           $result_update = mysqli_query($conn, $update_sql);
 
//                          //redirect to verification page
//                          header ("LOCATION:success.php?type=suspended");
//                          die;
//                      }
//                  }
                   
                                    
                                        
                                    
                                    
//                                 } elseif ($rows['first_login'] == 1 ) {
                                 
                                    
                                    
//                                         //redirect to reset pass
//                                         header("LOCATION:reset.php");
//                                         die;

                                
                                    
//                                 }
                
//         } else {
//             echo "User not found!";
//         }


//         }else {
//             echo "Invalid Staff Id! : Please use a valid staff id.";
//         }
        
//     }
// }
//  //check for session time out
//  function checkSessionTimeout(){
//     if (isset($_SESSION['last_activity']) && (time()-$_SESSION['last_activity'] > ini_get('session.gc_maxlifetime'))) {
//         // Session expired
//         session_unset();
//         session_destroy();
//         //redirect to login page
//         header("LOCATION:staff_login.php");
//         exit;
//     } else {
//         //update last activity timestamp
//         $_SESSION['last_activity'] = time();
//     }
//  }
// }

 //call ot the timeout function
 //checkSessionTimeout();


 $staff_id = $name = $select = "";
 $msg = "";
 
 if ($_SERVER['REQUEST_METHOD'] == "POST") {
     
     $staff_id = test_input($_POST['staff_id']);
     $name = test_input($_POST['name']);
     $select = test_input($_POST['select']);

    $_SESSION['originals'] =  $staff_id ;
     // Check if fields are empty
     if (empty($staff_id) || empty($name)) {
            $msg =  "Invalid format / field is empty";
     } else {
         // Check if staff ID exists in database
         $check_staffid = "SELECT * FROM staff_ids WHERE staff_id = '$staff_id'";
         $id_result = mysqli_query($conn, $check_staffid);
 
         if ($id_result && mysqli_num_rows($id_result) > 0) {
             $rows = mysqli_fetch_assoc($id_result);
 
             // Verify staff ID and name match
             if ($rows['name'] == $name && $rows['staff_id'] == $staff_id) {
                 // Fetch staff details from staffs_db
                 $query = "SELECT * FROM staffs_db WHERE staff_id = '$staff_id' AND name = '$name'";
                 $result = mysqli_query($conn, $query);
 
                 if ($result && mysqli_num_rows($result) > 0) {
                     $rows = mysqli_fetch_assoc($result);
                     if ($rows['logged_in'] == 'Yes' && $rows['logged_in'] == TRUE){
                        $msg =  "<h1><center><i>No more session available for .$name.</i></center></h1>";
                     }
 
                     // Check for existing session
                     if (isset($_SESSION['logged_in_staff_id']) && $_SESSION['logged_in_staff_id'] === $staff_id) {
                         echo "<h1><center><b>You have already logged in from another device, no more session allowed!</b><br><a href=''>Refresh</a></center></h1>";
                         exit;
                     }
 
                     // Handle first login or subsequent logins
                     if ($rows['first_login'] == 0) {
                         // Set session for user
                         $_SESSION['logged_in_staff_id'] = $staff_id;
                         $_SESSION['staff_name'] = $rows['name'];
                         $_SESSION['last_activity'] = time();
 
                         // Check if session name matches designation
                         $sql = "SELECT designation FROM staff_ids WHERE staff_id = '$staff_id'";
                         $result = mysqli_query($conn, $sql);
                         $_SESSION['staff_id'] = $staff_id;
 
                         if ($result && mysqli_num_rows($result) > 0) {
                             $row = mysqli_fetch_assoc($result);
                             $actual_designation = $row['designation'];
 
                             if ($select === $actual_designation) {
                                 // Check status
                                 $check_status = "SELECT status  FROM staffs_db WHERE staff_id = '$staff_id'";
                                 $check_status_result = mysqli_query($conn, $check_status);
 
                                 if ($check_status_result) {
                                     $row = mysqli_fetch_assoc($check_status_result);
                                     $status = $row['status'];
                                     
 
                                     if ($status == 'active') {
                                        $_SESSION['real_name'] = $name;
                                         unset($_SESSION['login_attempts'][$staff_id]);

                              
                                               // Update the is_online status
                                               $updateSql = "UPDATE staffs_db SET is_online = 1, designation = ? WHERE staff_id = ?";
                                    $updateStmt = $conn->prepare($updateSql);
                                    $updateStmt->bind_param("ss",$select, $staff_id);
                                    $updateStmt->execute();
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
                                                $msg =  "Invalid designation.";
                                                 exit();
                                                 $_SESSION['email'] = $_row['email'];
                                                 $_SESSION['role'] = $row['designation'];
                                         }
                                     } else {
                                        $msg =  "<h2 style='color: red;'><i><center>Your account is not active!Contact your Admin..</center></i></h2>";
                                     }
                                 }
                             } else {
                                 $_SESSION['login_attempts'][$staff_id]++;
                                 if ($_SESSION['login_attempts'][$staff_id] >= 1) {
                                     // Suspend account
                                     $update_sql = "UPDATE staffs_db SET status = 'suspended' WHERE staff_id = '$staff_id'";
                                     $result_update = mysqli_query($conn, $update_sql);
 
                                     // Redirect to verification page
                                     header("LOCATION: success.php?type=suspended");
                                     exit();
                                 }
                             }
                         }  else {
                            $msg = "<h2><center>Invalid Designation!</center</h2>";
                        }
                     } elseif ($rows['first_login'] == 1) {
                         // Redirect to reset password page
                         header("LOCATION: reset.php");
                         exit();
                     }
                 } else {
                     $msg = "<h2><center>User not found!</center</h2>";
                 }
             } else {
                 $msg = "<h2><center>Invalid Staff ID or Name!</center</h2>";
             }
         } else {
             $msg = "<h2><center>Invalid Staff ID!</center</h2>";
         }
     }
 }
 
 // Check for session timeout
 function checkSessionTimeout() {
     if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > ini_get('session.gc_maxlifetime'))) {
         // Session expired
         session_unset();
         session_destroy();
         // Redirect to login page
         header("LOCATION: staff_login.php");
         exit();
     } else {
         // Update last activity timestamp
         $_SESSION['last_activity'] = time();
     }
 }
 
 // Call session timeout check function
 checkSessionTimeout();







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
                    <p class="header-text" style="margin-top:15px;">Staff Login</p>
                    <p class="sub-text">Today's <?php echo $date;?></p>
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Staff Id: </label>
                    <label for="name" class="form-label"  style="margin-left: 145px;">Name: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input name="staff_id" class="input-text" placeholder="Enter your Staff Id" value="MTU06VX000" type="text" required>
                </td>
                <td class="label-td">
                    <input type="text" name="name" class="input-text" placeholder=" Name" required>
                </td>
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
                    <label for="pass" class="form-label">Designation: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <select id="se" name = "select" class="box" required>
                        <option value="Nurse">Nurse</option>
                        <option value="Doctor">Doctor</option>
                        <option value="Pharmacist">Pharmacist</option>
                    </select>
                </td>
            </tr>
            <!-- <tr>
                <td class="label-td" colspan="2">
                    <label for="pass1" class="form-label">Retype Password </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input name="retype_password" class="input-text" placeholder="Retype password"type="password" required>
                </td>
            </tr> -->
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
            <!-- <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Already have an account&#63; </label>
                    <a href="admin_login.php" class="hover-link1 non-style-link">Login</a>
                    <br><br><br>
                </td>
            </tr> -->
            <tr>
                <td colspan="2">
                    <br>
                    <!-- <label for="" class="sub-text" style="font-weight: 280;">Home</label> -->
                    <a href="staff_index.php" class="hover-link1 non-style-link">Home</a>
                    <br><br><br>
                </td>
            </tr>
                    </form>
            </tr>
            <?php if (isset($msg)){echo $msg;} ?>
        </table>
        
    </div>
</center>

</body>
</html>
 
       