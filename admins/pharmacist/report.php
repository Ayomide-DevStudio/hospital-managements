<?php
include("connection.php");
include("functions.php");
session_start();
sleep(2);

// Check if the user is logged in with the right credentials
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Pharmacist') {
    // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$name = $_SESSION['real_name'];

$user_data = check_login($conn);
if (!isset($user_data)) {
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}

$total = 0; // Initialize total variable
$result = null; // Initialize result variable

if ($_GET) {
    $search = $_GET['search'] ?? ''; // Using null coalescing operator
    $start_date = $_GET['start'] ?? '';
    $end_date = $_GET['end'] ?? '';
    
    if ($start_date == "" || $end_date == "") {
        $query = "SELECT * FROM payment_records INNER JOIN receipts ON payment_records.email = receipts.patient_id";
    } else {
        $query = "SELECT * FROM payment_records WHERE payment_date BETWEEN '$start_date' AND '$end_date'";
    }

    // Execute the query and assign result to $result
    $result = mysqli_query($conn, $query);

    // Check for errors in query execution
    if (!$result) {
        echo "Error: " . mysqli_error($conn); // Display error message
        exit();
    }
}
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
    <link rel="stylesheet" href="responsive.css">
    <title>Report Dashboard</title>
    <style>
        .dashbord-tables {
            animation: transitionIn-Y-over 0.5s;
        }
        .filter-container {
            animation: transitionIn-Y-bottom  0.5s;
        }
        .sub-table, .anime {
            animation: transitionIn-Y-bottom 0.5s;
        }
        .texter{
            width: 18%!important; 
        }
    </style>
    <script>
        function printTable() {
            // Create a new window for printing
            var printWindow = window.open('', '_blank');
            printWindow.document.write('<html><head><title>Print Report</title>');
            printWindow.document.write('<link rel="stylesheet" href="../css/main.css">'); // Add your stylesheet
            printWindow.document.write('<link rel="stylesheet" href="../css/admin.css">'); // Add your stylesheet
            printWindow.document.write('</head><body>');
            printWindow.document.write('<h1 style="text-align:center;">Financial Report</h1>');
            
            // Get the table content only
            var tableContent = document.querySelector('.print').innerHTML;
            printWindow.document.write(tableContent); // Insert the table content

            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
        }
    </script>
    <script>
        function toggleMenu() {
            const menuContainer = document.querySelector('.menu-container');
            menuContainer.classList.toggle('active');
        }
    </script>


</head>
<body>

