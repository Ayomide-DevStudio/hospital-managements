<?php 
include("connection.php");


    //a snippet to display doctor
    $display = $conn ->query("SELECT doctor_name FROM  doctorss");
    if (mysqli_num_rows($display) > 0){
        while ($roller = mysqli_fetch_assoc($display)){
            $dName = $roller['doctor_name'];
            
            echo '<option value="'.$dName.'">Dr '.$dName.'</option>';
        }
    } else{
        echo '<option value= ""> No available doctor</option>';
    }
                           
                           
                           
                           
?>