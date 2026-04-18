<!DOCTYPE html>
<html>
<head>
    <style>
                * {
                    padding: 0;
                    margin: 0;
                    box-sizing: border-box;
                }
                
                body {
                    margin: 0;
                    font-family: roboto;
                    background-image: url('pics/5.jpg.jpg');
                    background-position: center;
                    background-repeat: no-repeat;
                    min-height: 330px;
                    background-size: cover;
                    
                }
                
                nav {
                    width: 100%;
                    height: 80px;
                    display: flex;
                    justify-content: space-between;
                    padding: 20px 5%;
                    
                }
                
                nav .heading {
                    font-size: 30px;
                    font-weight: 700;
                    color: #D6ED17FF;
                }
                
                nav ul {
                    display: flex;
                    list-style: none;
                }
                
                nav ul li {
                    padding: 8px 15px;
                    border-radius: 10px;
                    transition: 0.2s ease-in;
                }
                
                nav ul li a {
                    color: #D6ED17FF;
                    font-size: 20px;
                    font-weight: 500;
                    text-decoration: none;
                  
                }
                
                nav ul li:hover {
                    background-color: #D6ED17FF;
                }
                
                nav ul li a:hover {
                    color: white;
                }
                
                nav .sideMenuButton {
                    font-size: 30px;
                    font-weight: bolder;
                    cursor: pointer;
                    display: none;
                }
                
                /* responsive navbar css */
                @media screen and (max-width: 600px) {
                    nav .sideMenuButton {
                        display: flex;
                    }
                
                    nav .navbar {
                        display: none;
                    }
                
                    .sideNavigationBar {
                        display: block !important;
                    }
                }
                
                .sideNavigationBar {
                    height: 100%;
                    position: fixed;
                    top: 0;
                    right: 0%;
                    background-color: green;
                    overflow-x: hidden;
                    transition: 0.3s ease-in;
                    padding-top: 60px;
                    display: none;
                }
                
                .sideNavigationBar a {
                    padding: 8px 8px 8px 40px;
                    display: block;
                    font-size: 25px;
                    font-weight: 500;
                    color: #D6ED17FF;
                    transition: 0.3s;
                    text-decoration: none;
                }
                
                .sideNavigationBar a button {
                    padding: 10px 20px;
                    border-radius: 10px;
                    color: #D6ED17FF;
                    font-size: 16px;
                    border-style: none;
                    font-weight: 700;
                }
                
                .sideNavigationBar a:hover {
                    color: white;
                }
                
                .sideNavigationBar .closeButton {
                    position: absolute;
                    top: 10px;
                    right: 25px;
                    font-size: 20px;
                    margin-left: 50px;
                }

                /* 
                about */
                * {
                  box-sizing: border-box;
                }



                html {
                  box-sizing: border-box;
                }

                *, *:before, *:after {
                  box-sizing: inherit;
                }

                .column {
                  float: left;
                  width: 33.3%;
                  margin-bottom: 16px;
                  padding: 0 8px;
                }

                .card {
                  box-shadow: 0 4px 8px 0;
                  margin: 8px;
                  color: #D6ED17FF;
                }

                .about-section {
                  padding: 50px;
                  text-align: center;
                  color: #D6ED17FF;
                }

                .container {
                  padding: 0 16px;
                }

                .container::after, .row::after {
                  content: "";
                  clear: both;
                  display: table;
                }

                .title {
                  color: grey;
                }

                .button {
                  border: none;
                  outline: 0;
                  display: inline-block;
                  padding: 8px;
                  color: #D6ED17FF;
                  background-color: #606060FF;
                  text-align: center;
                  cursor: pointer;
                  width: 100%;
                }

                .button:hover {
                  background-color: #555;
                }

                @media screen and (max-width: 650px) {
                  .column {
                    width: 100%;
                    display: block;
                  }
                }
                /* meet all doctors */
                .meet{
                  border: none;
                  color: #D6ED17FF;
                  background-color: transparent;
                  cursor: ponter;
                  text-align: center;
                  border-radius: 25px;
                  padding: 5px 15px 5px 15px;
                  margin: 50px 0 0 45%;
                  transition: background-color 1s, color 1s;
                  text-decoration: none;
                  font-size: 28px;
                  font-weight: bold;
                  font-family: roboto;
                  cursor: pointer;


                }
                .meet:hover{
                  background-color: #D6ED17FF;
                  color: #606060FF;
                }
                .meet:active{
                  opacity: 0.5;
                }
                /* Our */
                .our{
                  color: #D6ED17FF;
                  padding: 50px;
                  text-align: center;
                  font-size: 34px;
                  font-style: italic;
                  font-family: fantansy;
                  
                }
                footer{
                  color: #D6ED17FF;
                  padding: 50px;
                  text-align: center;
                  font-size: 18px;
                  font-family: fantansy;
                }
                .ayo{
                  font-style: italic;
                  color: darkcyan;
                  font-size: 24px;
                  cursor: pointer;
                  font-family: fantansy;
                  transition: background-color 1s, color 1s;
                  padding: 18px;
                }
                .ayo:hover{
                  background-color: darkcyan;
                  color: whitesmoke;
                  font-size: 33px;
                  font-family: roboto;
                  border-radius: 18px;
                  
                }
    </style>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content=
        "width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <script type="text/javascript">
        function myFunction(){
            alert ("Ayomide loves You!");
        }

    </script>
