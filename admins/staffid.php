<?php 
include("admin/connection.php");
include("admin/functions.php");
//create into db
$staff_id =  $name = $email = "";

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $staff_id = test_input($_POST['staff_id']);
    $name = test_input($_POST['name']);
    $email = test_input(($_POST['email']));
    $designation = test_input($_POST['designation']);
    


    //validation processs
     if (empty($name) && is_numeric($name)){
            echo "field empty / name cannot be numeric!";
        }

     

     $email = filter_var($email, FILTER_SANITIZE_EMAIL);
     
     if (!filter_var($email, FILTER_VALIDATE_EMAIL)){

        echo "Error: Invalid email format";
        die();

        if (empty($email) && is_numeric($email)){
            echo "field empty / email cannot be numeric";
        }

     }

     if (empty($staff_id)){
        echo "empty!";
        die();
    }


    // to check if the email already exits
    

    $select = "SELECT * FROM staff_ids WHERE staff_id = '$staff_id' OR name = '$name' OR email = '$email' ";

    $result = mysqli_query($conn, $select);
    
    if ( mysqli_num_rows($result) > 0) {
        $msg = "Email or Name has been used, pls try a different email.";
        
    } else {
         
        
           // insert to db
           $sql = "INSERT INTO staff_ids (staff_id, name, email,designation) VALUES ('$staff_id', '$name', '$email', '$designation')";
        
               $query = mysqli_query($conn, $sql);
       
            if (isset($sql)){
                $msg =  " <script>alert ('<h4style='border: none; text-decoration:none;font-size:18px; font-family: fantansy;color: #006dd3;'>Successfully Uploaded</h4>');</script>";
            }
    }
        
     
}



 



mysqli_close($conn);








?>





<!DOCTYPE html>
<html lang="en">
<head>
    <script type="text/javascript">
        function myFunction(){
            alert ("Uploaded Successfully!")
        }

    </script>
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="hospitals">
    <meta name="author" content="Ayomide John">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <!-- <link rel="stylesheet" href="css/admin.css"> -->
    <link rel="stylesheet" href="css/signup.css">
        
    <title>Admin staff_id reg.</title>
    <style>
         @media screen and (max-width: 600px) {
             .login {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }
      
    </style>
</head>
<body style="margin-top: 75px;">

<center>
    <div class="container">
    
    <a class="close" style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;"  href="view_staff_id.php">&times;</a>
   
        <table  border="0" >
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Admin staff_id reg.</p>
                    <p class="sub-text">Register Staff for Id</p>
                  
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
                <td class="label-td" colspan="2">
                    <label for="staff_id" class="form-label">Staff Id</label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                <input type="text"  id="staff-id" name="staff_id"   placeholder="Enter your Staff Id" value="MTU06VX000" class="input-text"  style="padding-left: 5%!important;" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="name" class="form-label">Name</label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                <input type="text"  name="name"    placeholder="Enter your Staff name" id="name" class="input-text"  style="padding-left: 5%!important;" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="email" class="form-label">Email</label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                <input type="text"  name="email"    placeholder="email" type="email" id="email" class="input-text"  style="padding-left: 5%!important;" required>
                </td>
            </tr>
            <tr>
                <td class="label-td" colspan="2">
                    <label for="designation" class="form-label">Designation</label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                <select id="designation" name="designation" placeholder="Select Staff Designation" class="input-text"  style="padding-left: 5%!important;" required>
                    <option>Admin</option>
                    <option>Nurse</option>
                    <option>Doctor</option>
                    <option>Pharmacist</option>
                </td>
                </select>
            </tr>
            <tr>
                <td>
                    <input type="reset" value="Reset" style="width:100px; margin-right: 1px!important;" class="login-btn btn-primary-soft btn" >
              
                    <input name="submit"  style="width:100px;" type="submit" value="Register" name="signup" onclick="myFunction()"class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
            

                    </form>
                    <td><a href="view_staff_id.php" style="border: none; text-decoration:none;margin-bottom:35px;font-size:18px; font-family: fantansy;color: #006dd3;"> Click to View Registered Staffs Id</a></td>
                   
                        <? if(isset($msg)){echo $msg;}?>
                  
            </tr>
        </table>
        
    </div>
</center>



</body>
</html>