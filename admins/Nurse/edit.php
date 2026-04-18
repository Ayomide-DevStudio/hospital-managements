<?php
session_start();
sleep(2);
include_once("connection.php");
include_once("functions.php");

//check if the user is logged in with the right credentials
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Nurse') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$name = $_SESSION['staff_name'];
$user_data = check_login($conn);
  // Update the new change to the server
  if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $fname = test_input($_POST['fname']);
    $mname = test_input($_POST['mname']);
    $lname = test_input($_POST['lname']);
    $email = test_input($_POST['email']);
    $sex = $_POST['sex'];
    $age = $_POST['age'];
    $blood = $_POST['blood'];
    $genotype = $_POST['genotype'];

    // Update to database
    $update = "UPDATE profiles_upload SET 
                title ='$title', 
                firstname ='$fname', 
                middlename ='$mname', 
                lastname ='$lname', 
                email ='$email', 
                sex ='$sex', 
                age ='$age' , 
                bloodgroup ='$blood', 
                genotype ='$genotype' 
              WHERE email = '$email' ";

    $query = mysqli_query($conn, $update);
    if ($query) {
        header("LOCATION: success.php?type=update");
        exit(); // Terminate script after redirect
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
//snippet to saerch for ;patient record.
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $submit = test_input($_POST['search_profile']);

    if (strlen($submit) < 4) {
        echo "Please enter a search query with at least 4 characters<br>";
    } 

    $search = "SELECT * FROM profiles_upload WHERE firstname LIKE '%$submit%' OR lastname LIKE '%$submit%' OR middlename LIKE '%$submit%' ";
    $search_result = mysqli_query($conn, $search);

    if ($search_result && mysqli_num_rows($search_result) > 0) {
        while ($row = mysqli_fetch_assoc($search_result)) {
            echo '
            <div id="popup1" class="overlay">
                <div class="popup">
                    <center>
                        <h2>Record found!</h2>
                        <a class="close" href="edit.php">&times;</a>
                        <div class="content">
                            <div style="overflow-x:auto;">
                                <table class="sub-table scrolldown" style="width: 100%;">
                                    <form method="POST">
                                        <input type="hidden" name="email" value="' . htmlspecialchars($row['email']) . '">
                                        
                                        <tr>
                                            <td><label class="form-label" for="title">Title</label></td>
                                            <td>
                                                <select class="input-text" name="title" id="title">
                                                    <option value="' . htmlspecialchars($row['title']) . '">' . htmlspecialchars($row['title']) . '</option>
                                                    <option value="mr">Mr</option>
                                                    <option value="mrs">Mrs</option>
                                                    <option value="miss">Miss</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><label class="form-label" for="name">Patient Firstname</label></td>
                                            <td><input class="input-text" type="text" name="fname" value="' . htmlspecialchars($row['firstname']) . '"></td>
                                        </tr>
                                        <tr>
                                            <td><label class="form-label" for="name">Patient Middlename</label></td>
                                            <td><input class="input-text" type="text" name="mname" value="' . htmlspecialchars($row['middlename']) . '"></td>
                                        </tr>
                                        <tr>
                                            <td><label class="form-label" for="name">Patient Lastname</label></td>
                                            <td><input class="input-text" type="text" name="lname" value="' . htmlspecialchars($row['lastname']) . '"></td>
                                        </tr>

                                        <tr>
                                            <td><label class="form-label" for="email">Email</label></td>
                                            <td><input class="input-text" type="email" id="email" name="email" value="' . htmlspecialchars($row['email']) . '"></td>
                                        </tr>

                                        <tr>
                                            <td><label class="form-label" for="sex">Sex</label></td>
                                            <td>
                                                <select class="input-text" name="sex" id="sex">
                                                    <option value="' . htmlspecialchars($row['sex']) . '">' . htmlspecialchars($row['sex']) . '</option>
                                                    <option value="male">Male</option>
                                                    <option value="female">Female</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><label class="form-label" for="age">Age</label></td>
                                            <td><input class="input-text" type="number" name="age" value="' . htmlspecialchars($row['age']) . '"></td>
                                        </tr>

                                        <tr>
                                            <td><label class="form-label" for="blood">Bloodgroup</label></td>
                                            <td>
                                                <select class="input-text" name="blood" id="blood">
                                                    <option value="' . htmlspecialchars($row['bloodgroup']) . '">' . htmlspecialchars($row['bloodgroup']) . '</option>
                                                    <option value="A+">A+</option>
                                                    <option value="A-">A-</option>
                                                    <option value="B+">B+</option>
                                                    <option value="B-">B-</option>
                                                    <option value="O+">O+</option>
                                                    <option value="O-">O-</option>
                                                    <option value="AB+">AB+</option>
                                                    <option value="AB-">AB-</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td><label class="form-label" for="genotype">Genotype</label></td>
                                            <td>
                                                <select class="input-text" name="genotype" id="genotype">
                                                    <option value="' . htmlspecialchars($row['genotype']) . '">' . htmlspecialchars($row['genotype']) . '</option>
                                                    <option value="AA">AA</option>
                                                    <option value="AS">AS</option>
                                                    <option value="SS">SS</option>
                                                </select>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td colspan="2">
                                                <input type="reset" value="Reset" style="width:100px; margin-right: 1px!important;" class="login-btn btn-primary-soft btn">
                                                <input type="submit" value="Update" style="width:100px; margin-right: 1px!important;" class="login-btn btn-primary btn" name="submit">
                                            </td>
                                        </tr>
                                    </form>
                                </table>
                            </div>
                        </div>
                    </center>
                </div>
            </div>';
        }

      
    } else {
        // If no records found, display appropriate message
        echo '
        <div id="popup1" class="overlay">
            <div class="popup">
                <center>
                    <h2>No records found for "' . htmlspecialchars($submit) . '"</h2>
                    <a class="close" href="edit.php">&times;</a>
                </center>
            </div>
        </div>';
    }
}


