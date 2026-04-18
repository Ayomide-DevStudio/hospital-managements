<?php 
session_start();
include("connection.php");
include("functions.php");
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Nurse') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "POST"){

    $search_term = $_POST['search_term'];
    $search_type = $_POST['search_type'];

    //prevent sql injections
    $search_term = $conn->real_escape_string($search_term);


    //search user
    

    $query = "SELECT  email, title, firstname, middlename, lastname, address, telephone, sex, age, patient_type, bloodgroup, genotype, ailment FROM profiles_upload WHERE email LIKE '%$search_term%' OR firstname LIKE '%$search_term%' OR lastname LIKE '%$search_term%' ";

   
    $result = mysqli_query($conn, $query);
    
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
                                            <th> Title </th>
                                            <th> First Name </th>
                                            <th> Middle Name </th>
                                            <th> Last Name </th>
                                            <th> Email </th>
                                            <th> Address </th>
                                            <th> Mobile Number </th>
                                            <th> Sex </th>
                                            <th> Age </th>
                                            <th> Patient Type </th>
                                            <th> Blood Group </th>
                                            <th> Genotype </th>
                                            <th> Ailment </th>
                                        </tr>
                                    </thead>
                                    <tbody>';
    
        while ($rows = mysqli_fetch_assoc($result)) {
            $titles = $rows["title"];
            $firstnames = $rows["firstname"];
            $middlenames = $rows["middlename"];
            $lastnames = $rows["lastname"];
            $emails = $rows["email"];
            $addresss = $rows["address"];
            $telephones = $rows["telephone"];
            $sexs = $rows["sex"];
            $ages = $rows["age"];
            $patient_types = $rows["patient_type"];
            $bloodgroups = $rows["bloodgroup"];
            $genotypes = $rows["genotype"];
            $ailments = $rows["ailment"];
    
            echo '
                <tr>
                    <td>'.$titles.'</td>
                    <td>'.$firstnames.'</td>
                    <td>'.$middlenames.'</td>
                    <td>'.$lastnames.'</td>
                    <td>'.$emails.'</td>
                    <td>'.$addresss.'</td>
                    <td>'.$telephones.'</td>
                    <td>'.$sexs.'</td>
                    <td>'.$ages.'</td>
                    <td>'.$patient_types.'</td>
                    <td>'.$bloodgroups.'</td>
                    <td>'.$genotypes.'</td>
                    <td>'.$ailments.'</td>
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
                        <h2>No records found for "'.$search_term.'"</h2>
                        <a class="close" href="view_bio.php">&times;</a>
                    </center>
                </div>
            </div>';
    }
    
                  
     
}
    



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="hospitals">
    <meta name="author" content="Ayomide John">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/signup.css">
        
    <title>Search for Patient Bio</title>
  
</head>
<body style="margin-top: 100px;">
<center>
    <div class="container">
    
    <a class="close"  style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;" href="patient.php">&times;</a>
   
        <!-- <table border="0"> -->
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">Search for patient's bio</p>
                    <p class="sub-text">For only Admin (RESTRICTED)</p>
                </td>
            </tr>
            <tr>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" >
               
            </tr>
            <tr>
                <div style="width: 50%;">
                <td class="label-td">
                <input type="text" class="input-text" name = "search_term" placeholder="Your input..."  id="search_termer" required>
                </td>
        
            <tr>
                    <td>
                        <select name = "search_type"  class="input-text">
                            <option value="name">Patient Name</option>
                            <option value="email"> Patient Email</option>
                        </select>
                    </td>
                    </div>
                <td>
                    <input type="reset" value="Reset" style="width:100px; margin-right: 1px!important;" class="login-btn btn-primary-soft btn" >
                </td>
                <td>
                    <input value="Search" name="search"  style="width:100px;" type="submit" value="View" class="login-btn btn-primary btn">
                </td>

            </tr>
            <tr>
          

                    </form>
                    
            </tr>
       
        </table>

    </div>
</center>





</div>
</body>
</html>