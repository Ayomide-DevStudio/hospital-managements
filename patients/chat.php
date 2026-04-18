<?php 
session_start();

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <style>
                      body {
                  height: 100%;
                }

                html {
                  font-size: 18px;
                  line-height: 1.4;
                }

                body {
                  font-family: "Segoe UI";
                  font-weight: 600;
                  background-image: linear-gradient(#e66465, #9198e5);
                  color: black;
                  overflow: hidden;
                }

                a {
                  color: inherit;
                  text-decoration: none;
                }

                .container {
                  display: grid;
                  justify-content: center;
                  align-items: center;
                  height: 100vh;
                }

                .modal-window {
                  position: fixed;
                  background-color: rgba(255, 255, 255, 0.25);
                  top: 0;
                  right: 0;
                  bottom: 0;
                  left: 0;
                  z-index: 999;
                  display: flex;
                  align-items: center;
                  justify-content: center;
                  visibility: hidden;
                  opacity: 0;
                  pointer-events: none;
                  transition: all 0.3s;
                }

                .modal-window:target {
                  visibility: visible;
                  opacity: 1;
                  pointer-events: auto;
                }

                .modal-window > div {
                  border-radius: 1rem;
                }

                .modal-window div:not(:last-of-type) {
                  margin-bottom: 15px;
                }

                .btn {
                  background-color: white;
                  padding: 1em 1.5em;
                  border-radius: 0.5rem;
                  text-decoration: none;
                }

                button {
                  font: inherit;
                }

                *::-webkit-scrollbar {
                background-color: transparent;
                width: 12px;
                }

                *::-webkit-scrollbar-thumb {
                border-radius: 99px;
                background-color: #ddd;
                border: 4px solid #fff;
                }

                .modal-container {
                  max-height: 90vh;
                  max-width: 500px;
                  margin-left: auto;
                  margin-right: auto;
                  background-color: #606060FF;
                  border-radius: 16px;
                  overflow: hidden;
                  display: flex;
                  flex-direction: column;
                  box-shadow: 0 15px 30px 0 rgba(0, 0, 0, 0.25);
                }

                @media (max-width: 600px) {
                  .modal-container {
                    width: 90%;
                  }
                }

                .modal-container-header {
                  padding: 16px 32px;
                  border-bottom: 1px solid #ddd;
                  display: flex;
                  align-items: center;
                  justify-content: space-between;
                }

                .modal-container-title {
                  display: flex;
                  align-items: center;
                  gap: 8px;
                  line-height: 1;
                  font-weight: 700;
                  font-size: 1.125;
                }

                .modal-container-body {
                  padding: 24px 32px 51px;
                  overflow-y: auto;
                }

                .modal-container-footer {
                  padding: 20px 32px;
                  display: flex;
                  align-items: center;
                  justify-content: flex-end;
                  border-top: 1px solid #ddd;
                  gap: 12px;
                  position: relative;
                }

                .modal-container-footer:after {
                  content: "";
                  display: block;
                  position: absolute;
                  top: -51px;
                  left: 24px;
                  right: 24px;
                  height: 50px;
                  flex-shrink: 0;
                  background-image: linear-gradient(to top, rgba(255, 255, 255, 0.75), transparent);
                  pointer-events: none;
                }

                .button {
                  padding: 12px 20px;
                  border-radius: 8px;
                  background-color: transparent;
                  border: 0;
                  font-weight: 600;
                  cursor: pointer;
                  transition: 0.15s ease;
                }

                .button.is-ghost:hover, .button.is-ghost:focus {
                  background-color: #dfdad7;
                }

                .button.is-primary {
                  background-color: #e66465;
                  color: #fff;
                }

                .button.is-primary:hover, .button.is-primary:focus {
                  background-color: #db4848;
                }

                .icon-button {
                  padding: 0;
                  border: 0;
                  background-color: transparent;
                  width: 40px;
                  height: 40px;
                  display: flex;
                  align-items: center;
                  justify-content: center;
                  line-height: 1;
                  cursor: pointer;
                  border-radius: 8px;
                  transition: 0.15s ease;
                }
                .icon-button svg {
                  width: 24px;
                  height: 24px;
                }
                .icon-button:hover, .icon-button:focus {
                  background-color: #dfdad7;
                }
               
                    #chat-container {
                width: 400px;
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
                padding: 15px;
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
   
                    </style>
    <title>Chat With Your Doctor</title>
    <meta charset="UTF-8" />
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="description" content="Hospital">
    <meta name="author" content="Ayomide John">
    <meta http-equiv="refresh" content="4000">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content=
        "width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width" />
    <link rel="stylesheet" href="stylesheet.css" />
    <script src="script.js"></script>
  </head>
  <body>
  <a href="chatdoctor.php" style="margin-left: 90%; border: none;">&times;</a>
    <div class="container">
      <div class="interior">
        <a class="btn" href="#open-modal" style="color: #606060FF;">Chat With Your Doctor</a>
      </div>
    </div>
    <div id="open-modal" class="modal-window">
      <div>
        <article class="modal-container">
          <header class="modal-container-header">
            <h1 class="modal-container-title">
            Chat With Your Doctor
            </h1>
            <button class="icon-button" onclick="location.href='#';">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                <path fill="none" d="M0 0h24v24H0z" />
                <path fill="currentColor" d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z" />
              </svg>
            </button>
          </header>
          <section class="modal-container-body">
            <!-- for the chat -->
                  <div id="chat-container">
                <!-- <div id="chat-header">
              
                </div> -->
                <div id="chat-output">
                <!-- where the output chat would be -->
                  </div>
                <div id="chat-input">
                    <input type="hidden"  value="<?php echo $_SESSION['select_dr']; ?>" name="select_dr">
                    <input type="text" id="message" name="message" placeholder="Type your message...">
                    <button id="send">Send</button>
                </div>
            </div>

            <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script> -->
            <script src="script.js"></script>
          </section>
          <!-- <footer class="modal-container-footer">
            <button class="button is-ghost">Decline</button>
            <button class="button is-primary">Accept</button>
          </footer> -->
        </article>
    </div>
    </div>
  </body>
</html>




echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                    <br><br>
                        <h2>Booking Successfully.</h2>
                        <a class="close" href="appointment.php">&times;</a>
                        <div class="content">
                        Your Appointment number is .<br><br>
                            
                        </div>
                        <div style="display: flex;justify-content: center;">
                        
                        <a href="appointment.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font></button></a>
                        <br><br><br><br>
                        </div>
                    </center>
            </div>
            </div>
            ';
        //}elseif($action=='drop'){
        //     $title=$_GET["title"];
        //     $docname=$_GET["doc"];
            
             echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                        <h2>Are you sure?</h2>
                        <a class="close" href="appointment.php">&times;</a>
                        <div class="content">
                            You want to Cancel this Appointment?<br><br>
                            Session Name: &nbsp;<b></b><br>
                            Doctor name&nbsp; : <b></b><br><br>
                            
                        </div>
                        <div style="display: flex;justify-content: center;">
                        <a href="delete-appointment.php?id= " class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"<font class="tn-in-text">&nbsp;Yes&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                        <a href="appointment.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>

                        </div>
                    </center>
            </div>
            </div>
             '; 
        // }elseif($action=='view'){
        //     $sqlmain= "select * from doctor where docid=?";
        //     $stmt = $database->prepare($sqlmain);
        //     $stmt->bind_param("i",$id);
        //     $stmt->execute();
        //     $result = $stmt->get_result();
        //     $row=$result->fetch_assoc();
        //     $name=$row["docname"];
        //     $email=$row["docemail"];
        //     $spe=$row["specialties"];
            
        //     $sqlmain= "select sname from specialties where id=?";
        //     $stmt = $database->prepare($sqlmain);
        //     $stmt->bind_param("s",$spe);
        //     $stmt->execute();
        //     $spcil_res = $stmt->get_result();
        //     $spcil_array= $spcil_res->fetch_assoc();
        //     $spcil_name=$spcil_array["sname"];
        //     $nic=$row['docnic'];
        //     $tele=$row['doctel'];
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                        <h2></h2>
                        <a class="close" href="doctors.php">&times;</a>
                        <div class="content">
                            eDoc Web App<br>
                            
                        </div>
                        <div style="display: flex;justify-content: center;">
                        <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                        
                            <tr>
                                <td>
                                    <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">View Details.</p><br><br>
                                </td>
                            </tr>
                            
                            <tr>
                                
                                <td class="label-td" colspan="2">
                                    <label for="name" class="form-label">Name: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <br><br>
                                </td>
                                
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="Email" class="form-label">Email: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                <br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="nic" class="form-label">NIC: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                <br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="Tele" class="form-label">Telephone: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                <br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="spec" class="form-label">Specialties: </label>
                                    
                                </td>
                            </tr>
                            <tr>
                            <td class="label-td" colspan="2">
                            <br><br>
                            </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <a href="doctors.php"><input type="button" value="OK" class="login-btn btn-primary-soft btn" ></a>
                                
                                    
                                </td>
                
                            </tr>
                           

                        </table>
                        </div>
                    </center>
                    <br><br>
            </div>
            </div>
            ';  