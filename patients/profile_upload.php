<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
        
    <title>Profile Upload</title>
    <style>
        .container{
            animation: transitionIn-X 0.5s;
        }
        body{
            background-color: #606060FF !important;
        }
        .flex{
            display: grid!important;
            justify-content: space-between !important;
            box-sizing: border-box!important;
            align-items: center!important;
        }
       
    </style>
</head>
<body>
<?php

//learn from w3schools.com
//Unset all the server side variables

session_start();
include("connection.php");
include_once("functions.php");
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
$fname = $_SESSION['fname'];
$lname = $_SESSION['lname'];
$email = $_SESSION['is_logged_in_patient'];


// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');

$_SESSION["date"]=$date;




$nodisplay = "SELECT * FROM profiles_upload WHERE email = '$email' ";
$display = mysqli_query($conn, $nodisplay);
if (mysqli_num_rows($display) == 1){
    echo '
    <div id="popup1" class="overlay">
    <div class="popup">
    <center>
    
             Opps.... Sorry You have  Uploaded your profile, you can only edit!
               <a href="editprofile.php" class="non-style-link"><button  class="btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;ok&nbsp;&nbsp;</font></button></a>
        </div>
        </div>
     
    </center>
</div>
</div>';
}else{
                   //upload user details
$emailer = $title = $firstname = $middlename = $lastname = $sex = $age = $patient = $blood = $genotype = $ailment = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $emailer = $_POST['emailer'];
    $title = $_POST['title'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $tele=$_POST['tele'];
    $address= $_POST['address'];
    $sex = $_POST['sex'];
    $age = $_POST['age'];
    $patient = $_POST['patient_type'];
    $blood = $_POST['blood'];
    $genotype = $_POST['genotype'];
    $ailment = $_POST['ailment'];

    $emailer = filter_var($emailer, FILTER_SANITIZE_EMAIL);
    $addresss = mysqli_real_escape_string($conn, $address);
    $teles = mysqli_real_escape_string($conn, $tele);
    //valldation bere !

    if (!filter_var($emailer, FILTER_VALIDATE_EMAIL)) {
        echo "invalid email format!";
        if (empty($emailer)) {
            echo "email field is empty<br>";
        }
    }
    if (!ctype_alpha($firstname) && !ctype_alpha($middlename) && !ctype_alpha($lastname)) {
        echo "wrong format!<br>";
        if (empty($firstname) || empty($lastname) || empty($lastname)) {
            echo "field empty.";
        }
    }
    if (is_numeric($age) && $age >= 0 && $age <= 120) {
        if (empty($age)) {
            echo "field is empty!<br>";
        }
    } else {echo "Age is invalid";}

    if (is_numeric($patient) && empty($patient)) {
        echo "pls try again!";
        if (!preg_match('/^[0-9,a-zA-z]+$/i', $patient)) {
            echo "invalid characters!<br>";
        }
    }
    
    if (is_numeric($ailment) && empty($ailment)) {
        echo "pls try again!";
        if (!preg_match('/^[0-9,a-zA-z]+$/i', $ailment)) {
            echo "invalid characters!<br>";
        }
    }
   
        if (empty($address)){
            echo "Address is empty!";
        }
        if (empty($title)){
            echo "Title field  is empty!<br>";
        }
   
    
        
        if (empty($tele)){
            echo "Telephone is empty<br>";
        }
   

    $email = $_SESSION['is_logged_in_patient'];
    if ($email !== $emailer){
        echo "email does not match!<br>";
    } else {
        //want to check user profile already exist
        $check = "SELECT * FROM profiles_upload WHERE email = '$emailer' ";
        $result = mysqli_query($conn, $check);

        // now check 
        if (mysqli_num_rows($result) > 0){
            $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Already has a profile for this account!.</label>';
        } else{
                      //update users bio data
    $insert = "INSERT INTO profiles_upload(email, title, firstname, middlename, lastname, address, telephone, sex, age, patient_type, bloodgroup, genotype, ailment) VALUES ('$emailer', '$title', '$firstname', '$middlename', '$lastname','$addresss', '$teles', '$sex', '$age', '$patient', '$blood', '$genotype', '$ailment')";

    $query = mysqli_query($conn, $insert);
    }
    if (isset($query)){
        header("LOCATION: form_success.php?type=upload");
        die;
   
       

    } else{
        echo "An Error occurred: couldnt upload profile";
    }

        }

  

}
}

 


mysqli_close($conn);

