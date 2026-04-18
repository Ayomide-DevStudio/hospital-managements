<?php 
include_once("functions.php");
include_once("connection.php");

//create into db
$name =  $email = $pass = $pass1 = "";

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = test_input($_POST['name']);
    $email = test_input($_POST['email']);
    $pass = test_input(($_POST['password']));
    $pass1 = test_input(($_POST['retype_password']));


    //validation processs
     if (empty($name) && is_numeric($name)){
            echo "field empty / name cannot be numeric!";
        }

     

     $email = filter_var($email, FILTER_SANITIZE_EMAIL);
     
     if (!filter_var($email, FILTER_VALIDATE_EMAIL)){

        echo "Error: Invalid email format";
        die();

        if (empty($email) && is_numeric($email)){
            echo "field empty / email cannot be numeric";
        }

     }

     if (!preg_match("/(.|\s)*\S(.|\s)*/", $pass || $pass1)) {

        echo "Error: Password cannot have blank or white spaces.";

        die();
        if (empty($pass) && empty($pass1)){
            echo "password empty!";
            die();
        }
        

    }
    if ($pass !== $pass1){
        echo "Error: password  does not match";
        die();
    }

    // to check if the email already exits
    

    $select = "SELECT * FROM patients WHERE email = '$email' ";

    $result = mysqli_query($conn, $select);
    
    if ( mysqli_num_rows($result) > 0) {
         echo "Email has been used, pls try a different email.";
        
    } else {
           // hash password first
           $hashed = password_hash($pass, PASSWORD_DEFAULT);
        
           // insert to db
           $sql = "INSERT INTO patients(name, email, password) VALUES ('$name', '$email', '$hashed')";
        
               $query = mysqli_query($conn, $sql);
       
               //redirect to login page
               header("LOCATION: patient_login.php");
               die();
       
    }
        
     
}



 



mysqli_close($conn);








?>























<!DOCTYPE html>
<html>
<head>
    <script type="text/javascript">
        function myFunction(){
            alert ("You have successfully signed up!")
        }

    </script>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesheet.css">
    <title>Patients registration</title>
</head>
<body  style="margin-top: 50px;">
<a href="index.php" style="margin-left: 90%; border: none;">&times;</a>
    <form method="POST"  action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" >
        <label>Name</label>
        <input name="name" placeholder="Name" type="text" required>

        <label>Email</label>
        <input name="email" placeholder="Email" type="text" optional>

        <label>Password</label>
        <input name="password"placeholder="password" type="password" required>

        <label>Re-type password</label>
        <input name="retype_password" placeholder="Retype password"type="password" required>
          
        <button name="signup" onclick="myFunction()">Signup</button>
    </form>
    <p>already signedup? <a href="patient_login.php" style="border: none; margin-top: 40px;"><span style="color: black; font-style: italic;">click to login</span></a></p>
</body>
</html>