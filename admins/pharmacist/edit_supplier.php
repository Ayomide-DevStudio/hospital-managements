<?php 
session_start();
sleep(2);
include("connection.php");
include("functions.php");
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

if ($_GET){
    $id = $_GET['id'];
    $action=$_GET["action"];
    if ($action== 'edit'){
                $sql = "SELECT * FROM supplier WHERE email='$id'";
                    $result = mysqli_query($conn, $sql);
                    $drug = mysqli_fetch_assoc($result);
                   // $name = $email = $address = $contact ="";
       $name = ($drug['name']);
       $email = ($drug['email']);
       $address = ($drug['address']);
       $contact = ($drug['contact']);
        echo '
                    <center>
                        <div class="container">
                            <table border="0">
                            <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;" href="viewsupplier.php">&times;</a>
                                <tr>
                                    <td colspan="4">
                                        <p class="header-text" style="margin-top:15px;color: #006dd3;">Edit Supplier(s)</p>
                                    </td>
                                </tr>
                                <tr>
                                    <form  method="POST" >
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
                                        <input  type="text" value="'.$name.'" name="name" class="input-text" required>
                                    </td>
                                    <td class="label-td" colspan="2">
                                        <input type="email" value="'.$email.'"name="email" class="input-text"  required>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2">
                                        <label for="pass" class="form-label">Supplier Address: </label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2">
                                        <textarea type="text" style="max-width: 300px!important;min-width:100px!important;max-height: 15px!important;min-height:35px!important;"  name="address" class="input-text"  required>'.$address.'</textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2">
                                        <label for="pass" class="form-label">Supplier Contact: </label>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2">
                                        <input  type="text" placeholder="contact" value="'.$contact.'" name="contact" class="input-text"  required>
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
                                        <input type="submit" value="Save changes" class="login-btn btn-primary btn">
                                    </td>

                                </tr>
                                
                                        </form>
                                        
                                </tr>
                                
                                    
                                
                            </table>
                            <?php if (isset($msg)) { echo $msg; } ?>
                            <a href="viewsupplier.php">View Supplier</a><br><br>
                            
                        </div>
                    </center>

        ';
    }elseif ($action== 'delete'){
        $id = $_GET['id'];
        $sql = "DELETE FROM supplier WHERE email='$id'";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Request made successfully! ');</script>";
            echo "<script>window.location.href='viewsupplier.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    
    $name = test_input(mysqli_real_escape_string($conn, $_POST['name']));
    $email = test_input(mysqli_real_escape_string($conn, $_POST['email']));
    $address = test_input(mysqli_real_escape_string($conn, $_POST['address']));
    $contact = test_input(mysqli_real_escape_string($conn, $_POST['contact']));


    $sql = "UPDATE supplier SET name = '$name', email = '$email', address = '$address', contact = '$contact' WHERE email='$id'";
    
    if (mysqli_query($conn, $sql)) {
       echo "<script>alert('Changes made successfully! ');</script>";
       echo "<script>window.location.href='viewsupplier.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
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
    <link rel="stylesheet" href="form-responsive.css">
    <title>Edit suppliers</title>
</head>
<body style="margin-top:100px;">
</body>