<?php 
include_once("connection.php");
include_once("functions.php");
session_start();

$user_data = check_login($conn);

if (isset($user_data)){
    $name = $_SESSION['name'];
    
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
    <title>View Patient's Bio</title>
    
</head>
<body>
    <div class="container">
<a href="welcome_doctor.php">&times;</a>
    <h2>View Patient's Bio</h2>
    <table border ="1">
    <div class="row">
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

              


              
                    echo "
                    <div class='container'>
                    <tr>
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
                   
                    </tr>
                    </div>";
                
            

            }
            
        }
        
        ?>

    </table>
    </div>
</body>
</html>