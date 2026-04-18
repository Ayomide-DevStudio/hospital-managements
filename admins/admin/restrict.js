var xhttp = new XMLHttpRequest();
xhttp.onreadystatechange = function() {
  if(xhttp.readyState = 4 && xhttp.status == 200)
    xhttp.responseText;
};
xhttp.open("GET", "php/connection.php?action=is_logged_in", false);
xhttp.send();

//alert(xhttp.responseText);
if(xhttp.responseText == "")
  //window.location.href = "http://localhost/hospitals/admins/admin_welcome.php";

if(xhttp.responseText == "No")
  window.location.href = "http://localhost/hospitals/admins/index.php";