?>


    <center>
    <div class="container">
        <table border="0" style="width: 79%;">
            <tr>
                <td colspan="2">
                    <p class="header-text">Let's Get Started</p>
                    <p class="sub-text" style="color: #5185ffa9 ;"> Create your profile .</p>
                </td>
            </tr>
            
        <form action="" method="POST" >
                <tr>
                <td class="label-td" colspan="2">
                    <label for="newemail" class="form-label"> Title:  </label>
                </td>
            </tr>
            
            <tr>
                <td class="label-td" colspan="2">
                        <input type="radio" name="title" value="Mr">Mr
                        <input type="radio" name="title" value="Mrs">Mrs
                        <input type="radio" name="title" value="Miss">Miss
                </td>
                
            </tr>  
            <div class="flex">
            <tr>
                <td class="label-td" colspan="2">
                    <label for="newemail" class="form-label">First name: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                     <input type="text" name="firstname" style="border: 1px#5185ffa9 solid" class="input-text" placeholder="Enter your firstname"required>
                </td>
                
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="newemail" class="form-label">Middle name: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                     <input type="text" name="middlename" style="border: 1px#5185ffa9 solid" class="input-text" placeholder="Enter your middlename" required>
                </td>
            </tr>
             </div>
            <tr>
                <form action="" method="POST" >
                <td class="label-td" colspan="2">
                    <label for="newemail" class="form-label"> Last name:</label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                     <input type="text" name="lastname"  style="border: 1px#5185ffa9 solid" class="input-text" placeholder="Enter your lastname"required>
                </td>
                
            </tr>
           
            <tr>
                
                <td class="label-td" colspan="2">
                    <label for="newemail" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                     <input type="email" name="emailer"  style="border: 1px#5185ffa9 solid" class="input-text" placeholder="Enter your email" required>
                </td>
                
            </tr>

            <tr>
                
                <td class="label-td" colspan="2">
                    <label for="newemail" class="form-label">Address: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                     <input type="text" name="address"  style="border: 1px#5185ffa9 solid" class="input-text" placeholder="Enter your house address" required>
                </td>
                
            </tr>
       
            <tr>
                <td class="label-td" colspan="2">
                    <label for="tele" class="form-label">Mobile Number: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="tel" name="tele" style="border: 1px#5185ffa9 solid" class="input-text"  value="+234-" pattern="[+234]{4}-[0-9]{10}" >
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="newpassword" class="form-label">Sex: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" style="border: 1px#5185ffa9 solid" colspan="2">
                        <input type="radio" name="sex" value="Male">Male 
                        <input type="radio" name="sex" value="Female">Female 
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="cpassword" class="form-label"> Age:  </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="number" style="border: 1px#5185ffa9 solid" class="input-text" name ="age" required>
                </td>
            </tr>
     
            <tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="cpassword" class="form-label"> Patient Type: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <select class="input-text" style="border: 1px#5185ffa9 solid" name="patient_type">
                        <option  value="Inpatient">Inpatient</option>
                        <option  value="Outpatient">Outpatient</option>
                    </select>
                </td>
            </tr>
            <tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="cpassword" class="form-label"> Blood group:  </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                        <select class="input-text" style="border: 1px#5185ffa9 solid" name ="blood" >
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
            <tr>
                <td class="label-td" colspan="2">
                    <label for="cpassword" class="form-label">  Genotype: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                        <select class="input-text" style="border: 1px#5185ffa9 solid" name ="genotype">
                            <option value="AA">AA</option>
                            <option value="AS">AS</option>
                            <option value="SS">SS</option>
                        </select>
                </td>
            </tr>
            <tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="cpassword" class="form-label">  Ailment: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                     <select class="input-text"  style="border: 1px#5185ffa9 solid" name="ailment">
                        <option value="No">No</option>
                        <option value="Yes">Yes</option>
                    </select>
            </tr>
             
     
         
            
    
                
                <td colspan="2">
                    <?php if (isset($error)){echo $error;} ?>

                </td>
            </tr>
            
            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" name="upload" value="Upload profile" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Already have a profile&#63; </label>
                    <a href="profile.php" class="hover-link1 non-style-link">Back</a>
                    <br><br><br>
                    <p class="sub-text" style="font-weight: 280;">NB: You have to get a Patient's Hospital Id after uploading your profile,<a href="generate_id.php"><span style="color:#5185ffa9; text-decoration: none;" class="hover-link1 non-style-link">click</span></a> to generate your Hospital Id. </p>
                </td>
            </tr>

                    </form>
            </tr>
        </table>

    </div>
</center>
</body>
</html>