</head>
<body>
    <nav>
        <div class="heading">About Us</div>
        <span class="sideMenuButton"
            onclick="openNavbar()">
            ☰
        </span>
 
        <div class="navbar">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="patient_signup.php">Sign Up</a></li>
                <li><a href="patient_login.php">Login</a></li>
            </ul>
        </div>
    </nav>

    <div class="about-section">
  <h1>What to know about us</h1>
  <p style= "font-size: 22px;">our goals.</p>
        <p style= "font-size: 18px;">Our medical center serves as a regional referral, teaching hospital and provides renowned care for hypertensive patients, cardiac patients, women, children and infants.<br><br>
        <span style="font-style: italic; color: darkcyan; font-size: 33px;">“Our mission at is to be a unique resource for advice.”</span></p>
</div>

<div class="row" style=" color: #D6ED17FF;">
    <div class="column">
        <div class="card">
            <div class="container">
                <h2>Consultation</h2>
                    <p style="margin: 20px 0 20px 0;; width: auto;">
                Our facility is outfitted with the latest technologies to assist our professionals in providing standard of care for patients.</p>
            </div>
        </div>
    </div>

    <div class="column">
        <div class="card">
             <div class="container">
                <h2>Opening Hours</h2>
                    <p style="margin: 20px 0 20px 0;; width: auto;">
                Monday – Thursday
                7.00 – 18.00<br>
                Friday
                7.30 – 17.00<br>
                Saturday
                8.00 – 16.00<br>
                Sunday
                9:00 – 16:00</p>
            </div>
        </div>
    </div>

    <div class="column">
        <div class="card">
            <div class="container">
                <h2>Emergency Cases</h2>
                    <p style="margin: 20px 0 20px 0;; width: auto;">
                +800 1234 45 67
                From screenings and diagnostics to life-saving, intensive care, our patients can count on a patient-centric approach.</p>
            </div>
        </div>
    </div>
</div><br><br><br><br><br>


<h2 style="text-align:center; color: #D6ED17FF; ">Our Team</h2>
<div class="row">
  <div class="column">
    <div class="card">
      <img src="pics/Rectangle3.jpg" alt="Dr Sarah" style="width: 100%;;  
      ">
      <div class="container">
        <h2>Dr. Sarah Johnson</h2>
        <p class="title">Chief medical officer</p>
        <p>
        Healthcare administrator who oversees the management of medical centers</p><br><br>
        <p>drsarahjohnson@gmail.com</p>
        <p><button class="button">Contact</button></p>
      </div>
    </div>
  </div>

  <div class="column">
    <div class="card">
      <img src="pics/Rectangle4.jpg" alt="Dr Greg House" style="width:100%">
      <div class="container">
        <h2>Dr. Greg House</h2>
        <p class="title">Cardiology</p>
        <p>

          Examine patients and assess the condition. Explain the risks of prohibited activities..</p><br><br>
        <p>drGreghouse123@gmail.com</p>
        <p><button class="button">Contact</button></p>
      </div>
    </div>
  </div>

  <div class="column">
    <div class="card">
      <img src="pics/Rectangle6.jpg" alt="Dr. Marta Stewart" style="width:100%">
      <div class="container">
        <h2>Dr. Marta Stewart</h2>
        <p class="title">Anesthesiologist</p>
        <p>

        Responsible for handling surgical patients and their pain relief during procedures.</p><br><br>
        <p>martastewartdedr@gmail.com</p>
        <p><button class="button">Contact</button></p>
      </div>
    </div>
  </div>
</div>
<a href="patient_signup.php"><button class="meet">Meet all doctors</button></a>

<br><br><br><br>
<center>
<img src="pics/4.jpg.jpg" style="width: 10%;">
</center>

<p class="our">“Our value proposition is to significantly improve data organization, increase productivity, and enhance efficiency by providing solutions to the medical industry.”<br><br><br>
Ted Mckinney, Our client</p>
<footer>
© 2024 MediCare. All Rights Reserved | Design by <span class="ayo"onclick="myFunction()">Ayomide<span>
</footer>
    </body>