<?php 
session_start();
include("connection.php");
include("functions.php");

if (!isset($_SESSION['logged_in']) && $_SESSION['logged_in'] !== TRUE || !isset($_SESSION['staff_id']) || $_SESSION['role']!== 'Admin') {
    //admin not logged in redirect to the 404 page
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
    $query = "SELECT * FROM `payment_records` WHERE email LIKE '%$search_term%' OR name LIKE '%$search_term%' OR payment_id LIKE '%$search_term%'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        echo '
            <div id="popup1" class="overlay">
                <div class="popup">
                    <center>
                        <h2>Record(s) found!</h2>
                        <a class="close" href="view_finance.php">&times;</a>
                        <div class="content">
                            <table width="85%" class="sub-table scrolldown" border="0">
                                <thead>
                                    <tr>
                                        <th class="table-headin">Payment method</th>
                                        <th class="table-headin">Amount paid</th>
                                        <th class="table-headin">Purpose</th>
                                        <th class="table-headin">Payment Date</th>
                                        <th class="table-headin">Payment Status</th>
                                        <th class="table-headin">Patient Name</th>
                                    </tr>
                                </thead>
                                <tbody>';
    
        while ($rows = mysqli_fetch_assoc($result)) {
            $payment_method = $rows["payment_method"];
            $amount_paid = $rows["amount_paid"];
            $payment_purpose = $rows["payment_purpose"];
            $payment_date = $rows["payment_date"];
            $p_name = $rows["name"];
            $is_paid = $rows["is_paid"] == 1 ? "Paid" : "Outstanding";
    
            echo '
                <tr>
                    <td>'.$payment_method.'</td>
                    <td>'.$amount_paid.'</td>
                    <td>'.$payment_purpose.'</td>
                    <td>'.$payment_date.'</td>
                    <td>'.$is_paid.'</td>
                    <td>'.$p_name.'</td>
                </tr>';
                
        }
    
        echo '
                                </tbody>
                            </table>
                        </div>
                    </center>
                </div>
            </div>';
    }
 else {
                echo '
                <div id="popup1" class="overlay">
                    <div class="popup">
                        <center>
                            <h2>No records found for "'.$search_term.'"</h2>
                            <a class="close" href="view_finance.php">&times;</a>
                                    <div style="display: flex;justify-content: center;">
                        
                         <a href="view_finance.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font></button></a>

                      </div>
                        </center>
                    </div>
                </div>';
                }
    

     }// else {
    //     echo '        <div id="popup1" class="overlay">
    //                 <div class="popup">
    //                 <center>
    //                 <br><br><br><br>
    //                     <h2>No record found !</h2>
    //                     <a class="close" href="view_finance.php">&times;</a>
    //                     <div class="content">
    //                         Oops sorry!................Search again.
                            
    //                     </div>
    //                     <div style="display: flex;justify-content: center;">
                        
    //                     <a href="view_finance.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font></button></a>

    //                     </div>
    //                     <br><br>
    //                 </center>
    //         </div>
    //         </div>';
    // }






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
        
    <title>Search for Patient finance history</title>
  
</head>
<body style="margin-top: 100px;">
<center>
    <div class="container">
    
    <a class="close" style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: #333;"  href="edit.php">&times;</a>
   
        <!-- <table border="0"> -->
            <tr>
                <td colspan="2">
                    <p class="header-text" style="margin-top:15px;">View patient's finance history</p>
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
                            <option value="p_id"> Payment Id</option>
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