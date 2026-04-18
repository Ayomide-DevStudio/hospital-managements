<?php
session_start();
sleep(2);


// //check if the user is logged in with the right credentials
// if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name'])) {
//     // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
//     header("HTTP/1.1 404 Not Found");
//     include('404.php');
//     exit();
// }
// $name = $_SESSION['staff_name'];


// echo "<style>

//             body {
//                 background-color: #606060FF;
//             }
//             table {
//                 width: 100%;
//                 border-collapse: collapse;
//                 margin-top: 20px;
//             }
//             th, td, ul {
//                 border: 5px solid #606060FF;
//                 padding: 10px;
//                 color: black;
            
//             }
//             td {
//                 background-color: #D6ED17FF;
//             }
//             h2, li {
//                 background-color: #D6ED17FF;
//                 color: black;
//                 padding: 1%;
//                 border-radius: 35px;
//             }
//             a, details {
//                 display: inline-block;
//                 margin: 10px;
//                 border: 5px solid;
//                 padding: 10px 20px;
//                 border-radius: 5px;
//                 text-decoration: none;
//                 color: #D6ED17FF;
//                 transition:  background-color 0.8s,
//                 color 0.8s;
//             }
//             a:hover {
//             background-color: #D6ED17FF;
//             color: #606060FF;
//             }
//             a:active {
//                 opacity: 0.6;
//             }
//             @media screen and (max-width: 600px) {
//                 .login {
//                 width: calc(100% - 20px);
//             } 
//             body {
//                 padding: 10px;
//             }

//             }
//             .discharge {
//                 display: inline-block;
//                 background-color: darkcyan;
//                 margin: 10px;
//                 border: 5px solid;
//                 padding: 10px 20px;
//                 border-radius: 5px;
//                 text-decoration: none;
//                 color: #D6ED17FF;
//                 transition:  background-color 0.8s,
//                 color 0.8s;
//             }
//             .discharge:hover {
//                 background-color: #D6ED17FF;
//                 color: #606060FF;
//                 }
//                 .discharge:active {
//                     opacity: 0.6;
//                 }
// </style>";
 
// echo '<a href="welcome_nurse.php">&times;</a>';


// //fetch patients details
// $due_for_discharge = "SELECT hospital_id,fullname,email,sex,age,date_admitted,discharge FROM admitted ";

// $discharge_query = $conn ->query($due_for_discharge);


// //check if there are patients exceeding their time
// if ($discharge_query->num_rows > 0 ){
//     echo "<div class='login'>";
//     echo "<h2 style='text-align: center;'>Patients Due For Discharge</h2>";
//     echo "<table border ='1'>";
//     echo "<tr>
    
//     <td>Title</td>
//     <td>Name</td>
//     <td>Email</td>
//     <td>Sex</td>
//     <td>Age</td>
//     <td>Bloodgroup</td>
//     <td>Genotype</td>
//     <td>Date Admitted</td>
//     <td>Discharge Date </td>
//     <td>Status</td>
//     </tr>";

//     while($rows = $discharge_query->fetch_assoc()){
//         $discharge_status = ($rows['date_discharge'] <= date('Y-m-d')) ? "Exceeded Discharge Date": "Due For Discharge Soon";
//         echo "<tr>
        
//         <td>".$rows['title']."</td>
//         <td>".$rows['name']."</td>
//         <td>".$rows['email']."</td>
//         <td>".$rows['sex']."</td>
//         <td>".$rows['age']."</td>
//         <td>".$rows['bloodgroup']."</td>
//         <td>".$rows['genotype']."</td>
//         <td>".$rows['date_admitted']."</td>
//         <td>".$rows['date_discharge']."</td>
//         <td>".$discharge_status."</td>
//         </tr>";
//     }
//     echo "</table>";
//     echo "</div>";
// } else {
//     echo "No patients are due for discharge at this time!<br><br><br>";
// }

// echo "<br><br><br><br>";




// //handles the deletion..
// echo "<div class='login'>";

//       //delete user if requested
//     if (isset($_POST['discharge'])){
//       $discharge = $_POST['name'];
//         //then go ahead to delete

//         $discharge_query = "DELETE FROM admitted where fullname = '$discharge' ";
//         if (mysqli_query($conn, $discharge_query) === TRUE) {
//             header("LOCATION: success.php?type=discharge");

//         } else {
//             echo "error deleting user.....<br>";
//         }
//     } 


//     //fetch patients details from db

//     $sql = "SELECT * FROM admitted";

//     $result= $conn->query($sql);

//     if ($result->num_rows > 0) {
//         while ($rows = $result->fetch_assoc()){
//             echo " <h2 style='text-align: center;'>Discharge Action</h2>";
//             // echo "<ul>";
//             echo "<li style='text-align: center;'>
//             {$rows['name']}-<form method='POST'><input type='hidden' name='name' value='{$rows['name']}'><input type='submit' name='discharge' value='Discharge' class='discharge'></form>
            
