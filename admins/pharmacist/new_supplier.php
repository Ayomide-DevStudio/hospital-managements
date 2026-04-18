<?php
include 'connection.php';
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "SELECT * FROM supplier";
    $result = mysqli_query($conn, $sql);
    $drug = mysqli_fetch_assoc($result);
    
    $name = test_input(mysqli_real_escape_string($conn, $_POST['name']));
    $email = test_input(mysqli_real_escape_string($conn, $_POST['email']));
    $address = test_input(mysqli_real_escape_string($conn, $_POST['address']));
    $contact = test_input(mysqli_real_escape_string($conn, $_POST['contact']));

if ($drug){
    $msg =  "<h3 style='color: red;'>Supplier with name <span style='color: blue'> $name</span> already exists!</h3>";
}else{
    $sql = "INSERT INTO supplier (name, email, address, contact) VALUES ('$name', '$email', '$address', '$contact')";
    
    if (mysqli_query($conn, $sql)) {
       echo "<script>alert('Supplier added successfully! ');</script>";
       echo "<script>window.location.href='viewsupplier.php';</script>";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
 

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
        <style>
            body{
                background-color: lavender;
            }
            textarea {
            max-width: 250px;
            max-height: 150px;
            min-width: 20%;
            min-height: 35px;
            width: 100%; 
            height: 50px; 
            }
        </style>
    <title>Add New Supplier</title>
</head>
<body style="margin-top:100px;">
<center>
    <div class="container">
        <table border="0">
        <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;" href="welcome_pharmacist.php">&times;</a>
            <tr>
                <td colspan="4">
                    <p class="header-text" style="margin-top:15px;color: #006dd3;">Add New Supplier(s)</p>
                    <!-- <p class="sub-text">Admin Login</p> -->
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Supplier Name:</label>
                </td>
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Supplier Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input  type="text"  name="name" class="input-text" required>
                </td>
                <td class="label-td" colspan="2">
                    <input type="email" name="email" class="input-text"  required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Supplier Address: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <textarea type="text"  name="address" class="input-text"  required></textarea>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Supplier Contact: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input  type="text" placeholder="contact" name="contact" class="input-text"  required>
                </td>
            </tr>
           
       
            <tr>
                <td class="label-td" colspan="2">
                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" value="Add New Supplier" class="login-btn btn-primary btn">
                </td>

            </tr>
            
                    </form>
                    
            </tr>
            
                
            
        </table>
        <?php if (isset($msg)) { echo $msg; } ?><br>
        <a href="viewsupplier.php">View Supplier</a>
        
    </div>
</center>

</body>
</html>
 
