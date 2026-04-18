<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="hospitals">
    <meta name="author" content="Ayomide John">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/admin.css">
        
    <title>Treatment</title>
  
</head>
<body>


<div id="popup1" class="overlay">
    <div class="popup">
        <a class="close" href="welcome_doctor.php">&times;</a>
        <div class="content">
        <!-- <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0"> -->
            <h2 style="margin-left: 35%!important; padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">Treatment</h2>
            <form method="POST" class="add-new-form">
                <label for="name" class="form-label">Staff Name:</label>
                <input type="text" name="staff_name" class="input-text" placeholder="Staff Name" style="padding-left: 5%!important;" required><br>
                
                <label for="email" class="form-label">Staff Email:</label>
                <input type="email" name="staff_email" class="input-text" placeholder="Email Address" style="padding-left: 5%!important;" required><br>
                
                <label for="staff_id" class="form-label">Staff ID:</label>
                <input type="text" name="staff_id" class="input-text" placeholder="Staff ID" value="MTU06VX000" style="padding-left: 5%!important;" required><br>
                
                <input type="reset" value="Reset" class="login-btn btn-primary-soft btn">
                <input type="submit" value="Add" class="login-btn btn-primary btn">
            </form>
      
      
            </table>               
        </div>
        
      
    </div>
</div>

</body>
</html>