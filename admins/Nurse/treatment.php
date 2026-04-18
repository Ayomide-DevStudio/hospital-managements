<?php 
session_start();
sleep(2);
require_once("connection.php");
include("functions.php");

$user_data = check_login($conn);


$name = $email = $phone = $phone1 = $address = $dob = $gender = $marital_status = $delect_dr = $appointment = $treatment = $treatment_method = $date_from = $time_from = $date_to = $date_to = "";
    if ($_SERVER['REQUEST_METHOD']== "POST") {
        $name = test_input($_POST['name']);
        $email = test_input($_POST['email']);
        $phone = test_input($_POST['phone']);
        $phone1 = test_input($_POST['phone1']);
        $address = test_input($_POST['address']);
        $dob = test_input($_POST['dob']);
        $gender = test_input($_POST['gender']);
        $marital_status = test_input($_POST['marital_status']);
        $select_dr = test_input($_POST['select_dr']);
        $appointment = test_input($_POST['appointment']);
        $treatment = test_input($_POST['treatment']);
        $treatment_method = test_input($_POST['treatment_method']);
        $date_from = test_input($_POST['date_from']);
        $time_from = test_input($_POST['time_from']);
        $date_to = test_input($_POST['date_to']);
        $time_to = test_input($_POST['time_to']);


        if (empty($name) && is_numeric($name) && empty($email) && is_numeric($email) && empty($phone) && empty($phone1) && empty($address) && is_numeric($address) && empty($dob) ){
            echo "Empty input! or inavlid format";
        }

        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "Invalid  email format";
        }
        if (!is_numeric($phone) && !is_numeric($phone1)) {
            echo "Invalid format!";
        }


        $sql = "INSERT INTO treatment_appointment (name,email,phone1,phone2,address,dob,gender,marital_status,doctor_refer,appointment,treatment_type,treatment_method,date_from,time_from,date_to,time_to) VALUES('$name','$email','$phone','$phone1','$address','$dob','$gender','$marital_status','$select_dr','$appointment','$treatment','$treatment_method','$date_from','$time_from','$date_to','$time_to')";

        $query = mysqli_query($conn, $sql);

        if (isset($query)) {
             //redirect to success page
        header ("LOCATION: success.php?type=treatment_appointment");
        die();
        }
    }












mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
<style>
         @media screen and (max-width: 600px) {
             .login {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }

        .box{
            border-radius: 5px;
            padding: 10px;
            box-sizing: border-box;
            max-width: 600px;
            margin: 0 auto;
            display: inline-block;
            border: 2px solid #D6ED17FF; 
        }
      
    </style>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesheet.css">
</head>
<body>
<div class="login">
<a href="welcome_nurse.php" style="margin-left: 90%; border: none;">&times;</a>
<h2>Treatment Appointment For Patients</h2>
<h3>Patient Information Required</h3>
<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <label for="name">Full Name</label>
        <input type ="text" id="name" name ="name" placeholder="Enter Patients Name" required>
        
        <label for="emailer">Email Address</label>
        <input type="email" name="email" id="emailer" placeholder="Enter Patients Email" required>

        <label for="num">Phone Number</label>
        <input type="tel" name="phone" id="num" placeholder="Enter Patients Phone Number" required>

        <label for="num1">Alternate Phone Number</label>
        <input type="tel" name="phone1" id="num1" placeholder="Enter Patients Alternate Phone Number" required>

        <label for="address">Address</label>
        <textarea name="address" id="address" placeholder="Enter Patients Address" required></textarea>

        <label for="dob">Date of Birth</label>
        <input type ="date" id="dob" name ="dob" required>

        <label for="gender1">Gender</label>
       <select name="gender" id="gender1" required>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
       </select>

       <label for="marital">Gender</label>
       <select name="marital_status" id="marital" required>
        <option value="Married">Married</option>
        <option value="Widowed">Widowed</option>
        <option value="Single">Single</option>
       </select>

       <label for="from">Referred by which Doctor</label>
        <select name="select_dr" style=" 
        font-family: roboto; font-size:15px;" required>
        <option value="Dr Sarah johnson">Dr Sarah johnson</option>
        <option value="Dr Marta Stewart">Dr Marta Stewart</option>
        <option value="Dr Irewole Kola">Dr Irewole Kola</option>
        <option value="Dr James Ibori">Dr James Ibori</option>
        <option value="Dr kenny Adunlaye">Dr kenny Adunlaye</option>
        <option value="Dr Abigeal fagbuyi">Dr Abigeal fagbuyi</option>
        <option value="Dr(Prof) John Oladinmu">Dr(Prof) John Oladinmu</option>
        <option value="Dr(prof) Mary Kite">Dr(prof) Mary Kite</option>
        <option value="Dr(prof) oche novelas">Dr(prof) oche novelas</option>
        <option value="Dr(prof) Kayode Ayenuso">Dr(prof) Kayode Ayenuso</option>
        <option value="Dr(prof) Precious Val.">Dr(prof) Precious Val.</option>
        <option value="Dr Magret james">Dr Magret james</option>
        <option value="Dr Ibidun Oyeyemi">Dr Ibidun Oyeyemi</option>
         </select>

        <label for="initial">Appointment</label>
        <select name="appointment" id="initial" required>
        <option value="Initial consultation visit">Initial consultation visit</option>
        <option value="Follow-up visit">Follow-up visit</option>
       </select>
      
        <label for="type">Treatment Type</label>
        <select name="treatment" id="type" required>
        <option value="None">None</option>
        <option value="Curative">Curative</option>
        <option value="Palliative">Palliative</option>
        <option value="Preventative">Preventative</option>
       </select>

       <label for="method">Treatment Method</label>
        <select name="treatment_method" id="method" required>
        <option value="None">None</option>
        <option value="Injection">Injection</option>
        <option value="Chemotherapy">Chemotherapy</option>
        <option value="Radiation therapy">Radiation therapy</option>
        <option value="Immunotherapy">Immunotherapy</option>
        <option value="Vaccine therapy">Vaccine therapy</option>
        <option value="Stem cell transplanation">Stem cell transplanation</option>
        <option value="Blood transfusion">Blood transfusion</option>
        <option value="Palliative care">Palliative care</option>
        <option value="Clinical trials">Clinical trials</option>
        <option value="Surgery">Surgery</option>
        <option value="Drug therapy">Drug therapy</option>
        <option value="Physical therapy">physical therapy</option>
        <option value="Occupational therapy">Occupational therapy</option>
       </select>

       <label for="from">From</label>
        <input type="date" name="date_from" id="from" required>
        <input type="time" name="time_from" id="from" required>

        <label for="to">To</label>
        <input type="date" name="date_to" id="to" required>
        <input type="time" name="time_to" id="to" required><br><br><br>

    

        <button type= "submit" name="submit">Submit</button>
    </form><br><br>

    <div class="box">
        <input type="checkbox" id="box"  name="checkbox" required>Send notifications to the patient account
       
       
    </div>
    <script>
        const checkbox = document.getElementById('box');
        checkbox.addEventListener('change', function(){
            if (this.checked) {
                window.location.href = "notify.php";
            }
        });
    </script>
   
   <?php 

   
   
   ?>
</div>
<body>