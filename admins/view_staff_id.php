<?php 
include("admin/connection.php");
include("admin/functions.php");





?>







<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <!-- <link rel="stylesheet" href="css/admin.css"> -->
    <link rel="stylesheet" href="css/signup.css">
    <title>View Registered Admin Staff</title>
    <!-- <link rel="stylesheet" href="font-awesome-4.7.0/css/font-awesome.min."> -->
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
</head>
<body>
        <div id="popup1" class="overlay">
                <div class="popup">
                    <center>
                        
                        <!-- <a class="close" href="view_bio.php">&times;</a> -->
                        <div class="content">
                            <div style="overflow-x:auto;">
   <h2>View Registered Staffs Id</h2>
    <table class="sub-table scrolldown" style="width: 100%;" border ="1">
    <thead>
        <tr>
            <th>Id</th>
            <th>staff_id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Designation</th>
        </tr>
    </thead>
        <?php
        //retrieve from source

        $query = "SELECT id, staff_id, name, email, designation FROM staff_ids";

        $result = mysqli_query($conn, $query);


        if (mysqli_num_rows($result) > 0){
            while ($row = mysqli_fetch_assoc($result)){
                $userid = $row['staff_id'];
                $emailer = $row['email'];
                echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['staff_id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['designation']}</td>
            <td>
            <a href='edit_staffid.php?action=edit&id=$userid' class='non-style-link'>Edit</a></td>
            </tr>";

            }
            
        }
        
        ?>
        <a href="staffid.php" style="border: none; text-decoration:none;margin-bottom:35px;font-size:18px; font-family: fantansy;color: #006dd3;"> Click to Register Staffs for Id</a> 

    </table>
   </div>
   </div>
    </center>
   </div>
   </div>
   
</body>
</html>