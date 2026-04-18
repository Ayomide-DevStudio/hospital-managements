<?php 
session_start();
sleep(2);
require_once("connection.php");
include("functions.php");
if (!isset($_SESSION['logged_in']) && $_SESSION['logged_in'] !== TRUE && !isset($_SESSION['staff_id']) && $_SESSION['name']!== $name) {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$user_data = check_login($conn);

$search_term = $search_type = "";


if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $search_term = $_POST['search_term'];
    $search_type = $_POST['search_type'];

    // Prevent SQL injections
    $search_term = $conn->real_escape_string($search_term);

    // Search user
    $search_query = "SELECT staff_id, name, email, status FROM staffs_db WHERE staff_id LIKE '%$search_term%' OR name LIKE '%$search_term%' OR email LIKE '%$search_term%' ";

    $result = mysqli_query($conn, $search_query);

    if ($result !== null && isset($result) && mysqli_num_rows($result) > 0) {
        // Display user info
        while ($rows = mysqli_fetch_assoc($result)) {
            $bold_staff_id = $rows['staff_id'];
            $bold_name = $rows['name'];
            $bold_email = $rows['email'];
            $bold_staff_status = $rows['status'];

            echo '<div id="popup1" class="overlay">
                <div class="popup">
                    <center>
                        <br><br><br><br>
                        <h2>Search Results</h2>
                        <a class="close" href="staffdelete.php">&times;</a>
                        <div class="content">
                            <h1><b>User Found!</b></h1>
                            <form method="POST">
                                Staff Id: <b>'.$bold_staff_id.'</b> <br>
                                Staff Name: <b>'.$bold_name.'</b> <br>
                                Staff Email: <b>'.$bold_email.'</b> <br>
                                Staff Status: <b>'.$bold_staff_status.'</b> <br>
                                <input type="hidden" name="staff_id" value="'.$bold_staff_id.'">
                                <input type="hidden" name="name" value="'.$bold_name.'">
                                <input type="hidden" name="email" value="'.$bold_email.'">
                                
                                <div style="display: flex;justify-content: center;">
                                    <button type="submit" class="btn-primary btn" name="delete" style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;">
                                        <font class="tn-in-text">&nbsp;&nbsp;Delete user&nbsp;&nbsp;</font>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <br><br>
                    </center>
                </div>
            </div>';
        }

        // Delete user if requested
        if (isset($_POST['delete'])) {
            $staff_id = $_POST['staff_id'];
            $staff_name = $_POST['name'];
            $staff_email = $_POST['email'];

            // Then go ahead to delete
            $delete_query = "DELETE FROM staffs_db WHERE staff_id = '$staff_id' AND name = '$staff_name' AND email = '$staff_email' ";

            if (mysqli_query($conn, $delete_query) === TRUE) {
                echo "User deleted successfully.";
            } else {
                echo "Error deleting user.";
            }
        }
    } else {
        echo "<center><h2>No user found with this criteria!</h2></center>";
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
                    <p class="header-text" style="margin-top:15px;">Delete staff Profile</p>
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
 
            </tr>
       
        </table>

    </div>
</center>





</div>
</body>
</html>
    
</div>
<body>