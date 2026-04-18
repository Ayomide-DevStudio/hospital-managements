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

if(isset($_GET['action']) && $_GET['action'] == 'is_logged_in') {
    $query = "SELECT is_logged_in FROM admin";
    $result = mysqli_query($con, $query);
    if($result) {
      $row = mysqli_fetch_array($result);
      echo $row['logged_in'];
    }
    else
      echo "setup";
  }