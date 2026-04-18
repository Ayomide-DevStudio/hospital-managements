
    <?php
    session_start();
    sleep(2);
    //check if the user is logged in with the right credentials
    if ((!isset($_SESSION['is_logged_in_patient'])) && ($_SESSION['is_logged_in_patient'] !== TRUE) && (!isset($_SESSION['fname'])) && (!isset($_SESSION['lname']))) {
       //admin not logged in redirect to the 404 page
       header("HTTP/1.1 404 Not Found");
       include('404.php');
       exit();
   }
       $fname = $_SESSION['fname'];
       $lname = $_SESSION['lname'];
       $email = $_SESSION['is_logged_in_patient'];

    //import database
    include("connection.php");

        //check if user has set security question
        $check="SELECT * FROM secret_qs WHERE email='$email'";
        $execute = mysqli_query($conn, $check);
        if (mysqli_num_rows($execute) > 0){
            //proceed to change password
            echo '<center>
            <div class="container">
                <table border="0">
                  <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: red;" href="welcome.php">&times;</a>
                    <tr>
                        <td colspan="2">
                            <p class="header-text" style="margin-top:15px;">Let Get Started</p>
                            <p class="sub-text">Change your password</p>
                        </td>
                    </tr>
                    <tr>
                        <form action="change.php" method="POST" >
                        <td class="label-td" colspan="2">
                            <label for="name" class="form-label">Name: </label>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td">
                            <input type="text" name="fname" class="input-text" placeholder="First Name" required>
                        </td>
                        <td class="label-td">
                            <input type="text" name="lname" class="input-text" placeholder="Last Name" required>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td" colspan="2">
                            <label for="email" class="form-label">Email: </label>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td" colspan="2">
                            <input type="text" name="email" class="input-text" placeholder="Email" required>
                        </td>
                    </tr>
                    <tr>
                    <td class="label-td" colspan="2">
                        <label for="pass" class="form-label">Old-Password: </label>
                    </td>
                    </tr>
                    <tr>
                    <td class="label-td" colspan="2">
                        <input type="password" name="old-pass" class="input-text" placeholder="Enter your old Password" required>
                    </td>
                </tr>
                    <tr>
                        <td class="label-td" colspan="2">
                            <label for="pass" class="form-label">New-Password: </label>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-td" colspan="2">
                            <input type="password" name="npassword" class="input-text" placeholder="Enter your new Password" required>
                        </td>
                    </tr>
                    <tr>
                    <td class="label-td" colspan="2">
                        <label for="pass" class="form-label">Security Question: </label>
                    </td>
                </tr>
                <tr>
                    <td class="label-td" colspan="2">
                        <input type="text" name="secret" class="input-text" placeholder="Enter your scret question" required>
                    </td>
                </tr>
               
                    <tr>
                        <td class="label-td" colspan="2">
                        </td>
                    </tr>
        
                    <tr>
                        <td>
                            <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                        </td>
                        <td>
                            <input type="submit" value="Next" class="login-btn btn-primary btn">
                        </td>
        
                    </tr>
                
        
                            </form>
                    </tr>
                </table>
        
            </div>
        </center>';
        } else{
          echo '  <div id="popup1" class="overlay">
                            <div class="popup" >
                            <center>
                            <div class="container"style="width:400px;">
        <table border="0">
          <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: red;" href="welcome.php">&times;</a>
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Set Security Question</p>
                    <p class="sub-text"> password needed to set security question</p>
                </td>
            </tr>
            <tr>
                <form action="editor.php" method="POST" >
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Password: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="password" name="pass" class="input-text" placeholder="Password" required>
                </td>
                <td class="label-td">
                    <input type="text" name="hos_id" Value="MTU0000-00-000000"class="input-text" placeholder="Hospital Id" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="email" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="email" name="email" class="input-text" placeholder="Email" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="pass" class="form-label">Secret Question: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <input type="text" name="secret" class="input-text" placeholder="Enter your secret question" required>
                </td>
            </tr>
       
            <tr>
                <td class="label-td" colspan="2">
                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset" value="Reset" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input type="submit" value="Next" class="login-btn btn-primary btn">
                </td>

            </tr>

                    </form>
                  
            </tr>
        </table>
                            </center>
                            </div>
                            </div>';
        }
echo "<center>";
        if (isset($_GET['error'])) {
            $msg = urldecode($_GET['error']); // Decode the message from the URL
            echo '<p style="color: red;font-size: 25px; font-weight: bold;font-family: fantasy;">' . htmlspecialchars($msg) . '</p>';
            echo "  <script>
                setTimeout(function() {
                    window.location.href = 'edit-user.php';
                }, 15000);
            </script>";
        }
echo "</center>";

    // if($_POST){

    //     $result= $conn->query("select * from webuser");
    //     $name=$_POST['name'];
    //     $nic=$_POST['nic'];
    //     $oldemail=$_POST["oldemail"];
    //     $address=$_POST['address'];
    //     $email=$_POST['email'];
    //     $tele=$_POST['Tele'];
    //     $password=$_POST['password'];
    //     $cpassword=$_POST['cpassword'];
    //     $id=$_POST['id'];
        
    //     if ($password==$cpassword){
    //         $error='3';

    //         $sqlmain= "select patient.pid from patient inner join webuser on patient.pemail=webuser.email where webuser.email=?;";
    //         $stmt = $database->prepare($sqlmain);
    //         $stmt->bind_param("s",$email);
    //         $stmt->execute();
    //         $result = $stmt->get_result();
    //         //$resultqq= $database->query("select * from doctor where docid='$id';");
    //         if($result->num_rows==1){
    //             $id2=$result->fetch_assoc()["pid"];
    //         }else{
    //             $id2=$id;
    //         }
            

    //         if($id2!=$id){
    //             $error='1';
    //             //$resultqq1= $database->query("select * from doctor where docemail='$email';");
    //             //$did= $resultqq1->fetch_assoc()["docid"];
    //             //if($resultqq1->num_rows==1){
                    
    //         }else{

    //             //$sql1="insert into doctor(docemail,docname,docpassword,docnic,doctel,specialties) values('$email','$name','$password','$nic','$tele',$spec);";
    //             $sql1="update patient set pemail='$email',pname='$name',ppassword='$password',pnic='$nic',ptel='$tele',paddress='$address' where pid=$id ;";
    //             $database->query($sql1);
    //             echo $sql1;
    //             $sql1="update webuser set email='$email' where email='$oldemail' ;";
    //             $database->query($sql1);
    //             echo $sql1;
                
    //             $error= '4';
                
    //         }
            
    //     }else{
    //         $error='2';
    //     }
    
    
        
        
    // }else{
    //     //header('location: signup.php');
    //     $error='3';
    // }
    

    // header("location: settings.php?action=edit&error=".$error."&id=".$id);
    ?>
    
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/signup.css">
  
</head>
<body>
</body>
</html>