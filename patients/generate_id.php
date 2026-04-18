<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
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
    <title>Generate Hospital Id</title>
    
</head>
<body>
<?php
session_start();
include_once("functions.php");
include_once("connection.php");
sleep(2);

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

            $f_name = $_SESSION['fname'];
            $l_name = $_SESSION['lname'];
            $email = ($_SESSION['is_logged_in_patient']);

        //check if the patient has been registered first
        $check = "SELECT email FROM profiles_upload WHERE email = '$email' ";
        $query_check = mysqli_query($conn, $check);
   if (mysqli_num_rows($query_check) == 0){
       echo '
       <div id="popup1" class="overlay">
       <div class="popup">
       <center>
       
               Opps.... Sorry You have to Upload your profile first to generate your hospital id!
                   <a href="profile_upload.php" class="non-style-link"><button  class="btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;ok&nbsp;&nbsp;</font></button></a>
           </div>
           </div>
       
       </center>
   </div>
   </div>';
   }

//check if patient has hos id .
$checking = "SELECT patient_id from generated_ids WHERE  email = '$email'  ";
$query_checking = mysqli_query($conn, $checking);
if (mysqli_num_rows($query_checking) == 1){

    echo '
    <div id="popup1" class="overlay">
    <div class="popup">
    <center>
    
             Opps.... Sorry But you already have  Hos.Id!
             <tr>
             <td colspan="2">
                 <br>
                 <label for="" class="sub-text" style="font-weight: 280;">View your Hospital Id&#63; </label>
                 <a href="viewid.php" class="hover-link1 non-style-link">View</a>
             </td>
         </tr>
         <tr>
             <td colspan="2">
                 <br>
                 <label for="" class="sub-text" style="font-weight: 280;">Add security questions</label>
                 <a href="settings.php" class="hover-link1 non-style-link">Add</a>
             </td>
         </tr>
               <a href="welcome.php" class="non-style-link"><button  class="btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;ok&nbsp;&nbsp;</font></button></a>
        </div>
        </div>
     
    </center>
</div>
</div>';
}


// Function to calculate age from DOB

    function calculateAge($dob) {
        $dob = trim($dob);
        $dob = DateTime::createFromFormat('Y-m-d', $dob);
        if ($dob === false) {
            return false; // Return false if date format is invalid
        }
        $now = new DateTime();
        $age = $now->diff($dob)->y;
        return $age;
    }

// Initialize variables
$dob = $fname = $mname = $lname = $email = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $dob = test_input($_POST['dob']);
    $fname = test_input($_POST['fname']);
    //$mname = test_input($_POST['mname']); // Changed from $lname to $mname
    $lname = test_input($_POST['lname']);
    $email = test_input($_POST['email']); // Changed from $emails to $email

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid email format";
        exit(); // Stop further execution
    }

    // Query to get the saved age from the database
    $result001 = $conn->query("SELECT age FROM profiles_upload WHERE email = '$email'");
    $saved_age_row = $result001->fetch_assoc();
    $saved_age = $saved_age_row["age"];

    // Calculate age from the provided DOB
    $calculated_age = calculateAge($dob);

    if ($calculated_age == false) {
        $msg ="Invalid date format.";
    } elseif ($calculated_age == $saved_age) {
         $msg ="The date of birth matches the saved age.";

        $last_id_query = "SELECT patient_id FROM generated_ids ORDER BY patient_id DESC LIMIT 1";
            $last_id_result = mysqli_query($conn, $last_id_query);

            if ($last_id_result && mysqli_num_rows($last_id_result) > 0) {
                $generated = mysqli_fetch_assoc($last_id_result);
                $last_id = $generated['patient_id'];
                
                // Extract numeric part and generate new patient_id
                $numeric_part = (int)substr($last_id, 4); // Assuming patient_id is in format 'MTUYYYYNNN'
                $new_numeric_part = $numeric_part + 1;
                $patient_id = "MTU" . $dob . str_pad($new_numeric_part, 3, "0", STR_PAD_LEFT);
            } else {
                // No previous record found
                $patient_id = "MTU$dob0001";
            }

        // Insert into database
        $insert_query = "INSERT INTO generated_ids (patient_id, firstname, lastname, email, dob) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "sssss", $patient_id, $fname, $lname, $email, $dob);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header("LOCATION: form_success.php?type=generate");
            exit();
        } else {
            $msg = "Error inserting data into database";
        }
    } else {
        $msg = "The date of birth does not match the saved age.";
        // Handle the mismatch, e.g., show an error message
    }
}

// echo "Date of Birth: $dob<br>";
// echo "Saved Age: $saved_age<br>";
// echo "Calculated Age: $calculated_age<br>";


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
                    <p class="header-text" style="margin-top:15px;">Generate your hospital id.</p>
                    <p class="sub-text">Enter your details  to Continue</p>
                </td>
            </tr>
            <tr>
                <form  method="POST" >
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Name: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="text" name="fname" class="input-text" value="<?php echo  $f_name; ?>" required>
                </td>
                <td class="label-td">
                    <input type="text" name="lname" class="input-text" value="<?php echo  $l_name; ?>" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="email" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="email" class="input-text" value="<?php echo $_SESSION['is_logged_in_patient']; ?>" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">DOB: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="date" name="dob" class="input-text"  required>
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
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">View your Hospital Id&#63; </label>
                    <a href="viewid.php" class="hover-link1 non-style-link">View</a>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Add security questions</label>
                    <a href="settings.php" class="hover-link1 non-style-link">Add</a>
                </td>
            </tr>
            </tr>
            <tr>
                <td colspan="2">
                <a href="profile.php" class="hover-link1 non-style-link">
                    <input type="submit"style="width:20%!important;" value="Back" class="login-btn btn-primary btn">
                </a>
                </td>
            </tr>
            <?php if (isset($msg)){ echo '<p style="color: red; font-size: 15px; font-family: fantasy;">' . $msg . '</p>';} ?>
        </table>

    </div>
</center>
</body>
</html>