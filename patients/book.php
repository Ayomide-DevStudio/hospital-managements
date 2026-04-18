 <?php 
 include("connection.php");
 include("functions.php");
 session_start();
 $fname = $_SESSION['fname'];
 $email = $_SESSION['is_logged_in_patient'];

 
// $user_data = check_login($conn);

// sleep(2);

// //to save in db
// if ($_SERVER['REQUEST_METHOD'] == "POST") {
//     $select_dr = $_POST['select_dr'];
//     $text = test_input($_POST['text']);
//     $emailer = test_input($_POST['email']);
//     $appointment_date = $_POST['appointment_date'];

    
//     $emailer = filter_var($emailer, FILTER_SANITIZE_EMAIL); 
// //validation bere!
// if (empty($select_dr)) {
//     echo "you have to select an option";
// }
// if (empty($text)) {
//     echo "field is empty!<br>";
//     if  (is_numeric($text)) {
//         echo "No numbers is required pls!<br>";
//     }
// }

// if (!filter_var($emailer, FILTER_VALIDATE_EMAIL)) {
//     echo "invalid email format.<br>";
//     if (empty($emailer) && empty($appointment_date)){
//         echo "empty fields.....<br>";
//     }
// }

// $email = $_SESSION['email'];
// // to check if email matches with the current session
// if ($emailer !== $email){
// echo "Your email is wrong, input your correct email.";

// } else {
//     $sql = "INSERT INTO book (doctor_selected, comment, email, apointment_date ) VALUES('$select_dr', '$text', '$emailer', '$appointment_date')";

// mysqli_query ($conn, $sql);
// //to send out succes msg
// header("LOCATION: success.php");
// exit();

// }


// }


?>




<!-- <div class="h">
    <h1>Book Appoinment</h1>
</div>


    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" onsubmit="return validateForm();" >
    
    <p style="color: #606060FF;">Choose doctor</p>
    <select name="select_dr" style=" background-color: #606060FF;
    color: #D6ED17FF;
    font-family: roboto; border-radius:25px; padding:2px 10px 2px 10px;" >
        <option value="Dr Sarah johnson">Dr Sarah johnson</option>
        <option value="Dr Marta Stewart">Dr Marta Stewart</option>
        <option value="Dr Irewole Kola">Dr Irewole Kola</option>
        <option value="Dr James Ibori">Dr James Ibori</option>
        <option value="Dr kenny Adunlaye">Dr kenny Adunlaye</option>
        <option value="Dr Abigeal fagbuyi">Dr Abigeal fagbuyi</option>
        <option value="Dr(Prof) John Oladinmu">Dr(Prof) John Oladinmu</option>
        <option value="Dr(prof) Mary Kite">Dr(prof) Mary Kite</option>
        <option value="Dr(prof) oche novelas">Dr(prof) oche novelas</option>
        <option value="Dr(prof) Kayode Ayenuso">Dr(prof) Kayode Ayenuso</option>
        <option value="Dr(prof) Precious Val.">Dr(prof) Precious Val.</option>
        <option value="Dr Magret james">Dr Magret james</option>
        <option value="Dr Ibidun Oyeyemi">Dr Ibidun Oyeyemi</option>
    </select><br><br>
    
    <label style=" color: #606060FF;font-family: roboto;">Your comment:</label><br><br>
        <textarea type="text" name="text" placeholder="Comment......." required style=" background-color: #606060FF;
    color: #D6ED17FF;
    font-family: roboto;"></textarea><br><br>

    <label style=" color: #606060FF;font-family: roboto;">Your Email:</label><br><br>
        <input type="text" name="email" placeholder=" Your email" style=" background-color: #606060FF;
    color: #D6ED17FF;
    font-family: roboto;"><br><br>
        <label for="datepicker"style=" color: #606060FF;font-family: roboto;">Preferred Appointment Date:</label><br><br> 
        <input type="date" id="datepicker" name="appointment_date" onclick="showDatePicker();" required style=" background-color: #606060FF;
    color: #D6ED17FF;
    font-family: roboto;">


        <button name="submit">Submit Request</button>
    </form>



</div>





</body>
</html>  -->






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/admin.css">
        
    <title>Sessions</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
