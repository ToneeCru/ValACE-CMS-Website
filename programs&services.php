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
    <title>ValACE:Program&Services</title>
</head>
<body>
    <div class="programs_and_services_container">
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
        
        <div class="programs_and_services_header">
            <h3>PROGRAMS & SERVICES</h3>
            <p>The Valenzuela Academic Center for Excellence (ValACE)  offers program in the City Library that aims 
                to help the Valenzuelanos to have easy access to any event and program that they can participate. 
            </p>
        </div>

        <div class="programs_horizontal_scroll">
            <button class="scroll-btn" onclick="scrollingLeft()"><</button>

            <div class="programs_parent_container" id="scrollable">
                <a class="programs_container" href="cultural_program.html">
                    <div>
                        <img src="images/Copy of ACE CLASS.png" alt="">
                        <div class="program_title">
                            Cultural <br>
                            Program <br>
                        </div>
                        <p>
                            Ating Gawin <br>
                            Game Day<br>
                            ACE CLASS<br>
                            Microscope Viewing<br>
                            Telescope Viewing<br>
                            Madlang Basa<br>
                            Pangarap Catalog<br>
                            V-CLUE Astronomy Lecture
                        </p>
                    </div>
                </a>
                <a class="programs_container" href="children's_program.html">
                    <div>
                        <img src="images/Copy of Children's Book Club.png" alt="">
                        <div class="program_title">
                            Children's <br>
                            Program <br>
                        </div>
                        <p>
                            Word Play<br>
                            One Word, One Sign<br>
                            Aklat Muna<br>
                            Halika Na! Storytime Na!<br>
                            Isa, dalawa, tatlo, susulat na ako!<br>
                            Art Zone<br>
                            I Like to move it!<br>
                            Read Aloud<br>
                            Children’s Book Club<br>
                            Children’s Reading Club Recommends<br>
                            Family Time Na!
                        </p>
                    </div>
                </a>
                <a class="programs_container" href="digital_literacy.html">
                    <div>
                        <img src="images/Copy of I Like it! series.png" alt="">
                        <div class="program_title">
                            Digital Literacy <br>
                            Program & Services<br>
                        </div>
                        <p>
                            I Like IT! Series<br>
                            DOST-STARBOOKS<br>
                            VCL-eResources Day!
                        </p>
                    </div>
                </a>
                <a class="programs_container" href="livelihood_program.html">
                    <div>
                        <img src="images/Copy of Crochet Hangout Day!.png" alt="">
                        <div class="program_title">
                            Livelihood <br>
                            Program <br>
                        </div>
                        <p>
                            Crochet Hangout Day!
                        </p>
                    </div>
                </a>
                <a class="programs_container" href="gender&development.html">
                    <div>
                        <img src="images/Copy of Coffee Night.png" alt="">
                        <div class="program_title">
                            Gender and <br>
                            Development <br>
                        </div>
                        <p>
                            Coffee Night<br>
                            Grow with Ground
                        </p>
                    </div>
                </a>
                <a class="programs_container" href="more_services.html">
                    <div>
                        <img src="images/Copy of Book a Library Tour!.png" alt="">
                        <div class="program_title">
                            More Services <br>
                        </div>
                        <p>
                            Book a Library Tour!<br>
                            Pop-Up Library<br>
                            10 Codes of Discipline: Sakay na Valenzuelano<br>
                            Find your Bookmatch!<br>
                            ValACE Orientation
                        </p>
                    </div>
                </a>
            </div>  

            <button class="scroll-btn" onclick="scrollingRight()">></button>
        </div>
    </div>

    <!-- to top -->
    <a href = "#">
        <div id = "to-top">
            <i class="fa-solid fa-arrow-up"></i>
        </div>
    </a>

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