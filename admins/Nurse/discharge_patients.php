<?php 
//on click display patients due for discharge
session_start();
sleep(2);

require_once("connection.php");
echo "<style>

            body {
                background-color: #606060FF;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            th, td {
                border: 5px solid #606060FF;
                padding: 10px;
                color: black;
                font-size: 18px;
            
            }
            td {
                background-color: #D6ED17FF;
            }
            h2 {
                background-color: #D6ED17FF;
                color: black;
                padding: 1%;
                border-radius: 35px;
            }
            a {
                display: inline-block;
                margin: 10px;
                border: 5px solid;
                padding: 10px 20px;
                border-radius: 5px;
                text-decoration: none;
                color: #D6ED17FF;
                transition:  background-color 0.8s,
                color 0.8s;
            }
            a:hover {
            background-color: #D6ED17FF;
            color: #606060FF;
            }
            a:active {
                opacity: 0.6;
            }
            @media screen and (max-width: 600px) {
                .login {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }

            }
            button {
                border-radius: 25px;
                padding: 10px;
                box-sizing: border-box;
                margin: 5px 0;
                background-color: #606060FF;
                color: #D6ED17FF;
                cursor: pointer;
                margin: 10px;
                transition:  background-color 0.8s,
                color 0.8s;
                border: none;
            
            }
            button:hover {
                background-color: whitesmoke;
                color: #606060FF;
            }
            button:active {
                opacity: 0.6;
            }
            .needs{
                background-color: red ;
                color: whitesmoke;
                font-family: roboto;
                
                padding: 10px 20px;
                text-align: center;
                display: inline-block;
                text-decoration: none;
            }
</style>";
echo "<div class='login'>";
echo '<a href="discharge.php">&times;</a>';


$today = date('Y-m-d');

$sql = "SELECT * FROM admit_patient_db ";
$query = $conn ->query($sql);
if ($query->num_rows > 0){
    
if ($query->num_rows > 0){
    echo "<div class='login'>";
    
    echo "<table border ='1'>";
    echo "<tr>
    <td>Title</td>
    <td>Name</td>
    <td>Discharge Date </td>
    <td>Status</td>
    <td>Action</td>
    </tr>";
   
    while ($rows = $query->fetch_assoc()) {
        if ($rows['date_discharge'] == $today){
            echo "<h2>Due for Discharge Today</h2>";
            echo "<tr>
            <td>".$rows['title']."</td>
            <td>".$rows['name']."</td>
            <td>".$rows['date_discharge']."</td>
            <td>Due for Discharge Today</td>
            <td><a href='discharge_bttn.php'><button name='discharge'>Discharge</button></a></td>
            </tr>";
           
        } 
        $dischargedate = date('Y-m-d', strtotime($rows['date_discharge']));
        $duedate = date('Y-m-d', strtotime('-2 days', strtotime($dischargedate)));
        if($duedate <= $today) {
           echo "<ul>";
           echo "<p>Need Discharge soon</p>";
           echo "<li>{$rows['title']} <br> {$rows['name']} <br> <a href='discharge_bttn.php'><button name='discharge'>Discharge</button></a></li>";
           echo "</ul>";

        }


    }
        echo "</table>";
        echo "</div>";
}
           
          
}else {
    echo "No patients found";
}

echo "</div>";



$conn -> close();
?><script type="text/javascript"> function redirect(){
    function redirect(){
        window.location.href = 'discharge_bttn.php'
    }
   
    //event listener 
    document.getElementById('dischargepatient').addEventListener('click', function(){
        redirect();
    });
}</script><?php
?><script type="text/javascript"> function redirectto(){
    function redirect(){
        window.location.href = 'discharge_bttn.php'
    }
   
    //event listener 
    document.getElementById('discharge').addEventListener('click', function(){
        redirect();
    });
}</script><?php