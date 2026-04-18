<?php 
include_once("connection.php");
include_once("functions.php");
sleep(2);
$user_data = check_login($conn);
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Nurse') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$dob = $fname = $mname = $lname = $email = "";

//check if the patient has been registered first
$check = "SELECT * FROM profile_uploads WHERE email = '$email' limit 1";
$query_check = mysqli_query($conn, $check);

if (mysqli_num_rows($query_check) > 0){
    $seen = mysqli_fetch_assoc($query_check);
    if($fname !== $seen['name']){
        echo "Patient not registered yet!";
    }

} else {
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $dob = test_input($_POST['dob']);
        $fname = test_input($_POST['fname']);
        $mname = test_input($_POST['mname']);
        $lname = test_input($_POST['lname']);
        $email = test_input($_POST['email']);
        
        if (!filter_var($email,FILTER_VALIDATE_EMAIL)){
            echo "Invalid email format";
            $email = filter_var($email,FILTER_SANITIZE_EMAIL);
        }
        if (empty($dob) && empty($fname) && is_numeric($fname) && empty($mname) && is_numeric($mname) && empty($lname) && is_numeric($lname)){
            echo "Error....Couldn't insert data!";
        }
        $spot = "SELECT patient_id from generated_id ORDER BY patient_id DESC LIMIT 1";
        $respot = mysqli_query($conn, $spot);
        
    
    
        if (mysqli_num_rows($respot) > 0){
            $generated = mysqli_fetch_assoc($respot);
            $last_id = $generated['patient_id'];
    
            //extract the numeric part from the previous generated id
            $numeric_part = (int)substr($last_id, 4);
            //increment 
            $new_numeric_part = $numeric_part+1;
            //generate the new patient id
            $patient_id = "MTU".$dob. str_pad($new_numeric_part,3, "0", STR_PAD_LEFT);
            // //check if id exist already
            if ($email == $generated['email'] ){
                echo "Patient with this name already exit";
                
            }
        } else {
            //if no previous record 
            $patient_id = "MTU.$dob 0001";
        }
        //to insert into db
        $sql = "INSERT INTO generated_id(patient_id,firstname,middlename,lastname,email,dob) VALUES('$patient_id','$fname','$mname','$lname','$email','$dob')";
        $query = mysqli_query($conn, $sql);
    
        if (isset($query)){
            echo "Patient Id for $email: $patient_id";
        }
    }
}




echo " <script>
setTimeout(function() {
    window.location.href = 'generate_id.php';
}, 8000);
</script>";

// function get_next_sequential_number($conn) {
//     $sql = "SELECT current_id FROM patient_id_counter FOR UPDATE";
//     $result = mysqli_query($conn,$sql);

//     if ($result){
//         mysqli_num_rows($result);
//         $row = mysqli_fetch_assoc($result);
//         $current_id = intval($row['current_id']);

//         //increment
//         $new_id = $current_id + 1;
//         $update_sql = "UPDATE patient_id_counter SET current_id = '$new_id'";
//         mysqli_query($conn, $update_sql);
        
//         return $new_id;
//     } else{
//         die("Error getting sequential number:" .mysqli_error($conn));
//     }
// }

//         function generate_patient_id($conn, $admission_date, $hospital_code){
//             //get last two didgits of the year from the admission date
//             $year_suffix = substr(date("Y", strtotime('$admission_date')), -2);

//             //Get a sequential number
//             $sq_number = get_next_sequential_number($conn);

//             //padd number
//             $padded_number = str_pad($sq_number, 4, "0", STR_PAD_LEFT);

//             //combine the part to create the patient id
//             $patient_id = $hospital_code . $year_suffix . $padded_number;
//             return $patient_id;
//         }

//         if (isset($_POST['generate'])){
//             $admission_date = $_POST['admission_date'];
//             $hospital_code = $_POST['hospital_code'];
//             $fname = $_POST['fname'];

//              //call the function to generate the patient id
//             $patient_id = generate_patient_id($conn, $admission_date, $hospital_code);

//             $save = "INSERT INTO generated_id(patient_id,fullname) VALUES('$patient_id','$fname')";
//             if (mysqli_query($conn, $save)){
//                 echo "<script>
//                     document.getElementById('patient-id-display').innerHTML = 'Generated Patient Id: <strong>".$patient_id."</strong>';
//                 </script>";
//             } else {
//                 echo "Error:" .$save."<br>".mysqli_error($conn);
//             }


//         }
        // $admission_date = date('Y-m-d');
        // $hospital_code = "MTU";

       
        //save the patient id to database
        // $sql = "INSERT INTO generated_id()"
        mysqli_close($conn);

?>


