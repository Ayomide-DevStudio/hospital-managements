<?php
session_start();
sleep(2);

//to display pass
require_once("connection.php");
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
$searchname = "";

if (isset($_POST['search'])){

    $searchname = test_input( $_POST['searchname']);


if (strlen($searchname) < 4){
    echo "<center><h4 style='color: red;'>search term can't be less than 4 words</h4></center>";
}else{



$search = "SELECT * FROM generated_ids WHERE firstname LIKE '%$searchname%' || lastname LIKE '%$searchname%'|| email LIKE '%$searchname%' limit 1 ";

$result = mysqli_query($conn, $search);

if ($result && mysqli_num_rows($result) > 0 ) {

    $rows = mysqli_fetch_assoc($result);

        if (!isset($_POST['search'])){
            echo "<center><h4 '>No request yet!</h4></center>";
            
        } else{
            $_SESSION['patient_id'] = $rows['patient_id'];
            echo " <a href='referral.php'><center><h4 '>Click continue</a></h4></center>";
        }
      
    

} else {
    echo "No result found!";
}
}

}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="hospitals">
    <meta name="author" content="Ayomide John">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
        
    <title>Patient Name Search</title>
  
</head>
<body style="margin-top: 170px;">
<center>
    <div class="container">
    
    <a class="close" style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;"  href="welcome_doctor.php">&times;</a>
   
        <!-- <table border="0"> -->
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Patient Name Search</p>
                    <!-- <p class="sub-text">For only Admin (RESTRICTED)</p> -->
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
               
            </tr>
            <tr>
                <label for="searchname">Enter Patient's name</label>
            </tr>
            <tr>
                <div style="width: 50%;">
                <td class="label-td">
                <input type="text" name="searchname" id="searchname" placeholder="Enter your patient name to refer for drugs" class="input-text" required>
                </td>
        
            <tr>
              
                    </div>
                <td>
                    <input type="reset" value="Reset" style="width:100px; margin-right: 1px!important;" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input value="Search" name="search"  style="width:100px;" type="submit" value="View" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
          

                    </form>
       
            </tr>
       
        </table>

    </div>
</center>





</div>
</body>
</html>