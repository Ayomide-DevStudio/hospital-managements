<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
        
    <title>Patients</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table {
            width: 100%; /* Full width of parent container */
            max-width: 100%; /* Ensure it doesn't exceed the parent container */
        }

/* Optional: Ensure table content scrolls if it exceeds parent container height */
        .table-wrapper {
            display: flex;
            justify-content: center;
            overflow-x: auto; /* Horizontal scroll if necessary */
            overflow-y: auto; /* Vertical scroll if necessary */
            max-height: 80vh; /* Adjust max height based on your design needs */
            height: 450px;
        }
</style>
<style>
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

    if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Doctor') {
        // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
        header("HTTP/1.1 404 Not Found");
        include('404.php');
        exit();
    }

    $name = $_SESSION['real_name'];
    

    //import database
    include("connection.php");
    include("functions.php");
    $userrow = $conn->query("select * from doctorss where doctor_name='$name'");
    $userfetch=$userrow->fetch_assoc();
    $userid= $userfetch["doctor_id"];
    $username=$userfetch["doctor_name"];

    if (isset($_SESSION['isOnline'])) {
        $isOnlined = $_SESSION['isOnline'];
    } else {
        $isOnlined= $_SESSION['isOffline'];
    }



    //echo $userid;
    //echo $username;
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
                                    <p class="profile-title"><?php echo substr($username,0,43)  ?></p>
                                    <p class="profile-subtitle"><?php echo "Doctor"  ?></p>
                                    <p class="profile-subtitle"><?php echo $isOnlined ;?></p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <a href="../logout.php" ><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                    </table>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-dashbord" >
                        <a href="welcome_doctor.php" class="non-style-link-menu "><div><p class="menu-text">Dashboard</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">My Appointments</p></a></div>
                    </td>
                </tr>
                
              
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-patient menu-active menu-icon-patient-active">
                        <a href="patient.php" class="non-style-link-menu  non-style-link-menu-active"><div><p class="menu-text">My Patients</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-settings   ">
                        <a href="settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></a></div>
                    </td>
                </tr>
                
            </table>
        </div>
        <?php       

$sqlmain = "SELECT * FROM profiles_upload";
$selecttype="My";
$current="My patients Only";
// Handle form submissions
if ($_POST) {
    if (isset($_POST["search"])) {
        $keyword = $conn->real_escape_string($_POST["search12"]);
        $sqlmain = "SELECT * FROM profiles_upload WHERE firstname='$keyword' OR lastname='$keyword' OR middlename LIKE '$keyword%' OR email LIKE '%$keyword%'";
    }

    if (isset($_POST["filter"])) {
        if ($_POST["showonly"] == 'all') {
            $selecttype="All";
            $current="All patients";
            $sqlmain = "SELECT * FROM profiles_upload";
        } else {
            // Adjust this query according to your logic
            $sqlmain = "SELECT * 
            FROM profiles_upload pu
            INNER JOIN fav_doctor fd ON pu.email = fd.patient_email
            WHERE fd.doctor_name = '$username'
            AND fd.fav = 'favorite'";
            $selecttype="My";
            $current="My patients Only";
        }
    }
}

// Query execution
$result = $conn->query($sqlmain);

                    $sqlmain1= "select * from fav_doctor";
                ?>
        <div class="dash-body">
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; ">
                <tr >
                    <td width="13%">

                    <a href="welcome_doctor.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Back</font></button></a>
                        
                    </td>
                    <td>
                        
                        <form action="" method="post" class="header-search">

                            <input type="search" name="search12" class="input-text header-searchbar" placeholder="Search Patient name or Email" list="patient">&nbsp;&nbsp;
                            
                            <?php
                                echo '<datalist id="patient">';
                                $list11 = $conn->query($sqlmain1);
                            //    $list12= $conn->query("select * from schedule inner join profiles_upload on  profiles_upload.email=schedule.patient_email  where schedule.doctor_name='$name';");

                                for ($y=0;$y<$list11->num_rows;$y++){
                                    $row00=$list11->fetch_assoc();
                                    // $d=$row00["pname"];
                                    // $c=$row00["pemail"];
                                    // echo "<option value='$d'><br/>";
                                    // echo "<option value='$c'><br/>";
                                };

                            echo ' </datalist>';
