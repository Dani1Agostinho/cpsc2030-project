<?php

// Load all the Code for signup/Log in
require "signup_login.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="CSS/style.css"> <!-- shared -->
  <link rel="stylesheet" href="CSS/login.css"> <!-- login only -->
  <script src="code.js" defer></script>
  <title>Sign Up</title>
</head>

<body>
  <header>
    <nav class="navbar">
      <ul class="nav-links">
        <li>
          <div class="logo"></div>
        </li>
        <li><a href="home.php">Home</a></li>
        <li><a href="list.php">My List</a></li>
        <?php if (!empty($_SESSION["username"])): ?>
          <li><a href="login.php"><?= htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8') ?></a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>

  <main>
    <form id="signupform" action="signup.php" method="post" novalidate>
      <h2>Sign Up</h2>
      <div class="user_images">
        <img src="Images/pokepeace_02.png" alt="Avatar" class="avatar">
      </div>

      <?php
      if ($isLoggedIn) {
        echo '<p style="text-align:center;">Signed in as <b>' . $currentUser . '</b></p>';
      }
      ?>

      <div class="containerlogin">

        <label for="fullname"><b>Fullname</b></label>
        <input type="text" placeholder="Enter FullName" name="fullname" id="fullname" required>
        <div id="fullnameError" class="error-message">Name must be at least 3 characters long.</div>

        <label for="username"><b>Username</b></label>
        <input type="text" placeholder="Enter Username" name="username" id="username" required>
        <div id="usernameError" class="error-message">Name must be at least 3 characters long.</div>

        <label for="email"><b>Email</b></label>
        <input type="email" placeholder="Enter Email Address" name="email" id="email" required>
        <div id="emailError" class="error-message">Please enter a valid email address.</div>

        <label for="password"><b>Password</b></label>
        <input type="password" placeholder="Enter Password" name="password" id="password" required>
        <div id="passwordError" class="error-message">Please enter your password.</div>

        <?php
        if ($errorMsg !== "") {
          echo '<p class="error-message" style="display:block;">' . $errorMsg . '</p>';
        }
        ?>

        <button type="submit">Sign Up</button>


      </div>

      <p class="auth-switch">
        Already have an account? <a href="login.php">Log in here</a>
      </p>
  </main>
  </form>
  <footer>
        <div class="footer-content">
            <div class="logo"></div>

            <div class="footer-group">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="home.php">Home</a></li>
                    <li><a href="list.php">My List</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </div>

            <div class="footer-group">
                <h3>Social Media</h3>
                <ul>
                    <li><a href="https://www.facebook.com/">Facebook</a></li>
                    <li><a href="https://www.instagram.com/">Instagram</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 Daniel Das Neves Agostinho and Natsumi Shimosawa
                . All rights reserved.</p>
        </div>
  </footer>

</body>

</html>