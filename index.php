<?php
session_start();

// 5 minutes = 300 seconds session expiration
$timeout_duration = 300;
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $timeout_duration)) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();

// Logic to determine if a user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['full_name'] : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VPMS - Vehicle Parking Management System</title>
    <link rel="stylesheet" href="styles.css"> 
    <script>
        const IS_LOGGED_IN = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
    </script>
    <style>
        /* If not logged in, hide the nav links and footer links */
        <?php if (!$isLoggedIn): ?>
            .nav-links, .footer-links { 
                display: none !important; 
            }
            /* Center the login card specifically for the landing page */
            #main-content {
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 80vh;
            }
        <?php endif; ?>
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="nav-logo" onclick="<?php echo $isLoggedIn ? "navigateTo('home')" : "window.location.reload()"; ?>">VPMS</div>
        
        <ul class="nav-links">
            <li class="nav-item"><a href="#" onclick="navigateTo('home')">Home</a></li>
            
            <li class="nav-item">
                <a href="#">Public Info &#9662;</a>
                <div class="dropdown-content">
                    <a href="#" onclick="navigateTo('overview')">System Overview</a>
                    <a href="#" onclick="navigateTo('announcements')">Announcements</a>
                    <a href="#" onclick="navigateTo('about')">About Parking</a>
                    <a href="#" onclick="navigateTo('rules')">Rules & Regulations</a>
                    <a href="#" onclick="navigateTo('map')">Parking Map</a>
                </div>
            </li>

            <li class="nav-item">
                <a href="#">My Account &#9662;</a>
                <div class="dropdown-content">
                    <a href="#" onclick="navigateTo('user-dash')">Parking Dashboard</a>
                    <a href="includes/logout.php">Logout (<?php echo $userName; ?>)</a>
                </div>
            </li>

            <li class="nav-item"><a href="#" onclick="navigateTo('contact')">Contact Us</a></li>
        </ul>
    </nav>

    <main id="main-content">
        <section id="home" class="page-section"></section>
        <section id="overview" class="page-section"></section>
        <section id="announcements" class="page-section"></section>
        <section id="about" class="page-section"></section>
        <section id="rules" class="page-section"></section>
        <section id="map" class="page-section"></section>
        <section id="contact" class="page-section"></section>
        <section id="user-dash" class="page-section"></section>
        <section id="register" class="page-section"></section>
        

        <section id="login" class="page-section <?php echo !$isLoggedIn ? 'active' : ''; ?>"></section>
    </main>

    <footer>
        <div class="footer-links">
            <a href="#" onclick="navigateTo('about')">About</a>
            <a href="#" onclick="navigateTo('contact')">Contact</a>
            <a href="#" onclick="navigateTo('rules')">Privacy Policy</a>
        </div>
        <p>&copy; 2026 VPMS System. All rights reserved (Hawassa University - Group 2).</p>
    </footer>

    <script src="main.js"></script>
    <script>
        window.onload = () => {
            const urlParams = new URLSearchParams(window.location.search);
            const targetPage = urlParams.get('page');

            if (!IS_LOGGED_IN) {
                // Force load only the login portal content
                navigateTo('login');
            } else {
                if (targetPage) {
                    navigateTo(targetPage);
                } else {
                    // If logged in, show home by default
                    navigateTo('home');
                }
            }
        };
    </script>
</body>
</html>