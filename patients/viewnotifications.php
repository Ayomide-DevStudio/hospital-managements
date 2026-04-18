<?php
session_start();
include("connection.php");
include("functions.php");

$user_data = check_login($conn);

if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'Patient') {
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
if ((!isset($_SESSION['is_logged_in_patient']))  || (!isset($_SESSION['fname'])) || (!isset($_SESSION['lname']))) {
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

// Retrieve session variables
$fname = $_SESSION['fname'];
$lname = $_SESSION['lname'];
$email = $_SESSION['is_logged_in_patient'];

// Fetch notifications for the logged-in user
$select = "SELECT * FROM user_notifications WHERE email = ? ORDER BY notification_date DESC";
$stmt = mysqli_prepare($conn, $select);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$notifications = [];
while ($rows = mysqli_fetch_assoc($result)) {
    $notifications[] = $rows;
}

// Determine current notification index from query parameter or default to 0
$index = isset($_GET['index']) ? (int)$_GET['index'] : 0;
$notification = isset($notifications[$index]) ? $notifications[$index] : null;

// Handle "Next" button click
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['next'])) {
    // Update current notification to read
    if ($notification) {
        $update = "UPDATE user_notifications SET is_read = 'Read' WHERE email = ? AND notification_id = ? AND is_read = 'Unread'";
        $stmt = mysqli_prepare($conn, $update);
        mysqli_stmt_bind_param($stmt, "si", $email, $notification['notification_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    
    // Increment index and redirect to next notification
    $nextIndex = $index + 1;
    if ($nextIndex >= count($notifications)) {
        $nextIndex = 0; // Loop back to the first notification if at the end
    }
    header("Location: viewnotifications.php?index=" . $nextIndex);
    exit();
}

// Close database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/signup.css">
    <title>Notifications</title>
    <style>
        /* Responsive design for notifications */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .popup {
            background: white;
            border-radius: 10px;
            padding: 20px;
            width: 90%;
            max-width: 500px;
            margin: 0 auto;
            position: relative;
        }

        .popup h2 {
            margin-top: 0;
        }

        .popup .close {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 24px;
            text-decoration: none;
        }

        .btn-primary-soft {
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
        }

        @media (max-width: 600px) {
            .popup {
                width: 95%;
            }
        }

        @media (min-width: 600px) and (max-width: 900px) {
            .popup {
                width: 80%;
            }
        }

        @media (min-width: 900px) {
            .popup {
                width: 60%;
            }
        }
    </style>
</head>
<body>
<?php if ($notification): ?>
    <div id="popup1" class="overlay">
        <div class="popup">
            <a class="close" href="welcome.php">&times;</a>
            <div class="content">
                <h2>My Notifications</h2>
                <p><strong>Date:</strong><br><?php echo $notification['notification_date']; ?></p>
                <p><strong>Message:</strong><br><?php echo $notification['message']; ?></p>
                <p><strong>Status:</strong><br><?php echo $notification['is_read']; ?></p>
                <form method="post" action="viewnotifications.php?index=<?php echo $index; ?>">
                    <button name="next" class="btn-primary-soft btn">
                        <span>&nbsp;&nbsp;Next&nbsp;&nbsp;</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php else: ?>
    <div id="popup1" class="overlay">
        <div class="popup">
            <center>No new Notifications.
                <a href="welcome.php" style="text-decoration: none;">
                    <button name="submit" class="btn-primary-soft btn">
                        <span>&nbsp;&nbsp;Ok&nbsp;&nbsp;</span>
                    </button>
                </a>
            </center>
        </div>
    </div>
<?php endif; ?>
</body>
</html>
