
    <?php
    
    

    //import database
    include("connection.php");



    if($_POST){
        //print_r($_POST);
     
        $name=$_POST['name'];
        $nic=$_POST['nic'];
        $spec=$_POST['spec'];
        $email=$_POST['email'];
        $tele=$_POST['tele'];
        $id=$_POST['id00'];
        
       
            $error='3';
            $result= $conn->query("SELECT * FROM doctorss  WHERE doctor_email='$email'");
            //$resultqq= $database->query("select * from doctor where docid='$id';");
          
            
        
                //$sql1="insert into doctor(docemail,docname,docpassword,docnic,doctel,specialties) values('$email','$name','$password','$nic','$tele',$spec);";
                $sql1="UPDATE doctorss SET doctor_name='$name',doctor_email='$email',specialities ='$spec',phone ='$tele' WHERE  doctor_id= '$id' ";
                $conn->query($sql1);
                
         
                //echo $sql1;
                //echo $sql2;
                $error= '4';
                
     
       
    
        
        
    }else{
        //header('location: signup.php');
        $error='3';
    }
    

    header("location: doctors.php?action=edit&error=".$error."&id=".$id);
    ?>
    
   

</body>
</html>