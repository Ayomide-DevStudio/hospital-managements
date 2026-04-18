<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
    <link rel="stylesheet" href="form-responsive.css">
        <style>
            body{
                background-color: #606060FF;
            }
           
        </style>
    <title> Make payment</title>
    
</head>
<body>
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

   $user_data = check_login($conn);
   if(!isset($user_data)){
     header("location: ../staff_index.php");
     exit;
   }

if ($_POST){
    $drugname = $_POST['drugname'];
    $patient = $_POST['patient'];
    $payment_id  = $_POST['payment_id'];

    //generate patient name
    $gen = "SELECT * FROM generated_ids WHERE patient_id='$patient'";
    $gens = mysqli_query($conn, $gen);
    $see = mysqli_fetch_assoc($gens);
    $first = $see['firstname'];
    $last = $see['lastname'];
        try{

            $pdo = new PDO($dsn,$user,$pass,$options);
                //get price
    $stmt =$pdo -> query ('SELECT name,price FROM drug_inventory');
    $drugs = $stmt->fetchAll();
    //get drug name
    $stmt =$pdo -> query ('SELECT drug_name FROM drugs ');
    $drugToDetectArray = array();
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        $drugToDetectArray[] =$row['drug_name'];
    }

    //initialize total cost
    $totalCost = 0.00;
    //loop through each drugs
    foreach($drugs as $drug){
        //check if drug is in the list to detect
        if (in_array($drug['name'], $drugToDetectArray)){
            // add the price to the total cost
            $totalCost += number_format($drug['price'],2);
           
        }
        
    }
        }
        catch(PDOEXception $e){
           die("Connection failed: " .$e->getMessage());
        }

    // if (isset($_POST['submit'])){
         
    // }
    $total = $totalCost += $drug['price'];


    // echo number_format($drug['price'],2)."<br>";
    // echo $total;

}





// Set the new timezone
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');

$_SESSION["date"]=$date;



echo "Today is <b>".$date."</b>";


mysqli_close($conn);
?>
<!-- <script>
    function printReport(report_title) {
  var start_date = document.getElementById('start_date').value;
  var end_date = document.getElementById('end_date').value;

  var page_content = document.body.innerHTML;

  var print_content = document.getElementById("print_content").innerHTML;

  if(start_date == "" || end_date == "")
    print_content = "<div class='h3 text-center text-primary'>" + report_title + " Report</div><br>" + print_content;
  else
    print_content = "<div class='h3 text-center text-primary'>" + report_title + " Report Between " + start_date + " and " + end_date + "</div><br><br>" + print_content;

  document.body.innerHTML = print_content;
  window.print();
  document.body.innerHTML = page_content;
}
</script> -->

<!-- <div class="col-md-12 text-center">
            <button class="btn btn-primary" onclick="printReport('Sales');">Print</button>
          </div> -->
    <center>
    <div class="container">
        <table border="0">
        <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: red;" href="welcome_pharmacist.php">&times;</a>
            <tr>
                <td colspan="4">
                    <p class="header-text" style="margin-top:15px;color: #006dd3;">Make payment</p>
                    <!-- <p class="sub-text">Admin Login</p> -->
                </td>
            </tr>
            <tr>
                <form action="paid.php" method="POST" >
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Patient Name: </label>
                </td>
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Patient Id: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input  type="text"   value="<?php echo htmlspecialchars($first).'&nbsp;'. ($last) ;?>" name="patient_name" class="input-text" readonly required>
                </td>
                <td class="label-td">
                    
                    <input type="text" value="<?php echo htmlspecialchars($patient) ;?>" name="patient_id"  class="input-text"  readonly required>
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
                    <input type="text" name="drug"  value="<?php echo htmlspecialchars($drugname) ;?>" class="input-text"  readonly required>
                </td>
                <td class="label-td" colspan="2">
                    <select type="text" name="payment_type" class="input-text"  required>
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
                    <input type="text" name="amount" class="input-text"  value="<?php echo htmlspecialchars ($total) ;?>" readonly  required>
                </td>
                <td class="label-td" colspan="2">
                    <input type="text" name="payment_id" class="input-text" value="<?php echo htmlspecialchars($payment_id) ;?>" readonly  required>
                </td>
            </tr>
            <!-- <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Card Number: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="card_number" pattern="[0-9]{13,16}" class="input-text"  required>
                </td>
            </tr> -->
            <!-- <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Expiry Date: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="date" name="expiry"  class="input-text"  required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">CVV: </label>
                </td>
            </tr> -->
            <!-- <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="cvv" pattern="[0-9]{2,4}" class="input-text"  required>
                </td>
            </tr> -->
       
            <tr>
                <td class="label-td" colspan="2">
                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" value="Make payment" name="submit" class="login-btn btn-primary btn">
                </td>

            </tr>
            
                    </form>
                    
            </tr>
            
                
            
        </table>
        <?php if (isset($msg)) { echo $msg; } ?>
        
    </div>
</center>

</body>
</html>