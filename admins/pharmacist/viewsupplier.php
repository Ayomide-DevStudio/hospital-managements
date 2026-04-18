<?php
include 'connection.php';
sleep(2);

$sql = "SELECT * FROM supplier";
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
    <title>Suppliers</title>
    <style>
        a {
            text-decoration: none;
            color:#1969AA;
        }
    </style>
</head>
<body>
        <div id="popup1" class="overlay">
                <div class="popup" style="width: 800px;">
                    <center>
                        
                    <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: red;" href="welcome_pharmacist.php">&times;</a>
                        <div class="content">
                            <div style="overflow-x:auto;">
    <h1>Suppliers</h1>
    <table border="1">
        <tr>
            <th>Sn.</th>
            <th>Name</th>
            <th>Email</th>
            <th>Address</th>
            <th>Contact No</th>
            <th>Action</th>
        </tr>
        <?php  $num=1;?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
           
        <tr>
           
            <td><?php echo htmlspecialchars($num); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['address']); ?></td>
            <td><?php echo htmlspecialchars($row['contact']); ?></td>
            <th>
            
                <a href="edit_supplier.php?action=edit&id=<?php echo $row['email']; ?>">Edit</a> | 
                <a href="edit_supplier.php?action=delete&id=<?php echo $row['email']; ?>&delete" onclick="return confirm('Are you sure?');">Delete</a>
            </th>
        </tr>
        <?php  $num++; ?>
        <?php  endwhile; ?>
    </table><br><br>
    <a href="new_supplier.php">Add new Supplier</a>
    </div>
   </div>
    </center>
   </div>
   </div>
    <?php mysqli_close($conn); ?>
    
</body>
</html>
