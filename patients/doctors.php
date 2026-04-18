<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/admin.css">
        
    <title>Doctors</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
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
</style>
</head>
<body>
    <?php

    //learn from w3schools.com

    session_start();
    $fname = $_SESSION['fname'];
    $lname = $_SESSION['lname'];
    $emails = $_SESSION['is_logged_in_patient'];

    // if(isset($_SESSION["user"])){
    //     if(($_SESSION["user"])=="" or $_SESSION['usertype']!='p'){
    //         header("location: ../login.php");
    //     }else{
    //         $useremail=$_SESSION["user"];
    //     }

    // }else{
    //     header("location: ../login.php");
    // }
    

    //import database
    include("connection.php");
    
    $isOnline= "";
    $result001= $conn->query("SELECT is_online FROM patient WHERE email ='$emails'");
     ($patientrow = $result001->fetch_assoc()) ;
        //$loginCount = $patientrow["login_count"];
        $isOnline = $patientrow["is_online"];
    
    
    if ($isOnline) {
        $online = '<div class="status online"><span class="tick">&#10004;</span>Online</div>';
    } else {
        $offline = '<div class="status offline">Offline</div>';}
    ?>
    <div class="container">
        <div class="menu">
            <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px" >
                                    <img src="img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title"><?php echo substr($fname,0,45);  ?></p>
                                    <p class="profile-subtitle"><?php echo "patient";  ?></p>
                                    <p class="profile-subtitle"><?php echo $online ;?></p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                <a href="logout.php" ><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                    </table>
                    </td>
                
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-home " >
                        <a href="welcome.php" class="non-style-link-menu "><div><p class="menu-text">Home</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor menu-active menu-icon-doctor-active">
                        <a href="doctors.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">All Doctors</p></a></div>
                    </td>
                </tr>
                
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-session">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Scheduled Sessions</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="bookings.php" class="non-style-link-menu"><div><p class="menu-text">My Bookings</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-settings">
                        <a href="settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></a></div>
                    </td>
                </tr>
                
            </table>
        </div>
        <div class="dash-body">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; ">
                <tr >
                    <td width="13%">
                        <a href="book.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td>
                        
                        <form action="" method="post" class="header-search">

                            <input type="search" name="search" class="input-text header-searchbar" placeholder="Search Doctor name " list="doctors">&nbsp;&nbsp;
                            
                            <?php
                                echo '<datalist id="doctors">';
                                $list11 = $conn->query("select  title, doctor_name,specialities from  doctorss;");

                                for ($y=0;$y<$list11->num_rows;$y++){
                                    $row00=$list11->fetch_assoc();
                                    $d=$row00["title"];
                                    $c=$row00["doctor_name"];
                                    $e=$row00["specialities"];
                                    echo "<option value='$d'><br/>";
                                    echo "<option value='$c'><br/>";
                                    echo "<option value='$e'><br/>";
                                };

                            echo ' </datalist>';
