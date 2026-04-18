<?php 
session_start();

//check if the user is logged in with the right credentials
if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Doctor') {
  // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
  header("HTTP/1.1 404 Not Found");
  include('404.php');
  exit();
}

  $name = $_SESSION['real_name'];

  include("connection.php");
  include("functions.php");

 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/admin.css">
    <title>Reschedule</title>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
             var buttons = document.querySelectorAll('.date-button');
            console.log(buttons);

            buttons.forEach(function(button){
                button.addEventListener('mouseover', function(){
                var hoverDate = this.getAttribute('value');
                alert("Date: " + hoverDate);
                });
                button.addEventListener('click', function(){
                this.closest('form').submit();
                });
            });
            
           
        
        });
        // alert('hello ');
    </script>
</head>
<body style="background-color: lavender;">
<a class="close" style=" position: absolute; top: 20px; right: 30px;  transition: all 200ms;font-size: 30px; font-weight: bold; text-decoration: none; color: red;"  href="schedule.php">&times;</a>
     <p style="font-size: 23px;padding-left:12px;font-weight: 600;">Check for free dates</p>
     
                    <td colspan="4" style="padding-top:0px;width: 100%;" >
                        <center>
                        <table class="filter-container" border="0" style="background-color: darkgray;" >
                        <tr>
                           <!-- <td width="10%">

                           </td>  -->
                        <!-- <td width="5%" style="text-align: center;">
                        Date:
                        </td> -->
                        <td width="30%">
                        <form action="" method="POST" style="display: flex; flex-wrap: wrap; gap: 10px;">

                                        <!-- Input for Schedule ID -->
                                        <div style="flex: 1;">
                                            <label for="schedule_id">Staff ID:</label>
                                            <input type="text" name="schedule_id" id="schedule_id" value="MTU0000-00-00000"class="input-text filter-container-items" style="width: 50%;">
                                        </div>

                                        <!-- Dropdown for Date Range Option -->
                                        <div style="flex: 1;">
                                            <label for="date_range">Select Date Range:</label>
                                            <select name="date_range" id="date_range" class="input-text filter-container-items" style="width: 50%;">
                                                <option value="none">-- Select Date Range --</option>
                                                <option value="start_end">Start Date - End Date</option>
                                                <option value="today">Today</option>
                                                <option value="this_week">This Week</option>
                                                <option value="this_month">This Month</option>
                                            </select>
                                        </div>

                                        <!-- Start Date and End Date Inputs (hidden by default) -->
                                        <div id="date_range_fields" style="display: none; flex: 1; gap: 10px; flex-direction: column;">
                                            <div>
                                                <label for="start_date">Start Date:</label>
                                                <input type="date" name="start_date" id="start_date" class="input-text filter-container-items" style="width: 70%;">
                                            </div>
                                            <div>
                                                <label for="end_date">End Date:</label>
                                                <input type="date" name="end_date" id="end_date" class="input-text filter-container-items" style="width: 70%;">
                                            </div>
                                        </div>
                                        </td>&nbsp;

                                        <td width="5%" >
                                        <!-- Submit Button -->
                                        <div style="flex: 1;">
                                            <input type="submit" name="search" value="Search" class="btn-primary-soft btn button-icon btn-filter" style="padding: 15px; width: 100%;">
                                        </div>

                                    </form>

                                    <script>
                                        document.getElementById('date_range').addEventListener('change', function() {
                                            var value = this.value;
                                            var dateRangeFields = document.getElementById('date_range_fields');

                                            if (value === 'start_end') {
                                                dateRangeFields.style.display = 'flex';
                                            } else {
                                                dateRangeFields.style.display = 'none';
                                            }
                                        });
                                    </script>

                    </td>

                    </tr>

                            </table>

                        </center>
                    </td>
</table>

