<?php
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    // $data = $conn->real_escape_string($data);
    return $data;
}


// to check if user logged in
function check_login($conn)  {
    if (isset($_SESSION['staff_id'])){
       //$email = $_SESSION['email'];
        // $name = $_SESSION['name'];
        $staff_id = $_SESSION['staff_id'];
        
        $query = "SELECT * FROM staff_ids WHERE staff_id = '$staff_id' limit 1";
    
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) > 0 ){
            
            $rows= mysqli_fetch_assoc($result);
            return $_SESSION;
            $_SESSION['name'] = $rows['name'];
            $_SESSION['staff_id'] = $rows['staff_id'];
            $_SESSION['email'] = $rows['email'];
        }
    }
}
        

        function setOnlineStatus($conn, $name) {
            $staff_id = $_SESSION['staff_id'];
            $result001 = $conn->query("SELECT is_online FROM admin WHERE staff_id ='$staff_id'");
            $staffrow = $result001->fetch_assoc();
            $isOnline = $staffrow['is_online'];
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
?>