
    <?php
    session_start();
    sleep(2);
    

    //import database
    include("connection.php");

    if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
        // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }
    $userid = $_SESSION['logged_in_staff_id'];
    $name = $_SESSION['staff_name'];

    if($_POST){
        //print_r($_POST);
        $result= $conn->query("select * from staff_ids where staff_id='$userid'");
        $docname=$_POST['name'];
        $oldemail=$_POST["oldemail"];
        $email=$_POST['email'];
        $id=$_POST['id00'];
        
       
            $error='3';
            $result= $conn->query("select * from staff_ids where staff_id='$id'");
            //$resultqq= $database->query("select * from doctor where docid='$id';");
            if($result->num_rows==1){
                $id2=$result->fetch_assoc()["staff_id"];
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
                $sql1="update staff_ids set email='$email',name='$name' where staff_id='$userid' ;";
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