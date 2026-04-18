<?php 
include("connection.php");
include_once("functions.php");
session_start();
sleep(2);
$user_data = check_login($conn);

if (isset($_SESSION['name'])){
    $email = $_SESSION['name'];
 } else{
    header("LOCATION: patient_login.php");
    
 } 


 
   //upload user details
$emailer = $title = $firstname = $middlename = $lastname = $sex = $age = $patient = $blood = $genotype = $ailment = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $emailer = $_POST['emailer'];
    $title = $_POST['title'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $sex = $_POST['sex'];
    $age = $_POST['age'];
    $patient = $_POST['patient_type'];
    $blood = $_POST['blood'];
    $genotype = $_POST['genotype'];
    $ailment = $_POST['ailment'];

    $emailer = filter_var($emailer, FILTER_SANITIZE_EMAIL);
    //valldation bere !

    if (!filter_var($emailer, FILTER_VALIDATE_EMAIL)) {
        echo "invalid email format!";
        if (empty($emailer)) {
            echo "email field is empty";
        }
    }
    if (!ctype_alpha($firstname) && !ctype_alpha($middlename) && !ctype_alpha($lastname)) {
        echo "wrong format!";
        if (empty($firstname) || empty($lastname) || empty($lastname)) {
            echo "field empty.";
        }
    }
    if (is_numeric($age) && $age >= 0 && $age <= 120) {
        if (empty($age)) {
            echo "field is empty!";
        }
    } else {echo "Age is invalid";}

    if (is_numeric($patient) && empty($patient)) {
        echo "pls try again!";
        if (!preg_match('/^[0-9,a-zA-z]+$/i', $patient)) {
            echo "invalid characters!";
        }
    }
    
    if (is_numeric($ailment) && empty($ailment)) {
        echo "pls try again!";
        if (!preg_match('/^[0-9,a-zA-z]+$/i', $ailment)) {
            echo "invalid characters!";
        }
    }

    $email = $_SESSION['email'];
    if ($email !== $emailer){
        echo "email does not match!";
    } else {
          //update users bio data
    $insert = "UPDATE profile_uploads SET email = '$emailer', title ='$title'  , firstname = '$firstname', middlename = '$middlename', lastname = '$lastname', sex = '$sex', age = '$age', patient_type = '$patient', bloodgroup = '$blood', genotype = '$genotype', ailment = '$ailment' ) WHERE email = '$email' limit 1";

    $query = mysqli_query($conn, $insert);
    }
    if (isset($query)){
        header("LOCATION: form_success.php");
        die;
   
       

    } else{
        echo "An Error occurred: couldnt upload profile";
    }

  

}

mysqli_close($conn);

    

 

 ?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body{
            font-family: roboto;
            margin: 0 auto;
            padding: 0 auto;
            color: #D6ED17FF;
            background-color: #606060FF;
            max-width: 800px;
        }
        h1{
            text-align: center;
            cursor: pointer;
            text-decoration: none;
        }
        input[type="text"],input[type="file"],input[type="submit"]{
            width: 100%;
            padding: 12px;
            margin: 5px 0;
            box-sizing: border-box;
        }
        button{
            color: #D6ED17FF;
            border-radius: 25px;
            border: none;
            background-color: darkcyan;
            width: 200px;
            height:40px;
            cursor: pointer;
            transition: background-color 0.5s, color 0.5s;
        }
        form{
            margin-left: 40px;
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0auto;
        }
        button:hover {
            background-color: whitesmoke;
            color: #606060FF;
        }
        button:active {
            opacity: 0.6;
        }
        @media screen and (max-width: 600px) {
             button {
                width: calc(100% - 20px);
            } 
            form {
                padding: 10px;
            }
   
        }

    

    </style>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Your Profile</title>
</head>
<body>


    <h1>Edit Your Profile</h1><br>

    <form method="POST"  action="upload.php">
    <a href="profile.php" style=" border: none; color: #D6ED17FF; margin-left:90%;">&times;</a><br><br>
        Email: <input type="text" name="emailer" placeholder="Enter your email" required><br><br>
    
        Title: <input type="radio" name="title" value="Mr">Mr
        <input type="radio" name="title" value="Mrs">Mrs
        <input type="radio" name="title" value="Miss">Miss<br><br>
    
        First name: <input type="text" name="firstname" required><br><br>
    
        Middle name: <input type="text" name="middlename" required><br><br>
    
        Last name: <input type="text" name="lastname" required><br><br>
    
        Sex: <input type="radio" name="sex" value="Male">Male 
        <input type="radio" name="sex" value="Female">Female <br><br>
    
        Age: <input type="number" name ="age" required><br><br>
    
        Patient Type: <select name="patient_type">
            <option  value="Inpatient">Inpatient</option>
            <option  value="Outpatient">Outpatient</option>
                      </select><br><br>
    
        Blood group: <select name ="blood" >
        <option value="A+">A+</option>
        <option value="A-">A-</option>
        <option value="B+">B+</option>
        <option value="B-">B-</option>
        <option value="O+">O+</option>
        <option value="O-">O-</option>
        <option value="AB+">AB+</option>
        <option value="AB-">AB-</option>
        </select><br><br>
    
        Genotype: <select name ="genotype">
        <option value="AA">AA</option>
        <option value="AS">AS</option>
        <option value="SS">SS</option>
        </select><br><br>
    
        Ailment: <select name="ailment">
            <option value="No">No</option>
            <option value="Yes">Yes</option>
        </select><br><br><br><br>
       
    
        <button name="upload">Edit My Profile</button>
        
    </form>
    
</body>
</html>