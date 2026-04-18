<?php 
 session_start();
include("connection.php");
include("functions.php");
sleep(2);
$user_data = check_login($conn);
// if (!isset($user_data)){
//      //redirect to login page
//      header("LOCATION: ../staff_login.php");
// }

$select = "";

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $select = ($_POST['select']);
    $staff_id = ($_POST['staff_id']);

    // $_SESSION['staff_id'] = $staff_id;

    if (empty($staff_id) && !is_numeric($staff_id)){
        echo "Invalid Format/ field is empty";
    }

    if (!isset($_SESSION['login_attempt'][$staff_id])){
        $_SESSION['login_attempt'][$staff_id] = 0;
    }
  
   
    //check if session name match designation
    $sql = "SELECT designation FROM staff_id WHERE staff_id = '$staff_id' ";
   $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0 ) {
        $rows = mysqli_fetch_assoc($result);

        $actual_designation = $rows['designation'];
           
          
                if ($select ===  $actual_designation ) {
                    $check_status = "SELECT status FROM staff_db WHERE staff_id = '$staff_id'";
                    $check_status_result = mysqli_query($conn, $check_status);
                    mysqli_num_rows($check_status_result);
                    $row = mysqli_fetch_assoc($check_status_result);

                    //check if status id active
                        $status = $row['status'];
                        if ( $status == 'active'){
                            //reset login attempt
                            unset($_SESSION['login_attempts'][$staff_id]);

                            //check use session staff_id to check if id is correct
                             $session_id = $_SESSION['logged_in_staff_id'];

                             $check = "SELECT * FROM staff_db WHERE staff_id = '$staff_id'";
                             $checking = mysqli_query($conn, $check);
                             mysqli_num_rows($checking);
                             $rows = mysqli_fetch_assoc($checking);
                             if ($session_id === $rows['staff_id']){
                                     //determine redirect based on role
                            switch($actual_designation){
                                case 'Doctor';
                                    header("LOCATION: doctor/validate_doctor.php");
                                    exit();
                                case 'Nurse';
                                    header("LOCATION: Nurse/validate_nurse.php");
                                    exit();
                                case 'Pharmacist';
                                    header("LOCATION: pharmacist/validate_pharmacist.php");
                                    exit();
                                default;
                                    echo "Invalid designation.";
    
                                   
    
                            }
                             } else{
                                $msg = "Your staff_id doesn't match the previous entered staff id!";
                             }

                           
                            
    
                        
                        }
                            else{
                        $msg = "Your account is not active!";
                        }
                    
                    
                } else {
                    $staff_id = ($_POST['staff_id']);
                    $_SESSION['login_attempts'][$staff_id]++;

                    if($_SESSION['login_attempts'][$staff_id] >= 1){
                        //suspend account 
                        $update_sql = "UPDATE staff_db SET status = 'suspended' WHERE staff_id = '$staff_id' limit 1";
                        // $update_stmt = $conn->prepare($update_sql);
                        // $update_stmt ->bind_param("i",$staff_id);
                        // $update_stmt->execute();
                         $result_update = mysqli_query($conn, $update_sql);

                        //redirect to verification page
                        header ("LOCATION: success.php?type=suspended");
                        die;
                    }
                }
                  
                
                //  if ($actual_designation === "Doctor") {
                //             //head to doc page
                //     header("LOCATION: doctor/validate_doctor.php");
                //     die;
                // } else {
                //     $msg = "You are n't a Doctor!";
                //     $_SESSION['login_attempts'][$staff_id]++;

                //     if($_SESSION['login_attempts'][$staff_id] >= 1){
                //         //suspend account 
                //         $update_sql = "UPDATE staff_db SET status = 'suspended' WHERE staff_id = ?";
                //         $update_stmt = $conn->prepare($update_sql);
                //         $update_stmt ->bind_param("i",$staff_id);
                //         $update_stmt->execute();

                //         //redirect to verification page
                //         header("LOCATION: success.php?type=suspended");
                //     }
                // }
                
                //  if ($actual_designation === "Pharmacist"){
                //             //head to doc page
                //     header("LOCATION: pharmacist/validate_pharmacist.php");
                //     die;
                // }else{
                //     $msg = "You are n't a Pharmacist!";
                //     $_SESSION['login_attempts'][$staff_id]++;

                //     if($_SESSION['login_attempts'][$staff_id] >= 1){
                //         //suspend account 
                //         $update_sql = "UPDATE staff_db SET status = 'suspended' WHERE staff_id = ?";
                //         $update_stmt = $conn->prepare($update_sql);
                //         $update_stmt ->bind_param("i",$staff_id);
                //         $update_stmt->execute();

                //         //redirect to verification page
                //         header("LOCATION: success.php?type=suspended");
                //     }
                // }
      
    } else{
        echo "No result found";
    }

    

}
mysqli_close($conn);

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <style>
         @media screen and (max-width: 600px) {
             .login{
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }
      
    </style>
    <meta charset="UTF-8"/>
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesheet.css">
    <title>Select Designation</title>
</head>
<body>
    <div class="login">
    <div class="all" style="margin-top: 80px;">
    <h2>Select Your Designation</h2>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" >
        <label for="se">DESIGNATION</label>
        <select id="se" name = "select" style="width: 50%;">
            <option value="Nurse">Nurse</option>
            <option value="Doctor">Doctor</option>
            <option value="Pharmacist">Pharmacist</option>
        </select><br><br>
        <label for="id">STAFF ID</label>
        <input type="text" name="staff_id" class="col" value="MTU06VX000" id="id"required style="width: 50%;"><br>
        <button name="submit" >Continue</button>
    </form>

   <?php if(isset($msg)){echo $msg;} ?>
    
    </div>
    </div>
</body>
</html>