<?php 
session_start();
sleep(2);
require_once("connection.php");
include("functions.php");

$user_data = check_login($conn);

$search_term = $search_type = "";



if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $search_term = $_POST['search_term'];
    $search_type = $_POST['search_type'];

    //prevent sql injections
    $search_term = $conn->real_escape_string($search_term);


    //search user
    $search_query = "SELECT staff_id, name, email, status, logged_in FROM staffs_db WHERE staff_id LIKE '%$search_term%' OR name LIKE '%$search_term%' OR email LIKE '%$search_term%' ";


    $result = mysqli_query($conn, $search_query);

    // //bind search term for partial matching
    // $search =  "%{search_term}%";
    // $stmt ->bind_param("ss", $search, $search);
    
    // $stmt->execute();
    //  = $stmt->get_result();


    if ($result !== null && isset($result) && mysqli_num_rows($result) > 0 ){
      //display user info
     
      while ($rows = mysqli_fetch_assoc($result)) {
       
        $bold_staff_id = $rows['staff_id'];
        $bold_name = $rows['name'];
        $bold_email = $rows['email'];
        $bold_staff_status = $rows['status'];
        $bold_staff_login = $rows['logged_in'];
      
      echo '<div id="popup1" class="overlay">
                    <div class="popup">
                        <center>
                            <br><br><br><br>
                            <h2>Search Results</h2>
                            <a class="close" href="doctors.php">&times;</a>
                            <div class="content">
                            <h1><b>User Found!</b> </h1>
                                Staff Id: <b>'.$bold_staff_id.' </b> <br>
                                Staff Name: <b>'.$bold_name.'</b>  <br>
                                Staff Email: <b>'.$bold_email.'</b> <br>
                                Staff Status: <b>'.$bold_staff_status.'</b> <br>
                                Staff Login: <b>'.$bold_staff_login.'</b> <br>
                            </div>
                        
                            <div style="display: flex;justify-content: center;">
                                <a href="checkactive.php" class="non-style-link">
                                    <button class="btn-primary btn" style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;">
                                        <font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;
                                        </font>
                                    </button>
                                </a>
                            </div>
                            <br><br>
                        </center>
                    </div>
                </div>';
       
      } 
    
    //   //delete user if requested
    //   if (isset($_POST['delete'])){
    //     $staff_id = $rows['staff_id'];
    //     $staff_name = $rows['name'];
    //     $staff_email = $rows['email'];



    //     //then go ahead to delete
    //     $delete_query = "DELETE FROM staff_db WHERE staff_id = '$staff_id' AND name = '$staff_name' AND email = '$staff_email' ";
    //     if (mysqli_query($conn, $delete_query) === TRUE) {
    //         echo "User deleted successfully.";
    //     } else {
    //         echo "error deleting user.....";
    //     }
    //   } else {
    //     echo "<form method='POST'>
    //     <input type='hidden' name='delete' value='true'>
    //     <button type='submit'> Delete user</button>
    //     </form>";
    //   }
    
    
    
    } else {
        echo "<center><h2><b>No user found with this criteria!</b></h2></center>";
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="hospitals">
    <meta name="author" content="Ayomide John">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
        
    <title>Staff registration</title>
  
</head>
<body>
<center>
    <div class="container">
    
    <a class="close" style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;"  href="edit.php">&times;</a>
   
        <!-- <table border="0"> -->
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Check if Staff account is active</p>
                    <p class="sub-text">For only Admin (RESTRICTED)</p>
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
               
            </tr>
            <tr>
                <div style="width: 50%;">
                <td class="label-td">
                <input type="text" class="input-text" name = "search_term" placeholder="Your input..."  id="search_termer" required>
                </td>
        
            <tr>
                    <td>
                        <select name = "search_type"  class="input-text">
                            <option value="name">Staff Name</option>
                            <option value="email"> Staff Email</option>
                        </select>
                    </td>
                    </div>
                <td>
                    <input type="reset" value="Reset" style="width:100px; margin-right: 1px!important;" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input value="Search" name="search"  style="width:100px;" type="submit" value="View" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
          

                    </form>
                      <!-- <div style="margin-left: 25%;"> -->
                      <a href="forgot_password.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;Change Staff Password&nbsp;&nbsp;</font></button></a>
                            
                            <a href="reactivate_staff.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;Reactivate Staff Account&nbsp;&nbsp;</font></button></a>
        <!-- </div> -->
            </tr>
       
        </table>

    </div>
</center>





</div>
</body>
</html>