<div class="container">
    <div class="menu">
        <table class="menu-container" border="0">
            <tr>
                <td style="padding:10px" colspan="2">
                    <table border="0" class="profile-container">
                        <tr>
                            <td width="30%" style="padding-left:20px">
                                <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                            </td>
                            <td style="padding:0px;margin:0px;">
                                <p class="profile-title"><?php echo "Hello<br>" . $name; ?>..</p>
                                <p class="profile-subtitle">Pharmacist</p>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <a href="logout.php"><input type="button" value="Log out" class="logout-btn btn-primary-soft btn"></a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr><td><div class="menu-toggle"  onclick="toggleMenu()" hidden>=</div></td></tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-home">
                    <a href="welcome_pharmacist.php" class="non-style-link-menu"><div><p class="menu-text">Home</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-active menu-icon-appoinment menu-icon-appoinment-active">
                    <a href="report.php" class="non-style-link-menu-active"><div><p class="menu-text">Finance Report</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-session">
                    <a href="drug_inventory.php" class="non-style-link-menu"><div><p class="menu-text">Drug inventory report</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-settings">
                    <a href="settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></div></a>
                </td>
            </tr>
        </table>
    </div>
    <div class="dash-body" style="margin-top: 15px">
        <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;">
            <tr>
                <td colspan="1" class="nav-bar">
                    <p style="font-size: 23px;padding-left:12px;font-weight: 600;margin-left:20px;">Financial Report</p>
                </td>
                <td width="25%"></td>
                <td width="15%">
                    <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">
                        Today's Date
                    </p>
                    <p class="heading-sub12" style="padding: 0;margin: 0;">
                        <?php 
                        date_default_timezone_set('Africa/Lagos');
                        $today = date('Y-m-d');
                        echo $today;
                        ?>
                    </p>
                </td>
                <td width="10%">
                    <button class="btn-label" style="display: flex;justify-content: center;align-items: center;"><img src="../img/calendar.svg" width="100%"></button>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                    <center>
                        <table class="filter-container doctor-header patient-header" style="border: none;width:95%;" border="0">
                            <tr>
                                <td>
                                    <h3>Select date to start search</h3>
                                    <div style="display: flex">
                            <tr>
                                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="GET">
                                <div class="texter" >
                                    <td class="label-td">
                                        <label for="name" class="form-label">Start Date: </label>
                                        <input name="start" class="input-text" style= "width: 18%;" type="date" required>
                                    </td>
                                </div>
                            </tr>
                            <tr>
                                <div class="texter" >
                                    <td class="label-td">
                                        <label for="name" class="form-label">End Date: </label>
                                        <input type="date" name="end" class="input-text" style= "width: 18%;" required>
                                    </td>
                                </div>
                            </tr>
                            <tr>
                                <td>
                                    <input type="Submit" name="search" value="Search" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">
                                </td>
                            </tr>
                                </form>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                    </center>
                   <center>
                    <?php if(isset($_GET['search'])){echo date($start_date ) ."&nbsp;-&nbsp;". date($end_date);} ?>
                    <div class="print">
    <div class="abc scroll" style="height: 250px;padding: 0;margin: 0;">
        <table width="85%" class="sub-table scrolldown" border="0">
            <thead>
                <tr>
                    <th class="table-headin">SL</th>
                    <th class="table-headin">Sales Date</th>
                    <th class="table-headin">Payment Id</th>
                    <th class="table-headin">Patient Name</th>
                    <th class="table-headin">Total Amount</th>
                    <th class="table-headin">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if (isset($search)) {
                if (mysqli_num_rows($result) > 0) {
                    // Start numbering from 1
                    $row_number = 1;
                    while ($row = mysqli_fetch_array($result)) {
                        $pdate = $row["payment_date"];
                        $payment_id = $row["payment_id"];
                        $name = $row["name"];
                        $amount_paid = $row["amount_paid"];
                        $payment_purpose = $row["payment_purpose"];
                        $payment_date = $row["payment_date"];
                        $is_paid = $row["is_paid"] == 1 ? "Paid" : "Outstanding";
                        
                        // Increment the row counter
                        $total += $amount_paid; // Add to total
                        echo "<tr>";
                        echo "<th>$row_number</th>";
                        echo "<th>$pdate</th>";
                        echo "<th>$payment_id</th>";
                        echo "<th>$name</th>";
                        echo "<th>$amount_paid</th>";
                        echo '';
                        echo "</tr>";
                        
                        $row_number++;
                    }
                } else {
                    echo "<center><h2>No payment found from <span style='color: red;'>$start_date </span> to <span style='color: red;'>$end_date</span></h2></center>";
                }
            } //else {
                
                // while ($row = mysqli_fetch_assoc($result)) {
                //     $pdate = $row["payment_date"];
                //     $payment_id = $row["payment_id"];
                //     $name = $row["name"];
                //     $amount_paid = $row["amount_paid"];
                //     $payment_purpose = $row["payment_purpose"];
                //     $payment_date = $row["payment_date"];
                //     $is_paid = $row["is_paid"] == 1 ? "Paid" : "Outstanding";

                    // Add to total
                //     $total += $amount_paid; 

                //     echo "<tr>";
                //     echo "<th>$row_number</th>";
                //     echo "<th>$pdate</th>";
                //     echo "<th>$payment_id</th>";
                //     echo "<th>$name</th>";
                //     echo "<th>$amount_paid</th>";
                //     echo "</tr>";

                //     $row_number++;
                // }
            
            //}
            ?>
            </tbody>
            <tfoot class="font-weight-bold">
                <tr style="text-align: right; font-size: 26px;">
                    <!-- <td class="label-td" colspan="4" style="color: green;">&nbsp;Grand Total =</td> -->
                    <th class="label-td" style="color: green;" colspan="5">&nbsp;<?php echo $total; ?></th>
                    <td>
                        <input type="button" value="Print" class="login-btn btn-primary-soft btn" onclick="printTable()">
                    </td>
                </tr>
            </tfoot>
        </table>
     </div>
        </div>
</center>
<center><?php if (isset($msg)){echo $msg;} ?></center>
</td>
</tr>
</table>
</div>
</div>

</body>
</html>
