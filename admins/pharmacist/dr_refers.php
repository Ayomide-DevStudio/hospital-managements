<?php
session_start();
sleep(2);

//to display pass
require_once("connection.php");
include("functions.php");
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

        // //function to generate payment id
        // function generatePaymentId(){
        //     $characters = '0123456789AbCdEfGhIjKlMnOpQrStUvWxYz';
        //     $length = 5;
        //     $randomString='';
        //     for($i=0;$i<$length;$i++){
        //         $randomString .= $characters[rand(0,strlen($characters) - 1)];
        //     }
        //     return $randomString;
        //     //generate id
           
        // }


$searchid = "";

if ($_POST){

    $searchid = test_input( $_POST['searchid']);


if ( empty($searchid)){
    echo "Field empty!";
}
date_default_timezone_set('Asia/Kolkata');
        
$today = date('Y-m-d');
//echo $today;


    //   && DATE(date) = '$today'
$select = "SELECT drug_name, drug_dosage,drug_frequency,drug_duration,notes,patient_id,docname,date FROM drugs WHERE patient_id = '$searchid' ";
$q_select = $conn -> query($select);

if ((mysqli_num_rows($q_select) > 0)){

 //hence display the result
 echo'
 <div id="popup1" class="overlay">
     <div class="popup"style=" height:185px;">
         <center>
             <h2>Record(s) found!</h2>
             <a class="close" href="dr_refers.php">&times;</a>
             <div class="content">
                 <div style="overflow-x:auto;">
                     <table class="sub-table scrolldown" style="width: 100%;" border ="1">
                         <thead>
                             <tr>
                                 <th>Drug Name</th>
                                 <th>Patient ID</th>
                                 <th>Referred by</th>
                                 <th>Action</th>
                             </tr>
                             </thead>
                             <tbody>';
                             

         while ($paste = mysqli_fetch_assoc($q_select)) {
         $drugname = $paste['drug_name'];
         $drugdosage = $paste['drug_dosage'];
         $drugfrequency = $paste['drug_frequency'];
         $drugduration = $paste['drug_duration'];
         $notes = $paste['notes'];
         $patient = $paste['patient_id'];
         $doc = $paste['docname'];
         $paymentID = generatePaymentId();
             echo '  <tr>
                <form method="POST" action="payment.php">
                         <th>'.$drugname.'<br></th>
                         <input type="hidden" name="drugname" value="'.$drugname.'">
                         <th>'.$patient.'</th>
                         <input type="hidden" name="patient" value="'.$patient.'">
                         <input type="hidden" name="payment_id" value="'.$paymentID.'">
                         <th>Dr '.$doc.'</th>
                         <td>
                         
                               <button name="proceed"><a  style="border: none;cursor: pointer; text-decoration:none;margin-bottom:35px;font-size:18px; font-family: fantansy;color: #006dd3;">Proceed for payment</a> </button>
                               </td>
                </form>
                     </tr>';
         }
                   
 
        //endwhile;
 echo '
 </tbody>
</table>
</div>
</div>
</center>
</div>
</div>';

           
        } else{
            $msg =  '<center><b><p style="font-family: roboto;font-size:28px;color: red;>incorrect patient ID!No result found for "'.$searchid.'"</p></b></center>';
            
           }
      
    


}




?>


    <!-- <style>
         @media screen and (max-width: 600px) {
             .login {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }
      
    </style> -->
    
    
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="hospitals">
    <meta name="author" content="Ayomide John">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
        
    <title>Doctor refer's</title>
  <style>
    .container, .header-text, .input-text, .login-btn, .label-td, .close, body {
        transition: all 3.02s ease-in-out;
    }
    html {
        scroll-behavior: smooth;
    }
  </style>
</head>
<body style="margin-top: 100px;">
<center>
    <div class="container">
    
    <a class="close" style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;" href="welcome_pharmacist.php">&times;</a>
   
        <!-- <table border="0"> -->
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Referral's</p>
                    <p class="sub-text">For only Admin (RESTRICTED)</p>
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
                <label for="searchname">Enter Patient's ID</label>
            </tr>
            <tr>
                <div style="width: 50%;">
                <td class="label-td">
                <input type="text" class="input-text"  name="searchid" id="searchname" value="MTU0000-00-00000">
                </td>
        
            <tr>
                    <!-- <td>
                        <select name = "search_type"  class="input-text">
                            <option value="name">Patient Name</option>
                            <option value="email"> Patient Email</option>
                        </select>
                    </td> -->
                    </div>
                <td>
                    <input type="reset" value="Reset" style="width:100px; margin-right: 1px!important;" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input value="Search" name="search"  style="width:100px;" type="submit" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
          

                    </form>
                    <td>
                        <? if (isset($msg)){echo $msg;}?>
                    </td>
            </tr>
       
        </table>

    </div>
</center>





</div>
</body>
</html>