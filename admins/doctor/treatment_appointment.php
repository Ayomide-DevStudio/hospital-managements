<?php 
include_once("connection.php");
include_once("functions.php");
session_start();
sleep(2);

$user_data = check_login($conn);

    $name = $_SESSION['name'];
   



?>







<!DOCTYPE html>
<html>
<head>
            <style>
                                body {
                                background-color: #606060FF;
                            }
                            table {
                                width: 100%;
                                border-collapse: collapse;
                                margin-top: 20px;
                            }
                            th, td, ul {
                                border: 5px solid #606060FF;
                                padding: 10px;
                                color: black;
                            
                            }
                            td ,th{
                                background-color: #D6ED17FF;
                            }
                            h2, li {
                                background-color: #D6ED17FF;
                                color: black;
                                padding: 1%;
                                border-radius: 35px;
                            }
                            a, details {
                                display: inline-block;
                                margin: 10px;
                                border: 5px solid;
                                padding: 10px 20px;
                                border-radius: 5px;
                                text-decoration: none;
                                color: #D6ED17FF;
                                transition:  background-color 0.8s,
                                color 0.8s;
                            }
                            a:hover {
                            background-color: #D6ED17FF;
                            color: #606060FF;
                            }
                            a:active {
                                opacity: 0.6;
                            }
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
    <!-- <link rel="stylesheet" href="stylesheet.css"> -->
    <title>Treatment Sessions</title>
    
</head>
<body>
    <div class="container">
   <a href="welcome_doctor.php">&times;</a>
    <h2><center>Treatment Sessions</center></h2>
    <table border ="1">
    <div class="row">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone </th>
            <th>Phone 2</th>
            <th>Address</th>
            <th>Dob</th>
            <th>Gender</th>
            <th>Marital Status</th>
            <th>Appointment</th>
            <th>Treatment type</th>
            <th>Treatment method</th>
            <th>Date From</th>
            <th>Time From</th>
            <th>Date To</th>
            <th>Time To</th>
           
        </tr>
        </div>
        
        <?php
        //retrieve from source
       

        $query = "SELECT  name, email, phone1, phone2, address, dob, gender, marital_status, appointment, treatment_type, treatment_method, date_from, time_from,date_to, time_to FROM treatment_appointment WHERE doctor_refer = '$name' limit 1";

        $result = mysqli_query($conn, $query);


        if (mysqli_num_rows($result) > 0){
            while ($row = mysqli_fetch_assoc($result)){
                echo " <div class='container'>";
                $row['name'] = $_SESSION['name'];


                if ($row['name'] !== $name){
                    echo "unable to fetch user details.";
                } else{
                    echo "
                   
                    <tr>
                    <td>".$row['name']."</td>
                    <td>".$row['email']."</td>
                    <td>".$row['phone1']."</td>
                    <td>".$row['phone2']."</td>
                    <td>".$row['address']."</td>
                    <td>".$row['dob']."</td>
                    <td>".$row['gender']."</td>
                    <td>".$row['marital_status']."</td>
                    <td>".$row['appointment']."</td>
                    <td>".$row['treatment_type']."</td>
                    <td>".$row['treatment_method']."</td>
                    <td>".$row['date_from']."</td>
                    <td>".$row['time_from']."</td>
                    <td>".$row['date_to']."</td>
                    <td>".$row['time_to']."</td>
                   
                    </tr>
                    ";
                }
            

            }
            echo "</div>";
        }
        
        ?>

    </table>
    </div>
</body>
</html>