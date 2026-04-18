<!DOCTYPE html>
<html>
<head>
<script type="text/javascript">
        function myFunction(){
            alert ("Your message has been delivered!.");
        }

    </script>
    
                <script>
                    function openNavbar() {
                document.getElementById("sideNavigationBar")
                    .style.width = "50%";
            }
            function closeNavbar() {
                document.getElementById("sideNavigationBar")
                    .style.width = "0%";
            } 
    </script>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content=
        "width=device-width, initial-scale=1.0">
    <title>Landing page</title>
</head>
<body>
    <!-- <nav>
        <div class="heading">Landing Page</div>
        <span class="sideMenuButton"
            onclick="openNavbar()">
            ☰
        </span>
 
        <div class="navbar">
            <ul>
                
                <li><a href="about.php">About</a></li>
                <li><a href="patient_signup.php">Sign Up</a></li>
                <li><a href="patient_login.php">Login</a></li>
            </ul>
        </div>
    </nav> -->

     <!-- Side navigation bar for 
        responsive website -->
        <!-- <div class="sideNavigationBar"
        id="sideNavigationBar">
        <a href="#" class="closeButton"
            onclick="closeNavbar()">
            ❌
        </a>
        <a href="#">Home</a>
        <a href="about.php">About</a>
        <a href="patient_signup.php">Sign Up</a>
        <a href="patient_login.php">Login</a>
    </div>
 
    <div class="side2">
        <img src=
                "pics/1.jpg.jpg"
                style="width:100%">
    </div> -->

        <!-- contact us -->
        <!-- <div class= "container">
  <div  style="text-align:right ">
    <h2 style = "padding-right: 300px;">Contact Us</h2>
    <p style = "padding-right: 290px;"> Leave us a message:</p>
  </div>
  <div class="row">
    <div class="column">
      <img src="pics/2.jpg.jpg" style="width:100%">
    </div>
    <div class="column">
      <form method="POST">
        <label for="fname">First Name</label>
        <input type="text" id="fname" name="firstname" placeholder="Your name..">
        <label for="lname">Last Name</label>
        <input type="text" id="lname" name="lastname" placeholder="Your last name..">
        <label for="country">Country</label>
        <select id="country" name="country">
          <option value="australia">Australia</option>
          <option value="canada">Canada</option>
          <option value="nigeria">Nigeria</option>
          <option value="usa">USA</option>
          <option value="southafrica">South Africa</option>
          <option value="ghana">Ghana</option>
          <option value="kenya">Kenya</option>
          <option value="cameroon">Cameroon</option>
          <option value="southkorea">South Korea</option>
          <option value="england">England</option>
        </select>
        <label for="subject">Subject</label>
        <textarea id="subject" name="subject" placeholder="Write something.." style="height:170px"></textarea>
        <input type="submit" value="Submit" onclick = myFunction()>
      </form> -->
      <?php 
      //connection to db
      $host = "localhost";
      $name = "root";
      $pass = "";
      $dbname = "hospital_managements";

      $conn = mysqli_connect($host, $name, $pass, $dbname);
      if (!$conn){
        echo die("couldnt connect:" .myslqi_connect_error());
      }
      
      //select and save db
      $fname =  $lname = $country = $subject = "";

    if ($_SERVER['REQUEST_METHOD'] == "POST"){
        $name = test_input($_POST['name']);
        $email = test_input($_POST['email']);
        $mobile = test_input($_POST['mobile']);
        $country = test_input($_POST['country']);
        $subject = test_input($_POST['subject']);

        $subjects = mysqli_real_escape_string($conn, $subject);
        $mobiles = mysqli_real_escape_string($conn, $mobile);
    //  if (!ctype_alpha($fname) && ($lname)){
    //     echo "Error: Name must contain only alphabets.";
    //     die();

        if (empty($name) && is_numeric($name) && empty($email) && is_numeric($subject)){
            echo "field empty / name cannot be numeric!";
        }

    //  }


     if (!preg_match("/(.|\s)*\S(.|\s)*/",$subjects)) {

        echo "Error: field cannot have blank or white spaces.";

        die();
        if (empty($subject) && empty($country) && empty($mobile)){
            echo "field empty!";
        }
        

    }
    // if (!is_numeric($mobile)){
    //     echo "Invalid mobile format!";
    // }
 
    // insert to db
    $sql = "INSERT INTO contact_us(name, email, mobile, country, subject) VALUES ('$name', '$email', '$mobiles', '$country', '$subject')";
 
        $query = mysqli_query($conn, $sql);

     if ($sql){
        echo "<script>alert('message sent successfully');</script>";
        die;
     }
     
     if ($query){
        header("LOCATION: contact_us.php");
        exit();
     }

}
//functions
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
      mysqli_close($conn);
      ?>
    </div>
  </div>
