<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylesheet.css">
    <title>Are you sure you want to logout!</title>
    <style>
         @media screen and (max-width: 600px) {
             .container {
                width: calc(100% - 20px);
            } 
            body {
                padding: 10px;
            }
   
        }
      
    </style>
</head>
<body>
<div class="container">
<h2>Proceed  to logout</h2>

<form method="POST"  onsubmit="return confirmlogout();">
    <p>Are you sure you want to logout?</p>
    <button type="submit" name="logout">Logout</button>
    <button type="submit" name="no" style="padding: 0;"><a href="welcome.php" style="border: none; padding: 0; border-radius: 2px;">No</a></button>
</form>

<script>
function confirmlogout(){
    return confirm("Are you sure you want to logout?");
}
</script>

</div>
<?php

session_start();
sleep(2);

if(isset($_POST['logout'])){

   session_unset();
   session_destroy();
   header("LOCATION: index.php");
   die;
}



?>


</body>
</html>