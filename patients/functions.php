<?php
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}


// to check if user logged in
function check_login($conn)  {
    if (isset($_SESSION['email'])){
        $email = $_SESSION['email']; 
        $query = "SELECT * FROM patient WHERE email = '$email' limit 1";
    
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0 ){
            
            $rows= mysqli_fetch_assoc($result);
            return $rows;
    
        }
    }
}

// function isSessionExpired($timeout = 500) { // Default timeout is 30 minutes
//     if (isset($_SESSION['login_time'])) {
//         $elapsed = time() - $_SESSION['login_time'];
//         if ($elapsed > $timeout) {
//             return true; // Session expired
//         }
//     }
//     return false; // Session not expired
// }
// $isOnline= "";
// $result001= $conn->query("SELECT is_online FROM patient WHERE email ='$email'");
//  ($patientrow = $result001->fetch_assoc()) ;
//     //$loginCount = $patientrow["login_count"];
//     $isOnline = $patientrow["is_online"];

// if ($isOnline) {
//     $online = '<div class="status online"><span class="tick">&#10004;</span>Online</div>';
// } else {
//     $offline = '<div class="status offline">Offline</div>';
// }


function setOnlineStatus($conn, $email) {
    $email = $_SESSION['is_logged_in_patient'];
$result001= $conn->query("SELECT is_online FROM patient WHERE email ='$email'");
 ($patientrow = $result001->fetch_assoc()) ;
    $isOnline = $patientrow["is_online"];

    
  
    echo" <style>
        .status {
            font-family: Arial, sans-serif;
            font-size: 16px;
            margin-top: 10px;
        }

        .online {
            color: green;
            display: flex;
            align-items: center;
        }

        .online .tick {
            margin-right: 8px;
            color: green;
        }

        .offline {
            color: red;
        }
    </style>";

    if ($isOnline) {
        $online = '<div class="status online"><span class="tick">&#10004;</span>Online</div>';
        $_SESSION['isOnline'] = $online;
    } else {
        $online = '<div class="status offline">You are offline</div>';
        $_SESSION['isOnline'] = $offline;
    }
    
}
//session_start();

function clearExpiredAppointments($conn) {
    // Fetch all schedules from the database
    $checker = $conn->query("SELECT * FROM schedules");

    // Get today's date
    $today = date('Y-m-d');

    // Loop through each schedule and check if the appointment date has expired
    while ($row = $checker->fetch_assoc()) {
        $date = $row["date_chosen_by_patient"];
        if ($date <= $today) {
            // Delete the expired appointment
            $delete = "DELETE FROM schedules WHERE date_chosen_by_patient <= ?";
            $stmt = $conn->prepare($delete);
            $stmt->bind_param("s", $today);
            $stmt->execute();
            $stmt->close();
            if (($delete)){
                             echo" <script>window.location.href = 'schedule.php' ;</script>";
                            exit;
                         }
        }
    }
}

function deleteAll($conn,$expired_schedule){

     // Fetch all schedules from the database
     $checker = $conn->query("SELECT * FROM schedules");

     // Get today's date
     $today = date('Y-m-d');
 
     // Loop through each schedule and check if the appointment date has expired
     while ($row = $checker->fetch_assoc()) {
         $date = $row["date_chosen_by_patient"];
         if ($date < $today) {
             // Delete the expired appointment
             $delete = "DELETE FROM schedules WHERE date_chosen_by_patient <= ?";
             $stmt = $conn->prepare($delete);
             $stmt->bind_param("s", $today);
             $stmt->execute();
             $stmt->close();

             return "Cleared all expired Appointments";
         }
     }
}


?>
