<?php
session_start();
require "db.php";

// Check if user is logged in
$isLoggedIn = isset($_SESSION["email"]);
$userRole = null;

if ($isLoggedIn) {
    $userEmail = $_SESSION['email'];
    $sql = "SELECT vc_role FROM users WHERE vc_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $userRole = $row['vc_role'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
    <script src="https://kit.fontawesome.com/840376b21f.js" crossorigin="anonymous"></script>
    <title>ValACE:Facilities</title>
</head>
<body>
    <div class="facilities_header">
        <!-- Navbar -->
        <header>
            <nav>
                <div class="navbar_top">
                    <p>The official website of Valenzuela City Library (ValACE)</p>
                    <div>
                        <p>Check our social media accounts:</p>
                        <a href="https://www.facebook.com/ValenzuelaCityLibraryValACE">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/valenzuelacitylibrary/">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="https://twitter.com/valcitylibrary">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                    </div>
                </div>
                <div class="navbar_bottom">
                    <img src="images/ValACE_logo.png" alt="">
                    <ul class="nav_links" id="navLinks">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="https://library.valenzuela.gov.ph">OPAC</a></li>
                        <li><a href="programs&services.php">Programs & Services</a></li>
                        <li><a href="facilities.php">Facilities</a></li>
                        <li><a href="about-us.php">About Us</a></li>
                        <?php if ($isLoggedIn): ?>
                            <li class="hide-on-mobile"><a href="<?php echo $userRole === 'staff' ? 'dashboard-staff-panel-calendar-management.php' : 'dashboard-admin-panel-calendar-management.php'; ?>">Dashboard</a></li>
                        <?php else: ?>
                            <li class="hide-on-mobile"><a href="login.php">Dashboard</a></li>
                        <?php endif; ?>
                    </ul>

                    <div class="hamburger" id="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </nav>
        </header>
        
        <h3>FACILITIES</h3>
    </div>

    <!-- to top -->
    <a href = "#">
        <div id = "to-top">
            <i class="fa-solid fa-arrow-up"></i>
        </div>
    </a>

    <div class="directory_container">
        <h3>VALACE DIRECTORY</h3>
        <a href="floor_directory.html">
            <p>VISIT FLOOR DIRECTORY ></p>
        </a>
        
        <div class="directory_container_cards_parent">
            <a href="floor_directory.html#first_floor">
                <div class="directory_container_cards">
                    <img src="images/directory_image_1.png" alt="">
                    <p>1st Floor<br><span>Arts Education Office</span></p>
                </div>
            </a>
            <a href="floor_directory.html#first_floor">
                <div class="directory_container_cards">
                    <img src="images/directory_image_2.png" alt="">
                    <p>1st - 3rd Floor<br><span>Library</span></p>
                </div>
            </a>
            <a href="floor_directory.html#fourth_floor">
                <div class="directory_container_cards">
                    <img src="images/directory_image_3.png" alt="">
                    <p>4th Floor<br><span>Valenzuela Live Studio</span></p>
                </div>
            </a>
            <a href="floor_directory.html#fourth_floor">
                <div class="directory_container_cards">
                    <img src="images/directory_image_4.png" alt="">
                    <p>4th - 5th Floor<br><span>Teacher’s Training Center</span></p>
                </div>    
            </a>
            <a href="floor_directory.html#sixth_floor">
                <div class="directory_container_cards">
                    <img src="images/directory_image_5.png" alt="">
                    <p>6th Floor<br><span>SPED Annex</span></p>
                </div>
            </a>
            <a href="floor_directory.html#sixth_floor">
                <div class="directory_container_cards">
                    <img src="images/directory_image_6.png" alt="">
                    <p>6th Floor<br><span>Education 360 Office</span></p>
                </div>
            </a>
        </div>
    </div>
    <footer>
        <div class="footer_logo">
            <img src="images/ValACE_logo.png" alt="">
            <div class="footer_socials">
                <i class="fa-brands fa-facebook-f"></i>
                <i class="fa-brands fa-instagram"></i>
                <i class="fa-brands fa-x-twitter"></i>
            </div>
        </div>
        <div class="footer_top">
            <div class="footer_col">
                <h3>LIBRARY LOCATION</h3>
                <p>Valenzuela City Library, <br>
                    MXW9+54C, Llenado, <br>
                    Valenzuela, Metro Manila <br>
                    <span>View Map</span>
                </p>
            </div>
            <div class="footer_col">
                <h3>LIBRARY HOURS <br>
                    Monday - Sunday
                </h3>
                <p>
                    <span>First Floor & Third Floor</span><br>
                    9:00am - 6:00pm <br>
                    <span>Second Floor</span><br>
                    9:00am - 12:00mn
                </p>
            </div>
            <div class="footer_col">
                <h3>CONTACT US</h3>
                <p>
                    <i class="fa-solid fa-phone"></i>
                    8-352-1000 local 1249 <br>
                    <i class="fa-solid fa-envelope"></i>
                    valenzuelacitylibrary@gmail.com <br>
                    library.valenzuela.gov.ph
                </p>
            </div>
        </div>
        <div class="footer_bottom">
            <p>This is the official Website of Valenzuela City Library (ValACE).</p>
        </div>
    </footer>

    <script>
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');
    
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    </script>
    <script src="script.js"></script>
</body>
</html>