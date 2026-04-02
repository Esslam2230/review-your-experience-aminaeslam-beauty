<?php
session_start();
?>
<nav>
    <div class="navbar">

        <div class="left">
            <img class="logo-navbar" src="img/logo Beautty AminaEslam porject p3.png" alt="Logo">
        </div>

        <div class="center">
            <ul class="menu">
                <li><a href="homepage.php">Home</a></li>
                <li><a href="category.php">Category</a></li>
                <li><a href="about-us.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="right">
            <div class="profile-icon" onclick="togglePopup()">
                <img src="img/profile.png" alt="Profile">
            </div>

            <div class="popup" id="profilePopup">
                <div class="name">Welkom!</div>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <ul class="menu-list">
                        <li><a href="login.php">Log In</a></li>
                        <li><a href="register.php">Register</a></li>
                    </ul>
                <?php endif; ?>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <ul class="menu-list">
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="logout.php">Log Out</a></li>
                        <li><a href="changePassword.php">Change password</a></li>
                    </ul>
                <?php endif; ?>
                <?php if (isset($_SESSION['admin_id'])): ?>
                    <ul class="menu-list">
                        <li><a href="profile.php">Profile</a></li>
                        <li><a href="logout.php">Log Out</a></li>
                        <li><a href="changePassword.php">Change password</a></li>
                        <li><a href="admin.php">Admin</a></li>


                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
