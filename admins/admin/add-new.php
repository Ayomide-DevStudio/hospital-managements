<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/admin.css">
        
    <title>Doctor</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
</style>
</head>
<body>
    <?php

    //learn from w3schools.com

    session_start();

    if (!isset($_SESSION['logged_in']) && $_SESSION['logged_in'] !== TRUE && !isset($_SESSION['staff_id']) && $_SESSION['name']!== $name) {
        //admin not logged in redirect to the 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }
    
    

    //import database
    include("connection.php");



    if($_POST){
        //print_r($_POST);
    
        $name=$_POST['name'];
        $nic=$_POST['nic'];
        $spec=$_POST['spec'];
        $email=$_POST['email'];
        $tele=$_POST['Tele'];
       
        
        
            $error='3';
            $result= $conn->query("SELECT * FROM staff_ids WHERE email='$email';");
            if($result->num_rows==1){
                
                $sql1="INSERT INTO doctorss(title,doctor_id,doctor_name,doctor_email,specialities,phone) VALUES('Dr','$nic','$name','$email','$spec',$tele);";
                // $sql2="insert into webuser values('$email','d')";
                $conn->query($sql1);
                // $database->query($sql2);

                //echo $sql1;
                //echo $sql2;
                $error= '4';
            }else{

                $error='1';
                
            }
            
      
    
        
        
    }else{
      
        $error='2';
    }
    

    header("location: doctors.php?action=add&error=".$error);
    ?>
    
   

</body>
</html>