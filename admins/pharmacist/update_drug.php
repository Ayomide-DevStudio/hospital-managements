<?php
include 'connection.php';
include 'functions.php';

//get id from read.php
if ($_GET){
$id = (int)$_GET['id'];
$sql = "SELECT * FROM drug_inventory WHERE id=$id";
$result = mysqli_query($conn, $sql);
if(!$result){
    echo "An  Error occurred..Ply try again" .mysqli_error($conn);
}
$drug = mysqli_fetch_assoc($result);
}

//update the server with the submitted input...
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ids = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $supplier = test_input(mysqli_real_escape_string($conn, $_POST['supplier']));
    $packing = test_input(mysqli_real_escape_string($conn, $_POST['packing']));
    $expiry = test_input(mysqli_real_escape_string($conn, $_POST['expiry']));
    $batch = test_input(mysqli_real_escape_string($conn, $_POST['batch']));
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];

    $sql1 = "SELECT * FROM supplier WHERE name ='$supplier'";
    $result1 = mysqli_query($conn, $sql1);
    if(!$result1){
        echo "There is an Error..Ply try again" .mysqli_error($conn);
    }
   

    if (mysqli_num_rows($result1) == 0){
        $msg =  "<h3 style='color: red;'>Supplier with name <span style='color: blue'> $supplier</span> does not exist!</h3>";
    }else{
        $sql = "UPDATE drug_inventory SET name='$name', description='$description', quantity=$quantity, price=$price,supplier='$supplier', packing='$packing',expiry='$expiry',batch='$batch',available='avail' WHERE id=$ids";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Drug updated successfully!');</script>";
            echo "<script>window.location.href='read.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    //mysqli_close($conn);
} else{
    $id = (int)$_GET['id'];
    $sql = "SELECT * FROM drug_inventory WHERE id=$id";
            $result = mysqli_query($conn, $sql);
            $drug = mysqli_fetch_assoc($result);
}


?>

<!DOCTYPE html>
<html>
<head>
    
    <script>
        function updatedDb() {
            const checkbox = document.getElementById('check');
            const isChecked = checkbox.checked ? 1 : 0;
            const id = document.getElementById('idy').value;

            // Construct the query parameters directly in the URL
            const url = `update_drug.php?id=${id}&check=${isChecked}`;

            fetch(url, {
                method: 'GET',
                headers: {
                    'Content-type': 'application/x-www-form-urlencoded'
                }
            })
            .then(response => response.text())
            .then(result => {
                // Log the result and alert the user if needed
                console.log(result);
                alert(result);  // Optional: show the result in an alert box
            })
            .catch(error => console.error('Error:', error));
        }


    </script>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
    <link rel="stylesheet" href="form-responsive.css">
    <title>Edit Drug</title>
</head>
<body style="margin-top:50px;">
<center>
    <div class="container">
        <table border="0">
        <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;" href="read.php">&times;</a>
            <tr>
                <td colspan="4">
                    <p class="header-text" style="margin-top:15px;color: #006dd3;">Edit  Drug(s)</p>
                    <!-- <p class="sub-text">Admin Login</p> -->
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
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
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($drug['id']); ?>">
                <td class="label-td" colspan="2">
                    <input  type="text" value="<?php echo htmlspecialchars($drug['name']);?>" name="name" class="input-text" required>
                </td>
                <td class="label-td">
                    
                    <input type="number" value="<?php echo htmlspecialchars($drug['quantity']); ?>" name="quantity" class="input-text"  required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Description: </label>
                    <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Ex. Date: </label>
                </td>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <textarea type="text"  name="description" class="input-text"  style="max-width: 300px!important;min-width:100px!important;max-height: 15px!important;min-height:35px!important;"required><?php echo htmlspecialchars($drug['description']); ?></textarea>
                </td>
                <td class="label-td">
                    <input type="date" value="<?php echo htmlspecialchars($drug['expiry']); ?>" name="expiry" class="input-text"  required>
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
                    <input  type="text" value="<?php echo htmlspecialchars($drug['price']); ?>" name="price" class="input-text"  required>
                </td>
                <td class="label-td" colspan="2">
                    <input  type="text" value="<?php echo htmlspecialchars($drug['batch']); ?>" name="batch" class="input-text"  required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Supplier: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input  type="text" name="supplier" value="<?php echo htmlspecialchars($drug['supplier']);?>" class="input-text"  required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Packing: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input  type="text" name="packing" value="<?php echo htmlspecialchars($drug['packing']);?>" placeholder="Packing e.g. 10 TAB / 100 ML" class="input-text"  required>
                </td>
            </tr>
           
       
      

            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" value="Update Drug" class="login-btn btn-primary btn">
                </td>

            </tr>
            
                    </form>
                    
            </tr>
            <form method="GET">
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="pass" class="form-label">Not Available </label>
                                    <input type="checkbox" name="toCheck" id="check" onchange="updatedDb()">
                                    <input type="hidden" name="id" value="<?php echo $id ?>">
                                    <input type="hidden" id="idy" name="idy" value="1">
                                </td>
                            </tr>
            </form>


    
    <?php
        
            if (isset($_GET['id'], $_GET['check'])) {
                $id = (int)$_GET['id'];
                $check = (int)$_GET['check'];

                // Determine availability based on checkbox value
                $availability = $check === 1 ? 'not avail.' : 'avail.';

                // Update database
                $sql = "UPDATE drug_inventory SET available='$availability' WHERE id=$id";

                if (mysqli_query($conn, $sql)) {
                    echo "Success: Changes made successfully!";
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            } else {
                echo "Error: Missing necessary data.";
            }

           
    ?>

            
        </table>
        <?php if (isset($msg)) { echo $msg; } ?>
        
    </div>
</center>
<?php mysqli_close($conn); ?>
</body>
</html>

