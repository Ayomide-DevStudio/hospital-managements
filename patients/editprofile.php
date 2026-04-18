<?php 
include("connection.php");
include_once("functions.php");
session_start();
sleep(2);

     //check if the user is logged in with the right credentials
  if ((!isset($_SESSION['is_logged_in_patient'])) && ($_SESSION['is_logged_in_patient'] !== TRUE) && (!isset($_SESSION['fname'])) && (!isset($_SESSION['lname']))) {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
    $fname = $_SESSION['fname'];
    $lname = $_SESSION['lname'];
    $email = $_SESSION['is_logged_in_patient'];



             //check if the patient has been registered first
             $check = "SELECT email FROM profiles_upload WHERE email = '$email' ";
             $query_check = mysqli_query($conn, $check);
     if (mysqli_num_rows($query_check) == 0){
         echo '
         <div id="popup1" class="overlay">
         <div class="popup">
         <center>
         
                  Opps.... Sorry You have to Upload your profile first!
                    <a href="profile_upload.php" class="non-style-link"><button  class="btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;ok&nbsp;&nbsp;</font></button></a>
             </div>
             </div>
          
         </center>
     </div>
     </div>';
     }
 
   //upload user details
$emailer = $title = $firstname = $middlename = $lastname = $address = $tele = $sex = $age = $patient = $blood = $genotype = $ailment = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $emailer = $_POST['email'];
    $title = $_POST['title'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $address = $_POST['address'];
    $tele = $_POST['tele'];
    $sex = $_POST['sex'];
    $age = $_POST['age'];
    $patient = $_POST['patient'];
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
    $addressi = mysqli_real_escape_string($conn, $address);
    $telei = mysqli_real_escape_string($conn, $tele);


   



    $email = $_SESSION['is_logged_in_patient'];
    if ($email !== $emailer){
        echo "email does not match!";
    } else {
        
          //update users bio data
    $insert = "UPDATE profiles_upload SET email = '$emailer', title ='$title'  , firstname = '$firstname', middlename = '$middlename', lastname = '$lastname', address = '$addressi', telephone = '$telei', sex = '$sex', age = '$age', patient_type = '$patient', bloodgroup = '$blood', genotype = '$genotype', ailment = '$ailment' WHERE email = '$email' ";

    $query = mysqli_query($conn, $insert);
   
    
    }
    if (isset($query)){
        header("LOCATION: form_success.php?type=edit");
        die;
   
       

    } else{
        echo "An Error occurred: couldnt upload profile";
    }



}

  //function select from db
  function getProfile($conn){
    if (isset($_SESSION['email'])){
        $select = "SELECT  email, title, firstname, middlename, lastname, sex, age, patient_type, bloodgroup, genotype, ailment FROM profiles_upload WHERE email = '$email' ";
        $q_select = mysqli_query($conn, $select);
        if (mysqli_num_rows($q_select) > 0){
            $rows = mysqli_fetch_assoc($q_select);
            return $rows;
            
        }
    }
  }
  


    

 

 ?>







<!DOCTYPE html>
<html>
<head>
    <style>
         @media screen and (max-width: 600px) {
             .row {
                width: calc(100% - 20px);
                padding: 10px;
            }
   
        }
        body{
            background-color: #606060FF !important;
        }
    </style>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
    <title>View Bio</title>
    
</head>
<body>
    <div class="row">
  
        <?php
           //check if the user is logged in with the right credentials
   if ((!isset($_SESSION['is_logged_in_patient'])) && ($_SESSION['is_logged_in_patient'] !== TRUE) && (!isset($_SESSION['fname'])) && (!isset($_SESSION['lname']))) {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
    }
    $fname = $_SESSION['fname'];
    $lname = $_SESSION['lname'];
    $email = ($_SESSION['is_logged_in_patient']);



    // Set the new timezone
    date_default_timezone_set('Asia/Kolkata');
    $date = date('Y-m-d');

    $_SESSION["date"]=$date;

        //retrieve from source
       

        $query = "SELECT  email, title, firstname, middlename, lastname, address, telephone, sex, age, patient_type, bloodgroup, genotype, ailment FROM profiles_upload WHERE email = '$email' ";

        $result = mysqli_query($conn, $query);


        if (mysqli_num_rows($result) > 0){
            while ($row = mysqli_fetch_assoc($result)){
                $titles = $row['title'];
                $emails = $row['email'];
                $firstnames = $row['firstname'];
                $middlenames = $row['middlename'];
                $lastnames = $row['lastname'];
                $addresss = $row['address'];
                $telephones = $row['telephone'];
                $sexs = $row['sex'];
                $ages = $row['age'];
                $patient_types = $row['patient_type'];
                $bloodgroups = $row['bloodgroup'];
                $genotypes = $row['genotype'];
                $ailments = $row['ailment'];
               
            
                }               
        }else{
            echo "No profile for You!";
        }
        mysqli_close($conn);
        ?>


        <center>
            <form method="POST">
        <div class="container">
            <table border="0" style="width: 79%;">
                <tr>
                    <td colspan="2">
                        <p class="header-text">Change your profile to your desired input.</p>
                        <p class="sub-text" style="color: #5185ffa9 ;"> Edit your profile .</p>
                    </td>
                </tr>
                
           
                    <tr>
                    <td class="label-td" colspan="2">
                        <label for="newemail" class="form-label"> Title:  </label>
                    </td>
                </tr>
                
                <tr>
                    <td class="label-td" colspan="2">
                         <input type="text" name="title" value=" <?php echo $titles;?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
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
                    <input type="text" name="firstname" value=" <?php echo $firstnames;?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
                    </td>
                    
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="newemail" class="form-label">Middle name: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                    <input type="text" name="middlename" value=" <?php echo $middlenames; ?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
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
                    <input type="text"name="lastname" value=" <?php echo $lastnames; ?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
                    </td>
                    
                </tr>
               
                <tr>
                    
                    <td class="label-td" colspan="2">
                        <label for="newemail" class="form-label">Email: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                     <input type="text" name="email" value=" <?php echo $emails; ?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
                    </td>
                    
                </tr>
    
                <tr>
                    
                    <td class="label-td" colspan="2">
                        <label for="newemail" class="form-label">Address: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                     <input type="text" name="address" value=" <?php echo $addresss; ?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
                    </td>
                    
                </tr>
           
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="tele" class="form-label">Mobile Number: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                     <input type="text" name="tele" value=" <?php echo  $telephones;?> " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="newpassword" class="form-label">Sex: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                    <input type="text" name="sex" value=" <?php echo  $sexs;?>  " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" > 
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="cpassword" class="form-label"> Age:  </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                    <input type="text" name="age" value=" <?php echo $ages; ?>  " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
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
                    <input type="text" name="patient" value=" <?php echo $patient_types; ?>  " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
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
                     <input type="text" name="blood" value=" <?php echo $bloodgroups; ?>  " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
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
                         <input type="text"name="genotype" value=" <?php echo $genotypes; ?>  " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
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
                    <input type="text" name="ailment" value="  <?php echo $ailments; ?>    " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" >
                </tr>
     
         
            
                <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" name="upload" value="Update profile" class="login-btn btn-primary btn">
                </td>

            </tr>
                
                <td colspan="2">
                    <?php if (isset($error)){echo $error;} ?>

                </td>
            </tr>
            
        
            <tr>
                <td colspan="2">
                    <br>
                    <!-- <label for="" class="sub-text" style="font-weight: 280;">Already have a profile&#63; </label> -->
                    <a href="profile.php" class="hover-link1 non-style-link">Back</a>
                    <br><br><br>
                    <p class="sub-text" style="font-weight: 280;">NB: You have to get a Patient's Hospital Id after uploading your profile,<a href="generate_id.php"><span style="color:#5185ffa9; text-decoration: none;" class="hover-link1 non-style-link">click</span></a> to generate your Hospital Id. </p>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <!-- <label for="" class="sub-text" style="font-weight: 280;">Wish to edit your profile&#63; </label> -->
                    <a href="viewbio.php" class="hover-link1 non-style-link">View Updated Profile</a>
                    <br><br><br>
                    
                </td>
            </tr>

                    
            </tr>
        </table>

    </div>
    </form>
</center>
</div>
</body>
</html>