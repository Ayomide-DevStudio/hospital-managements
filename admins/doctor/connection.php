<?php
//connection to db
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hospital_managements";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn){
    echo die("couldnt connect:" .mysqli_connect_error());
}
