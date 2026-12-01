<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My List</title>
    <link rel="stylesheet" href="CSS/style.css"> <!-- shared -->
    <link rel="stylesheet" href="CSS/list.css"> <!-- list only -->
    <script src="code.js" defer></script>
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
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>My Liked Anime</h1>

        <label for="sort-anime">Order by name:</label>
        <select id="sort-anime">
            <option value="asc">A - Z</option>
            <option value="desc">Z - A</option>
        </select>

        <ul id="liked-anime-list">
            <li>
                <span>Attack on Titan</span>
                <button type="button">Remove</button>
            </li>
            <li>
                <span>Death Note</span>
                <button type="button">Remove</button>
            </li>
            <li>
                <span>Naruto</span>
                <button type="button">Remove</button>
            </li>
        </ul>
    </main>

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
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">Instagram</a></li>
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