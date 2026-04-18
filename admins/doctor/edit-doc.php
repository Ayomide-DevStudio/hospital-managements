
    <?php
    session_start();
    sleep(2);
    

    //import database
    include("connection.php");

    if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Doctor') {
        // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }

    $name = $_SESSION['real_name'];

    if($_POST){
        //print_r($_POST);
        $result= $conn->query("select * from doctorss where doctor_name = '$name'");
        $docname=$_POST['name'];
        $oldemail=$_POST["oldemail"];
        $spec=$_POST['spec'];
        $email=$_POST['email'];
        $tele=$_POST['Tele'];
        $id=$_POST['id00'];
        
       
            $error='3';
            $result= $conn->query("select * from doctorss where doctor_email='$email';");
            //$resultqq= $database->query("select * from doctor where docid='$id';");
            if($result->num_rows==1){
                $id2=$result->fetch_assoc()["docid"];
            }else{
                $id2=$id;
            }
            
           
            if($id2!=$id){
                $error='1';
                //$resultqq1= $database->query("select * from doctor where docemail='$email';");
                //$did= $resultqq1->fetch_assoc()["docid"];
                //if($resultqq1->num_rows==1){
                    
            }else{

                //$sql1="insert into doctor(docemail,docname,docpassword,docnic,doctel,specialties) values('$email','$name','$password','$nic','$tele',$spec);";
                $sql1="update doctorss set doctor_email='$email',doctor_name='$name',phone='$tele',specialities='$spec' where doctor_id='$id' ;";
                $conn->query($sql1);

                if ($sql1){
                    echo "<script>alert('Change has been made successfully! ');</script>";
                    echo "<script>window.location.href='settings.php';</script>";
                    exit; 
                }
             
                $error= '4';
                
            }
            
        
    
    
        
        
    }else{
        //header('location: signup.php');
        $error='3';
    }
    

    header("location: settings.php?action=edit&error=".$error."&id=".$id);
    ?>
    
   

</body>
</html>