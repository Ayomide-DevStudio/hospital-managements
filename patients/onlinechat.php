<?php 
session_start();
include_once("connection.php");
include("functions.php");
      
        $name = $_SESSION['name'];
      
        $sender_name = $message = $dr_select = "";
            // save messages first
        if ($_SERVER['REQUEST_METHOD'] == "POST"){
            $sender_name = $_POST['name'];
            $message = $_POST['message'];
            $dr_select = $_POST['select_dr'];
            
            
                //save into messages 
                $insert = "INSERT INTO messages (sender_id,receiver_id,reply,read_status) VALUES('$sender_name','$dr_select', '$message', '0')";
                $query_insert = mysqli_query($conn, $insert);
        }

        
        if (isset($_POST['submit'])){
            //save into conversation
            $in = "INSERT INTO conversations (username,receiver, role) VALUES('$sender_name','$dr_select', 'Patient')";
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
        // messages.sender_id = conversations.username 
        // GROUP BY 
        // conversations.user_id 
        // ORDER BY 
        // last_timestamp DESC";
        $sql = "SELECT * FROM messages WHERE (sender_id = '$name' AND receiver_id = '$dr_select') OR (sender_id = '$dr_select' AND receiver_id = '$name')  ORDER BY timestamp ASC ";
        $results = mysqli_query($conn, $sql);
        if ($results){
            $conversations=[];
            while ($row = mysqli_fetch_assoc($results)) {
                $conversations[] = $row;
            }
        }
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat with your Doctor</title>
</head>
<body>
<h2>Chat with your Patient</h2>

<h3>Message Box</h3>
<!-- display conversation -->
<?php
    foreach ($conversations as $conversation){
         echo "ME:".$conversation['reply']."<br>";
        echo $dr_select;echo ":"; echo $conversation['message']. "<br>";
    }

?>

    <form method="POST">
        <input type="hidden" name="name" value="<?php echo $name; ?>">
        <select name="select_dr" style=" background-color: #606060FF;
            color: #D6ED17FF;
            font-family: roboto; border-radius:25px; padding:2px 10px 2px 10px;" >
                <option value="Dr Sarah johnson">Dr Sarah johnson</option>
                <option value="Dr Marta Stewart">Dr Marta Stewart</option>
                <option value="Dr Irewole Kola">Dr Irewole Kola</option>
                <option value="Dr James Ibori">Dr James Ibori</option>
                <option value="Dr kenny Adunlaye">Dr kenny Adunlaye</option>
                <option value="Dr Abigeal fagbuyi">Dr Abigeal fagbuyi</option>
                <option value="Dr(Prof) John Oladinmu">Dr(Prof) John Oladinmu</option>
                <option value="Dr(prof) Mary Kite">Dr(prof) Mary Kite</option>
                <option value="Dr(prof) oche novelas">Dr(prof) oche novelas</option>
                <option value="Dr(prof) Kayode Ayenuso">Dr(prof) Kayode Ayenuso</option>
                <option value="Dr(prof) Precious Val.">Dr(prof) Precious Val.</option>
                <option value="Dr Magret james">Dr Magret james</option>
                <option value="Dr Ibidun Oyeyemi">Dr Ibidun Oyeyemi</option>
        </select><br><br>
        <!-- <input type="text" placeholder="enter patient's name" name="patient_name"> -->
        <input type="text" placeholder="type your message" name="message">
        <button name="submit">Send</button>

    </form>

</body>
</html>