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

//insert into db

$name = $age = $gender = $address = $admission_date = "";

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = test_input($_POST['name']);
    $age = test_input($_POST['age']);
    $gender = test_input($_POST['gender']);
    $address = test_input($_POST['address']);
    $admission_date = test_input($_POST['admission_date']);
    
    if (!preg_match("/^[a-zA-Z]*$/", $name)){
        if (!empty($name) && !empty($age) && !empty($admission_date) && !is_numeric($name)){
            
                $sql = "INSERT INTO hospital(name, age, gender, address, admission_date) VALUES('$name', '$age', '$gender', '$address', '$admission_date')";
    
                $query = mysqli_query($conn, $sql);

                

                //redirect to index
                header("LOCATION: welcome_nurse.php");
                die;
    
    
    
        } else{
            echo 'field cannot be empty!';
        }
    
    } else {
   echo 'invalid name format';
    }
    

}












mysqli_close($conn);

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <script>
        function myFunction() {
            alert ("Info has been submitted!");
        }
    </script>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Patient</title>
    <link rel="stylesheet" href="stylesheet.css">
    
</head>
<body>
    <h2>Add Patient</h2>
    <a href="welcome_nurse.php">&times;</a>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <label for="name">Name</label>
        <input type ="text" id="name" name ="name" required>

        <label for="age">Age</label>
        <input type ="number" id="age" name ="age" required>

        <label for="gender">Gender</label>
       <select name="gender" id="gender">
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>

        <label for="address">Address</label>
        <textarea name="address" id="address"></textarea>

        <label for="admission_date">Admission date</label>
        <input type ="date" name ="admission_date" id="admission_date" required>

        <button name="submit" onclick="myFunction()">Add patient</button>
    </form>
  
</body>
</html>