?>
                            
                       
                            <input type="Submit" value="Search" name="search" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">
                        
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
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)"><?php echo $selecttype." Patients (".$list11->num_rows.")"; ?></p>
                    </td>
                    
                </tr>
                <tr>
                    <td colspan="4" style="padding-top:0px;width: 100%;" >
                        <center>
                        <table class="filter-container" border="0" >
 
                        <form method="post">
                        
                        <td  style="text-align: right;">
                        Show Details About : &nbsp;
                        </td>
                        <td width="30%">
                        <select name="showonly" id="" class="box filter-container-items" style="width:90% ;height: 37px;margin: 0;" >
                                    <option value="" disabled selected hidden><?php echo $current   ?></option><br/>
                                    <option value="my">My Patients Only</option><br/>
                                    <option value="all">All Patients</option><br/>
                                    

                        </select>
                    </td>
                    <td width="12%">
                        <input type="submit"  name="filter" value=" Filter" class=" btn-primary-soft btn button-icon btn-filter"  style="padding: 15px; margin :0;width:100%">
                        </form>
                    </td>

                    </tr>
                            </table>

                        </center>
                    </td>
                    
                </tr>
                  
                <tr>
                   <td colspan="4">
                       <center>
                        <div class="abc scroll">
                        <table width="93%" class="sub-table scrolldown"  style="border-spacing:0;">
                        <thead>
                        <tr>
                                <th class="table-headin">
                                    
                                
                                    First Name
                                
                                </th>
                                <th class="table-headin">
                                    
                                
                                    Last Name
                                </th>
                                <th class="table-headin">
                                
                            
                                    Email
                                
                                </th>
                                <th class="table-headin">
                                    Telephone 
                                </th>
                                <th class="table-headin">
                                    
                                    Age
                                    
                                </th>
                                <th class="table-headin">
                                    
                                    Sex
                                    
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
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">We  couldnt find anything related to your keywords !</p>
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
                                    $lname=$row["lastname"];
                                    $fname=$row["firstname"];
                                    $email=$row["email"];
                                    $sex=$row["sex"];
                                    $dob=$row["age"];
                                    $tel=$row["telephone"];
                                    
                                    echo '<tr>
                                        <th> &nbsp;'.
                                        substr($fname,0,35)
                                        .'</th>
                                        <th>
                                        '.substr($lname,0,12).'
                                        </th>
                                        <th>
                                            '.substr($email,0,50).'
                                        </th>
                                        <th>
                                        '.substr($tel,0,20).'
                                         </th>
                                        <th>
                                        '.substr($dob,0,10).'
                                        </th>
                                          <th>
                                        '.substr($sex,0,10).'
                                        </th>
                                        <td >
                                        <div style="display:flex;justify-content: center;">
                                        
                                        <a href="?action=view&id='.$email.'" class="non-style-link"><button  class="btn-primary-soft btn button-icon btn-view"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">View</font></button></a>
                                       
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
    <?php 
   if(isset($_GET['action']) && isset($_GET['id'])) {
    // Sanitize input to prevent SQL injection and other security issues
    $id = htmlspecialchars($_GET['id'], ENT_QUOTES, 'UTF-8');
    $action = htmlspecialchars($_GET['action'], ENT_QUOTES, 'UTF-8');
    
   
    $sqlmains = "SELECT * FROM profiles_upload INNER JOIN generated_ids ON profiles_upload.email = generated_ids.email WHERE profiles_upload.email = '$id'";
    
    // Perform the query
    $result = $conn->query($sqlmains);
    
    if($result && $result->num_rows > 0) {
        // Fetch the first row
        $row = $result->fetch_assoc();
        
        // Retrieve necessary data
        $pid = $row["patient_id"];
        $fname = $row["firstname"];
        $mname = $row["middlename"];
        $lname = $row["lastname"];
        $email = $row["email"];
        $address = $row["address"];
        $dob = $row["dob"];
        $tele = $row["telephone"];
        $pt = $row["patient_type"];
        $bg = $row["bloodgroup"];
        $geno = $row["genotype"];
        
     
        echo '
        <div id="popup1" class="overlay" >
            <div class="popup >
                <center>
                   <a class="close" href="patient.php">&times;</a>
                    <div class="content">
                    </div>
                   <div class="table-wrapper">
                        <table  class="sub-table scrolldown add-doc-form-container" border="0">
                            <tr>
                                <td>
                                    <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">View Details.</p><br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="name" class="form-label">Patient ID: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    P-'.$pid.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="name" class="form-label">First Name: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$fname.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="name" class="form-label">Middle Name: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$mname.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="name" class="form-label">Last Name: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$lname.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="Email" class="form-label">Email: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$email.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="nic" class="form-label">Address: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$address.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="Tele" class="form-label">Telephone: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$tele.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="spec" class="form-label">DoB: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$dob.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="name" class="form-label">Genotype: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$geno.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="name" class="form-label">Blood group: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$bg.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="name" class="form-label">Patient Type: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    '.$pt.'<br><br>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <a href="patient.php"><input type="button" value="OK" class="login-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                        </table>
                    </div>
                </center>
                <br><br>
            </div>
        </div>';
    } else {
        // If no rows found, handle the error or display appropriate message
        echo 'No data found for' .$email;
    }
}

?>
</div>

</body>
</html>