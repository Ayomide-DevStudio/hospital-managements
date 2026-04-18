<?php 
session_start();
include_once("connection.php");
include("functions.php");
        //check if the user is logged in with the right credentials
        if (!isset($_SESSION['logged_in_staff_id']) || !isset($_SESSION['staff_name']) || $_SESSION['role'] !== 'Doctor') {
            // If either logged_in_staff_id or staff_name is not set in session, redirect to 404 page
            header("HTTP/1.1 404 Not Found");
            include('404.php');
            exit();
        }
        $name = $_SESSION['staff_name'];
            //fetch patient details
            $details = "SELECT username FROM conversations WHERE receiver = '$name' ";
            $query_details = mysqli_query($conn, $details);
            $patient = mysqli_fetch_assoc($query_details);
            $patient_name = $patient['username'];
            

            // save messages first
        if ($_SERVER['REQUEST_METHOD'] == "POST"){
            $doctor_name = $_POST['name'];
            $message = $_POST['message'];
            $p_name = $_POST['p_name'];

                
            
                //save into messages 
                $insert = "INSERT INTO messages (sender_id,receiver_id,message,read_status) VALUES('$doctor_name','$patient_name', '$message', '0')";
                $query_insert = mysqli_query($conn, $insert);
        }
        
        
        if (isset($_POST['submit'])){
            //save into conversation
            $in = "INSERT INTO conversations (username, role) VALUES('$doctor_name', 'Doctor')";
            $in_query = mysqli_query($conn, $in);
        }
     
        //function to handle replied message

        // $sql = "SELECT conversations.username, messages.sender_id, messages.receiver_id, messages.reply, messages.message, messages.timestamp AS last_timestamp
        //  FROM 
        // messages 
        // INNER JOIN 
        // conversations ON 
        // messages.conversation_id = conversations.user_id 
        // WHERE 
        // messages.sender_id = conversations.username OR messages.receiver_id = conversations.username
        // GROUP BY 
        // conversations.user_id 
        // ORDER BY 
        // last_timestamp DESC";
        $sql = "SELECT * FROM messages WHERE receiver_id = '$name' or sender_id = '$patient_name' ";
        $results = mysqli_query($conn, $sql);
       
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with your patient</title>
</head>
<body>
<h2>Chat with your Patient</h2>

<h3>Message Box</h3>
<!-- display conversation -->
<?php while ($row = mysqli_fetch_assoc($results)){
    if ($row['receiver_id'] == $name){
        
            echo "ME:".$message."<br>";
           echo $patient_name;echo ":"; echo $row['reply']. "<br>";
       
    }
    
    
} ?>

    <form method="POST">
        <input type="hidden" name="name" value="<?php echo $name; ?>">
        <input type="hidden" name="p_name" value="<?php echo $patient_name; ?>">
        <input type="text" placeholder="type your message" name="message">
        <button name="submit">Send</button>

    </form>

</body>
</html>