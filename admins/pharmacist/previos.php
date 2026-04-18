<?php 
session_start();
include ("functions.php");
include ("connection.php");

// $user_data = check_login($conn);
    //check if the user is logged in with the right credentials
    if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
        // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }
   // $name = $_SESSION['staff_name'];
   $name = $_SESSION['real_name'];
// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');

$_SESSION["date"]=$date;



//echo "Today is <b>".$date."</b>";




if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit'])){
    $id = $_POST['payment_id'];
    $pname  = $_POST['patient_name'];
    $pId  = $_POST['patient_id'];
    $payment_drug  = $_POST['drug'];
    $payment_type  = $_POST['payment_type'];
    $amount  = (float)$_POST['amount'];

    $save = "INSERT INTO receipts (patient_name,patient_id,payment_id,payment_purpose,payment_method,amount_paid,date) VALUES('$pname','$pId','$id','$payment_drug','$payment_type','$amount','$date')";
    $saved = $conn -> query($save);
    
    $extra = "INSERT INTO `payment_records`(`payment_id`, `name`, `email`, `payment_method`, `amount_paid`, `payment_purpose`, `payment_date`, `is_paid`) VALUES (' $id','$pname','$pId',' $payment_type',' $amount','$payment_drug','$date',1)";
    $okay = $conn->query($extra);


    if ($saved && $okay) {
        echo'           
          <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                    <br>
                    <img style="width: 90px;height: 95px;"src="img/confirm.png">
                        <h2>Payment was successful.</h2>
                        <a class="close" href="dr_refers.php">&times;</a>
                        <div class="content">
                       <p class="output"> Your Payment Id is '.$id.'.</p>
                        </div>
                        <div style="display: flex;justify-content: center;">
                        
                        <button  onclick="printReceipt()" class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;Print&nbsp;&nbsp;</font></button>
                        <br><br>
                        </div>
                    </center>
            </div>
            </div>';
        } else {
            echo "Error: " . mysqli_error($conn);
        }


        //snippet to print
$withdraw = "SELECT * FROM receipts WHERE payment_id='$id'";
$query = mysqli_query($conn, $withdraw);
if (mysqli_num_rows($query) == 1){
   
   
    $html="
        <html>
            <head>
                <title>Receipt</title>
                <style>
                    body{
                        font-family: Arial, sans-serif;
                    }
                    .receipt{
                        width: 300px;
                        margin:auto;
                        text-align:center;
                        border: 1px solid;
                        padding: 10px;
                    }
                    .receipt-header{
                        font-size: 20px;
                        margin-bottom: 10px;
                    }
                    .receipt-item{
                        margin-bottom: 5px;
                    }
                </style>
            </head>
            <body>
                <div class='receipt'>
                    <div class='receipt-header'>Receipt</div>
                        <div>Payment Id:</div>
                        <div>Name:</div>
                        <div>Hos.Id:</div>
                        <div><strong>Payment Purpose:</strong></div>
                        <div>Payment Method:</div>
                        <div><strong>Amount:</strong></div>
                        <div>Date:</div>
                        <div>Time:</div>
                </div>
            </body>
        
    ";
    while( $rows = mysqli_fetch_assoc($query)){
        $id = $rows['payment_id'];
        $pname  = $rows['patient_name'];
        $pId  = $rows['patient_id'];
        $payment_drug  = $rows['drug'];
        $amount  = $rows['amount'];
        $payment_type  = $row['payment_type'];
        $date  = date($rows['date']); 
        $time  = time($rows['time']); 
        
        
                $html.="
                    <div class='receipt-item'>
                        <div>$id</div>
                        <div>$pname</div>
                        <div>$pId</div>
                        <div>$payment_drug</div>
                        <div>$payment_type</div>
                        <div>$amount</div>
                        <div>$date</div>
                        <div>$time</div>
                ";
    }
}


}

echo $html;


?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
        <style>
            body{
                background-color: #606060FF;
            }
           .output{
            color:  #0A76D8;
            font-family: fantansy;
            font-size: 16px;
            font-weight: bold;
           }
        </style>
    <title>Paid</title>
    <script>
        function printReceipt(){
            var xhr = new XMLHttpRequest();
            xhr.open('GET','paid.php',true);
            xhr.onreadystatechange = function (){
                if (xhr.readyState == 4 && xhr.status == 200){
                    var receiptHtml = xhr.responseText;
                    var printWindow = window.open('','_blank');
                    printWindow.document.open();
                    printWindow.document.write(receiptHtml);
                    printWindow.document.close();
                    printWindow.print();
                }
            };
            xhr.send();
        }
    </script>