//             </li>";
//         } 
        
//     } else {
//         echo "No patients found<br><br>";
//     }



//     echo "<details style='border: none; margin: 63px 0 0 43%; font-size: 25px; cursor: pointer;' > <summary>Edit Patient Profile</summary><a href='edit.php'>Edit</a></details>";

//     echo "</div>";

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
        
    <title>Patient's Discharge</title>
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

   
        //check if the user is logged in with the right credentials
        if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Nurse') {
            // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
            header("HTTP/1.1 404 Not Found");
            include('404.php');
            exit();
        }
        $name = $_SESSION['staff_name'];
 

    //import database
    include("connection.php");
    include("functions.php");

    
    ?>
    <div class="container">
        <div class="menu">
            <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px" >
                                    <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title"><?php echo $name;?></p>
                                    <p class="profile-subtitle">Nurse</p>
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
                    <td class="menu-btn menu-icon-dashbord" >
                        <a href="welcome_nurse.php" class="non-style-link-menu"><div><p class="menu-text">Dashboard</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor ">
                        <a href="doctors.php" class="non-style-link-menu "><div><p class="menu-text">Doctors</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-schedule">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Schedule</p></div></a>
                    </td>
                </tr>
                <!-- <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="appointment.php" class="non-style-link-menu"><div><p class="menu-text">Appointment</p></a></div>
                    </td>
                </tr> -->
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-appointment  menu-active menu-icon-appoinment-active">
                        <a href="discharge.php" class="non-style-link-menu  non-style-link-menu-active"><div><p class="menu-text">Discharge</p></a></div>
                    </td>
                </tr>

            </table>
        </div>
        <div class="dash-body">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; ">
                <tr >
                    <td width="13%">

                    <a href="welcome_nurse.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                        
                    </td>
                    <td>
                        
                        <form  method="post" class="header-search">

                            <input type="search"  name="search" class="input-text header-searchbar" placeholder="Search Patient name or Email" list="patient">&nbsp;&nbsp;
                            
                            <?php
                         
                            echo '<datalist id="patient">';
                            $list11 = $conn->query("SELECT hospital_id, title,fullname,email, discharge, time FROM admitted;");

                        //     for ($y=0;$y<$list11->num_rows;$y++){
                        //         $row00=$list11->fetch_assoc();
                        //         $d=$row00["hospital_id"];
                        //         $c=$row00["title"];
                        //         $b=$row00["fullname"];
                        //         $a=$row00["email"];
                        //         $z=$row00["discharge"];
                        //         $y=$row00["time"];
                        //         echo "<option value='$d'><br/>";
                        //         echo "<option value='$c'><br/>";
                        //         echo "<option value='$b'><br/>";
                        //         echo "<option value='$a'><br/>";
                        //         echo "<option value='$z'><br/>";
                        //         echo "<option value='$y'><br/>";
                        //     };

                        echo ' </datalist>';  
