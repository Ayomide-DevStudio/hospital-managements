<?php
session_start();
sleep(2);


//to display patient id
require_once("connection.php");
include("functions.php");
  //check if the user is logged in with the right credentials
  if ((!isset($_SESSION['is_logged_in_patient'])) && ($_SESSION['is_logged_in_patient'] !== TRUE) && (!isset($_SESSION['fname'])) && (!isset($_SESSION['lname']))) {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$fname = $_SESSION['fname'];
$lname = $_SESSION['lname']; 
$email = $_SESSION['is_logged_in_patient'];

$patient = "";

if (isset($_POST['submit'])){

    $patient = test_input( $_POST['patient']);

    $searchpatient = $conn->real_escape_string($patient);

$search = "SELECT * FROM generated_ids WHERE email = '$email' ";

$result = mysqli_query($conn, $search);


if ($result && mysqli_num_rows($result) > 0 ) {

    $rows = mysqli_fetch_assoc($result);

    echo '
    <div id="popup1" class="overlay">
    <div class="popup">
    <center>
    
        <h2>Your Hospital Id</h2>
        <a class="close" href="generate_id.php">&times;</a>
        <div class="content">';
       echo "FIRSTNAME:<b>" .$rows["firstname"]."</b><br>";
       echo "LASTNAME:<b> " . $rows["lastname"]."</b><br>";
       echo "YOUR ID: <b>"  .$rows["patient_id"]."</b><br>";
      echo'  </div>
       
        

        </div>
     
    </center>
</div>
</div>';
          // display the patinet id
    // echo "<br><br>";
    // echo "" ..   "<br>";
    // echo " " ..   "<br>";
    // echo "" . ;
    

} else {
    echo '
    <div id="popup1" class="overlay">
    <div class="popup">
    <center>
    
        No result found!;

        </div>
        </div>
     
    </center>
</div>
</div>';
    
}
}







?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="hospitals">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="400">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
    <title>View Your Hos. Id</title>
    <style>
         @media screen and (max-width: 600px) {
             .login {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }
      
    </style>
    <script>
            setTimeout(function() {
                window.location.href = 'generate_id.php';
            }, 20000);
</script>
</head>
<body >
    
  <div class="login">
    <form method="POST" style="margin-top: 40px;" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" >
        <center>
    <h2> Generated Patient's Id</h2>
        <!-- <label for="searchpatient">Enter patient's name</label> -->
        <input type="hidden" name="patient" value="" id="searchpatient" placeholder="Enter patient's name"required>
        <button class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;" name="submit">View</button>
    </form>
        </center>
    <!-- <br><br><br><a href="register_staff.php">&times;</a><br><br><br> -->
  </div>
</body>
</html>