<?php
session_start();
// Load all the anime, session, likeCount, hasIt, and validation variables from list_logic.php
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
                <li><a href="Documentation.php">Documentation</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>My Liked Anime</h1>

        <?php if (count($rows) == 0): ?>
            <p>Your list is empty. Go to the <a href="home.php">home page</a> to add some anime.</p>
        <?php endif; ?>

        <table>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Author</th>
                <th>Genre</th>
                <th>Remove</th>
            </tr>
            <?php foreach ($rows as $anime) {
                echo '<tr>';
                echo '<td><a href="browse.php?anime_id=' . $anime['AnimeID'] . '"><img src="' . $anime['ImageURL'] . '" alt="' . $anime['Title'] . ' Cover art"></a></td>';
                echo '<td>' . $anime['Title'] . '</td>';
                echo '<td>' . $anime['Author'] . '</td>';
                echo '<td>' . $anime['Genre'] . '</td>';
                echo '<td>';
                echo '<form action="list.php" method="post">';
                echo '<input type="hidden" name="anime_id" value="' . $anime['AnimeID'] . '">';
                echo '<input type="hidden" name="action" value="remove">';
                echo '<input type="hidden" name="from" value="list">';
                echo '<button type="submit">Remove</button>';
                echo '</form>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>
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