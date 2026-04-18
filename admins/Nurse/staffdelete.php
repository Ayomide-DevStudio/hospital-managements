<?php 
session_start();
sleep(2);
require_once("connection.php");
include("functions.php");

$user_data = check_login($conn);
if (isset($user_data)){
    ($_SESSION['name'] = $rows['name']);
}


$search_term = $search_type = "";



if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $search_term = $_POST['search_term'];
    $search_type = $_POST['search_type'];

    //prevent sql injections
    $search_term = $conn->real_escape_string($search_term);


    //search user
    $search_query = "SELECT * FROM staff_db WHERE '$search_term' LIKE '%$search_term%' ";


    $result_query = mysqli_query($conn, $search_query);


    if ($result_query !== null && isset($result_query) && mysqli_num_rows($result_query) > 0 ){
      //display user info
      $rows = mysqli_fetch_assoc($result_query);
      echo "User Found! <br>" ;
      echo "Staff Id:" .$rows['staff_id']. "<br>";
      echo "Staff Name:" .$rows['name']. "<br>";
      echo "Staff Email:" .$rows['email']. "<br>";

      //delete user if requested
      if (isset($_POST['delete'])){
        $staff_id = $rows['staff_id'];
        $staff_name = $rows['name'];
        $staff_email = $rows['email'];



        //then go ahead to delete
        $delete_query = "DELETE FROM staff_db WHERE staff_id = '$staff_id' AND name = '$staff_name' AND email = '$staff_email' ";
        if (mysqli_query($conn, $delete_query) === TRUE) {
            echo "User successfully deleted.";
        } else {
            echo "error deleting user.....";
        }
      } else {
        echo "<form method='POST'>
        <input type='hidden' name='delete' value='true'>
        <button type='submit'> Delete user</button>
        </form>";
      }
    
    
    
    } else {
        echo "No user found with this criteria!";
    }

}


    



// //handles deletion
// if (isset($_POST['delete'])) {
//     $delete = $_POST['delete'];

//     //delete the user
// $query = "DELETE FROM staff_db WHERE name = '$delete' ";
// if (mysqli_query($conn, $query)){
   
//     session_destroy();
// } else {
//     echo  "Error deleting  user profile:" .mysqli_error($conn);
// }
// }





mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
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
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesheet.css">
</head>
<body>
<div class="login">
<a href="admin_welcome.php" style="margin-left: 90%; border: none;">&times;</a>
    <h2>Search for staff</h2><br><br>
   <form method="POST">
     <label for="search_term">Search term</label>
    <input type="text" name="search_term"  required>
    <select name="search_type">
        <option value="staff_id">Staff Id</option>
        <option value="name">Staff Name</option>
        <option value="email"> Staff Email</option>
    </select>
    <button name="search">Search</button>
   </form>
   
        <a href="forgot_password.php">Change Staff Password</a>

   <?php 

   
   
   ?>
</div>
<body>