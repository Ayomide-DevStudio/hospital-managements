<?php 
include_once("connection.php");
include_once("functions.php");
session_start();
sleep(2);

$user_data = check_login($conn);

    
   



?>







<!DOCTYPE html>
<html>
<head>
     <style>
                  body {
                background-color: #606060FF;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            th, td, ul {
                border: 5px solid #606060FF;
                padding: 10px;
                color: black;
            
            }
            td ,th{
                background-color: #D6ED17FF;
            }
            h2, li {
                background-color: #D6ED17FF;
                color: black;
                padding: 1%;
                border-radius: 35px;
            }
            a, details {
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
                    @media screen and (max-width: 600px) {
                            .container {
                                width: calc(100% - 20px);
                            } 
                            body {
                                padding: 10px;
                            }
                
                        }
                        form {
                                max-width: 600px;
                                margin: 0 auto;
                                background-color: #D6ED17FF;
                                color: black;
                                padding: 20px;
                                border-radius: 10px;
                                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                                }
                                label {
                                    display: block;
                                    margin: 10px 0;
                                    text-align: left;
                                }
                                input [type="text"],
                                input [type="checkbox"],
                                input [type="number"],
                                select, textarea, input[type="date"], input[type="radio"],input {
                                    border-radius: 5px;
                                    padding: 10px;
                                    box-sizing: border-box;
                                    margin: 5px 0;
                                    width: 100%;
                                }
                                .reply-form {
                                    transition: max-height 0.3s ease-out, opacity 0.3s ease-out;
                                    max-height: 0;
                                    opacity:0 ;
                                    overflow: hidden;
                                }
                                .reply-form.show{
                                    max-height: 200px;
                                    opacity: 1;
                                }
                                .reply-form {
                                    display: none;
                                }
        </style>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="stylesheet.css"> -->
    <title>Doctor's Reply</title>
    
</head>
<body>
    
<div class="row">
        <tr>
            <th>Name</th>
            <th>Question</th>
            
        </tr>
        </div>
  



<?php if(isset($msg)){echo $msg;} ?>
</body>
</html>