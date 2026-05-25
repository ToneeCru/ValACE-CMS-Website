<?php
session_start();
require "db.php";  // your connection file

$isLoggedIn = isset($_SESSION['email']);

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

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['date'])) {
    $date = $_GET['date'];
    
    $stmt = $conn->prepare("SELECT * FROM events WHERE vc_event_date = ?");
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();
    $events = [];

    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($events);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
    <script type="text/javascript" src="https://gc.kis.v2.scr.kaspersky-labs.com/FD126C42-EBFA-4E12-B309-BB3FDD723AC1/main.js?attr=nvSWlanEsvv-gvih_vx876seuYEa6-LVhF6LbgvKQKKamhfEf1UoWNforvE2b1qijNzS2jzM_HoiO57FtyWEqjNtq2BJB_cSbmfWXAT0yzdIhPK-cimCMs1GjJVDr-uNhoy6s_wCU-97454CZpTlBYr5jAbx5jd7q-DITmVX82VG95MhcYtgiA0YTrprX6XxloPAPnXj7lljapkAU44sJkHjpYrjSH7Q81zZeC1OaUejQwhw_3AhJ6zWsfBCtemM2nhAY8vlfs07bn2xzt_cmHeG4qAWa4tl-0uO4SIjqfIgWHMvQofKqq0ao0k-22jnOEwB0KsMlKPHtGvEUAK7D5J_Orv-2mByuRybOHyY5fuMTSM_4g57-hi-YDV2uAG3gi0xd9a3uZVgJsQTUC3d9yH8mzoycJbmJDzX2V7qPBwyX2sezrvKeCyUZAQpDkUdzqjk4K2jAX1IBbH8eutfbqLH16rY3h69Gk_2es4prjtCrEGIpxjHW_9c2hg6cGbwexX4JTsF2mqmP5TV690W084O12AVXOnI2UedV7sSkfFGeX_GEg8oEhuWit9pl9pk4QWulFxhSRpsrfbHsKgus3-FdsCeCL5HUcPZ_G8XssmS7j0AcpNt8WKv7iY2J5d8KMkxDOXUOLaJtZWpIhO6uS-HYAhhZ_OAlyOR6PH1jJ8P8mtZ9eGFRLvyz3N6Bhg9I2QWhXXumUzvg5SRWVUqL2hO1pEF_HXDIzLxxQQL0do0vXa0CLyboHygFk5_fW8fcffH4EEATH3iqzKjb0hMKTiuYrsw5RCeexcKAEP9sC7PGg3Vp8jdMYn1BF2j1wGS" charset="UTF-8"></script><script src="https://kit.fontawesome.com/840376b21f.js" crossorigin="anonymous"></script>
    <title>ValACE</title>
</head>
<body>
    <div class="landing_page">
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

        <section class = "home1" id = "home1">
            <div class = "header-text" id = "header-text">
                <h1>VALENZUELA CITY <br>LIBRARY (ValACE)</h1>
                <h3>#AklatanParaSaBawatValenzuelano</h3>
            </div>
        </section>
    </div>

    <section class = "home2" id = "home2">
        <div class = "home2-text" id = "home2-text">
            <h2>CALENDAR OF ACTIVITIES</h2>
            <div class="controls">
                <button id = "btn-calendar" onclick="changeMonth(-1)"><</button>
                <select id="monthSelect"></select>
                <select id="yearSelect"></select>
                <button id = "btn-calendar" onclick="changeMonth(1)">></button>
            </div>
        
            <div class="calendar" id="calendarGrid"></div>
        
            <h3 id="selectedDateLabel">Select a date</h3>
        
            <div id="addEventForm" style="display: none;">
                
                
            </div>
        </div>

        <div id="eventModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h2>Events on <span id="modalDate"></span></h2>
                <div id="modalEventList"></div>
            </div>
        </div>
    </section>

    <section class = "home3" id = "home3">
        
    </section>

    <section class = "home4" id = "home4">
        <a href = "ako-ay-valenzuelano.html" style = "text-decoration: none;">
            <div class = "home4-btn" id = "home4-btn">
                <p>View Details</p>
            </div>
        </a>
    </section>

    <section class = "home5" id = "home5">
        <div class = "home5-text" id = "home5-text">
            <h2>Top Notcher's Shelf</h2>
            <p><strong>A Call to Participate for Board Topnotchers in Valenzuela City.</strong><br>
                Are you a board topnotcher from Valenzuela City? Then come and join the Topnotchers' Shelf!
            </p>

            <a href = "#" style = "text-decoration: none;">
                <div class = "home5-btn" id = "home5-btn">
                    <p>View Details</p>
                </div>
            </a>
        </div>
    </section>

    <section class = "home6" id = "home6">
        <h3>SISTER CITIES</h3>
        <a href = "sister_cities.html" style = "text-decoration: none;">
            <div class = "home6-btn" id = "home6-btn">
                <p>View All</p>
            </div>
        </a>
    </section>

    <section class = "home7" id = "home7">
        <a href = "https://library.valenzuela.gov.ph" style = "text-decoration: none;">
            <div class = "home7-btn" id = "home7-btn">
                <p>Visit OPAC</p>
            </div>
        </a>
    </section>

    <section class = "home8" id = "home8">
        <div class="demoreel-container">
            <iframe class="demoreel" src="https://www.youtube.com/embed/faj6FwTsvxY?si=0Xmgvo8EUnQp9Xdq" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
        </div>
    </section>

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