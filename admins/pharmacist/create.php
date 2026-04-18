<?php
include 'connection.php';
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    
    $name = test_input(mysqli_real_escape_string($conn, $_POST['name']));
    $description = test_input(mysqli_real_escape_string($conn, $_POST['description']));
    $supplier = test_input(mysqli_real_escape_string($conn, $_POST['supplier']));
    $packing = test_input(mysqli_real_escape_string($conn, $_POST['packing']));
    $expiry = test_input(mysqli_real_escape_string($conn, $_POST['expiry']));
    $batch = test_input(mysqli_real_escape_string($conn, $_POST['batch']));
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];
    date_default_timezone_set('Africa/Lagos');
    $today = date('Y-m-d');

    $sql = "SELECT * FROM supplier WHERE name =' $supplier'";
    $result = mysqli_query($conn, $sql);
    $drug = mysqli_fetch_assoc($result);

    if ($drug){
        $msg =  "<h3 style='color: red;'>Supplier with name <span style='color: blue'> $supplier</span> does not exist!</h3>";
    }else{
            $sql = "INSERT INTO drug_inventory (name, description, quantity, price,supplier,packing,expiry,batch,available,insert_date) VALUES ('$name', '$description', $quantity, $price,'$supplier','$packing','$expiry','$batch', 'avail','$today')";
            
            if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Drug added successfully! ');</script>";
            echo "<script>window.location.href='read.php';</script>";
            } else {
                echo "Error: " . mysqli_error($conn);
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
    <link rel="stylesheet" href="form-responsive.css">
        <style>
            body{
                background-color: lavender;
            }
            textarea {
            max-width: 250px;
            max-height: 150px;
            min-width: 20%;
            min-height: 5px;
            width: 100%; 
            height: 50px; 
            }
        </style>
        <script>
            function validateDate(){
                var inputDate = document.getElementById("date").value;
                var selectedDate =  new Date(inputDate);
                var today =  new Date();
                today.setHours(0,0,0,0);
                if (selectedDate < today){
                    alert("You seleced an invalid date...Try again!");
                    return false;
                }
                return true;

            }
        </script>
    <title>Add Drug</title>
</head>
<body style="margin-top:30px;">
<center>
    <div class="container">
        <table border="0">
        <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;" href="welcome_pharmacist.php">&times;</a>
            <tr>
                <td colspan="4">
                    <p class="header-text" style="margin-top:15px;color: #006dd3;">Add New Drug(s)</p>
                    <!-- <p class="sub-text">Admin Login</p> -->
                </td>
            </tr>
            <tr>
                <form id="myForm"  action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Drug Name:</label>
                </td>
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Quantity: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input  type="text"  name="name" class="input-text" required>
                </td>
                <td class="label-td">
                    
                    <input type="number" name="quantity" class="input-text"  required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Description: </label>
                </td>
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Ex. Date: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <textarea type="text"  name="description" class="input-text"  required></textarea>
                </td>
                <td class="label-td" colspan="2">
                    <input  type="date" name="expiry" onblur="validateDate()" id="date" class="input-text"  required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Price: </label>
                </td>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Batch ID: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input  type="text" value="0.00" name="price" class="input-text"  required>
                </td>
                <td class="label-td" colspan="2">
                    <input  type="text" name="batch" class="input-text"  required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Supplier: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input  type="text" name="supplier" class="input-text"  required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Packing: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input  type="text" name="packing" placeholder="Packing e.g. 10 TAB / 100 ML" class="input-text"  required>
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
                    <input type="submit" value="Add Drug" class="login-btn btn-primary btn">
                </td>

            </tr>
            
                    </form>
                    
            </tr>
            
                
            
        </table>
        <?php if (isset($msg)) { echo $msg; } ?>
        <a href="new_supplier.php">Add New Supplier</a><br><br>
        
    </div>
</center>

</body>
</html>
 
