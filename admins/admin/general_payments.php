<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="form-responsive.css">
    <script src="validate.js"></script> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
    <title>general payments</title>
</head>
<body>
<script>
      document.addEventListener("DOMContentLoaded", function() {
    const emailInput = document.getElementById("emaily");
    const idInput = document.getElementById("id");
    const errorContainer = document.getElementById("errorContainer");
    const errorMessage = document.getElementById("errorMessage");

    emailInput.addEventListener("input", function() {
        const email = emailInput.value.trim();

        if (email !== "") {
            fetch("process.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({ patient_email: email }),
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    idInput.value = data.patient_id;
                    errorContainer.style.display = "none";  // Hide error message
                } else {
                    idInput.value = "";  // Clear the patient ID field
                    errorMessage.textContent = "Patient ID not found for this email.";
                    errorContainer.style.display = "block";
                }
            })
            .catch((error) => {
                console.error("Error:", error);
                errorMessage.textContent = "An error occurred while checking the email.";
                errorContainer.style.display = "block";
            });
        } else {
            idInput.value = "";  // Clear the patient ID field if email is empty
            errorContainer.style.display = "none";
        }
    });
});


    </script>
</body>
</html>

<?php
session_start();
sleep(2);
include("connection.php");
include("functions.php");



    //check if the user is logged in with the right credentials
    if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
        // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }
   // $name = $_SESSION['staff_name'];
   //$name = $_SESSION['real_name'];
   
   $user_data = check_login($conn);
   if(!isset($user_data)){
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
   }


   //to get what was choosen to pay for
       if ($_GET){
        $select  = "";
        $select = $_GET['select'];
       

        if (isset($_GET['proceed'])){
            switch($select){
                Case 'Test':
                echo '
                
               <div id="popup1" class="overlay">
    <div class="popup">
        <center>
            <br><br><br><br>
            <div class="content" style="overflow-x: auto;">
                <center>
                    <table border="0">
                        <a class="close" style="position: absolute; top: 20px; right: 30px; transition: all 200ms; font-size: 30px; font-weight: bold; text-decoration: none; color: red;" href="make.php">&times;</a>
                        <tr>
                            <td colspan="4">
                                <p class="header-text" style="margin-top:15px; color: #006dd3; font-size:18px;">Make payment</p>
                            </td>
                        </tr>
                        <tr>
                            <form method="POST" action="paid.php" id="registrationForm">
                        </tr>
                        <tr>
                            <td class="label-td" colspan="2">
                                <label for="name" class="form-label">Patient Email: </label>
                            </td>
                            <td class="label-td" colspan="2">
                                <label for="name" class="form-label">Patient Id: </label>
                            </td>
                        </tr>
                        <tr>
                            <td class="label-td" colspan="2">
                                <input type="email" name="patient_name" class="input-text" id="emaily" required>
                            </td>
                            <td class="label-td">
                               <input type="text" id="id" name="patient_id" class="input-text" readonly required>
                            </td>
                        </tr>
                        <tr>
                            <td class="label-td" colspan="2">
                                <label for="pass" class="form-label">Payment For: </label>
                            </td>
                            <td class="label-td" colspan="2">
                                <label for="pass" class="form-label">Payment Type: </label>
                            </td>
                        </tr>
                        <tr>
                            <td class="label-td" colspan="2">
                                  <select type="text" name="drug" class="input-text" required>
                                    <option value="Laboratory test">Laboratory Test &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&#x25BC;</option>
                                    <option value="Imaging test">Imaging Test</option>
                                    <option value="Cardiovascular test">Cardiovascular Test</option>
                                    <option value="Endoscopic Test">Endoscopic Test</option>
                                    <option value="Biopsy">Biopsy</option>
                                    <option value="Pulmonary Function Test">Pulmonary Function Tests</option>
                                    <option value="Neurological Test">Neurological Tests</option>
                                    <option value="Genetic Test">Genetic Tests</option>
                                    <option value="Infectious Disease Test">Infectious Disease Tests</option>
                                    <option value="Specialized Test">Specialized Tests</option>
                                    <option value="Miscellaneous">Miscellaneous</option>
                                </select>
                            </td>
                            <td class="label-td" colspan="2">
                                <select type="text" name="payment_type" class="input-text" required>
                                    <option value="card">Card</option>
                                    <option value="transfer">Bank Transfer</option>
                                    <option value="cash">Cash</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="label-td" colspan="2">
                                <label for="pass" class="form-label">Amount to pay(#): </label>
                            </td>
                            <td class="label-td" colspan="2">
                                <label for="pass" class="form-label">Payment Id </label>
                            </td>
                        </tr>
                        <tr>
                            <td class="label-td" colspan="2">
                                <input type="text" name="amount" id="amount" class="input-text" value="0.00" required>
                            </td>
                            <td class="label-td" colspan="2">
                                <input type="text" name="payment_id" id="payment_id" class="input-text" readonly required>
                            </td>
                        </tr>
                        <tr>
                            <td class="label-td" colspan="2"></td>
                        </tr>
                        <tr>
                            <td>
                                <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                            </td>
                            <td>
                                <input type="submit" value="Make payment" name="submit" class="login-btn btn-primary btn">
                            </td>
                        </tr>
                        </form>
                        <div id="errorContainer" style="display: none;">
                            <p id="errorMessage"></p>
                        </div>
                    </table>
                    <?php if (isset($msg)) { echo $msg; } ?>
                </center>
            </div>
            <br><br>
        </center>
    </div>
</div>

<script>
    document.getElementById(\'amount\').addEventListener(\'input\', function() {
    const amountInput = this.value;
    const paymentIdInput = document.getElementById(\'payment_id\');
    
    // Validate if the input is a valid number
    if (!isNaN(amountInput) && amountInput > 0) {
        // Generate a random payment ID with 5 letters and numbers
        const randomPaymentId = generateRandomId(5); // Generate ID with specified length
        paymentIdInput.value = randomPaymentId; // Set the random payment ID
    } else {
        paymentIdInput.value = \'\'; // Clear the payment ID if the amount is invalid
    }
});

// Function to generate a random alphanumeric ID
function generateRandomId(length) {
    const characters = \'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789\';
    let result = \'\';
    for (let i = 0; i < length; i++) {
        const randomIndex = Math.floor(Math.random() * characters.length);
        result += characters.charAt(randomIndex);
    }
    return result;
}
</script>
';
        echo "<br><br>";
                    exit;
                case 'Bed & Ward Fee':
                    echo '
                
                    <div id="popup1" class="overlay">
         <div class="popup">
             <center>
                 <br><br><br><br>
                 <div class="content" style="overflow-x: auto;">
                     <center>
                         <table border="0">
                             <a class="close" style="position: absolute; top: 20px; right: 30px; transition: all 200ms; font-size: 30px; font-weight: bold; text-decoration: none; color: red;" href="make.php">&times;</a>
                             <tr>
                                 <td colspan="4">
                                     <p class="header-text" style="margin-top:15px; color: #006dd3; font-size:18px;">Make payment</p>
                                 </td>
                             </tr>
                             <tr>
                                 <form method="POST" action="paid.php" id="registrationForm">
                             </tr>
                             <tr>
                                 <td class="label-td" colspan="2">
                                     <label for="name" class="form-label">Patient Email: </label>
                                 </td>
                                 <td class="label-td" colspan="2">
                                     <label for="name" class="form-label">Patient Id: </label>
                                 </td>
                             </tr>
                             <tr>
                                 <td class="label-td" colspan="2">
                                     <input type="email" name="patient_name" class="input-text" id="emaily" required>
                                 </td>
                                 <td class="label-td">
                                    <input type="text" id="id" name="patient_id" class="input-text" readonly required>
                                 </td>
                             </tr>
                             <tr>
                                 <td class="label-td" colspan="2">
                                     <label for="pass" class="form-label">Payment For: </label>
                                 </td>
                                 <td class="label-td" colspan="2">
                                     <label for="pass" class="form-label">Payment Type: </label>
                                 </td>
                             </tr>
                             <tr>
                                 <td class="label-td" colspan="2">
                                        <input type="text" name="drug" value="'.$select.'"  class="input-text" readonly required>
                                 </td>
                                 <td class="label-td" colspan="2">
                                     <select type="text" name="payment_type" class="input-text" required>
                                         <option value="card">Card</option>
                                         <option value="transfer">Bank Transfer</option>
                                         <option value="cash">Cash</option>
                                     </select>
                                 </td>
                             </tr>
                             <tr>
                                 <td class="label-td" colspan="2">
                                     <label for="pass" class="form-label">Amount to pay(#): </label>
                                 </td>
                                 <td class="label-td" colspan="2">
                                     <label for="pass" class="form-label">Payment Id </label>
                                 </td>
                             </tr>
                             <tr>
                                 <td class="label-td" colspan="2">
                                     <input type="text" name="amount" id="amount" class="input-text" value="0.00" required>
                                 </td>
                                 <td class="label-td" colspan="2">
                                     <input type="text" name="payment_id" id="payment_id" class="input-text" readonly required>
                                 </td>
                             </tr>
                             <tr>
                                 <td class="label-td" colspan="2"></td>
                             </tr>
                             <tr>
                                 <td>
                                     <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                                 </td>
                                 <td>
                                     <input type="submit" value="Make payment" name="submit" class="login-btn btn-primary btn">
                                 </td>
                             </tr>
                             </form>
                             <div id="errorContainer" style="display: none;">
                                 <p id="errorMessage"></p>
                             </div>
                         </table>
                         <?php if (isset($msg)) { echo $msg; } ?>
                     </center>
                 </div>
                 <br><br>
             </center>
         </div>
     </div>
     
     <script>
         document.getElementById(\'amount\').addEventListener(\'input\', function() {
         const amountInput = this.value;
         const paymentIdInput = document.getElementById(\'payment_id\');
         
         // Validate if the input is a valid number
         if (!isNaN(amountInput) && amountInput > 0) {
             // Generate a random payment ID with 5 letters and numbers
             const randomPaymentId = generateRandomId(5); // Generate ID with specified length
             paymentIdInput.value = randomPaymentId; // Set the random payment ID
         } else {
             paymentIdInput.value = \'\'; // Clear the payment ID if the amount is invalid
         }
     });
     
     // Function to generate a random alphanumeric ID
     function generateRandomId(length) {
         const characters = \'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789\';
         let result = \'\';
         for (let i = 0; i < length; i++) {
             const randomIndex = Math.floor(Math.random() * characters.length);
             result += characters.charAt(randomIndex);
         }
         return result;
     }
     </script>
     ';
             echo "<br><br>";
                         exit;
                         case 'Hos card':
                            echo '
                        
                            <div id="popup1" class="overlay">
                 <div class="popup">
                     <center>
                         <br><br><br><br>
                         <div class="content" style="overflow-x: auto;">
                             <center>
                                 <table border="0">
                                     <a class="close" style="position: absolute; top: 20px; right: 30px; transition: all 200ms; font-size: 30px; font-weight: bold; text-decoration: none; color: red;" href="make.php">&times;</a>
                                     <tr>
                                         <td colspan="4">
                                             <p class="header-text" style="margin-top:15px; color: #006dd3; font-size:18px;">Make payment</p>
                                         </td>
                                     </tr>
                                     <tr>
                                         <form method="POST" action="paid.php" id="registrationForm">
                                     </tr>
                                     <tr>
                                         <td class="label-td" colspan="2">
                                             <label for="name" class="form-label">Patient Email: </label>
                                         </td>
                                         <td class="label-td" colspan="2">
                                             <label for="name" class="form-label">Patient Id: </label>
                                         </td>
                                     </tr>
                                     <tr>
                                         <td class="label-td" colspan="2">
                                             <input type="email" name="patient_name" class="input-text" id="emaily" required>
                                         </td>
                                         <td class="label-td">
                                            <input type="text" id="id" name="patient_id" class="input-text" readonly required>
                                         </td>
                                     </tr>
                                     <tr>
                                         <td class="label-td" colspan="2">
                                             <label for="pass" class="form-label">Payment For: </label>
                                         </td>
                                         <td class="label-td" colspan="2">
                                             <label for="pass" class="form-label">Payment Type: </label>
                                         </td>
                                     </tr>
                                     <tr>
                                         <td class="label-td" colspan="2">
                                                <input type="text" name="drug" value="'.$select.'"  class="input-text" readonly required>
                                         </td>
                                         <td class="label-td" colspan="2">
                                             <select type="text" name="payment_type" class="input-text" required>
                                                 <option value="card">Card</option>
                                                 <option value="transfer">Bank Transfer</option>
                                                 <option value="cash">Cash</option>
                                             </select>
                                         </td>
                                     </tr>
                                     <tr>
                                         <td class="label-td" colspan="2">
                                             <label for="pass" class="form-label">Amount to pay(#): </label>
                                         </td>
                                         <td class="label-td" colspan="2">
                                             <label for="pass" class="form-label">Payment Id </label>
                                         </td>
                                     </tr>
                                     <tr>
                                         <td class="label-td" colspan="2">
                                             <input type="text" name="amount" id="amount" class="input-text" value="0.00" required>
                                         </td>
                                         <td class="label-td" colspan="2">
                                             <input type="text" name="payment_id" id="payment_id" class="input-text" readonly required>
                                         </td>
                                     </tr>
                                     <tr>
                                         <td class="label-td" colspan="2"></td>
                                     </tr>
                                     <tr>
                                         <td>
                                             <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                                         </td>
                                         <td>
                                             <input type="submit" value="Make payment" name="submit" class="login-btn btn-primary btn">
                                         </td>
                                     </tr>
                                     </form>
                                     <div id="errorContainer" style="display: none;">
                                         <p id="errorMessage"></p>
                                     </div>
                                 </table>
                                 <?php if (isset($msg)) { echo $msg; } ?>
                             </center>
                         </div>
                         <br><br>
                     </center>
                 </div>
             </div>
             
             <script>
                 document.getElementById(\'amount\').addEventListener(\'input\', function() {
                 const amountInput = this.value;
                 const paymentIdInput = document.getElementById(\'payment_id\');
                 
                 // Validate if the input is a valid number
                 if (!isNaN(amountInput) && amountInput > 0) {
                     // Generate a random payment ID with 5 letters and numbers
                     const randomPaymentId = generateRandomId(5); // Generate ID with specified length
                     paymentIdInput.value = randomPaymentId; // Set the random payment ID
                 } else {
                     paymentIdInput.value = \'\'; // Clear the payment ID if the amount is invalid
                 }
             });
             
             // Function to generate a random alphanumeric ID
             function generateRandomId(length) {
                 const characters = \'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789\';
                 let result = \'\';
                 for (let i = 0; i < length; i++) {
                     const randomIndex = Math.floor(Math.random() * characters.length);
                     result += characters.charAt(randomIndex);
                 }
                 return result;
             }
             </script>
             ';
             echo "<br><br>";
             exit;
             case 'Appointment Fee':
                echo '
            
                <div id="popup1" class="overlay">
     <div class="popup">
         <center>
             <br><br><br><br>
             <div class="content" style="overflow-x: auto;">
                 <center>
                     <table border="0">
                         <a class="close" style="position: absolute; top: 20px; right: 30px; transition: all 200ms; font-size: 30px; font-weight: bold; text-decoration: none; color: red;" href="make.php">&times;</a>
                         <tr>
                             <td colspan="4">
                                 <p class="header-text" style="margin-top:15px; color: #006dd3; font-size:18px;">Make payment</p>
                             </td>
                         </tr>
                         <tr>
                             <form method="POST" action="paid.php" id="registrationForm">
                         </tr>
                         <tr>
                             <td class="label-td" colspan="2">
                                 <label for="name" class="form-label">Patient Email: </label>
                             </td>
                             <td class="label-td" colspan="2">
                                 <label for="name" class="form-label">Patient Id: </label>
                             </td>
                         </tr>
                         <tr>
                             <td class="label-td" colspan="2">
                                 <input type="email" name="patient_name" class="input-text" id="emaily" required>
                             </td>
                             <td class="label-td">
                                <input type="text" id="id" name="patient_id" class="input-text" readonly required>
                             </td>
                         </tr>
                         <tr>
                             <td class="label-td" colspan="2">
                                 <label for="pass" class="form-label">Payment For: </label>
                             </td>
                             <td class="label-td" colspan="2">
                                 <label for="pass" class="form-label">Payment Type: </label>
                             </td>
                         </tr>
                         <tr>
                             <td class="label-td" colspan="2">
                                    <input type="text" name="drug" value="'.$select.'"  class="input-text" readonly required>
                             </td>
                             <td class="label-td" colspan="2">
                                 <select type="text" name="payment_type" class="input-text" required>
                                     <option value="card">Card</option>
                                     <option value="transfer">Bank Transfer</option>
                                     <option value="cash">Cash</option>
                                 </select>
                             </td>
                         </tr>
                         <tr>
                             <td class="label-td" colspan="2">
                                 <label for="pass" class="form-label">Amount to pay(#): </label>
                             </td>
                             <td class="label-td" colspan="2">
                                 <label for="pass" class="form-label">Payment Id </label>
                             </td>
                         </tr>
                         <tr>
                             <td class="label-td" colspan="2">
                                 <input type="text" name="amount" id="amount" class="input-text" value="0.00" required>
                             </td>
                             <td class="label-td" colspan="2">
                                 <input type="text" name="payment_id" id="payment_id" class="input-text" readonly required>
                             </td>
                         </tr>
                         <tr>
                             <td class="label-td" colspan="2"></td>
                         </tr>
                         <tr>
                             <td>
                                 <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                             </td>
                             <td>
                                 <input type="submit" value="Make payment" name="submit" class="login-btn btn-primary btn">
                             </td>
                         </tr>
                         </form>
                         <div id="errorContainer" style="display: none;">
                             <p id="errorMessage"></p>
                         </div>
                     </table>
                     <?php if (isset($msg)) { echo $msg; } ?>
                 </center>
             </div>
             <br><br>
         </center>
     </div>
 </div>
 
 <script>
     document.getElementById(\'amount\').addEventListener(\'input\', function() {
     const amountInput = this.value;
     const paymentIdInput = document.getElementById(\'payment_id\');
     
     // Validate if the input is a valid number
     if (!isNaN(amountInput) && amountInput > 0) {
         // Generate a random payment ID with 5 letters and numbers
         const randomPaymentId = generateRandomId(5); // Generate ID with specified length
         paymentIdInput.value = randomPaymentId; // Set the random payment ID
     } else {
         paymentIdInput.value = \'\'; // Clear the payment ID if the amount is invalid
     }
 });
 
 // Function to generate a random alphanumeric ID
 function generateRandomId(length) {
     const characters = \'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789\';
     let result = \'\';
     for (let i = 0; i < length; i++) {
         const randomIndex = Math.floor(Math.random() * characters.length);
         result += characters.charAt(randomIndex);
     }
     return result;
 }
 </script>
 ';
 echo "<br><br>";
 exit;
                            

                default:
                echo 'Really try again';
                echo "<script> setTimeout(function() {
                window.location.href = 'make.php'; }, 18000);</script>";
                exit;

            }
        }

   }



?>
