<?php
session_start();
$login_error = "";

if (isset($_SESSION["email"])) {
    $userEmail = $_SESSION['email'];
    require "db.php";
    
    $sql = "SELECT vc_role FROM users WHERE vc_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['vc_role'] == 'staff') {
        header("Location: dashboard-staff-panel-calendar-management.php");
    } else {
        header("Location: dashboard-admin-panel-calendar-management.php");
    }
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require "db.php";

    $email = $_POST["email"];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE vc_email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if ($password === $row['vc_password']) {
            $_SESSION["email"] = $email;
            if ($row['vc_role'] == 'staff') {
                header("Location: dashboard-staff-panel-calendar-management.php");
                exit();
            } else {
                header("Location: dashboard-admin-panel-calendar-management.php");
                exit();
            }
        } else {
            $login_error = "Incorrect password.";
        }
    } else {
        $login_error = "User not found.";
    }

    $conn->close();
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
    <title>ValACE Login</title>
</head>
<body>
    <div class="dashboard_login_container">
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
                    <img src="images/ValACE_logo.png" alt="ValACE Logo">
                    <ul class="nav_links" id="navLinks">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="https://library.valenzuela.gov.ph">OPAC</a></li>
                        <li><a href="programs&services.php">Programs & Services</a></li>
                        <li><a href="facilities.php">Facilities</a></li>
                        <li><a href="about-us.php">About Us</a></li>
                        <li><a href="login.php">Dashboard</a></li>
                    </ul>
                    <div class="hamburger" id="hamburger">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </nav>
        </header>

        <div class="login_parent_container">
            <div class="login-container">
                <img src="images/ValACE_logo.png" alt="logo">
                <h3>VALENZUELA CITY LIBRARY</h3>
                <h4>ADMIN/STAFF</h4>

                <?php if (!empty($login_error)): ?>
                    <p style="color: red;"><?= $login_error ?></p>
                <?php endif; ?>

                <form method="POST">
                    <input type="text" name="email" placeholder="Email" required><br>
                    <input type="password" name="password" placeholder="Password" required><br>
                    <label for="password">Forgot Password?<br></label>
                    <button class="login" type="submit">Login</button>
                </form>
            </div>
        </div>
    </div>

    <!-- to top -->
    <a href="#">
        <div id="to-top">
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
                <p>
                    Valenzuela City Library, <br>
                    MXW9+54C, Llenado, <br>
                    Valenzuela, Metro Manila <br>
                    <span>View Map</span>
                </p>
            </div>
            <div class="footer_col">
                <h3>LIBRARY HOURS <br>Monday - Sunday</h3>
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
                    <i class="fa-solid fa-phone"></i> 8-352-1000 local 1249 <br>
                    <i class="fa-solid fa-envelope"></i> valenzuelacitylibrary@gmail.com <br>
                    library.valenzuela.gov.ph
                </p>
            </div>
        </div>
        <div class="footer_bottom">
            <p>This is the official Website of Valenzuela City Library (ValACE).</p>
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>