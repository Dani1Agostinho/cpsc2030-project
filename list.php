<?php
session_start();
// Load all the anime, session, likeCount, hasIt, and validation variables from like.php
require "list_logic.php";

?>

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
                <?php if (!empty($_SESSION["username"])): ?>
                    <li><a href="login.php"><?= htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8') ?></a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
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
        <?php foreach ($week as $anime) {
            echo '<a class="slide-item" href="browse.php?anime_id=' . $anime['AnimeID'] . '">';
            echo '<img src="' . $anime['ImageURL'] . '" alt="' . $anime['Title'] . ' Cover art">';
            echo '</a>';
        }
        ?>
        <table style="width:100%">
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Author</th>
                <th>Genre</th>
                <th>Add/Rmeove</th>
            </tr>
            <tr>
                <?php foreach ($week as $anime) {
                    echo '<a class="slide-item" href="browse.php?anime_id=' . $anime['AnimeID'] . '">';
                    echo '<img src="' . $anime['ImageURL'] . '" alt="' . $anime['Title'] . ' Cover art">';
                    echo '</a>';
                }
                ?>
            </tr>
            <tr>
                <td></td>
            </tr>
        </table>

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