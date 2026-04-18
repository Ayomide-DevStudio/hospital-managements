<?php 



//function to check login from staff_db and save to session for access later

function is_logged_in() {
    if (isset($_SESSION['name'])){
        $staff_name = $_SESSION['name'];
       

        $result = "SELECT * FROM staff_db WHERE name ='$staff_name' limit 1";
        include("connection.php");
        $re_result = mysqli_query($conn, $result);
        if (mysqli_num_rows($re_result) > 0) {
            $mandate = mysqli_fetch_assoc($re_result);
            $_SESSION['name'] = $mandate['name'];
            $_SESSION['logged_in'] = $mandate['logged_in'];
           
                return true;
            
            

        } else {
            return false;
            //check for "remeber me "cookies
            if (isset($_COOKIE['remember_me'])){
                $token = $_COOKIE['remember_me'];
                
            }

        }
    }
}

//function to return the user's role 
function get_user_role(){
    if (!isset($_SESSION['designation']) && !(isset($_SESSION['staff_id']))){
        echo "wrong designation!";
        return null;
    } else{
        $results = "SELECT * FROM staff_db WHERE staff_id ='$staff_id' limit 1";
        include("connection.php");
        $read = mysqli_query($conn, $results);
        if(mysqli_num_rows($read) > 0) {
            $gotten = mysqli_fetch_assoc($read);
            $_SESSION['staff_id'] = $mandate['staff_id'];
            return $_SESSION['staff_id'];
            
        }
    }
}