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

// Fetch payment records
$rand = "SELECT * FROM payment_records";
$rands = mysqli_query($conn, $rand);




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
    <script src="responsive.js"></script>
    <title>Make Payment Dashboard</title>
    <style>
        .dashbord-tables{
            animation: transitionIn-Y-over 0.5s;
        }
        .filter-container{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table,.anime{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .overlays {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }
        .popups {
            background: white;
            padding: 20px;
            border-radius: 5px;
            width: 300px;
            text-align: center;
        }
        .popupsinput {
            margin: 10px 0;
            padding: 10px;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .popups button {
            padding: 10px;
            border: none;
            background: #007BFF;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .popups button:hover {
            background: lavender;
            color: #007BFF;
            transition: 0.75s;
        }
        .popups button:active {
            opacity: 0.8;
            transition: 0.75s;
        }
        .popups button.close {
            background: #dc3545;
        }
    </style>
    <script>
        // JavaScript to open the popup with the selected data
        function openPopup(paymentId, amount, isPaid) {
            document.getElementById('popupForm').elements['id'].value = paymentId;
            document.getElementById('popupForm').elements['amount'].value = amount;
            document.getElementById('popupForm').elements['is_paid'].value = isPaid;
            document.getElementById('popupOverlay').style.display = 'flex';
        }

        function closePopup() {
            document.getElementById('popupOverlay').style.display = 'none';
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
                            <td width="30%" style="padding-left:20px" >
                                <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                            </td>
                            <td style="padding:0px;margin:0px;">
                                <p class="profile-title"><?php echo "Hello<br>". $name;  ?>..</p>
                                <p class="profile-subtitle">Pharmacist</p>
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
            <tr class="menu-row">
                <td class="menu-btn menu-icon-home">
                    <a href="welcome_pharmacist.php" class="non-style-link-menu non-style-link-menu"><div><p class="menu-text">Home</p></a></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-appoinment">
                    <a href="finance.php" class="non-style-link-menu"><div><p class="menu-text">Finance</p></a></div>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-active menu-icon-appoinment-active">
                    <a href="make.php" class="non-style-link-menu-active"><div><p class="menu-text">Make payment</p></div></a>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-session">
                    <a href="report.php" class="non-style-link-menu"><div><p class="menu-text">Reports</p></a></div>
                </td>
            </tr>
            <tr class="menu-row">
                <td class="menu-btn menu-icon-settings">
                    <a href="settings.php" class="non-style-link-menu"><div><p class="menu-text">Settings</p></a></div>
                </td>
            </tr>
        </table>
    </div>
    <div class="dash-body" style="margin-top: 15px">
        <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;">
            <tr>
                <td colspan="1" class="nav-bar">
                    <p style="font-size: 23px;padding-left:12px;font-weight: 600;margin-left:20px;">Make payment</p>
                </td>
                <td width="25%"></td>
                <td width="15%">
                    <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">Today's Date</p>
                    <p class="heading-sub12" style="padding: 0;margin: 0;">
                        <?php 
                            date_default_timezone_set('Asia/Kolkata');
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
                        <table class="filter-container doctor-header patient-header" style="border: none;width:95%" border="0">
                            <tr>
                                <td>
                                    <h3>Welcome!</h3>
                                    <p>Make any payment<br><br></p>
                                    Payment For:</h3>
                                    <form method="get" action="general_payments.php" style="display: flex">
                                        <select name="select" class="box" style="width:10%;margin-right: 5px;text-align: center;">
                                            <option value="Test">Test result</option>
                                            <option value="Bed & Ward Fee">Bed & Ward Fee</option>
                                            <option value="Hos card">Hos.card</option>
                                            <option value="Appointment Fee">Appt.Fee</option>
                                        </select>
                                        <input type="Submit" name="proceed" value="Proceed" class="login-btn btn-primary btn" style="padding: 10px;border-radius:20px;font-size: 10px;">
                                    </form>
                                </td>
                            </tr>
                        </table>
                    </center>
                    <center>
                        <div class="abc scroll" style="height: auto;padding: 0;margin: 0;">
                            <table width="85%" class="sub-table scrolldown" border="0">
                                <thead>
                                    <tr>
                                        <th class="table-headin">Sn.</th>
                                        <th class="table-headin">Payment Id</th>
                                        <th class="table-headin">P.name</th>
                                        <th class="table-headin">Payment method</th>
                                        <th class="table-headin">Amount paid</th>
                                        <th class="table-headin">Purpose</th>
                                        <th class="table-headin">Payment Date</th>
                                        <th class="table-headin">Payment Status</th>
                                        <th class="table-headin">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                   $count = 1;
                                   while ($row = mysqli_fetch_assoc($rands)) {
                                       $paymentId = isset($row['payment_id']) ? $row['payment_id'] : 'N/A';
                                       $name = isset($row['name']) ? $row['name'] : 'N/A';
                                       $paymentMethod = isset($row['payment_method']) ? $row['payment_method'] : 'N/A';
                                       $amount = isset($row['amount_paid']) ? $row['amount_paid'] : 'N/A';
                                       $paymentFor = isset($row['payment_purpose']) ? $row['payment_purpose'] : 'N/A';
                                       $date = isset($row['payment_date']) ? $row['payment_date'] : 'N/A';
                                       $isPaid = isset($row["is_paid"]) ? ($row["is_paid"] == 1 ? "Paid" : "Outstanding") : 'N/A';

                                   
                                       echo '<tr>
                                           <th>'.$count.'</th>
                                           <th>'.$paymentId.'</th>
                                           <th>'.$name.'</th>
                                           <th>'.$paymentMethod.'</th>
                                           <th>'.$amount.'</th>
                                           <th>'.$paymentFor.'</th>
                                           <th>'.$date.'</th>
                                           <th>'.$isPaid.'</th>
                                           <th>
                                               <button class="login-btn btn-primary btn" style="padding: 3px;border-radius:10px;font-size: 10px;" onclick="openPopup(\''.$paymentId.'\', \''.$amount.'\', \''.$isPaid.'\')">Edit</button>
                                                <a href="delete_drug.php?id=' . $paymentId . '" onclick="return confirm(\'Are you sure you want to delete this record?\');">
                                                <img src="../img/delete.jpeg" width="15%">
                                                </a>
                                           </th>
                                       </tr>';
                                       $count++;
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

<!-- Popup Form -->
<div id="popupOverlay" class="overlays">
    <div class="popups">
        <form method="post" id="popupForm">
            <input type="hidden" name="id" value="<?php echo isset($paymentId) ? $paymentId : ''; ?>" class="popupsinput">
            <input type="text" name="amount" class="popupsinput" placeholder="Amount Paid" value="<?php echo isset($amount) ? $amount : ''; ?>">
            <select name="is_paid" class="popupsinput">
                <option value="Paid" <?php echo isset($isPaid) && $isPaid === 'Paid' ? 'selected' : ''; ?>>Paid</option>
                <option value="Unpaid" <?php echo isset($isPaid) && $isPaid === 'Unpaid' ? 'selected' : ''; ?>>Unpaid</option>
            </select>
            <button name="done" type="submit">Update</button>
            <button type="button" class="close" onclick="closePopup()">Cancel</button>
        </form>
    </div>
</div>

</body>
</html>
<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['done'])) {
        $done_amount = (float)test_input($_POST['amount']);
        $done_payment_id = test_input($_POST['id']);
        $done_is_paid = test_input($_POST['is_paid']);
        if ($done_is_paid === 'Paid') {
            $done_is_paid = 1;
        } else {
            $done_is_paid = 0;
        }
        
        $update = "UPDATE payment_records SET amount_paid='$done_amount', is_paid='$done_is_paid' WHERE payment_id = '$done_payment_id'";
        $updated = mysqli_query($conn, $update);

        if ($updated) {
            echo "<script>alert('Update was successful!');</script>";
            echo "<script>window.location.href='make.php';</script>";
        } else {
            echo "<script>alert('Update was not successful! Please try again.');</script>";
        }
    }
}


?>

