<?php
session_start();
include("connection.php");
include("functions.php");

$user_data = check_login($conn);

// if (!isset($_SESSION['type']) || $_SESSION['type'] !== 'Patient') {
//     header("HTTP/1.1 404 Not Found");
//     include('404.php');
//     exit();
// }
// if ((!isset($_SESSION['is_logged_in_patient']))  || (!isset($_SESSION['fname'])) || (!isset($_SESSION['lname']))) {
//     header("HTTP/1.1 404 Not Found");
//     include('404.php');
//     exit();
// }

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

// Return notifications as JSON
header('Content-Type: application/json');
echo json_encode($notifications);


?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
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
    <div id="popup1" class="overlay">
        <div id="notification-popup" class="popup">
            <a class="close" href="welcome.php">&times;</a>
            <div class="content">
                <h2>My Notifications</h2>
                <p id="notification-date"></p>
                <p id="notification-message"></p>
                <p id="notification-status"></p>
                <button id="next-button" class="btn-primary-soft btn">
                    <span>&nbsp;&nbsp;Next&nbsp;&nbsp;</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        let notifications = [];
        let currentIndex = 0;

        function loadNotifications() {
            fetch('notifications.php') // Adjust URL if necessary
                .then(response => response.json())
                .then(data => {
                    notifications = data;
                    if (notifications.length > 0) {
                        displayNotification(currentIndex);
                    } else {
                        document.getElementById('notification-popup').innerHTML = '<center>No new Notifications.</center>';
                    }
                });
        }

        function displayNotification(index) {
            if (index >= notifications.length) {
                index = 0; // Loop back to the first notification
            }

            const notification = notifications[index];
            document.getElementById('notification-date').innerHTML = `<strong>Date:</strong><br>${notification.notification_date}`;
            document.getElementById('notification-message').innerHTML = `<strong>Message:</strong><br>${notification.message}`;
            document.getElementById('notification-status').innerHTML = `<strong>Status:</strong><br>${notification.is_read}`;

            // Update notification status to "Read" if it's unread
            if (notification.is_read === 'Unread') {
                fetch('update_notification.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        email: '<?php echo $email; ?>',
                        notification_id: notification.notification_id
                    })
                });
            }
        }

        document.getElementById('next-button').addEventListener('click', () => {
            currentIndex++;
            displayNotification(currentIndex);
        });

        // Load notifications when the page loads
        window.onload = loadNotifications;
    </script>
</body>
</html>
<?php


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $email = $data['email'];
    $notification_id = $data['notification_id'];

    // Update the notification status
    $update = "UPDATE user_notifications SET is_read = 'Read' WHERE email = ? AND notification_id = ? AND is_read = 'Unread'";
    $stmt = mysqli_prepare($conn, $update);
    mysqli_stmt_bind_param($stmt, "si", $email, $notification_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Close database connection
    mysqli_close($conn);
}
?>

