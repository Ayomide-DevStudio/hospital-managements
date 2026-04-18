<?php
include("connection.php");
include("functions.php");
session_start();
sleep(2);

 //check if the user is logged in with the right credentials
 if (!isset($_SESSION['fname'])  || !isset($_SESSION['staff_id']) || $_SESSION['lname']!== 'Admin') {
    //admin not logged in redirect to the 404 page
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
}
$name = $_SESSION['fname'];

  $user_data = check_login($conn);
  if (!$user_data){
    header("HTTP/1.1 404 Not Found");
    include('404.php');
    exit();
  }


$total_drugs = 0; // Initialize total drugs variable
$total_avail = 0; // Initialize total available drugs variable
$total_not_avail = 0; // Initialize total unavailable drugs variable
$total_expired = 0; // Initialize total expired drugs variable
$result = null; // Initialize result variable

if ($_GET) {
    $search = $_GET['search'] ?? ''; // Using null coalescing operator
    $start_date = $_GET['start'] ?? '';
    $end_date = $_GET['end'] ?? '';

    if ($start_date == "" || $end_date == "") {
        $query = "SELECT * FROM drug_inventory WHERE insert_date BETWEEN '$start_date' AND '$end_date'";
    } else {
        $query = "SELECT * FROM drug_inventory";
    }

    // Execute the query and assign result to $result
    $result = mysqli_query($conn, $query);

    // Check for errors in query execution
    if (!$result) {
        echo "Error: " . mysqli_error($conn); // Display error message
        exit();
    }

   

    // while ($row = mysqli_fetch_assoc($result)) {
    //     $total_drugs += $row['batch'];
    //     $total_avail += ($row['available'] > 0) ? $row['batch'] : 0;
    //     $total_not_avail += ($row['available'] == 0) ? 1 : 0;
    //     if ($row['expiry'] < date('Y-m-d')) {
    //         $total_expired += 1;
    //     }
    // }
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
    <link rel="stylesheet" href="../pharmacist/responsive.css">
    <title>Drug Inventory Report Dashboard</title>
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
    <!-- <script>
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
    </script> -->
    <script>
    function printTable() {
        // Create a new window for printing
        var printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>Print Report</title>');
        printWindow.document.write('<link rel="stylesheet" href="../css/main.css">'); // Add your stylesheet
        printWindow.document.write('<link rel="stylesheet" href="../css/admin.css">'); // Add your stylesheet
        printWindow.document.write('</head><body>');
        printWindow.document.write('<h1 style="text-align:center;">Drug Inventory Report</h1>');
        
        // Get the table content
        var tableContent = document.querySelector('.print').innerHTML;
        printWindow.document.write(tableContent); // Insert the table content

        // Get the totals content
        var totalsContent = document.querySelector('.dashbord-tables').innerHTML;
        printWindow.document.write('<div class="totals-section" style="text-align:center;">' + totalsContent + '</div>'); // Insert the totals content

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
                                <p class="profile-subtitle">Admin</p>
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
                    <a href="admin_welcome.php" class="non-style-link-menu"><div><p class="menu-text">Home</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn  menu-icon-appoinment ">
                    <a href="report.php" class="non-style-link-menu"><div><p class="menu-text">Finance Report</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn  menu-active menu-icon-session-active menu-icon-session">
                    <a href="drug_inventory.php" class="non-style-link-menu-active"><div><p class="menu-text">Drug inventory report</p></div></a>
                </td>
            </tr>
        </table>
    </div>
    <div class="dash-body" style="margin-top: 15px">
        <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;">
            <tr>
                <td colspan="1" class="nav-bar">
                    <p style="font-size: 23px;padding-left:12px;font-weight: 600;margin-left:20px;">Drug Inventory Report</p>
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
                            <tr>
                                </form>
                            </tr>
                            </div>
                        </table>
                    </center>
                </td>
            </tr>
            <tr>
                <td colspan="4">
                <center>
    <div class="abc scroll" style="height: 300px;">
        <div id="table-container" class="sub-table scrolldown print" style="height: 500px; overflow-y: auto;">
            <table class="dashboard-tables" style="border-spacing: 0; margin: 0; padding: 0; width: 95%;" border="0">
                <thead>
                    <tr>
                        <!-- <th class="table-headin">Sn</th> -->
                        <th class="table-headin">Drug Name</th>
                        <th class="table-headin">Supplier</th>
                        <th class="table-headin">Batch</th>
                        <th class="table-headin">Quantity</th>
                        <th class="table-headin">Date of Arrival</th>
                        <th class="table-headin">Expiry Date</th>
                        <th class="table-headin">Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result) {
                   
                        if (mysqli_num_rows($result) > 0) {
                            $sn = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                
                               
                                
                                $batch = (int)$row['quantity']; // Assuming 'quantity' holds the total number of drugs in stock
                                $available = $row['available'] === 'avail' ? 1 : 0; // Assuming 'available' can be 'avail' or other values
                            
                                $total_drugs += $batch; // Count total drugs
                                $total_avail += ($available > 0) ; // Count available drugs
                                $total_not_avail += ($available == 0) ? $batch : 0; // Count unavailable drugs
                                
                                // Check expiry date
                                if ($row['expiry'] < date('Y-m-d')) {
                                    $total_expired += 1;
                                }

                               
                                $expiry_class = ($row['expiry'] < date('Y-m-d')) ? ' style="color: red;"' : '';
                                        echo "<tr>";
                                        echo "<div style='font-weight: normal!important;'>";
                                        // echo "<th>{$no}</th>";
                                        echo "<th>{$row['name']}</th>";
                                        echo "<th>{$row['supplier']}</th>";
                                        echo "<th>{$row['batch']}</th>";
                                        echo "<th>{$row['quantity']}</th>";
                                        echo "<th>{$row['insert_date']}</th>";
                                        echo "<th{$expiry_class}>{$row['expiry']}</th>";
                                        echo "<th>&#8358;{$row['price']}</th>";
                                        echo "</div>";
                                        echo "</tr>";
                                        //$no++;
                            }
                           
                } else {
                    echo "<h3>No results found for the given criteria.</h3>";
                }
                    } else {
                        echo "<tr><td colspan='6'>No data found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</center>

                </td>
            </tr>
            <tr>
                <td colspan="4" style="text-align: center; padding: 10px 0;">
                    <button onclick="printTable()" class="btn-primary btn">Print Report</button>
                </td>
            </tr>
            <tr>
                <td colspan="4" class="dashbord-tables">
                    <h3>Total Number of Drugs: <?php echo $total_drugs; ?></h3>
                    <h3>Total Available Drugs: <?php echo $total_avail; ?></h3>
                    <h3>Total Unavailable Drugs: <?php echo $total_not_avail; ?></h3>
                    <h3>Total Expired Drugs: <?php echo $total_expired; ?></h3>
                </td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>
