<?php
session_start();
// Load all the anime, session, likeCount, hasIt, and validation variables from browse_logic.php
require "browse_logic.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/style.css"> <!-- shared -->
    <link rel="stylesheet" href="CSS/browse.css"> <!-- browse only -->
    <script src="code.js" defer></script>
    <title>Browsing</title>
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
        <div class="animechosed">

            <!-- title across the top -->
            <div class="title-bar">
                <?php
                echo '<h1> ' . $anime['Title'] . '</h1>';
                ?>
            </div>

            <!-- image on the left, details on the right -->
            <div class="anime-body">

                <div class="display">
                    <?php
                    echo '<img src="' . $anime['ImageURL'] . '" alt="' . $anime['Title'] . ' Cover art">';
                    ?>
                </div>

                <div class="details">
                    <!--  Author and Genre of selected anime-->
                    <?php
                    echo '<p class="author"> Author: ' . $anime['Author'] . ' // Genre:' . $anime['Genre'] . '</p>';
                    ?>

                    <!-- how many users added this to their list -->
                    <?php
                    echo '<p class="like-count">Users who liked this: ' . $likeCount . '</p>';
                    ?>

                    <!-- message from like.php (empty most of the time) -->
                    <div class="list-message" role="alert">
                        <?php
                        if (isset($_GET['msg'])) {
                            $msg = $_GET['msg'];
                            if ($msg == 'notloggedin') {
                                echo 'Please <a href="login.php">log in</a> to change your list.';
                            } else if ($msg == 'added') {
                                echo 'Added to your list.';
                            } else if ($msg == 'removed') {
                                echo 'Removed from your list.';
                            } else if ($msg == 'alreadyinlist') {
                                echo 'This anime is already in your list.';
                            } else if ($msg == 'notinlist') {
                                echo "You don't have this in your list.";
                            }
                        }
                        ?>
                    </div>

                    <!-- add / remove dropdown, sends to like.php -->
                    <?php
                    echo '<form id="likeform" action="browse.php?anime_id=' . $id . '" method="post" data-liked="' . ($hasIt ? 1 : 0) . '">';
                    echo '<input type="hidden" name="anime_id" value="' . $id . '">';
                    ?>
                    <label for="action">My list:</label>
                    <select name="action" id="action">
                        <option value="add">Add to my list</option>
                        <option value="remove">Remove from my list</option>
                    </select>
                    <button type="submit">Go</button>
                    </form>
                    <?php
                    echo '<p class="description">' . $anime['Description'] . '</p>';
                    ?>
                </div>

            </div>
        </div>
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