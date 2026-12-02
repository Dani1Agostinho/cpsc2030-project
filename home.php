<?php
require "db.php";

$rows = $pdo->query("SELECT AnimeID, Title, ImageURL FROM Anime LIMIT 15")->fetchAll();

$week    = array_slice($rows, 0, 5);   
$new     = array_slice($rows, 5, 5);   
$popular = array_slice($rows, 10, 5);  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="CSS/style.css">  <!-- shared -->
    <link rel="stylesheet" href="CSS/home.css">   <!-- home only -->
    <script src="code.js" defer></script>
</head>
<body class="body">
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
        <div class="banner"></div>

        <div class="anime-section">
            <h2>Anime of the Week</h2>

            <div class="carousel-wrapper">
                <button type="button" class="carousel-btn prev" id="week-prev" aria-label="Previous anime"></button>

                <div class="carousel-window">
                    <div class="carousel-track" id="week-track">
                        <?php foreach($week as $anime){
                            echo '<a class="slide-item" href="browse.php?anime_id=' . $anime['AnimeID'] . '">';
                            echo '<img src="'. $anime['ImageURL'] .'" alt="' . $anime['Title'] .' Cover art">';
                            echo '</a>';
                        }
                        ?>
                        
                    </div>
                </div>

                <button type="button" class="carousel-btn next" id="week-next" aria-label="Next anime"></button>
            </div>
        </div>

        <div class="anime-section">
            <h2>New Anime</h2>
            <div class="carousel-wrapper">
                <button type="button" class="carousel-btn prev" id="new-prev"aria-label="Previous anime"></button>

                <div class="carousel-window">
                    <div class="carousel-track" id="new-track">
                        <?php foreach($new as $anime){
                            echo '<a class="slide-item" href="browse.php?anime_id=' . $anime['AnimeID'] . '">';
                            echo '<img src="'. $anime['ImageURL'] .'" alt="' . $anime['Title'] .' Cover art">';
                            echo '</a>';
                        }
                        ?>
                        
                    </div>
                </div>

                <button type="button" class="carousel-btn next" id="new-next"aria-label="Next anime"></button>
            </div>
        </div>

        <div class="anime-section">
            <h2>Popular of All Time</h2>
            <div class="carousel-wrapper">
                <button type="button" class="carousel-btn prev" id="previos-prev"aria-label="Previous anime"></button>

                <div class="carousel-window">
                    <div class="carousel-track" id="popular-track">
                        <?php foreach($popular as $anime){
                            echo '<a class="slide-item" href="browse.php?anime_id=' . $anime['AnimeID'] . '">';
                            echo '<img src="'. $anime['ImageURL'] .'" alt="' . $anime['Title'] .' Cover art">';
                            echo '</a>';
                        }
                        ?>
                        
                    </div>
                </div>

                <button type="button" class="carousel-btn next" id="previos-next"aria-label="Next anime"></button>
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
            <p>&copy; 2026 Daniel Das Neves Agostinho and Natsumi Shimosawa
            . All rights reserved.</p>
        </div>
<<<<<<< HEAD
    </footer>



<!-- 
    <script>
    document.getElementById("week-prev").addEventListener("click", function () {
        let track = document.getElementById("week-track");
        track.appendChild(track.firstElementChild);
    });

    document.getElementById("week-next").addEventListener("click", function () {
        let track = document.getElementById("week-track");
        track.prepend(track.lastElementChild);
    });


    document.getElementById("new-prev").addEventListener("click", function () {
        let track = document.getElementById("new-track");
        track.appendChild(track.firstElementChild);
    });

    document.getElementById("new-next").addEventListener("click", function () {
        let track = document.getElementById("new-track");
        track.prepend(track.lastElementChild);
    });


    document.getElementById("previos-prev").addEventListener("click", function () {
        let track = document.getElementById("popular-track");
        track.appendChild(track.firstElementChild);
    });

    document.getElementById("previos-next").addEventListener("click", function () {
        let track = document.getElementById("popular-track");
        track.prepend(track.lastElementChild);
    });



    
</script> -->
=======
  </footer>
>>>>>>> ebfd1eec587010b4cb6243763b1c83c2176cbc9d
</body>
</html>