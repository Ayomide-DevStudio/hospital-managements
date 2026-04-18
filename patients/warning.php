<?php
include("connection.php");
// to check if the user logged in abi ofo fence

$name = "";

$_SESSION['login_count'] = 1;

$name = $_SESSION['fname'];

if (isset($_SESSION['login_count'][$name])){
    $_SESSION['login_count'][$name]++ ;
   
    
}

//function to check if user has uploaded their profile

function hasuploadedprofile($name) {
    $select = "SELECT * FROM profile_uploads WHERE fname = '$name'";
    $query = mysqli_query($conn,$select);
    if (mysqli_num_rows($query) > 0){
        $result = mysqli_fetch_assoc($query);
        return $result; 
    }
    
}

$name = 'null';
//increment login count for the user
//incrementLoginCount($name);


// check if the user has logged in twice without uploading their profile
if ($name !== 'null' && $_SESSION['login_count'][$name] == 2 && !hasuploadedprofile($name)){
    //redirect to profile page
    header("LOCATION: profile.php");
    die;

}

$admin_msg = "Please upload your profile to complete your account setup!";
$admin_msgs = "profile upload complete!";

if (isset($admin_msg)) {
    echo '<div class="alert alert-warning">' .$admin_msg. '</div>';
}else{
    echo '<div class="alert alert-warning">' .$admin_msgs. '</div>';
}


