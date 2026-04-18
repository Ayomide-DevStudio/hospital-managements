<?php 
session_start();
 sleep(2);
include_once("connection.php");

if (isset($_POST['submit'])){
    $_GET['select_dr'] = $_POST['select_dr'];
}

?>






<!DOCTYPE html>
<html>
<head>
    <style>
                    #chat-container {
                width: 500px;
                margin: 0 auto;
                border: 1px solid #ccc;
                padding: 10px;
            }

            #chat-header {
                background-color: #eee;
                padding: 5px;
                text-align: center;
            }

            #chat-output {
                height: 300px;
                overflow-y: scroll;
                padding: 10px;
                border-bottom: 1px solid #ccc;
            }

            #chat-input {
                padding: 10px;
            }

            #message {
                width: 80%;
                padding: 5px;
                border: 1px solid #ccc;
            }

            #send {
                padding: 5px 10px;
                background-color: #5cb85c;
                color: white;
                border: none;
                cursor: pointer;
            }
            #send:hover {
                background-color: #D6ED17FF;
                color: #606060FF;
                }
            #send:active {
                    opacity: 0.6;
                }
                    </style>
    <title>Patient Chat</title>
    <link rel="stylesheet" href="stylesheet.css">
</head>
<body>
<a href="welcome.php" style="margin-left: 90%; border: none;">&times;</a>
    <form method="POST" style="margin-top:40px;" action="onlinechat.php">
    <p style="color: #606060FF;">Choose doctor</p>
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
    <button value="submit">Click to continue</button>
    </form>
</body>
</html>