</head>
<body>
</body>
<?php 
session_start();
include ("functions.php");
include ("connection.php");

// Check if the user is logged in with the right credentials
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

// Retrieve staff name
$name = $_SESSION['real_name'];

// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');
$_SESSION["date"] = $date;

$html = ''; // Initialize $html variable

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit'])) {
    $id = $_POST['payment_id'];
    $pname = $_POST['patient_name'];
    $pId = $_POST['patient_id'];
    $payment_drug = $_POST['drug'];
    $payment_type = $_POST['payment_type'];
    $amount = (float)$_POST['amount'];

    // Insert data into receipts
    $save = "INSERT INTO receipts (patient_name, patient_id, payment_id, payment_purpose, payment_method, amount_paid, date) VALUES ('$pname', '$pId', '$id', '$payment_drug', '$payment_type', '$amount', '$date')";
    $saved = $conn->query($save);
    
    // Insert data into payment_records
    $extra = "INSERT INTO payment_records (payment_id, name, email, payment_method, amount_paid, payment_purpose, payment_date, is_paid) VALUES ('$id', '$pname', '$pId', '$payment_type', '$amount', '$payment_drug', '$date', 1)";
    $okay = $conn->query($extra);

    if ($saved && $okay) {
        // Prepare HTML content for receipt
        $html = "
        <div class='receipt'>
            <div class='receipt-header'>Receipt</div>
            <div class='receipt-item'>Payment Id: $id</div>
            <div class='receipt-item'>Name: $pname</div>
            <div class='receipt-item'>Hos.Id: $pId</div>
            <div class='receipt-item'><strong>Payment Purpose:</strong> $payment_drug</div>
            <div class='receipt-item'>Payment Method: $payment_type</div>
            <div class='receipt-item'><strong>Amount:</strong> $amount</div>
            <div class='receipt-item'>Date: $date</div>
            <div class='receipt-item'>Time: " . date('H:i:s') . "</div>
        </div>";

        // Show success popup with the receipt
        echo "
          <div id='popup1' class='overlay'>
            <div class='popup'>
              <center>
                <br>
                <img style='width: 90px; height: 95px;' src='img/confirm.png'>
                <h2>Payment was successful.</h2>
                <a class='close' href='dr_refers.php'>&times;</a>
                <div class='content'>
                  <p class='output'> Your Payment Id is " . $id . ".</p>
                  <div class='receipt-content'>
                    $html
                  </div>
                </div>
                <div style='display: flex; justify-content: center;'>
                  <button onclick='printReceipt()' class='btn-primary btn' style='margin:10px; padding:10px;'>
                    <font class='tn-in-text'>&nbsp;&nbsp;Print&nbsp;&nbsp;</font>
                  </button>
                  <br><br>
                </div>
              </center>
            </div>
          </div>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
    <style>
        body {
            background-color: #606060FF;
        }
        .output {
            color: #0A76D8;
            font-family: fantasy;
            font-size: 16px;
            font-weight: bold;
        }
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .popup {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 300px;
            text-align: center;
        }
        .close {
            cursor: pointer;
            color: red;
            font-size: 20px;
            position: absolute;
            right: 15px;
            top: 10px;
        }
        .receipt {
            margin-top: 15px;
        }
        .receipt-header {
            font-size: 20px;
            margin-bottom: 10px;
        }
        .receipt-item {
            margin-bottom: 5px;
        }
    </style>
    <title>Paid</title>
    <script>
        function printReceipt() {
            var popupContent = document.querySelector('.receipt-content').innerHTML;
            var printWindow = window.open('', '_blank');
            printWindow.document.open();
            printWindow.document.write('<html><head><title>Receipt</title><style>body { font-family: Arial, sans-serif; }</style></head><body>' + popupContent + '</body></html>');
            printWindow.document.close();
            printWindow.print();
        }

        // Close the popup when the user clicks on the close button
        window.onload = function() {
            var closeButton = document.querySelector('.close');
            if (closeButton) {
                closeButton.addEventListener('click', function() {
                    document.getElementById('popup1').style.display = 'none';
                });
            }
        };
    </script>
</head>
<body>
</body>
</html>

<!-- lastest -->
<?php 
session_start();
include ("functions.php");
include ("connection.php");

// Check if the user is logged in with the right credentials
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

// Retrieve staff name
$name = $_SESSION['real_name'];

// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');
$_SESSION["date"] = $date;

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit'])) {
    $id = $_POST['payment_id'];
    $pname = $_POST['patient_name'];
    $pId = $_POST['patient_id'];
    $payment_drug = $_POST['drug'];
    $payment_type = $_POST['payment_type'];
    $amount = (float)$_POST['amount'];

    // Insert data into receipts
    $save = "INSERT INTO receipts (patient_name, patient_id, payment_id, payment_purpose, payment_method, amount_paid, date) VALUES ('$pname', '$pId', '$id', '$payment_drug', '$payment_type', '$amount', '$date')";
    $saved = $conn->query($save);
    
    // Insert data into payment_records
    $extra = "INSERT INTO payment_records (payment_id, name, email, payment_method, amount_paid, payment_purpose, payment_date, is_paid) VALUES ('$id', '$pname', '$pId', '$payment_type', '$amount', '$payment_drug', '$date', 1)";
    $okay = $conn->query($extra);

    if ($saved && $okay) {
        echo '           
          <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                    <br>
                    <img style="width: 90px;height: 95px;" src="img/confirm.png">
                        <h2>Payment was successful.</h2>
                        <a class="close" href="dr_refers.php">&times;</a>
                        <div class="content">
                       <p class="output"> Your Payment Id is ' . $id . '.</p>
                         <div class="receipt-content">
                            $html
                        </div>
                        </div>
                        <div style="display: flex;justify-content: center;">
                        
                        <button onclick="printReceipt()" class="btn-primary btn" style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;Print&nbsp;&nbsp;</font></button>
                        <br><br>
                        </div>
                    </center>
            </div>
            </div>';
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    // Snippet to print
    $withdraw = "SELECT * FROM receipts WHERE payment_id='$id'";
    $query = mysqli_query($conn, $withdraw);
    
    // Check if a record was found
    if (mysqli_num_rows($query) == 1) {
        $html = "
        <html>
            <head>
                <title>Receipt</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                    }
                    .receipt {
                        width: 300px;
                        margin: auto;
                        text-align: center;
                        border: 1px solid;
                        padding: 10px;
                    }
                    .receipt-header {
                        font-size: 20px;
                        margin-bottom: 10px;
                    }
                    .receipt-item {
                        margin-bottom: 5px;
                    }
                </style>
            </head>
            <body>
                <div class='receipt'>
                    <div class='receipt-header'>Receipt</div>
                    <div class='receipt-item'>Payment Id: $id</div>
                    <div class='receipt-item'>Name: $pname</div>
                    <div class='receipt-item'>Hos.Id: $pId</div>
                    <div class='receipt-item'><strong>Payment Purpose:</strong> $payment_drug</div>
                    <div class='receipt-item'>Payment Method: $payment_type</div>
                    <div class='receipt-item'><strong>Amount:</strong> $amount</div>
                    <div class='receipt-item'>Date: $date</div>
                    <div class='receipt-item'>Time: " . date('H:i:s') . "</div>
                </div>
            </body>
        </html>";
    } else {
        // Handle case where no records are found
        $html = "<p>No records found for Payment ID: $id</p>";
    }
}

echo isset($html) ? $html : ''; // Ensure $html is echoed only if it was set

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
    <style>
        body {
            background-color: #606060FF;
        }
        .output {
            color: #0A76D8;
            font-family: fantasy;
            font-size: 16px;
            font-weight: bold;
        }
    </style>
    <title>Paid</title>
    <script>
        function printReceipt() {
            var xhr = new XMLHttpRequest();
            xhr.open('GET', 'paid.php', true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    var receiptHtml = xhr.responseText;
                    var printWindow = window.open('', '_blank');
                    printWindow.document.open();
                    printWindow.document.write(receiptHtml);
                    printWindow.document.close();
                    printWindow.print();
                }
            };
            xhr.send();
        }
    </script>
</head>
<body>
</body>
</html>