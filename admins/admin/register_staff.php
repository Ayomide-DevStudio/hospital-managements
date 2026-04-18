<?php 
session_start();
include("connection.php");
include("functions.php");
sleep(2);

$user_data = check_login($conn);
if (!isset($_SESSION['fname']) && $_SESSION['email'] !== TRUE || !isset($_SESSION['staff_id']) || $_SESSION['lname']!== 'Admin') {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}



$staff_id = $staff_name = $staff_email = "";

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $staff_id = test_input($_POST['staff_id']);
    $staff_name = test_input($_POST['staff_name']);
    $staff_email = test_input($_POST['staff_email']);
            //validation bere ni kerere!
        if (empty($staff_id) && empty($staff_name) && empty($staff_email)) {
            echo "Field is empty!";
        }


        $staff_email = filter_var($staff_email, FILTER_SANITIZE_EMAIL);
        if (!filter_var($staff_email, FILTER_VALIDATE_EMAIL)) {
            echo "Invalid email!";
        }

        if (is_numeric($staff_name) && is_numeric($staff_email)){
            echo "Cannot be numeric!";
        }
        //check if the staff id is valid
        $check_id = "SELECT * FROM staff_ids WHERE staff_id = '$staff_id' AND name = '$staff_name' AND email = '$staff_email' ";
        $query_check_id= mysqli_query($conn, $check_id);
        $result = mysqli_num_rows($query_check_id);
        if ($result ==  0){
            echo "<center><h2><i>".$staff_id ."---". $staff_name. " doesnot exist OR is incorrect!</i></h2></center>";
        }
       
  //check if staff has id already

        if ($query_check_id && mysqli_fetch_assoc($query_check_id) == TRUE && (mysqli_num_rows($query_check_id) > 0)) {
            $rows = mysqli_fetch_assoc($query_check_id);

          
           
             //generate a random password for user

        function generaterandompassword($length = 10) {
            $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*_';
            
            $password = '';
            $charLength = strlen($characters);

            for ($i = 0; $i < $length; $i++){
                $password .= $characters[rand(0, $charLength -1)];
            }

            return $password;
        }
        //generate a random password
        $randompassword = generaterandompassword();

        //save the random password in session
        $_SESSION['random_password'] = $randompassword;

        //only one staff per registration
        $sqli = "SELECT * FROM staffs_db WHERE name = '$staff_name' || staff_id = '$staff_id' ";
        $queryli = mysqli_query($conn, $sqli);
        if ($queryli && mysqli_num_rows($queryli) == 1){
                echo "<center><b><h2>Staff already exist!</h2></b></center>";
        }else{
            $sql = "INSERT INTO staffs_db (staff_id, name, email, first_login, password) VALUES('$staff_id', '$staff_name', '$staff_email', 1, '$randompassword') ";

            $query = mysqli_query($conn, $sql);
    
            if ($query){
                header("LOCATION: success.php?type=registered");
                die;
                
            } else{
                echo "An error occured couldnt process request";
            }
                
            } 
        }

   


       

}

   



//&OfICmVqZT for grace
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="hospitals">
    <meta name="author" content="Ayomide John">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href=../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
        
    <title>Staff registration</title>
  
</head>
<body>


<div id="popup1" class="overlay">
    <div class="popup">
        <a class="close" href="edit.php">&times;</a>
        <div class="content">
        <!-- <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0"> -->
            <h2 style="margin-left: 35%!important; padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">Add New Staff</h2>
            <form method="POST" class="add-new-form">
                <label for="name" class="form-label">Staff Name:</label>
                <input type="text" name="staff_name" class="input-text" placeholder="Staff Name" style="padding-left: 5%!important;" required><br>
                
                <label for="email" class="form-label">Staff Email:</label>
                <input type="email" name="staff_email" class="input-text" placeholder="Email Address" style="padding-left: 5%!important;" required><br>
                
                <label for="staff_id" class="form-label">Staff ID:</label>
                <input type="text" name="staff_id" class="input-text" placeholder="Staff ID" value="MTU06VX000" style="padding-left: 5%!important;" required><br>
                
                <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                <input type="submit" value="Add" class="login-btn btn-primary btn">
            </form>
      
           <div style="margin-left: 25%;">
                                <a href="viewpass.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;Click to view and copy your temporary<br>password&nbsp;&nbsp;</font></button></a>
                            
                                <a href="checkactive.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;Click to view if staff account is active&nbsp;&nbsp;</font></button></a>
            </div>
            </table>               
        </div>
        
      
    </div>
</div>

</body>
</html>