<?php
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}



// to check if user logged in
function check_login($conn)  {
    if (isset($_SESSION['staff_id'] )){
         //$emails = $_SESSION['email'];
         $staff_id = $_SESSION['staff_id'];
        
        $query = "SELECT * FROM staff_ids ";
    
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0 ){
            
            $rows= mysqli_fetch_assoc($result);
           
            ($_SESSION['staff_name'] = $rows['name']);
            ($_SESSION['email'] = $rows['email']);
            ($_SESSION['staff_id'] = $rows['staff_id']);
            ($_SESSION['roles'] = $rows['designation']);

            return $rows;
        }
    } 
}
     //function to generate payment id
     function generatePaymentId(){
        $characters = '0123456789AbCdEfGhIjKlMnOpQrStUvWxYz';
        $length = 5;
        $randomString='';
        for($i=0;$i<$length;$i++){
            $randomString .= $characters[rand(0,strlen($characters) - 1)];
        }
        return $randomString;
        //generate id
       
    }
    $paymentID = generatePaymentId();
?>