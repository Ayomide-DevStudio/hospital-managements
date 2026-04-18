<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background-color: #f2f2f2;
        }
        .message {
            background: #ffdddd;
            color: #d8000c;
            border: 1px solid #d8000c;
            border-radius: 5px;
            padding: 20px;
            display: inline-block;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <?php
    if (isset($_SESSION['message'])) {
        echo '<div class="message">';
        echo $_SESSION['message'];
        echo '<br><a href="index.php">Go to Homepage</a>'; // Redirect to homepage or other relevant page
        echo '</div>';
        unset($_SESSION['message']); // Clear the message after displaying
    }
    if (isset($_SESSION['message'])) {
        echo "<script>alert('" . $_SESSION['message'] . "');</script>";
        unset($_SESSION['message']); // Clear the message after displaying
    }
    ?>
    
</body>
</html>