<center>
                            <div class="abc scroll" style="height: 350px;padding: 0;margin: 0;">
                                <table width="85%" class="sub-table scrolldown" border="0">
                                    <thead>
                                        <tr>
                                            <th class="table-headin">Free dates</th>
                                            <!-- <th class="table-headin">Suggest date for patient</th> -->
                                            <!-- <th class="table-headin">Amount paid</th>
                                            <th class="table-headin">Purpose</th>
                                            <th class="table-headin">Payment Date</th>
                                            <th class="table-headin">Payment Status</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?Php
     if($_GET){
        $id=$_GET["id"];
        $pe=$_GET["pe"];
        $action=$_GET["action"];
       if($action=='change'){
           
        date_default_timezone_set('Africa/Lagos');
         $today = date('Y-m-d');


            if ($_POST) {
                $doc_id = $_POST['schedule_id'] ?? '';
                $date_range = $_POST['date_range'] ?? '';
                $start_date = $_POST['start_date'] ?? '';
                $end_date = $_POST['end_date'] ?? '';
            
                // Validate and sanitize input
                $doc_id = mysqli_real_escape_string($conn, $doc_id);
                $start_date = mysqli_real_escape_string($conn, $start_date);
                $end_date = mysqli_real_escape_string($conn, $end_date);
            
                // Build the SQL query based on the selected search criteria
                $search_conditions = [];
            
                if (!empty($schedule_id)) {
                    $search_conditions[] = "doctor_id = '$doc_id'";
                }
            
                switch ($date_range) {
                    case 'start_end':
                        if (!empty($start_date) && !empty($end_date)) {
                            $search_conditions[] = "schedule_date BETWEEN '$start_date' AND '$end_date'";
                        }
                        break;
                    case 'today':
                        $today = date('Y-m-d');
                        $search_conditions[] = "schedule_date = '$today'";
                        break;
                    case 'this_week':
                        $start_of_week = date('Y-m-d', strtotime('monday this week'));
                        $end_of_week = date('Y-m-d', strtotime('sunday this week'));
                        $search_conditions[] = "schedule_date BETWEEN '$start_of_week' AND '$end_of_week'";
                        break;
                    case 'this_month':
                        $start_of_month = date('Y-m-01');
                        $end_of_month = date('Y-m-t');
                        $search_conditions[] = "schedule_date BETWEEN '$start_of_month' AND '$end_of_month'";
                        break;
                }
            
                // Combine conditions into a single SQL query
                $search_conditions_str = implode(' AND ', $search_conditions);
                    $com = "completed";
                                            // Fetch all booked dates for the doctor
                            $search_query = "SELECT date_chosen_by_patient FROM schedules WHERE doctor_id = ? AND status = ?";
                            $stmt = $conn->prepare($search_query);
                            $stmt->bind_param("is", $doctor_id,$com);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            $booked_dates = [];
                            while ($row = $result->fetch_assoc()) {
                                $booked_dates[] = $row['date_chosen_by_patient'];
                            }

                            

                            // Assuming we want to check availability for the next 30 days
                            $today = new DateTime();
                            $end_date = (new DateTime())->modify('+40 days');
                            $interval = new DateInterval('P1D');
                            $daterange = new DatePeriod($today, $interval, $end_date);

                            $free_dates = [];
                            foreach ($daterange as $date) {
                                if (!in_array($date->format("Y-m-d"), $booked_dates)) {
                                    $free_dates[] = $date->format("Y-m-d");
                                }
                            }

                            
                            $free_dates_assoc = [];

                            foreach($free_dates as $date){
                                $free_dates_assoc[$date] = $date;
                            }
                            ob_start();
                            foreach ($free_dates as $date){
                                echo '<form method="POST" class="date-form">';
                                echo"<br>";
                                echo "<form method='POST'><button class='login-btn btn-primary btn' style='padding: 3px;border-radius:10px;font-size: 18px;'name='choose' class='date-button' value='$date'>Choose Date </button>";
                                echo '</form>';
                            }
                            $free = ob_get_clean();
                            //    //echo json_encode($free_dates);
                            //    $free = implode("<br><br><form method='POST'><button class='login-btn btn-primary btn' style='padding: 3px;border-radius:10px;font-size: 18px;'name='choose' value='.$date.'>Choose Date</button></form><br>",$free_dates);

                           
                            
                           // $selectedDate = $free_datse[array_rand($free_dates)];
            
                // Execute the query
                if (isset($free_dates)) {
                                                    
                                                      
                                                        echo "<tr>";
                                                        echo "<th>$free";
                                                        //echo '<th></th>';
                                                        // echo "<th>$amount_paid</th>";
                                                        // echo "<th>$payment_purpose</th>";
                                                        // echo "<th>$payment_date</th>";
                                                        // echo "<th>$is_paid</th>";
                                                        echo "</tr>";
                                                    
                                                }








            }
                                if ($_POST && isset( $_POST['choose'])){
                                    $selectedDate = $_POST['choose'];
                                    //echo $selectedDate;

                                            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                        <h2>Are you sure?</h2>
                        <a class="close" href="schedule.php">&times;</a>
                        <div class="content">
                            You want to select this Free Appointment Date?<br><br>
                            Patient Email: &nbsp;<b>'.substr($pe,0,40).'</b><br>
                            Doctor name&nbsp; : <b>'.substr($name,0,40).'</b><br><br>
                            Date : <b>'.($selectedDate).'</b><br><br>
                            
                        </div>
                        <div style="display: flex;justify-content: center;">
                        <a href="update.php?idy='.$id.' && pe='.$pe.' && date='.($selectedDate).'" class="non-style-link"><button  name = "Yes"class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"<font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                        <a href="schedule.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>

                        </div>
                    </center>
            </div>
            </div>
            '; 

       

          
            
                                }
            
         }

    }
//$stmt->close();
 $conn->close();

    ?>
    <!-- <p id="selected-date-display">No date selected.</p>  -->
  
                                    </tbody>
                                </table>
                            </div>
                        </center>

               
</body>
</html>