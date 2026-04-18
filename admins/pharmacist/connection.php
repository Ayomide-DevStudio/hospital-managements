<?php
//connection to db
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hospital_managements";
$charset = 'utf8mb4';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn){
    echo die("couldnt connect:" .mysqli_connect_error());
}
$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = array(
    PDO::ATTR_ERRMODE=> PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES =>false,
);