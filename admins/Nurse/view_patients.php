<?php 
include_once("connection.php");
include_once("functions.php");
sleep(2);


$user_data = check_login($conn);
if (isset($user_data)){
    ($_SESSION['name'] = $rows['name']);
}



?>







<!DOCTYPE html>
<html>
<head>
<style>
         @media screen and (max-width: 600px) {
             .container {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }
      
    </style>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesheet.css">
    <title>View Patients</title>
</head>
<body>
<div class="container">
<a href="welcome_nurse.php">&times;</a>
    <h2>View Patients</h2>
    <table border ="1">
        <tr>
            <th>Title</th>
            <th>Firstname</th>
            <th>Middlename</th>
            <th>Lastname</th>
            <th>Sex</th>
            <th>Age</th>
            <th>Patient Type</th>
            <th>Blood Group</th>
            <th>Genotype</th>
            <th>Ailment</th>
        </tr>
        </div>
        <?php
        //retrieve from source

        $query = "SELECT  title, firstname, middlename, lastname, sex, age, patient_type, bloodgroup, genotype, ailment FROM profile_uploads  ";
        $result = mysqli_query($conn, $query);


        if (mysqli_num_rows($result) > 0){
            while ($row = mysqli_fetch_assoc($result)){
                echo "<tr>
                <div class='container'>
                <td>{$row['title']}</td>
                <td>{$row['firstname']}</td>
                <td>{$row['middlename']}</td>
                <td>{$row['lastname']}</td>
                <td>{$row['sex']}</td>
                <td>{$row['age']}</td>
                <td>{$row['patient_type']}</td>
                <td>{$row['bloodgroup']}</td>
                <td>{$row['genotype']}</td>
                <td>{$row['ailment']}</td>
               
            </div>
            
            </tr>";

            }
            
        }
        
        ?>

    </table>
    

</body>
</html>