// //get patient details from db na
// $query = "SELECT * FROM admit_patient_db";
// $result = mysqli_query($conn, $query);
// $result_1 = mysqli_num_rows($result);

// $patient = mysqli_fetch_assoc($result);

// //handle form sbmission
// if ($_SERVER['REQUEST_METHOD'] == "POST"){
//     //check which inpt fields are sbmitted for edit
//     $update_fields = [];
//     foreach ($_POST as $key => $value) {
//         if (!empty($value)){
//             $update_fields[$key] = $value;
//         }
//     }

//     //construct the update query
//     $update_query = "UPDATE admit_patient_db SET";
//     $updates = [];
//     foreach ($update_fields as $key => $value) {
//         $updates[] ="$key = $value";
//     }
//     $update_query .= implode(',', $updates)." WHERE id = '$id'";
//     mysqli_query($conn, $update_query);
// }
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="hospitals">
    <meta name="author" content="Ayomide John">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">

    <title>Edit Patient Profile</title>
</head>
<body style="margin-top: 100px; background-color: LightGray;">
<center>
    <div class="container">
    
    <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;" href="welcome_nurse.php">&times;</a>
   
        <!-- <table border="0"> -->
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Search for patient's bio</p>
                    <p class="sub-text">Edit Patient Profile</p>
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
               
            </tr>
            <tr>
                <div style="width: 50%;">
                <td class="label-td">
                <input  class="input-text" type="search" name="search_profile" placeholder="Search Patient Profile for Edit"id="search_termer" required>
                </td>
        
            <tr>
                <td>
                    <input type="reset" value="Reset" style="width:100px; margin-right: 1px!important;" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input value="Search" name="search"  style="width:100px;" type="submit" value="View" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
          

                    </form>
                    
            </tr>
       
        </table>

    </div>
</center>

</body>
</html>