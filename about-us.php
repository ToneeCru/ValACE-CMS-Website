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
    <title>ValACE:About Us</title>
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
</head>
<body>
    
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
    
    <a href = "#">
        <div id = "to-top">
            <i class="fa-solid fa-arrow-up"></i>
        </div>
    </a>

    <section>
        <div class = "about1" id = "about1">
            <div class = "header-text" id = "header-text">
                <h2>ABOUT US</h2>

                <div class="about-container">
                    <div class="map">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3859.3568174776988!2d120.96305001100986!3d14.692402574762587!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b58186049e65%3A0x3b293f197c2be1ab!2sValenzuela%20City%20Academic%20Center%20for%20Excellence%20-%20ValACE!5e0!3m2!1sen!2sph!4v1744429963878!5m2!1sen!2sph" 
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
              
                    <div class="info">
                      <h3>FIND US</h3>
                      <p><strong class = "highlight-about1">Location</strong><br>
                      Valenzuela City Library, MXW9+54C, Llenado,<br> Valenzuela, Metro Manila<br><br>
              
                      <strong class = "highlight-about1">Library Hours</strong><br>
                      Monday - Sunday<br>9:00am - 2am<br>
                      <strong class="closed">Closed on: Holidays</strong></p><br>
              
                      <strong class = "highlight-about1">Get in Touch with us</strong><br></p>
                      <div class="contact-section">
                        <div class="contact-left">
                          <p>Visit our social links:</p>
                          <ul>
                            <li><a href="https://www.facebook.com/ValenzuelaCityLibraryValACE" target="_blank"><i class="fa-brands fa-facebook-f"></i></i></a>Valenzuela City Library</li>
                            <li><a href="https://www.instagram.com/valenzuelacitylibrary/" target="_blank"><i class="fab fa-twitter"></i></a>@valcitylibrary</li>
                            <li><a href = "href="https://x.com/valcitylibrary" target="_blank""><i class="fab fa-instagram"></i></a>Valenzuela City Library</li>
                            <li><a href = "#"><i class="fas fa-link"></i></a>library.valenzuela.gov.ph/OPAC</li>
                          </ul>
                        </div>
                      
                        <div class="contact-right">
                          <p>Contact Us:</p>
                          <ul>
                            <li><a href = "#"><i class="fas fa-phone-alt"></i></a>8-352-1000</li>
                            <li><a href = "#"><i class="fas fa-envelope"></i></a>valenzuelacitylibrary@gmail.com</li>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class = "about-us-container">
            <div class = "about-us-items">
                <div class = "about-us-header" >
                    <h3><strong><i class="fa-solid fa-file-shield"></i>&nbsp;&nbsp;&nbsp;Panuntunan sa Valenzuela City Library</strong></h3>
                </div>
                <div class = "about-us-content">
                    <ul>
                        <li>Ang Aklatan ay bukas araw-araw, mula Lunes hanggang Linggo sa mga sumusunod na oras:<br>
                            &nbsp;&nbsp;&nbsp;&nbsp;Unang Palapag: 9:00n.u. - 6:00 n.g.<br>
                            &nbsp;&nbsp;&nbsp;&nbsp;Ikalawang Palapag: 9:00 n.u. - 12:00 n.u.<br>
                            &nbsp;&nbsp;&nbsp;&nbsp;Ikatlong Palapag: 9:00 n.u. - 6:00 n.g.
                        </li>
                        <li>Magsuot ng wastong pananamit na naaayon sa lugar.</li>
                        <li>Ang mga bata ay dapat patnubayang mabuti ng kanilang magulang o guardian.</li>
                        <li>Magbigay respeto sa kapwa Library user at sa mga empleyado ng ating Aklatan.</li>
                        <li>Mahigpit na ipinagbabawal ang pagdadala ng anumang mapanganib na kagamitan sa loob ng Aklatan.</li>
                        <li>Iwasang lumikha ng malakas na ingay na makagagambala sa ating kapwa. Kung nais magpatugtog, gumamit ng headphone o headset.</li>
                        <li>Maaaring magdala ng inumin sa ikalawang palapag at sa mga nakalaang drinking areas sa ating Aklatan.</li>
                        <li>Hindi maaaring kumain sa loob ng ating Aklatan.</li>
                        <li>Ang mga aklat at iba pang babasahin ay maaari lamang gamitin sa loob ng ating Aklatan.</li>
                        <li>Ingatan at huwag sirain ang mga aklat at gamit sa ating Aklatan.</li>
                        <li>Ang mga computers sa Aklatan ay dapat gamitin lamang para sa pananaliksik, proyekto, page-email at mga kahalintulad na gawain.</li>
                        <li>Bawal ang pag-access ng malalaswang babasahin at video sa ating Aklatan.</li>
                        <li>Panatilihing malinis ang ating Aklatan. Iwasang magkalat.</li>
                        <li>Ang pagkuha ng mga larawan at video sa ating Aklatan ay kailangang may pahintulot mula sa namamahala.</li>
                        <li>Bawal ang pamamahagi ng pampleta, paghingi ng kontribusyon, o pagsasagawa ng survey ng walang tamang pagpapaalam sa namamahala ng ating Aklatan.</li>
                        <li>Bawal magtinda o magpabayad ng anumang uri ng serbisyo ng walang pahintulot mula sa Aklatan.</li>
                        <li>Bawal ang paninigarilyo, vaping, at pagdadala ng anumang nakalalasing na inumin.</li>
                        <li>Ang mga trained na service animals ay maaaring pumasok at manatili sa mga nakalaang lugar sa ating Aklatan upang gabayan ang mga physically-challenged na Library users.</li>
                    </ul>
                    <p><br>Para sa karagdagang impormasyon, makipag-ugnayan sa ating Aklatan sa: Valenzuela City Library Facebook page o sa valenzuelacitylibrary@gmail.com. Salamat po sa inyong kooperasyon.</p>
                </div>
            </div>

            <div class = "about-us-items">
                <div class = "about-us-header">
                    <h3><strong><i class="fa-solid fa-bullseye"></i>&nbsp;&nbsp;&nbsp;Mission and Vision</strong></h3>
                </div>
                <div class = "about-us-content">
                    <p>
                        <span style="font-family: 'Khula-bold', sans-serif; color: #00104A;">Mission</span><br>
                        Lead and engage in a dynamic advocacy of literacy and lifelong learning chiefly amongst Valenzuelanos by sustaining and providing quality access to community relevant resources and through the delivery of effective and meaningful programs.
                        <br><br>
                        <span style="font-family: 'Khula-bold', sans-serif; color: #00104A;">Vision</span><br>
                        To be a leading public library system which caters to the literacy needs and lifelong learning of Valenzuela City constituents and the general public. 
                    </p>
                </div>
            </div>

            <div class = "about-us-items">
                <div class = "about-us-header">
                    <h3><strong><i class="fa-solid fa-question"></i>&nbsp;&nbsp;&nbsp;Frequently Asked Questions (FAQs)</strong></h3>
                </div>
                <div class = "about-us-content">
                    <p>
                        <span style="font-family: 'Khula-bold', sans-serif; color: #00104A;">Where is the Valenzuela City Library located?</span><br>
                        Valenzuela City Library is located at: MacArthur Highway, Corner A. Pablo Street, Malinta, Valenzuela City
                        <br><br>
                        <span style="font-family: 'Khula-bold', sans-serif; color: #00104A;">What is the Valenzuela City Library hours?</span>
                        <br>Valenzuela City Library is open every Monday to Sunday 9:00am to 2:00am and closed on holidays.
                        <br><br>
                        <span style="font-family: 'Khula-bold', sans-serif; color: #00104A;">What is the telephone number of  Valenzuela City Library ?</span>
                        Valenzuela City Library telephone number is: (02)1234-5678
                        <br><br>
                        <span style="font-family: 'Khula-bold', sans-serif; color: #00104A;">What is the official link for the Library System (OPAC) of Valenzuela City Library?</span>
                        <br>Vist our official link: library.valenzuela.gov.ph  
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="team">
            <div class = "team-header">
                <h3><strong>VALENZUELA CITY LIBRARY</strong></h3>
                <h2>MEET THE TEAM</h2>
                <img src="images/team-about.jpg" alt="team">
            </div>
        </div>
    </section>

    <section>
        <div class = "ratings" id = "ratings">

        </div>
    </section>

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
    <script src="https://kit.fontawesome.com/840376b21f.js" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>
</html>