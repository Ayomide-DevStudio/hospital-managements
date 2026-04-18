<?php 
session_start();
sleep(2);

include_once("connection.php");
include("functions.php");
      //check if the user is logged in with the right credentials
      if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Doctor') {
        // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }
   // $name = $_SESSION['staff_name'];
   $name = $_SESSION['real_name'];
//require_once("../authn.php");
// $check_login = is_logged_in();

// if (!isset($check_login)){
//     //redirect to login page
//     header("LOCATION: ../staff_login.php");
// }


if ($_SERVER['REQUEST_METHOD'] == "POST"){
        //insert into drug
        $patient_id = $_POST['patient_id'];
        $drug_name = test_input($_POST['drug_name']);
        $drugarray = explode(",", $drug_name);
        $dosage = $_POST['dosage'];
        $frequency = $_POST['frequency'];
        $duration = $_POST['duration'];
        $note = $_POST['note'];

        foreach ($drugarray as $drug){
            $drugs = $drug;
        }
            //validate 
            if (empty($patient_id) && empty($drug_name) && empty($dosage) && empty($frequency) && empty($duration) && empty($note) && is_numeric($drug_name) && is_numeric($note)) {
                $msg = "<center><h4 style='color: red;'>Error ....Invalid Format!</h4></center>";
            }

            //else no issue
            $insert = "INSERT INTO drugs (drug_name, drug_dosage, drug_frequency, drug_duration, notes, patient_id, docname) VALUES('$drugs','$dosage','$frequency','$duration','$note','$patient_id','$name') ";
            $query = $conn -> query($insert);
            // if insert is successful
            if (isset($query)){
                header("LOCATION: success.php?type=referred");
                exit();
            } else{

            }
                



 }





?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <title>Drug Referral</title>
    <style>
          .table-wrapper {
            display: flex;
            justify-content: center;
            overflow-x: auto; /* Horizontal scroll if necessary */
            overflow-y: auto; /* Vertical scroll if necessary */
            max-height: 80vh; /* Adjust max height based on your design needs */
            height: 450px;
        }
    </style>
</head>
<body>
<div id="popup1" class="overlay" >
            <div class="popup" >
                <center>
                   <a class="close" href="referralone.php">&times;</a>
                    <div class="content">
                    </div>
                   <div class="table-wrapper">
                        <table  width="250px" class="sub-table scrolldown add-doc-form-container" border="0">
                            <tr>
                                <form method="POST">
                                <td>
                                    <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">Drug Referral</p><br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="patient_id" class="form-label">Patient ID: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="text" class="input-text" id="patient_id" name="patient_id" value= <?php echo $_SESSION['patient_id']; ?>><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="drug_name" class="form-label">Drug Name:</label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="text" class="input-text" name="drug_name" id="drug_name" required><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="drug_dosage"class="form-label">Dosage:</label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="text" class="input-text" name="dosage" id="drug_dosage" required><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="drug_frequency"class="form-label">Frequency:</label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="text" class="input-text" name="frequency" id="drug_frequency" required><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="drug_duration" class="form-label">Drug Duration:</label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="text" class="input-text" name="duration" id="drug_duration" required><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="drug_note" class="form-label">Notes: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <textarea  class="input-text" name="note" id="drug_note" required></textarea><br>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <input type="reset" value="Reset" style="width:100px; " class="login-btn btn-primary-soft btn" >
                                </td>
                                <td>
                                    <input value="Refer" name="refer"  style="width:100px;" type="submit" value="View" class="login-btn btn-primary btn">
                                </td>

                            </tr>
                        </form>
                        </table>
                        <?php if (isset($msg)) {echo $msg;} ?>
                    </div>
                </center>
                <br><br>
            </div>
        </div>
</body>
</html>