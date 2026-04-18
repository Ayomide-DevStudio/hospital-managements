<?php
include 'connection.php';
include 'functions.php';
sleep(2);

$sql = "SELECT * FROM drug_inventory";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: " . mysqli_error($conn));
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
    <!-- <link rel="stylesheet" href="read.responsive.css"> -->
    <title>Drug Inventory</title>
    <script>
        function showContent(){
                var ask = window.confirm("Do you want to add new drugs?");
                if (ask){
                    //window.alert("Welcome to Add new drug");
                    window.location.href= "create.php";
                }
            }
    </script>
    <style>
        a {
            text-decoration: none;
            color:#1969AA;
        }
        .highlight{
            background-color:#1969AA;
        }
        /* Responsive media queries */
@media (max-width: 768px) {
    /* Adjustments for medium-sized screens */
    .popup {
        width: 90%; /* Reduce width on smaller screens */
        padding: 20px;
    }

    h1 {
        font-size: 24px; /* Smaller font size for headings */
    }

    .input-text {
        margin-bottom: 10px; /* Add margin between inputs */
    }

    .filter-container {
        display: flex;
        flex-direction: column;
    }

    .filter-container form {
        display: flex;
        flex-direction: column;
        align-items: stretch; /* Align elements to fill container */
    }
}

@media (max-width: 480px) {
    /* Further adjustments for small screens */
    th, td {
        font-size: 14px; /* Smaller font size for table cells */
        padding: 8px; /* Reduce padding */
    }

    h1 {
        font-size: 20px; /* Smaller font size for headings */
    }

    .login-btn {
        width: 100%; /* Full-width buttons */
        margin-top: 10px; /* Space between button and input */
    }
}
    </style>
</head>
<body onload="showContent()">
        <div id="popup1" class="overlay">
                <div class="popup" style="width: 1100px;">
                    <div class="filter-container doctor-header patient-header" style="border: none;width:100%" border="0" >
                    <center >
                        
                    <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: red;" href="welcome_pharmacist.php">&times;</a>
                        <div class="content">
                            <div style="overflow-x:auto;">
    <h1>Drug Inventory</h1>
    <center>
                    <table style="border: none;width:95%" border="0" >
                    <tr>
                        <td >
                    <form method="post" style="display: flex">
    
                    <input type="search" name="search" class="input-text " placeholder="search for drug using batch id, name, exp.date etc..." style="width:100%;"> &nbsp;&nbsp;
                        </td>

                    <td>
                    <input type="Submit" value="Search" name="searchy" class="login-btn btn-primary btn">
                    </td>
                    </form>
    </td>
    </tr>
    </table>
    </center>
    <a href="create.php">Add New Drug</a>
    <table class="two" border="1">
        <tr>
            
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Supplier</th>
            <th>Packing</th>
            <th>Exp.Date</th>
            <th>Batch ID</th>
            <th>Available</th>
            <th>Actions</th>
        </tr>
        <?php $num = 1;?>
        <?php while ($row = mysqli_fetch_assoc($result)):   


                            if ($_POST){
                                $search ="";
                                    $search = test_input(mysqli_real_escape_string($conn, $_POST['search']));
                                    $searchy = (isset($_POST['searchy'])) ? $_POST['searchy'] :'';
                                            
                                                        $sql1 = "SELECT * FROM drug_inventory WHERE name LIKE '%$searchy%'  OR batch LIKE '%$searchy%' OR expiry LIKE '%$searchy%' OR name LIKE '$searchy%'  OR batch LIKE '$searchy%' OR expiry LIKE '$searchy%' OR  name LIKE '%$searchy'  OR batch LIKE '%$searchy' OR expiry LIKE '%$searchy'";
                                                            $result1 = mysqli_query($conn, $sql1);
                                                            if (!$result1) {
                                                                die("Error: " . mysqli_error($conn));
                                                            }
                                                        
                                                            if (mysqli_num_rows($result1) > 0){
                                                                while($row1 = mysqli_fetch_assoc($result1)){
                                                                $highlight = (stripos($row1['name'], $search) !== false || stripos($row1['batch'], $search) !== false || stripos($row1['expiry'], $search) !== false) ? 'highlight' :'';
                                                            }
                                                        }else{
                                                            //echo "<script>alert('No result found....try again');</script>";
                                                        }
                            }
                                
                                
                                ?>
        <tr class="<?php echo $highlight; ?>">
            <td><?php echo htmlspecialchars($num); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['description']); ?></td>
            <td><?php echo htmlspecialchars($row['quantity']); ?></td>
            <td><?php echo htmlspecialchars($row['price']); ?></td>
            <td><?php echo htmlspecialchars($row['supplier']); ?></td>
            <td><?php echo htmlspecialchars($row['packing']); ?></td>
            <td><?php echo htmlspecialchars($row['expiry']); ?></td>
            <td><?php echo htmlspecialchars($row['batch']); ?></td>
            <td><?php echo htmlspecialchars($row['available']); ?></td>
            <th>
                <a href="update_drug.php?id=<?php echo htmlspecialchars($row['id']); ?>">Edit</a> | 
                <a href="delete_drug.php?id=<?php echo  htmlspecialchars($row['id']); ?>" onclick="return confirm('Are you sure?');">Delete</a>
            </th>
        </tr>
        <?php $num ++?>
        <?php endwhile; ?>
    </table>
    </div>
   </div>
    </center>
        </div>
   </div>
   </div>
    <?php mysqli_close($conn); ?>
</body>
</html>