?>
                            
                       
                            <input type="Submit"  value="Search" name="search" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;"> 
                        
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
                        <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="../img/calendar.svg" width="100%"></button>
                    </td>


                </tr>
               
                
                <tr>
                    <td colspan="4" style="padding-top:10px;">
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">All Admitted Patients (<?php echo $list11->num_rows; ?>)</p>
                    </td>
                    
                </tr>
                <?php
                    if($_POST){
                        $keyword=test_input($_POST['search']);

                        
                        $sqlmain= "SELECT * FROM admitted WHERE email='$keyword' or fullname='$keyword' or email like '$keyword%' or fullname like '%$keyword' or hospital_id like '%$keyword%' ";

                        $result = mysqli_query($conn, $sqlmain);
    
                        // Check if there are results
                        if ($result && mysqli_num_rows($result) > 0) {
                            echo '
                                <div id="popup1" class="overlay">
                                    <div class="popup">
                                        <center>
                                            <h2>Record(s) found!</h2>
                                            <a class="close" href="view_bio.php">&times;</a>
                                            <div class="content">
                                                <div style="overflow-x:auto;">
                                                    <table class="sub-table scrolldown" style="width: 100%;">
                                                        <thead>
                                                            <tr>
                                                                <th>Patient Id. </th>
                                                                <th> Title  </th>
                                                                <th> FullName </th>
                                                                <th> Email </th>
                                                                <th> Sex </th>
                                                                <th> Age </th>
                                                                <th> Date Admitted </th>
                                                                <th> Discharge Date </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>';
                        
                            while ($rows = mysqli_fetch_assoc($result)) {
                                $hos = $rows["hospital_id"];
                                $titles = $rows["title"];
                                $names = $rows["fullname"];
                                $emails = $rows["email"];
                                $sexs = $rows["sex"];
                                $ages = $rows["age"];
                                $date = $rows["date_admitted"];
                                $discharge = $rows["discharge"];
                        
                                echo '
                                    <tr>
                                        <td>'.$hos.'</td>
                                        <td>'.$titles.'</td>
                                        <td>'.$names.'</td>
                                        <td>'.$emails.'</td>
                                        <td>'.$sexs.'</td>
                                        <td>'.$ages.'</td>
                                        <td>'.$date.'</td>
                                        <td>'.$discharge.'</td>
                                        
                                    </tr>';
                            }
                        
                            echo '
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </center>
                                    </div>
                                </div>';
                        } else {
                            // If no records found, display appropriate message
                            echo '
                                <div id="popup1" class="overlay">
                                    <div class="popup">
                                        <center>
                                            <h2>No records found for "'.$keyword.'"</h2>
                                            <a class="close" href="discharge.php">&times;</a>
                                        </center>
                                    </div>
                                </div>';
                        }
                        
                                    
                     }//else{
                    //     // $sqlmain= "SELECT * FROM  generated_ids INNER JOIN profiles_upload ON generated_ids.email=profiles_upload.email";
                    //     echo 'No records for '.$keyword.'';

                    // }
                    $sqlmain= "SELECT * FROM admitted ";


                ?>
                  
                <tr>
                   <td colspan="4">
                       <center>
                        <div class="abc scroll">
                        <table width="95%" height="20%" class="sub-table scrolldown"  style="border-spacing:0;">
                        <thead>
                        <tr>
                            <th class="table-headin">
                                    
                                
                                    Patient Id.
                               
                               </th>
                                    <th class="table-headin">
                                    
                                
                                     Title
                                
                                </th>
                        
                                <th class="table-headin">
                                    
                                
                                     Fullname
                                
                                </th>
                                <th class="table-headin">
                                    
                                
                                    Email
                                    
                                </th>
                                <th class="table-headin">
                                
                            
                                    Sex
                                
                                </th>
                                <th class="table-headin">
                                    
                                    Age
                                    
                                </th>
                                <th class="table-headin">
                                    
                                 Admission Date
                                    
                                
                                <th class="table-headin">
                                    
                                   Discharge date
                                    
                               
                                <th class="table-headin">
                                    
                                    Action
                                     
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
                                    <img src="../img/notfound.svg" width="25%">
                                    
                                    <br>
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">No patient(s) available at the moment!</p>
                                    <a class="non-style-link" href="patient.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Show all Patients &nbsp;</font></button>
                                    </a>
                                    </center>
                                    <br><br><br><br>
                                    </td>
                                    </tr>';
                                    
                                }
                                else{
                                for ( $x=0; $x<$result->num_rows;$x++){
                                    $row=$result->fetch_assoc();
                                    $nic=$row["hospital_id"];
                                    $fname=$row["title"];
                                    $mname=$row["fullname"];
                                    $lname=$row["email"];
                                    $email=$row["sex"];
                                    $age=$row["age"];
                                    $address=$row["date_admitted"];
                                    $sex=$row["discharge"];
                                  
                                    
                                    echo ' <tr>
                                      <th> &nbsp;'.
                                        substr($nic,0,35)
                                        .'</th>
                                        <th> &nbsp;'.
                                        substr($fname,0,35)
                                        .'</th>
                                         <th> &nbsp;'.
                                        substr($mname,0,75)
                                        .'</th>
                                         <th> &nbsp;'.
                                        substr($lname,0,35)
                                        .'</th>
                                        <th>
                                        '.substr($email,0,25).'
                                        </th>
                                        <th>
                                            '.substr($age,0,10).'
                                        </th>
                                        <th>
                                        '.substr($address,0,50).'
                                         </th>
                                        <th>
                                        '.substr($sex,0,10).'
                                        </th>
                                        <th >
                                        <div style="display:flex;justify-content: center;">
                                        <form method="GET">
                                        <a href="?action=view&id='.$lname.'" class="non-style-link"><input type="Submit"  value="Discharge" name="delete" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;"></a>
                                        </form>
                                        </div>
                                        </th>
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
                       <!-- view the patient -->
                <!-- <a href="?action=view&id='.$fname.'" class="non-style-link"><button  class="btn-primary-soft btn button-icon btn-view"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">View</font></button></a> -->
                        
            </table>
        </div>
    </div>
    <?php 


                                
                                             //delete query
                                if (isset($_GET['delete'])){
                            
                                    $check = "SELECT  * FROM admitted WHERE hospital_id = '$nic' && discharge = '$sex'  ";
                                    $checker = mysqli_query($conn, $check);
                                  if ( isset($checker)){

                                      $delete = "DELETE FROM admitted WHERE hospital_id = '$nic' && discharge = '$sex'  || fullname = '$mname'  ";
                                  $deleted = mysqli_query($conn, $delete);
                                  if (($deleted)){
                                      echo" <script>window.location.href = 'discharge.php' ;</script>";
                                      exit;
                                  }
                                 
                           
                                
                                  }
                                  
                               }
                                
    // if($_GET){
        
    //     $id=$_GET["id"];
    //     $action=$_GET["action"];
    //         $sqlmain= "SELECT * FROM profiles_upload INNER JOIN generated_ids ON profiles_upload.firstname=generated_ids.firstname WHERE email = '$email' ";
    //         $result= $conn->query($sqlmain);
    //         $row=$result->fetch_assoc();
    //         $fname=$row["firstname"];
    //         $mname=$row["middlename"];
    //         $lname=$row["lastname"];
    //         $email=$row["email"];
    //         $nic=$row["patient_id"];
    //         $dob=$row["dob"];
    //         $tele=$row["telephone"];
    //         $address=$row["address"];
    //         echo '
    //         <div id="popup1" class="overlay">
    //                 <div class="popup">
    //                 <center>
    //                     <a class="close" href="patient.php">&times;</a>
    //                     <div class="content">

    //                     </div>
    //                     <div style="display: flex;justify-content: center;">
    //                     <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                        
    //                         <tr>
    //                             <td>
    //                                 <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">View Details.</p><br><br>
    //                             </td>
    //                         </tr>
    //                         <tr>
                                
    //                             <td class="label-td" colspan="2">
    //                                 <label for="name" class="form-label">Patient ID: </label>
    //                             </td>
    //                         </tr>
    //                         <tr>
    //                             <td class="label-td" colspan="2">
    //                                 P-'.$nic.'<br><br>
    //                             </td>
                                
    //                         </tr>
                            
    //                         <tr>
                                
    //                             <td class="label-td" colspan="2">
    //                                 <label for="name" class="form-label">FirstName: </label>
    //                             </td>
    //                         </tr>
    //                         <tr>
    //                             <td class="label-td" colspan="2">
    //                                 '.$fname.'<br><br>
    //                             </td>
                                
    //                         </tr>
    //                          <tr>
                                
    //                             <td class="label-td" colspan="2">
    //                                 <label for="name" class="form-label">MiddleName: </label>
    //                             </td>
    //                         </tr>
    //                         <tr>
    //                             <td class="label-td" colspan="2">
    //                                 '.$mname.'<br><br>
    //                             </td>
                                
    //                         </tr>
    //                          <tr>
                                
    //                             <td class="label-td" colspan="2">
    //                                 <label for="name" class="form-label">LastName: </label>
    //                             </td>
    //                         </tr>
    //                         <tr>
    //                             <td class="label-td" colspan="2">
    //                                 '.$lname.'<br><br>
    //                             </td>
                                
    //                         </tr>
    //                         <tr>
    //                             <td class="label-td" colspan="2">
    //                                 <label for="Email" class="form-label">Email: </label>
    //                             </td>
    //                         </tr>
    //                         <tr>
    //                             <td class="label-td" colspan="2">
    //                             '.$email.'<br><br>
    //                             </td>
    //                         </tr>
    //                         <tr>
    //                             <td class="label-td" colspan="2">
    //                                 <label for="Tele" class="form-label">Telephone: </label>
    //                             </td>
    //                         </tr>
    //                         <tr>
    //                             <td class="label-td" colspan="2">
    //                             '.$tele.'<br><br>
    //                             </td>
    //                         </tr>
    //                         <tr>
    //                             <td class="label-td" colspan="2">
    //                                 <label for="spec" class="form-label">Address: </label>
                                    
    //                             </td>
    //                         </tr>
    //                         <tr>
    //                         <td class="label-td" colspan="2">
    //                         '.$address.'<br><br>
    //                         </td>
    //                         </tr>
    //                         <tr>
                                
    //                             <td class="label-td" colspan="2">
    //                                 <label for="name" class="form-label">Date of Birth: </label>
    //                             </td>
    //                         </tr>
    //                         <tr>
    //                             <td class="label-td" colspan="2">
    //                                 '.$dob.'<br><br>
    //                             </td>
                                
    //                         </tr>
    //                         <tr>
    //                             <td colspan="2">
    //                                 <a href="patient.php"><input type="button" value="OK" class="login-btn btn-primary-soft btn" ></a>
                                
                                    
    //                             </td>
                
    //                         </tr>
                           

    //                     </table>
    //                     </div>
    //                 </center>
    //                 <br><br>
    //         </div>
    //         </div>
    //         ';
        
    // };

?>
</div>

</body>
</html>