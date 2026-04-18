<!DOCTYPE html>
<html lang="en">
<head>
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
    <meta charset="UTF-8">
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <link rel="stylesheet" href="stylesheet.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Appointments</title>
</head>
<body>
    <div class="container">
    <a href="welcome_doctor.php">&times;</a>
    <h2> Check Appointments </h2>
        <form style="margin-top: 10%;">

          <label id="select">Select Appointments </label>
            <select onchange="location = this.value;">
                <option></option>
                <option value="scheduled_appointment.php">Scheduled Appointments</option>
                <option value="answer_ask_doctor.php">Check ask a doctor</option>
            </select>
        </form>

    </div>
    
</body>
</html>