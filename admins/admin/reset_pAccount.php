<?php 
session_start();
sleep(2);
require_once("connection.php");
include("functions.php");

if (!isset($_SESSION['fname'])  || !isset($_SESSION['staff_id']) || $_SESSION['lname']!== 'Admin') {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$name = $_SESSION['fname'];
$user_data = check_login($conn);

error_reporting(E_ALL);
ini_set('display_errors', 1);

$search_term = $hos_id = "";

if ($_GET) {
    $search_term = $_GET['search_term'];
    $hos_id = $_GET['hos_id'];
    $search = $_GET['search'];
  
    // Prevent SQL injections
    $search_term = $conn->real_escape_string($search_term);
    $hos_id = $conn->real_escape_string($hos_id);

    // Prevent SQL injections
    $search_term = $conn->real_escape_string($search_term);
    $hos_id = $conn->real_escape_string($hos_id);
    $search_term = isset($_GET['search_term']) ? $_GET['search_term'] : '';
    $hos_id = isset($_GET['hos_id']) ? $_GET['hos_id'] : '';
    $search = isset($_GET['search']) ? $_GET['search'] : '';

    // Prevent SQL injections
    if (!empty($search_term)) {
        $search_term = $conn->real_escape_string($search_term);
    }
    if (!empty($hos_id)) {
        $hos_id = $conn->real_escape_string($hos_id);
    }

    // Check which search option was selected and perform the appropriate query
    if (!empty($search_term)) {
        // Search by email
        $search_query = "SELECT secret_q FROM secret_qs WHERE email LIKE '%$search_term%'";
    } elseif (!empty($hos_id)) {
        // Search by hospital ID
        $search_query = "SELECT secret_q FROM secret_qs WHERE hospital_id LIKE '%$hos_id%'";
    } else {
        // If neither search term nor hospital ID is provided, handle the error
        echo '<div id="popup1" class="overlay">
            <div class="popup">
                <center>
                    <h2>Error</h2>
                    <a class="close" href="reset_pAccount.php">&times;</a>
                    <div class="content">
                        <h1><b>Please provide either an email or hospital ID to search.</b></h1>
                    </div>
                </center>
            </div>
        </div>';
        exit();
    }

    $result = mysqli_query($conn, $search_query);

    if ($result !== null && mysqli_num_rows($result) > 0) {
        // Display user info
        echo '<div id="popup1" class="overlay">
            <div class="popup">
                <center>
                    <h2>Update Profile</h2>
                    <a class="close" href="edit.php">&times;</a>
                    <div class="content">
                        <h1><b>User Exists!</b></h1>
                        <div style="width: 100%; max-width: 600px; margin: auto;">
                <form method="POST" class="add-new-form">
                    <div style="display: flex; align-items: center; margin-bottom: 10px;">
                        <label for="email" class="form-label" style="flex: 1; text-align: right; padding-right: 10px;">Patient Email:</label>
                        <input type="email" name="email" class="input-text" placeholder="Patient Email" style="flex: 2; padding-left: 5%!important; width: 50%;" required>
                    </div>

                    <div style="display: flex; align-items: center; margin-bottom: 10px;">
                        <label for="secret_q" class="form-label" style="flex: 1; text-align: right; padding-right: 10px;">New Secret Question:</label>
                        <input type="text" name="secret_q" class="input-text" placeholder="Patient secret question" style="flex: 2; padding-left: 5%!important; width: 50%;" required>
                    </div>

                    <div style="display: flex; align-items: center; margin-bottom: 10px;">
                        <label for="npassword" class="form-label" style="flex: 1; text-align: right; padding-right: 10px;">Patient New Password:</label>
                        <input type="password" name="npassword" class="input-text" placeholder="New password" id="npassword" style="flex: 2; padding-left: 5%!important; width: 50%;" required>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px;">
                        <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" style="width: 150px;">
                        <input type="submit" name="reset" value="Save changes" class="login-btn btn-primary btn" style="width: 150px;">
                    </div>
                </form>
</div>

                    </div>
                </center>
            </div>
        </div>';
    } else {
        // Handle case where no user was found
        echo '<div id="popup1" class="overlay">
            <div class="popup">
                <center>
                    <h2>User Does Not Exist</h2>
                    <a class="close" href="edit.php">&times;</a>
                    <div class="content">
                        <h1><b>No user found with the provided email or hospital ID!</b></h1>
                        <a href="reset_pAccount.php" class="login-btn btn-primary-soft btn">Try Again</a>
                    </div>
                </center>
            </div>
        </div>';
    }
}


// Handle form submission for resetting the patient's account
if (isset($_POST['reset'])) {
    $email = $_POST['email'];
    $secret_q = $_POST['secret_q'];
    $npassword = $_POST['npassword'];

     $email = isset($_POST['email']) ? $_POST['email'] : '';
     $secret_q = isset($_POST['secret_q']) ? $_POST['secret_q']: '';
     $npassword = isset($_POST['npassword']) ? $_POST['npassword'] : '';

    $npass = password_hash($npassword, PASSWORD_DEFAULT);
    $hashed_secret = password_hash($secret_q, PASSWORD_DEFAULT);

    $reset_query = "UPDATE secret_qs SET password = ?, secret_q = ? WHERE email = ?";
    $update_stmt = mysqli_prepare($conn, $reset_query);

    mysqli_stmt_bind_param($update_stmt, "sss", $npass, $hashed_secret, $email);

    if (!$conn) {
        echo "Connection not made: " . mysqli_error($conn);
    }

    if (mysqli_stmt_execute($update_stmt)) {
        echo "<script>
        alert('Changes have been successfully submitted! The patient can now log in.');
        </script>";
        echo "<script>window.location.href='edit.php';</script>";
        exit;
    } else {
        echo "<script>
        alert('Error: Unable to update the account.');
        </script>";
    }
}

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
    <title>Reset Patient Account</title>
</head>
<body style="margin-top: 80px;">
<center>
    <div class="container">
        <a class="close" style="position: absolute; top: 20px; right: 30px; transition: all 200ms; font-size: 30px; font-weight: bold; text-decoration: none; color: #333;" href="edit.php">&times;</a>
        <table border="0">
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Reset Patient Account</p>
                    <p class="sub-text">For Admin Use Only (RESTRICTED)</p>
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="GET" style="display: flex; flex-wrap: wrap; gap: 10px;">
                    <tr>
                        <td colspan="2">
                            <label for="hos_id">Hos. ID:</label>
                            <input type="text" name="hos_id" id="hos_id" value="MTU0000-00-00000" class="input-text" style="width: 100%;">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <label for="search_term">Patient Email:</label>
                            <input type="email" class="input-text" name="search_term" placeholder="Your input..." id="search_term" style="width: 100%;">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: center;">
                            <input type="reset" value="Reset" style="width:100px;" class="login-btn btn-primary-soft btn">
                            <input type="submit" name="search" value="Search" style="width:100px;" class="login-btn btn-primary btn">
                        </td>
                    </tr>

                </form>
            </tr>
        </table>
    </div>
</center>
</body>
</html>