?>
                            
                       
                            <input type="Submit" value="Search" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">
                        
                        </form>
                        
                    </td>
                    <td width="15%">
                        <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">
                            Today's Date
                        </p>
                        <p class="heading-sub12" style="padding: 0;margin: 0;">
                            <?php 
                        date_default_timezone_set('Asia/Kolkata');

                        $date = date('Y-m-d');
                        echo $date;
                        ?>
                        </p>
                    </td>
                    <td width="10%">
                        <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="img/calendar.svg" width="100%"></button>
                    </td>


                </tr>
               
                
                <tr>
                    <td colspan="4" style="padding-top:10px;">
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">All Doctors (<?php echo $list11->num_rows; ?>)</p>
                    </td>
                    
                </tr>
                <?php
                $keyword="";
                    if($_POST && isset($_POST["search"])){
                        $keyword=$_POST["search"];
                        
                        $sqlmain= "SELECT* FROM doctorss WHERE doctor_name LIKE '$keyword%' OR doctor_name LIKE '%$keyword' OR doctor_name LIKE '%$keyword%'";
                    }else{
                        $sqlmain= "SELECT * FROM doctorss ORDER BY id DESC";

                    }



                ?>
                  
                <tr>
                   <td colspan="4">
                       <center>
                        <div class="abc scroll">
                        <table width="93%" class="sub-table scrolldown" border="0">
                        <thead>
                        <tr>
                                <th class="table-headin">
                                    
                                
                                
                                
                                </th>
                                <th class="table-headin">
                                    Doctor Name
                                </th>
                                <th class="table-headin">
                                    Doctor Email
                                </th>
                                <th class="table-headin">
                                    
                                    Specialties
                                    
                                </th>
                                <th class="table-headin">
                                    
                                    Events
                                    
                                </tr>
                        </thead>
                        <tbody>
                        
                            <?php

                                
                                $result= $conn->query($sqlmain);

                                if($result->num_rows==0){
                                    echo '<tr>
                                    <td colspan="4">
                                    <br><br><br><br>
                                    <center>
                                    <img src="img/notfound.svg" width="25%">
                                    
                                    <br>
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">We couldnt find anything related to your keywords !</p>
                                    <a class="non-style-link" href="doctors.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Show all Doctors &nbsp;</font></button>
                                    </a>
                                    </center>
                                    <br><br><br><br>
                                    </td>
                                    </tr>';
                                    
                                }
                                else{
                                for ( $x=0; $x<$result->num_rows;$x++){
                                    $row=$result->fetch_assoc();
                                    $title=$row["title"];
                                    $name=$row["doctor_name"];
                                    $email=$row["doctor_email"];
                                    $spe=$row["specialities"];
                                    // $spcil_res= $database->query("select sname from specialties where id='$spe'");
                                    // $spcil_array= $spcil_res->fetch_assoc();
                                    // $spcil_name=$spcil_array["sname"];
                                    echo '<tr>
                                        <th> &nbsp;'.
                                        substr($title,0,10)
                                        .'</th>
                                        <th>
                                        '.substr($name,0,30).'
                                        </th>
                                         <th>
                                        '.substr($email,0,40).'
                                        </th>
                                        <th>
                                            '.substr($spe,0,40).'
                                        </th>

                                        <td>
                                        <div style="display:flex;justify-content: center;">
                                        
                                        <a href="?action=view&id='.$name.'" class="non-style-link"><button  class="btn-primary-soft btn button-icon btn-view"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">View</font></button></a>
                                       &nbsp;&nbsp;&nbsp;
                                       <form method="POST">
                                       <a  class="non-style-link"><button name="fav" value="favorite" class="btn-primary-soft btn "  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">Fav Doc.</font></button></a>
                                       </form>
                                        </div>
                                        </td>
                                    </tr>';
                                    

                                    if ($_POST){
                              
                                        $fav='NULL';
                                         $fav = $_POST['fav'];
                                            //check if the patient has a special doctor
                                            $select = "SELECT * FROM fav_doctor WHERE patient_email = '$emails'";
                                            $sel = mysqli_query($conn,$select);
                                            if ($sel && mysqli_num_rows($sel) == 1){
                                                echo "No more slot available for you";
                                            }else{
                                                $insert = "INSERT INTO fav_doctor(patient_name,patient_email,doctor_name,doctor_email,fav) VALUES('$fname $lname','$emails','$name','$email','$fav')";
                                                $querys=mysqli_query($conn, $insert);
                                                if($querys){
                                                    echo "<script>alert('Congratulations! Dr $name is now your personal doctor.');</script>";
                                                    echo "<script>window.location.href='doctors.php';</script>";
                                                    exit; 
                                                }else{
                                                    echo "WARNINGS: Couldnt complete task!!";
                                                }
                                            }
                                          
                                     
                                       }
                                }
                            }
                            if($_GET){

                                $id = $_GET["id"];
                                $action = $_GET["action"];
                            
                                if ($action == 'view') {
                                    $sqlmain = "SELECT * FROM doctorss WHERE doctor_name = ?";
                                    $stmt = $conn->prepare($sqlmain);
                                    $stmt->bind_param("s", $id);  // Assuming $id contains the doctor's name
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                
                                    if ($row) {
                                        $Dname = $row["doctor_name"];
                                        $Demail = $row["doctor_email"];
                                        $spe = $row["specialities"];
                                        $tele = $row["phone"];
                                        $Did = $row["doctor_id"];
                                
                                        echo '
                                        <div id="popup1" class="overlay" style="display: block;">
                                            <div class="popup" style="max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; position: relative;">
                                                <a class="close" href="doctors.php" style="position: absolute; top: 10px; right: 15px; text-decoration: none; font-size: 20px;">&times;</a>
                                                <center>
                                                    <div class="content" style="font-size: 24px; font-weight: bold; margin-bottom: 20px;">Doctor\'s Details</div>
                                                
                                                        <table width="100%" class="sub-table scrolldown add-doc-form-container" border="0">
                                                            <tr>
                                                                <td colspan="2">
                                                                    <p style="text-align: left; font-size: 20px; font-weight: 500;">View Details</p><br><br>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="label-td" colspan="2"><label for="name" class="form-label">Name: </label></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="label-td" colspan="2">Dr '.$Dname.'<br><br></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="label-td" colspan="2"><label for="Email" class="form-label">Email: </label></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="label-td" colspan="2">'.$Demail.'<br><br></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="label-td" colspan="2"><label for="nic" class="form-label">Doctor ID: </label></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="label-td" colspan="2">'.$Did.'<br><br></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="label-td" colspan="2"><label for="Tele" class="form-label">Telephone: </label></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="label-td" colspan="2">'.$tele.'<br><br></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="label-td" colspan="2"><label for="spec" class="form-label">Specialties: </label></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="label-td" colspan="2">'.$spe.'<br><br></td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2" style="text-align: center;">
                                                                    <a href="doctors.php"><input type="button" value="OK" class="login-btn btn-primary-soft btn"></a>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </center>
                                                <br><br>
                                            </div>
                                        </div>
                                        ';
                                    } 
                                }
                                
                        }
                           
                            ?>
 
                            </tbody>

                        </table>
                        </div>
                        </center>
                   </td> 
                </tr>
                       
                        
                        
            </table>
        </div>
    </div>
   
</div>

</body>
</html>