<?php
require "db.php";

$id = $_GET['anime_id'];

$stmt = $pdo->prepare("SELECT * FROM Anime WHERE AnimeID = ?");
$stmt->execute([$id]);
$anime = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/style.css">  <!-- shared -->
    <link rel="stylesheet" href="CSS/browse.css"> <!-- browse only -->
    <script src="code.js" defer></script>
    <title>Browsing</title>
</head>
<body>
    <header>
            <nav class="navbar">
                <ul class="nav-links">
                    <li><div class="logo"></div></li>
                    <li><a href="home.php">Home</a></li>
                    <li><a href="list.php">My List</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </nav>
    </header>
    
    <main>
        <div class="Animechosed">

            <!-- title across the top -->
            <div class="title-bar">
                <?php
                    echo '<h1> '. $anime['Title'] . '</h1>';
                ?>
            </div>

            <!-- image on the left, details on the right -->
            <div class="anime-body">

                <div class="display">
                    <?php
                        echo '<img src="'. $anime['ImageURL'] .'" alt="' . $anime['Title'] .' Cover art">';
                    ?>
                </div>

                <div class="details">
                    <p class="author"></p>
                    <p class="genre"></p>

                    <!-- star rating from the Anime table -->
                    <div class="average-rating">
                        <?php
                            echo '<div class="stars" style="--percent: ' . $percent . '%" title="' . $anime['Rating'] . ' / 5"></div>';
                        ?>
                    </div>

                    <!-- how many users added this to their list -->
                    <?php
                        echo '<p class="like-count">Users who liked this: ' . $likeCount . '</p>';
                    ?>

                    <!-- message from like.php (empty most of the time) -->
                    <div class="list-message" role="alert">
                        <?php
                            if (($_GET['msg'] ?? '') === 'notinlist') {
                                echo "You don't have this in your list.";
                            }
                        ?>
                    </div>

                    <!-- add / remove dropdown, sends to like.php -->
                    <?php
                        echo '<form id="likeform" action="like.php" method="post" data-liked="' . ($hasIt ? 1 : 0) . '">';
                        echo '<input type="hidden" name="anime_id" value="' . $id . '">';
                    ?>
                        <label for="action">My list:</label>
                        <select name="action" id="action">
                            <option value="add">Add to my list</option>
                            <option value="remove">Remove from my list</option>
                        </select>
                        <button type="submit">Go</button>
                    </form>

                    <p class="description"></p>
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
                        <li><a href="#">Facebook</a></li>
                        <li><a href="#">Instagram</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 Daniel Das Neves Agostinho. All rights reserved.</p>
            </div>
    </footer>
</body>
</html>