<?php 
session_start();
require_once("connection.php");
include_once("functions.php");
sleep(2);

 $user_data = check_login($conn);
if(!isset($user_data)){
    header("location: ../staff_index.php");
    exit;
  }
//check if the user is logged in with the right credentials

if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Nurse') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$names = $_SESSION['staff_name'];



$title = $name = $email = $sex = $age = $hos_id = $date_admitted = $date_discharge = "";


if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $hos_id = $_POST['hos_id'];
    $title = $_POST['title'];
    $name = test_input($_POST['name']);
    $email = test_input($_POST['email']);
    $sex = $_POST['sex'];
    $age = $_POST['age'];
    $date_admitted = test_input($_POST['date_admitted']);
    $date_discharge = test_input($_POST['date_discharge']);


    //validaton process
    if (empty($name) && empty($email) && empty($date_admitted)) {
        echo "field empty!";
    }

    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";

    }

    if (is_numeric($age) && $age >= 0 && $age <= 120) {
        if (empty($age)) {
            echo "field is empty!";
        }
    } else {echo "Age is invalid";}
    

//verify hos. id
$confirm = "SELECT * FROM generated_ids WHERE email = '$email' ";
$query = mysqli_query($conn, $confirm);
(mysqli_num_rows($query));
$rows = (mysqli_fetch_assoc($query));
$p_id = $rows['patient_id'];

if ($p_id == $hos_id){

    $sql = "INSERT INTO admitted (hospital_id, title, fullname, email, sex, age, date_admitted, discharge) VALUES (' $hos_id','$title', '$name', '$email', '$sex', '$age', '$date_admitted', '$date_discharge') ";

    $result = mysqli_query($conn, $sql);
    if (isset($result)){
        header("LOCATION: success.php?type=admit");
        die;
    } else{
        echo "An Error occurred: couldnt admit patients";
    }
} else{
    echo '
    <div id="popup1" class="overlay">
        <div class="popup">
         
            <center>
            <a class="close" href="edit.php">&times;</a>
                <h2>This hospital id"'.$hos_id.'" is invalid for<br>"'.$name.'"</h2>
                <a class="close" href="admit_patient.php">&times;</a>
            </center>
        </div>
    </div>';
}

   
}





?>









<!DOCTYPE html>
<html lang="en">
<head>
   
    <meta  charset="utf-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="hospitals">
    <meta name="author" content="Ayomide John">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
    <title>Admit Patient</title>

    <style>
         @media screen and (max-width: 600px) {
             .container {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }
  
    </style>
    <script>
            //load the date picker for date of admission 
        document.addEventListener('DOMContentLoaded', function(){
            document.getElementById('Admission').addEventListener('click', function(){
                flatpicker ("#Admission", {
                    dateFormat: "Y-m-d",
                    minDate: "today"
                });
            });
            //load the date picker for date of discharge 
            document.getElementById('Discharge').addEventListener('click', function(){
                flatpicker ("#Discharge", {
                    dateFormat: "Y-m-d",
                    minDate: "today"
                });
            });
        });
    </script>

</head>
<body>
    <center>
        
                <div class="container">
                    <table border="0">
                    <a class="close" style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;"  href="welcome_nurse.php">&times;</a>
                        <tr>
                <td colspan="2">
                  <p class="header-text" style="margin-top:15px;">Admit patient</p>
                    <!-- <p class="sub-text"> password needed to set security question</p> -->
                </td>
            </tr>
    
    <!-- <a href="welcome_nurse.php">&times;</a> -->
      
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <tr>
        <td class="label-td" colspan="2">
            <label for="name">Patient Id</label>
        </td>
        <td class="label-td">
            <input class="input-text" type="text" id="name" name="hos_id" value="MTU.0000-00-00.0000" required>
        </td>
    </tr>
    <tr>
        <td class="label-td" colspan="2">
            <label for="title">Title</label>
        </td>
        <td class="label-td">
            <select class="input-text" name="title" id="title">
                <option value="mr">Mr</option>
                <option   value="mrs">Mrs</option>
                <option  value="miss">Miss</option>
            </select>
        </td>
    </tr>
    <tr>
        <td class="label-td" colspan="2">
            <label for="name">Patient Fullname</label>
        </td>
        <td class="label-td">
            <input class="input-text" type="text" id="name" name="name" placeholder="Patient fullname" required>
        </td>
    </tr>
    <tr>
        <td class="label-td" colspan="2">
            <label for="email">Email</label>
        </td>
        <td class="label-td">
            <input  class="input-text" type="email" id="email" name="email" placeholder="Patient email" required>
        </td>
    </tr>
    <tr>
        <td class="label-td" colspan="2">
            <label for="sex">Sex</label>
        </td>
        <td class="label-td">
           <select class="input-text" name="sex" id="sex">
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select>
        </td>
    </tr>
    <tr>
        <td class="label-td" colspan="2">
            <label for="age">Age</label>
        </td>
        <td class="label-td">
            <input class="input-text" type="number" id="age" name="age" placeholder="Patient age" required>
        </td>
    </tr>
    <!-- <tr>
        <td class="label-td" colspan="2">
            <label for="blood">Bloodgroup</label>
        </td>
        <td class="label-td">
            <select class="input-text" name ="blood" id="blood">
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
        <td class="label-td" colspan="2">
            <label for="genotype"> Genotype</label>
         </td>
        <td class="label-td">
            <select class="input-text" name ="genotype" id="genotype">
            <option value="AA">AA</option>
            <option value="AS">AS</option>
            <option value="SS">SS</option>
            </select>
        </td>
    </tr> -->
    <tr>
        <td class="label-td" colspan="2">
            <label for="Admission"style=" color: #606060FF;font-family: roboto;">Date Admitted</label> 
        </td>
        <td class="label-td">
            <input class="input-text" type="date" id="Admission" name="date_admitted"  required style=" 
            font-family: roboto;">
        </td>
    </tr>
    <tr>
        <td class="label-td" colspan="2">
             <label for="Discharge"style=" color: #606060FF;font-family: roboto;">Date for Discharge</label> 
        </td>
        <td class="label-td">
            <input class="input-text" type="date" id="Discharge" name="date_discharge"  required style=" 
            font-family: roboto;">
        </td>
    </tr>
            
    <tr>
                        <td>
                            <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                        </td>
                        <td>
                            <input type="submit" name="submit" value="Submit Patients Details" class="login-btn btn-primary btn">
                        </td>
        
                    </tr>
                

          


            

        </form>
    
    </table>
    </div>
    
</body>
</html>