</div>





<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> Free Medical Hospital Website Template | Smarteyeapps.com</title>

    <link rel="shortcut icon" href="assets/images/fav.jpg">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawsom-all.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css" />
</head>

<body>

    <!-- ################# Header Starts Here#######################--->
    <header>
        <div class="header-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 col-md-12 left-item">
                        <ul>
                            <li><i class="fas fa-envelope-square"></i> sales@smarteyeapps.com</li>
                            <li><i class="fas fa-phone-square"></i> +123 987 887 765</li>
                        </ul>
                    </div>
                    <div class="col-lg-5 d-none d-lg-block right-item">
                        <ul>
                            <li><a><i class="fab fa-github"></i></a></li>
                            <li><a><i class="fab fa-google-plus-g"></i></a></li>
                            <li> <a><i class="fab fa-pinterest-p"></i></a></li>
                            <li><a><i class="fab fa-twitter"></i></a></li>
                            <li> <a><i class="fab fa-facebook-f"></i></a></li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
        <div id="nav-head" class="header-nav">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2 col-md-3 no-padding col-sm-12 nav-img">
                        <img src="assets/images/logo.jpg" alt="">
                       <a data-toggle="collapse" data-target="#menu" href="#menu" ><i class="fas d-block d-md-none small-menu fa-bars"></i></a>
                    </div>
                    <div id="menu" class="col-lg-8 col-md-9 d-none d-md-block nav-item">
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="about_us.php">About Us</a></li>
                            <li><a href="services.php">Services</a></li>
                            <li><a href="news.php">News</a></li>  
                            <li><a href="gallery.php">Gallery</a></li>
                            <li><a href="contact_us.php">Contact Us</a></li>
                        </ul>
                    </div>
                    <div class="col-sm-2 d-none d-lg-block appoint">
                    <div class="login-box">
						<select id="basic" class="btn btn-info" class="selectpicker show-tick form-control" data-placeholder="Sign In" onchange="location = this.value;">
							<option value="patient_signup.php">Register Here</option>
							<option value="patient_login.php">Sign In</option>
						</select>
					</div>
                    </div>
                </div>

            </div>
        </div>

    </header>

    <!-- data-placeholder="Sign In" -->
    <!-- ################# Slider Starts Here#######################--->

    <div class="slider-detail">

        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item ">
                    <img class="d-block w-100" src="assets/images/slider/slider_1.jpg" alt="First slide">
                    <div class="carousel-caption fvgb d-none d-md-block">
                        <h5 class="animated bounceInDown">Our goals.</h5>
                        <p class="animated bounceInLeft">Our medical center serves as a regional referral,<br> teaching hospital and provides renowned care<br> for hypertensive patients, cardiac patients, women,<br> children and infants.<br>
                        “Our mission at is to be a unique resource for advice.”</span></p>
                         
                         <div class="row vbh">
                             
                             <!-- <div class="btn btn-info animated bounceInUp"> Register acoount</div> -->
                         </div>
                    </div>
                </div>
                
                <div class="carousel-item active">
                    <img class="d-block w-100" src="assets/images/slider/slider_3.jpg" alt="Third slide">
                     <div class="carousel-caption vdg-cur d-none d-md-block">
                        <h5 class="animated bounceInDown">What to know about us</h5>
                        <p class="animated bounceInLeft">Our facility is outfitted with the latest technologies <br>to assist our professionals in providing standard <br>of care for patients,Our value proposition is to <br>significantly improve data organization,<br> increase productivity, and enhance efficiency<br>by providing solutions to the medical industry.</p>
                         
                         <div class="row vbh">
                             
                             <div class="btn btn-info animated bounceInUp"> <a href="patient_signup.php">Book an Appointment</a> </div>
                         </div>
                    </div>
                </div>
                
            </div>
            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>


    </div>

    <!-- ################# Key Features Starts Here#######################--->

    <section class="key-features"> 
            <div class="row no-margin">
                <div class="col-lg-3 kvxol col-md-6">
                    <div class="single-key ky-1">
                        <i class="fas fa-hospital-alt"></i>
                        <h5>Newest Technologies</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut erat nec leo lobortis blandit.</p>
                    </div>
                </div>

                <div class="col-lg-3 kvxol  col-md-6">
                    <div class="single-key ky-2">
                        <i class="fas fa-user-md"></i>
                        <h5>Experienced Doctors</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut erat nec leo lobortis blandit.</p>
                    </div>
                </div>

                <div class="col-lg-3 kvxol col-md-6">
                    <div class="single-key ky-1">
                        <i class="fas fa-briefcase-medical"></i>
                        <h5>High Customer Satisfaction</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut erat nec leo lobortis blandit.</p>
                    </div>
                </div>

                <div class="col-lg-3 kvxol col-md-6">
                    <div class="single-key ky-2">
                        <i class="fas fa-capsules"></i>
                        <h5>Pharma Pipeline</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut erat nec leo lobortis blandit.</p>
                    </div>
                </div>

     
               
            </div>
    </section>

    <!-- ################# With Medical Starts Here#######################--->

    <section class="with-medical">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 txtr">
                    <h4>Why choose Health Care with <br>
                     <span>Medical Hospital</span>   
                    </h4>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer neque libero, pulvinar et elementum quis, facilisis eu ante. Mauris non placerat sapien. Pellentesque tempor arcu non odio scelerisque ullamcorper. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam varius eros consequat auctor gravida. Fusce tristique lacus at urna sollicitudin pulvinar. Suspendisse hendrerit ultrices mauris.</p>
                    <p>Ut ultricies lacus a rutrum mollis. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Sed porta dolor quis felis pulvinar dignissim. Etiam nisl ligula, ullamcorper non metus vitae, maximus efficitur mi. Vivamus ut ex ullamcorper, scelerisque lacus nec, commodo dui. Proin massa urna, volutpat vel augue eget, iaculis tristique dui. </p>
                </div>
                <div class="col-lg-6 col-md-12">
                    <img src="assets/images/why.jpg" alt="">
                </div>
            </div>
        </div>
    </section>
    

    <!-- ################# Our Departments Starts Here#######################--->


    <section class="key-features department">
        <div class="container">
            <div class="inner-title">

                <h2>Our Key Features</h2>
                <p>Take a look at some of our key features</p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="single-key">
                        <i class="fas fa-heartbeat"></i>
                        <h5>Cardiology</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut erat nec leo lobortis blandit.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="single-key">
                        <i class="fas fa-ribbon"></i>
                        <h5>Orthopaedic</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut erat nec leo lobortis blandit.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="single-key">
                       <i class="fab fa-monero"></i>
                        <h5>Neurologist</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut erat nec leo lobortis blandit.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="single-key">
                        <i class="fas fa-capsules"></i>
                        <h5>Pharma Pipeline</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut erat nec leo lobortis blandit.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="single-key">
                        <i class="fas fa-prescription-bottle-alt"></i>
                        <h5>Pharma Team</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut erat nec leo lobortis blandit.</p>
                    </div>
                </div>



                <div class="col-lg-4 col-md-6">
                    <div class="single-key">
                        <i class="far fa-thumbs-up"></i>
                        <h5>High Quality treatments</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ut erat nec leo lobortis blandit.</p>
                    </div>
                </div>
            </div>






        </div>

    </section>


    <!-- ################# Our Blog Starts Here#######################--->

    <section class="our-blog">
         	<div class="container">
         		<div class="row session-title">
        			<h2> Our Blog </h2>
        			<p>Take a look at what people say about US </p>
        		</div>
        		<div class="blog-row row">
        			<div class="col-lg-4 col-md-6">
        				<div class="single-blog">
        					<figure>
        						<img src="assets/images/blog/blog_01.jpg" alt="">
        					</figure>
        					<div class="blog-detail">
        						<small>By Admin | August 10 2018</small>
								<h4>Methods of Recuirtments</h4>
								<p> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam justo neque, aliquet sit amet elementum vel, vehicula eget eros. Vivamus arcu metus, mattis sed sagittis at, sagittis quis neque. Praesent.</p>
								<div class="link">
									<a href="">Read more </a><i class="fas fa-long-arrow-alt-right"></i>
								</div>
        					</div>
        					
        					
        				</div>
        			</div>
        			<div class="col-lg-4 col-md-6">
        				<div class="single-blog">
        					<figure>
        						<img src="assets/images/blog/blog_02.jpg" alt="">
        					</figure>
        					<div class="blog-detail">
        						<small>By Admin | August 10 2018</small>
								<h4>Methods of Recuirtments</h4>
								<p> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam justo neque, aliquet sit amet elementum vel, vehicula eget eros. Vivamus arcu metus, mattis sed sagittis at, sagittis quis neque. Praesent.</p>
								<div class="link">
									<a href="">Read more </a><i class="fas fa-long-arrow-alt-right"></i>
								</div>
        					</div>
        					
        					
        				</div>
        			</div>
        			<div class="col-lg-4 col-md-6">
        				<div class="single-blog">
        					<figure>
        						<img src="assets/images/blog/blog_03.jpg" alt="">
        					</figure>
        					<div class="blog-detail">
        						<small>By Admin | August 10 2018</small>
								<h4>Methods of Recuirtments</h4>
								<p> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam justo neque, aliquet sit amet elementum vel, vehicula eget eros. Vivamus arcu metus, mattis sed sagittis at, sagittis quis neque. Praesent.</p>
								<div class="link">
									<a href="">Read more </a><i class="fas fa-long-arrow-alt-right"></i>
								</div>
        					</div>
        					
        					
        				</div>
        			</div>
        		</div>
         	</div>
         </section>

    <!-- ################# Footer Starts Here#######################--->


    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-sm-12">
                    <h2>About Us</h2>
                    <p>
                        Smart Eye is a leading provider of information technology, consulting, and business process services. Our dedicated employees offer strategic insights, technological expertise and industry experience.
                    </p>
                    <p>We focus on technologies that promise to reduce costs, streamline processes and speed time-to-market, Backed by our strong quality processes and rich experience managing global... </p>
                </div>
                <div class="col-md-4 col-sm-12">
                    <h2>Useful Links</h2>
                    <ul class="list-unstyled link-list">
                        <li><a ui-sref="about" href="about.php">About us</a><i class="fa fa-angle-right"></i></li>
                        <!-- <li><a ui-sref="portfolio" href="#/portfolio">Portfolio</a><i class="fa fa-angle-right"></i></li>
                        <li><a ui-sref="products" href="#/products">Latest jobs</a><i class="fa fa-angle-right"></i></li> -->
                        <li><a ui-sref="gallery" href="gallery.php">Gallery</a><i class="fa fa-angle-right"></i></li>
                        <li><a ui-sref="contact" href="contact.php">Contact us</a><i class="fa fa-angle-right"></i></li>
                    </ul>
                </div>
                <div class="col-md-4 col-sm-12 map-img">
                    <h2>Contact Us</h2>
                    <address class="md-margin-bottom-40">
                        
                    </address>

                </div>
            </div>
        </div>
        

    </footer>
    <div class="copy">
            <div class="container">
                <a href="../../../whatsapp advert/whatsappadvert/index.php">2024 &copy; All Rights Reserved | Designed and Developed by AyomideDev Studio</a>
                
                <span>
                <a><i class="fab fa-github"></i></a>
                <a><i class="fab fa-google-plus-g"></i></a>
                <a><i class="fab fa-pinterest-p"></i></a>
                <a><i class="fab fa-twitter"></i></a>
                <a><i class="fab fa-facebook-f"></i></a>
        </span>
            </div>

        </div>

</body>

<script src="assets/js/jquery-3.2.1.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/plugins/scroll-fixed/jquery-scrolltofixed-min.js"></script>
<script src="assets/js/script.js"></script>


</html>


</body>
</html>