</style>
</head>
<body>
    <?php


    
    date_default_timezone_set('Asia/Kolkata');

    $today = date('Y-m-d');

        
 //echo $userid;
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
                                 <p class="profile-title"><?php echo ($fname) ; ?>..</p>
                                 <p class="profile-subtitle"><?php echo "patient"; ?></p>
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
                    <td class="menu-btn menu-icon-doctor">
                        <a href="doctors.php" class="non-style-link-menu"><div><p class="menu-text">All Doctors</p></a></div>
                    </td>
                </tr>
                
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-session menu-active menu-icon-session-active">
                        <a href="book.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Scheduled Sessions</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="bookings.php" class="non-style-link-menu"><div><p class="menu-text">My Bookings</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Book Session</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-settings">
                        <a href="settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></a></div>
                    </td>
                </tr>
                
            </table>
        </div>
        <?php
    sleep(2);
        include_once("functions.php");
            //doctors
            $doc = "SELECT * FROM doctorss";
            $docs = mysqli_query($conn, $doc);
            $data = mysqli_fetch_assoc($docs);
            $e=$data["doctor_name"];
            $insertkey="";
            $searchtype="All";
           
            if ($_POST){
                $search = test_input($_POST['search']);
                 //search for free date
                 $sqlmain = "SELECT * FROM schedules WHERE doctor_name LIKE'%$search%'";
                 $query = mysqli_query($conn, $sqlmain);

            }

               

                ?>
                  
        <div class="dash-body">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; ">
                <tr >
                    <td width="13%" >
                    <a href="welcome.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                    </td>
                    <td >
                            <form action="" method="post" class="header-search">

                                        <input type="search" name="search" class="input-text header-searchbar" placeholder="Search Doctor name  " list="doctors" value="<?php echo $insertkey ?>">&nbsp;&nbsp;

                                        <input type="Submit" value="Search" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">
                                        <?php
                                             echo '<datalist id="doctors">';
                                         
                                            

                                            


                                            for ($y=0;$y<$docs->num_rows;$y++){
                                                $data = mysqli_fetch_assoc_all($docs);
                                                $d=$data["title"];
                                               
                                                echo "<option value='$d'><br/>";
                                               
                                            };


                                            for ($y=0;$y<$docs->num_rows;$y++){
                                                $data = mysqli_fetch_assoc_all($docs);
                                                $e=$data["doctor_name"];
                                               
                                                echo "<option value='$e'><br/>";
                                                                                         };

                                        echo ' </datalist>';
            ?>
                                        
                                
                                       
                                        </form>
                    </td>
                    <td width="15%">
                        <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">
                            Today's Date
                        </p>
                        <p class="heading-sub12" style="padding: 0;margin: 0;">
                            <?php 

                                
                                echo $today;

                                

                        ?>
                        </p>
                    </td>
                    <td width="10%">
                        <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="img/calendar.svg" width="100%"></button>
                    </td>


                </tr>
                
                
                <tr>
                    <td colspan="4" style="padding-top:10px;width: 100%;" >
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)"><?php echo $searchtype." Sessions"."(".$query->num_rows.")"; ?> </p>
                        <p class="heading-main12" style="margin-left: 45px;font-size:22px;color:rgb(49, 49, 49)"><?php echo $insertkey ; ?> </p>
                    </td>
                    
                </tr>
                
                
               
                <tr>
                   <td colspan="4">
                       <center>
                        <div class="abc scroll">
                        <table width="100%" class="sub-table scrolldown" border="0" style="padding: 50px;border:none">
                            
                        <tbody>
                        
                            <?php

                                
                                

                                if($query->num_rows==0){
                                    echo '<tr>
                                    <td colspan="4">
                                    <br><br><br><br>
                                    <center>
                                    <img src="img/notfound.svg" width="25%">
                                    
                                    <br>
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">We  couldnt find anything related to your keywords !</p>
                                    <a class="non-style-link" href="schedule.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Book Session &nbsp;</font></button>
                                    </a>
                                    </center>
                                    <br><br><br><br>
                                    </td>
                                    </tr>';
                                    
                                }
                                else{
                                    echo $result->num_rows;
                                for ( $x=0; $x<($result->num_rows);$x++){
                                    echo "<tr>";
                                    for($q=0;$q<3;$q++){
                                        $row=$result->fetch_assoc();
                                        if (!isset($row)){
                                            break;
                                        };
                                        //$scheduleid=$row["schedule_id"];
                                        $title=$row["title"];
                                        $docname=$row["doctor_name"];
                                        $scheduledate=$row["date_chosen_by_patient"];
                                        $scheduletime=$row["timestamp"];

                                        // if($scheduleid==""){
                                        //     break;
                                        // }

                                        echo '
                                        <td style="width: 25%;">
                                                <div  class="dashboard-items search-items"  >
                                                
                                 
                                                </div>
                                            </td>';

                                    }
                                    echo "</tr>";
                                    
                                    
                                    echo '<tr>
                                        <td> &nbsp;'.
                                        substr($title,0,30)
                                        .'</td>
                                        <td style="text-align:center;">
                                        '.$docname.'
                                        </td>
                                        
                                        <td style="text-align:center;">
                                            '.substr($scheduledate,0,10).' '.substr($scheduletime,0,5).'
                                        </td>
                                       

                                        <td>
                                        <div style="display:flex;justify-content: center;">
                                        
                                       
                                       <a href="?action=name='.$docname.'" class="non-style-link"><button  class="btn-primary-soft btn button-icon btn-delete"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">Cancel Session</font></button></a>
                                        </div>
                                        </td>
                                    </tr>';
                                    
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

