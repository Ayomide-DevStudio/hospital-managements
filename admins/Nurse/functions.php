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
        // $name = $_SESSION['name'];
        //  $email = $_SESSION['email'];
         $staff_id = $_SESSION['staff_id'];
        
        $query = "SELECT * FROM staffs_db WHERE staff_id = '$staff_id' ";
    
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0 ){
            
            $rows= mysqli_fetch_assoc($result);
            return $rows;
            ($_SESSION['name'] = $rows['name']);
        }
    } 
}


?>