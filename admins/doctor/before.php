<nav>
        <div class="heading"><p class="echo">Welcome, Dr <?php echo $name; ?></p></div>
        <span class="sideMenuButton"
            onclick="openNavbar()">
            ☰
        </span>
 
        <div class="navbar">
            <ul>
                
                <li><a href="check.php">Check Appointments</a></li>*
                <li><a href="viewbio.php">View Patients Profile</a></li>*
                <li><a href="referralone.php">Refer for Drugs</a></li>
                <li><a href="../nurse/discharge.php">Patients due for discharge</a></li>
                <li><a href="refer_for_treatment.php">Refer for Treatment </a></li>
                <li><a href="notify.php">Notify Patients </a></li>
                <li><a href="notifications.php">Notifications </a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
      <!-- Side navigation bar for 
        responsive website -->
        <div class="sideNavigationBar"
        id="sideNavigationBar">
        <a href="#" class="closeButton"
            onclick="closeNavbar()">
            ❌
        </a>
                <a href="check.php">Check Appointments</a>
                <a href="viewbio.php">View Patients Profile</a>
                <a href="referralone.php">Refer for Drugs</a>
                <a href="discharge.php">Patients due for discharge</a>
                <a href="refer_for_treatment.php">Refer for Treatment </a>
                <a href="notify.php">Notify Patients </a>
                <a href="notifications.php">Notifications </a>
                <a href="logout.php">Logout</a>
    </div>
