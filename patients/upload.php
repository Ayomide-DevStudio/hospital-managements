<?php
session_start();
sleep(2);


//to display patient id
require_once("connection.php");
include("functions.php");

$patient = "";

if (isset($_POST['submit'])){

    $patient = test_input( $_POST['patient']);

    $searchpatient = $conn->real_escape_string($patient);

$search = "SELECT * FROM generated_id WHERE firstname LIKE '%$searchpatient%' OR middlename LIKE '%$searchpatient%' OR lastname LIKE '%$searchpatient%' ";

$result = mysqli_query($conn, $search);


if ($result && mysqli_num_rows($result) > 0 ) {

    $rows = mysqli_fetch_assoc($result);

    
          // display the patinet id
    echo "<br><br>";
    echo "FIRSTNAME: " .$rows['firstname'].   "<br>";
    echo "LASTNAME: " .$rows['lastname'].   "<br>";
    echo "PATIENT'S ID: " .$rows['patient_id'] ;
    

} else {
    echo "No result found!";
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
    <link rel="stylesheet" href="stylesheet.css">
    <title>Staff Search</title>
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
    <h2>Search for Generated Patient's Id</h2>
        <label for="searchpatient">Enter patient's name</label>
        <input type="text" name="patient" id="searchpatient" placeholder="Enter patient's name"required>
        <button name="submit">Search</button>
    </form>
    <!-- <br><br><br><a href="register_staff.php">&times;</a><br><br><br> -->
  </div>
</body>
</html>