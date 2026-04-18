<?php
session_start();
include 'connection.php'; // Include your database connection file
if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'Patient') {
    // If the user is not of type 'Patient', redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
if ((!isset($_SESSION['is_logged_in_patient']))  || (!isset($_SESSION['fname'])) || (!isset($_SESSION['lname']))) {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$fname = $_SESSION['fname'];
$lname = $_SESSION['lname'];
$email = $_SESSION['is_logged_in_patient'];

// Set the new timezone
date_default_timezone_set('Africa/Lagos');
$date = date('Y-m-d');


// Check if the appointment is approved
if($_GET){
    $id=$_GET["id"];
    $scheduleid=$_GET["scheduleid"];
    //$appointment_id = $_GET['appointment_id'];
    $result = $conn->query("SELECT * FROM schedules WHERE patient_email= '$id' AND status = 'approved'");
    if ($result->num_rows == 0) {
        echo "<center><h2>Your Appointment has not been approved or does not exist.</h2></center>";
        // echo "  <script>
        // setTimeout(function() {
        //     window.location.href = 'schedule.php';
        // }, 5000);
        // </script>";
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $cardNumber = $_POST['card_number'];
        $cardExpiry = $_POST['card_expiry'];
        $cardCVV = $_POST['card_cvv'];
        $email = $_POST['patient_name'];
        $hos_id = $_POST['patient_id'];
        $payment_id = $_POST['payment_id'];
        $amount = (float)($_POST['amount']);
        $saveCard = isset($_POST['save_card']) ? 1 : 0;
        
    
    // $result001= $conn->query("select * from saved_cards where user_id='$email';");
    // $cardNo=($result001->fetch_assoc())["card_number"];
    $result001 = $conn->query("SELECT card_number FROM saved_cards WHERE user_id ='$email'");

if (mysqli_num_rows($result001) == 0) {
    $stmt = $conn->prepare("INSERT INTO saved_cards (user_id, card_number, card_expiry, card_cvv) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $email, $cardNumber, $cardExpiry, $cardCVV);
    $stmt->execute();

    // $stmt = $conn->prepare("INSERT INTO payment_records (payment_id, name, email, payment_method, amount_paid, payment_purpose, payment_date, is_paid) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    // $stmt->bind_param("ssssssss", $payment_id, $fname."&nbsp;".$lname, $email, 'card',$amount, 'appointment levy', $date, 1);
    // $stmt->execute();
    $extra = "INSERT INTO payment_records (payment_id, name, email, payment_method, amount_paid, payment_purpose, payment_date, is_paid) VALUES ( '$payment_id', '$fname''$lname', '$email', 'card','$amount', 'appointment levy', '$date', 1)";
    $okay = $conn->query($extra);
    if ($okay){
        $con = 'completed';
                            $update = "UPDATE schedules SET status ='$con' WHERE schedule_id='$scheduleid' AND patient_email = '$email' ";
                            $queryz = mysqli_query($conn, $update);
        echo "<script>alert('Payment successful!'); window.location.href='finance.php';</script>";
    }
} else{
    echo"Error: Card exists!...";
    die();
}
    

    echo "<script>alert('Payment successful!'); window.location.href='appointments.php';</script>";
    echo "<script>
        setTimeout(function() {
            window.location.href = 'finance.php';
        }, 5000);
    </script>";
    exit;}
    $responseData="";
//  // Handle the form submission
// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     $cardNumber = $_POST['card_number'];
//     $cardExpiry = $_POST['card_expiry'];
//     $cardCVV = $_POST['card_cvv'];
//     $email = $_POST['patient_name'];
//     $hos_id = $_POST['patient_id'];
//     $payment_id = $_POST['payment_id'];
//     $amount = (float)($_POST['amount']);
//     $saveCard = isset($_POST['save_card']) ? 1 : 0;

//     // Extract month and year from card expiry
//     list($expiryMonth, $expiryYear) = explode('/', $cardExpiry);

//     // Paystack API endpoint for card verification
//     $verifyUrl = "https://api.paystack.co/charge";
    
//     // Your Paystack API secret key
//     $secretKey = "sk_test_xxx";
    
//     // Card details to send to Paystack
//     $data = [
//         'email' => $email, 
//         'amount' => $amount,
//         'card' => [
//             'number' => $cardNumber,
//             'cvv' => $cardCVV,
//             'expiry_month' => $expiryMonth,
//             'expiry_year' => $expiryYear
//         ]
//     ];
    
//     // Initialize cURL session
//     $ch = curl_init();
//     curl_setopt($ch, CURLOPT_URL, $verifyUrl);
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//     curl_setopt($ch, CURLOPT_POST, 1);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
//     curl_setopt($ch, CURLOPT_HTTPHEADER, [
//         "Authorization: Bearer $secretKey",
//         "Content-Type: application/json"
//     ]);
    
//     // Execute and capture response
//     $response = curl_exec($ch);
//     curl_close($ch);
    
//     // Decode the response
//     $responseData = json_decode($response, true);
    
//     // Check if the verification was successful
//     // if ($responseData['status'] == true) {
//     //     // Proceed to payment logic here
//     //     // For demonstration, assume payment is successful


//         $result001= $conn->query("select * from saved_cards where user_id='$email';");
//         $cardNo=($result001->fetch_assoc())["card_number"];
//         // Save the card details if requested
//         if ($saveCard && $cardNo==0) {
//             $stmt = $conn->prepare("INSERT INTO saved_cards (user_id, card_number, card_expiry, card_cvv) VALUES (?, ?, ?, ?)");
//             $stmt->bind_param("isss", $email, $cardNumber, $cardExpiry, $cardCVV);
//             $stmt->execute();

//             $stmt = $conn->prepare("INSERT INTO payment_records (payment_id, name, email, payment_method, amount_paid, payment_purpose, payment_date, is_paid) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
//             $stmt->bind_param("isssssss", $payment_id, $fname."&nbsp;".$lname, $email, 'card',$amount, 'appointment levy', $date, 1);
//             $stmt->execute();
//         }else{
//             echo"Error: Card exists!...";
//             die();
//         }

//         echo "<script>alert('Payment successful!'); window.location.href='appointments.php';</script>";
//         echo "<script>
//             setTimeout(function() {
//                 window.location.href = 'finance.php';
//             }, 5000);
//         </script>";
//         exit;
//     // } else {
//     //     // If verification fails, show the error message from Paystack
//     //     echo "<script>alert('Verification failed: " . $responseData['message'] . "');</script>";
//     // }
// }
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
    <title>Appointment payment</title>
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
</head>
<body>
<div id="popup1" class="overlay">
     <div class="popup" style="height:600px;margin-top: 20px;">
         <center>
             <br><br><br><br>
             <div class="content" style="overflow-x: auto;">
                 <center>
                     <table border="0">
                         <a class="close" style="position: absolute; top: 20px; right: 30px; transition: all 200ms; font-size: 30px; font-weight: bold; text-decoration: none; color: red;" href="finance.php">&times;</a>
                         <tr>
                             <td colspan="4">
                                 <p class="header-text" style="margin-top:15px; color: #006dd3; font-size:18px;">Proceed to Payment for Your Appointment</p>
                                 
                             </td>
                         </tr>
                         <tr>
                             <form method="POST" action="" id="registrationForm">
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
                                 <label for="pass" class="form-label">Card Number: </label>
                             </td>
                             <td class="label-td" colspan="2">
                                 <label for="pass" class="form-label">CVV: </label>
                             </td>
                         </tr>
                         <tr>
                             <td class="label-td" colspan="2">
                                <input type="text" id="card_number" name="card_number" class="input-text" required>
                             </td>
                             <td class="label-td" colspan="2">
                             <input type="text" id="card_cvv" name="card_cvv" class="input-text" required>
                             </td>
                         </tr>
                         <tr>
                             <td class="label-td" colspan="2">
                                 <label for="pass" class="form-label">Expiry Date (MM/YY): </label>
                             </td>
                             <td class="label-td" colspan="2">
                                <label for="bank_name">Select Bank:</label>
                             </td>
                          
                         </tr>
                         <tr>
                             <td class="label-td" colspan="2">
                                <input type="text" id="card_expiry" name="card_expiry"  class="input-text" required>
                             </td>
                             <td class="label-td" colspan="2">
                                    <select id="bank_name" name="bank_name" class="box"required>
                                        <option value="First Bank">First Bank</option>
                                        <option value="GTBank">GTBank</option>
                                        <option value="Zenith Bank">Zenith Bank</option>
                                        <option value="Access Bank">Access Bank</option>
                                        <!-- Add more banks as needed -->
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
                         <td class="label-td" colspan="2">
                             <label for="save_card">
                                <input type="checkbox" id="save_card" name="save_card"> Save card details for future use
                            </label>
                             </td>
                             <!-- <td class="label-td" colspan="2"></td> -->
                         </tr>
                         <tr>
                             <td>
                                 <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                             </td>
                             <td>
                                 <input type="submit" value="Pay Now" name="submit" class="login-btn btn-primary btn">
                             </td>
                         </tr>
                         </form>
                         
<script>
    document.getElementById('amount').addEventListener('input', function() {
    const amountInput = this.value;
    const paymentIdInput = document.getElementById('payment_id');
    
    // Validate if the input is a valid number
    if (!isNaN(amountInput) && amountInput > 0) {
        // Generate a random payment ID with 5 letters and numbers
        const randomPaymentId = generateRandomId(5); // Generate ID with specified length
        paymentIdInput.value = randomPaymentId; // Set the random payment ID
    } else {
        paymentIdInput.value = ''; // Clear the payment ID if the amount is invalid
    }
});

// Function to generate a random alphanumeric ID
function generateRandomId(length) {
    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    let result = '';
    for (let i = 0; i < length; i++) {
        const randomIndex = Math.floor(Math.random() * characters.length);
        result += characters.charAt(randomIndex);
    }
    return result;
}
</script>

    <script>
        function validateCard() {
            const cardNumber = document.getElementById('card_number').value;
            const cardExpiry = document.getElementById('card_expiry').value;
            const cardCVV = document.getElementById('card_cvv').value;

            // Validate card number (basic Luhn check)
            if (!/^\d{16}$/.test(cardNumber)) {
                alert('Invalid card number. Please enter a 16-digit card number.');
                return false;
            }

            // Validate expiry date
            const today = new Date();
            const [expMonth, expYear] = cardExpiry.split('/').map(Number);
            const expDate = new Date(`20${expYear}-${expMonth}-01`);
            if (expDate < today) {
                alert('Card has expired. Please use a different card.');
                return false;
            }

            // Validate CVV
            if (!/^\d{3,4}$/.test(cardCVV)) {
                alert('Invalid CVV. Please enter a 3 or 4 digit CVV.');
                return false;
            }

            return true;
        }
    </script>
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
</body>
</html>