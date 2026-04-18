<?php 
include_once("connection.php");
include_once("functions.php");
session_start();

$user_data = check_login($conn);

    
   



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
           if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'Patient') {
            // If the user is not of type 'Patient', redirect to the 404 page
            header("HTTP/1.1 404 Not Found");
            include('404.php');
            exit();
        }
        if ((!isset($_SESSION['is_logged_in_patient']))  || (!isset($_SESSION['fname'])) || (!isset($_SESSION['lname']))) {
            //user not logged in redirect to the 404 page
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
            header("profile_uploads.php");
            exit;
        }
        
        ?>


        <center>
        <div class="container">
            <table border="0" style="width: 79%;">
                <tr>
                    <td colspan="2">
                        <p class="header-text">It feel's nice to have an updated profile</p>
                        <p class="sub-text" style="color: #5185ffa9 ;"> View your profile .</p>
                    </td>
                </tr>
                
           
                    <tr>
                    <td class="label-td" colspan="2">
                        <label for="newemail" class="form-label"> Title:  </label>
                    </td>
                </tr>
                
                <tr>
                    <td class="label-td" colspan="2">
                         <input type="text" value=" <?php echo $titles;?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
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
                    <input type="text" value=" <?php echo $firstnames;?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
                    </td>
                    
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="newemail" class="form-label">Middle name: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                    <input type="text" value=" <?php echo $middlenames; ?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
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
                    <input type="text" value=" <?php echo $lastnames; ?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
                    </td>
                    
                </tr>
               
                <tr>
                    
                    <td class="label-td" colspan="2">
                        <label for="newemail" class="form-label">Email: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                     <input type="text" value=" <?php echo $emails; ?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
                    </td>
                    
                </tr>
    
                <tr>
                    
                    <td class="label-td" colspan="2">
                        <label for="newemail" class="form-label">Address: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                     <input type="text" value=" <?php echo $addresss; ?>" style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
                    </td>
                    
                </tr>
           
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="tele" class="form-label">Mobile Number: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                     <input type="text" value=" <?php echo  $telephones;?> " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="newpassword" class="form-label">Sex: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                    <input type="text" value=" <?php echo  $sexs;?>  " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly> 
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <label for="cpassword" class="form-label"> Age:  </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                    <input type="text" value=" <?php echo $ages; ?>  " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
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
                    <input type="text" value=" <?php echo $patient_types; ?>  " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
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
                     <input type="text" value=" <?php echo $bloodgroups; ?>  " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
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
                         <input type="text" value=" <?php echo $genotypes; ?>  " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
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
                    <input type="text" value="  <?php echo $ailments; ?>    " style="border:2px solid #5185ffa9;width: 100%;padding: 5px;" readonly>
                </tr>
     
         
            
    
                
                <td colspan="2">
                    <?php if (isset($error)){echo $error;} ?>

                </td>
            </tr>
            
            <!-- <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" name="upload" value="Upload profile" class="login-btn btn-primary btn">
                </td>

            </tr> -->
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
                    <label for="" class="sub-text" style="font-weight: 280;">Wish to edit your profile&#63; </label>
                    <a href="editprofile.php" class="hover-link1 non-style-link">Edit Profile</a>
                    <br><br><br>
                    
                </td>
            </tr>

                    
            </tr>
        </table>

    </div>
</center>
</div>
</body>
</html>