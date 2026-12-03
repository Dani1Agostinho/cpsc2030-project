<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentation</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/documentation.css">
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
                    <li><a href="login.php"><?php echo $_SESSION["username"]; ?></a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
                <li><a href="Documentation.php">Documentation</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Documentation</h1>

        <h2>Contents</h2>
        <ul>
            <li><a href="#how-to">How to use the site</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#validation">Validation screenshots</a></li>
            <li><a href="#references">References</a></li>
        </ul>

        <h2 id="how-to">How to use the site</h2>
        <ol>
            <li>Open the <a href="home.php">Home</a> page and use the arrows to scroll through the three carousels.</li>
            <li>Click any cover to open its page and read the author, genre, description and how many users liked it.</li>
            <li><a href="signup.php">Sign up</a> or <a href="login.php">log in</a>. A test account is <b>mayalin</b> / <b>hashed_pw_maya_01</b>.</li>
            <li>On an anime page, pick "Add to my list" or "Remove from my list" and press Go.</li>
            <li>Open <a href="list.php">My List</a> to see everything you liked and remove items with the Remove button.</li>
            <li>Use Sign Out on the <a href="login.php">login page</a> when you are done.</li>
        </ol>

        <h2 id="features">Features</h2>
        <ul>
            <li><b>Dynamic content from the database:</b> the <a href="home.php">home carousels</a> and every anime page come from SQLite.</li>
            <li><b>Form with JavaScript and PHP validation:</b> <a href="signup.php#signupform">Sign Up</a> and <a href="login.php#loginform">Login</a> are checked in <code>code.js</code> and again on the server.</li>
            <li><b>Update the database:</b> new accounts are inserted at sign up, and the <a href="browse.php?anime_id=1#likeform">add/remove dropdown</a> inserts into and deletes from <code>Liked_List</code>.</li>
            <li><b>Custom query:</b> <a href="list.php">My List</a> joins <code>Liked_List</code> and <code>Anime</code> for the logged-in user only, and each anime page counts its likes.</li>
            <li><b>CSS Grid:</b> the <a href="browse.php?anime_id=1">anime page</a> uses a grid for the image and details, and My List turns into cards on phones.</li>
            <li><b>Animation:</b> the <a href="browse.php?anime_id=1&amp;msg=added#likeform">confirmation message</a> fades in with <code>@keyframes</code>, and the carousels and cover hover zoom use CSS transitions.</li>
            <li><b>JavaScript:</b> the carousels slide and loop, and the forms show error messages and highlight the active field.</li>
            <li><b>Organization:</b> each page has a <code>_logic.php</code> file for PHP, the page file for HTML, and its own CSS file next to a shared <code>style.css</code>.</li>
        </ul>

        <h2 id="validation">Validation screenshots</h2> 

        <h3>CSS (<a href="https://jigsaw.w3.org/css-validator/validator">W3C CSS validator</a>)</h3>
        <p>style.css</p>
        <img src="Validation%20Screenshots/style.css.png" alt="CSS validation result for style.css">
        <p>home.css</p>
        <img src="Validation%20Screenshots/Home.css.png" alt="CSS validation result for home.css">
        <p>browse.css</p>
        <img src="Validation%20Screenshots/Browse.css.png" alt="CSS validation result for browse.css">
        <p>list.css</p>
        <img src="Validation%20Screenshots/list.css.png" alt="CSS validation result for list.css">
        <p>login.css</p>
        <img src="Validation%20Screenshots/login.css.png" alt="CSS validation result for login.css">

        <h3>PHP (<a href="https://phphub.net/linter/">PHP Hub linter</a>)</h3>
        <p>db.php</p>
        <img src="Validation%20Screenshots/db.png" alt="PHP lint result for db.php">
        <p>browse_logic.php</p>
        <img src="Validation%20Screenshots/browse_Logic.png" alt="PHP lint result for browse_logic.php">
        <p>list_logic.php</p>
        <img src="Validation%20Screenshots/list_logic.png" alt="PHP lint result for list_logic.php">
        <p>login_logic.php</p>
        <img src="Validation%20Screenshots/login_logic.png" alt="PHP lint result for login_logic.php">
        <p>signup_login.php</p>
        <img src="Validation%20Screenshots/signup_login.png" alt="PHP lint result for signup_login.php">
        <p>home.php</p>
        <img src="Validation%20Screenshots/home.png" alt="HTML validation result for home.php">
        <p>browse.php</p>
        <img src="Validation%20Screenshots/browse.png" alt="HTML validation result for browse.php">
        <p>list.php</p>
        <img src="Validation%20Screenshots/list.png" alt="HTML validation result for list.php">
        <p>login.php</p>
        <img src="Validation%20Screenshots/login.png" alt="HTML validation result for login.php">
        <p>signup.php</p>
        <img src="Validation%20Screenshots/signup.png" alt="HTML validation result for signup.php">
        <p>Documentation.php</p>
        <img src="Validation%20Screenshots/Documentation.png" alt="HTML validation result for Documentation.php">

        <h2 id="references">References</h2>

        <h3>Anime cover images</h3>
        <p>All covers are from Pixabay and are stand-ins, not real anime covers. Each link goes to the exact image page. Pixabay marks some of them as AI-generated (the ones with "ai-generated" in the file name).</p>
        <ol>
            <li>Stormcaller (<code>Anime/aahihi-ai-generated-8176907.jpg</code>) – <a href="https://pixabay.com/illustrations/ai-generated-girl-mystic-beauty-8176907/">https://pixabay.com/illustrations/ai-generated-girl-mystic-beauty-8176907/</a></li>
            <li>The Dragon Below (<code>Anime/danielefalamesca-dragon-7967117.jpg</code>) – <a href="https://pixabay.com/illustrations/dragon-artwork-boy-girl-fantasy-7967117/">https://pixabay.com/illustrations/dragon-artwork-boy-girl-fantasy-7967117/</a></li>
            <li>The Azure Archivist (<code>Anime/dgsstudios-ai-generated-8404158.png</code>) – <a href="https://pixabay.com/illustrations/ai-generated-wizard-magic-magician-8404158/">https://pixabay.com/illustrations/ai-generated-wizard-magic-magician-8404158/</a></li>
            <li>Static Hearts (<code>Anime/vilkasss-ai-generated-9346863.jpg</code>) – <a href="https://pixabay.com/illustrations/ai-generated-girl-retro-computer-9346863/">https://pixabay.com/illustrations/ai-generated-girl-retro-computer-9346863/</a></li>
            <li>Frostbound Valley (<code>Anime/u_5f6qkwzupj-winter-scene-10583378.png</code>) – <a href="https://pixabay.com/illustrations/winter-scene-snow-valley-forest-10583378/">https://pixabay.com/illustrations/winter-scene-snow-valley-forest-10583378/</a></li>
            <li>The Iron Oni (<code>Anime/raniramli-ai-generated-8499583.png</code>) – <a href="https://pixabay.com/illustrations/ai-generated-samurai-warrior-8499583/">https://pixabay.com/illustrations/ai-generated-samurai-warrior-8499583/</a></li>
            <li>Bone Hood (<code>Anime/asketch-demon-6203297.jpg</code>) – <a href="https://pixabay.com/illustrations/demon-woman-skulls-ninja-girl-6203297/">https://pixabay.com/illustrations/demon-woman-skulls-ninja-girl-6203297/</a></li>
            <li>Red Room Confessions (<code>Anime/kiberstalker-woman-8725575.jpg</code>) – <a href="https://pixabay.com/illustrations/woman-young-young-woman-girl-black-8725575/">https://pixabay.com/illustrations/woman-young-young-woman-girl-black-8725575/</a></li>
            <li>The Quiet Informant (<code>Anime/frank_rietsch-ai-generated-8982528.jpg</code>) – <a href="https://pixabay.com/illustrations/ai-generated-man-fashion-8982528/">https://pixabay.com/illustrations/ai-generated-man-fashion-8982528/</a></li>
            <li>Cloudwalk Summer (<code>Anime/merryjoeblog-ai-generated-7691654.jpg</code>) – <a href="https://pixabay.com/illustrations/ai-generated-kid-trees-forest-7691654/">https://pixabay.com/illustrations/ai-generated-kid-trees-forest-7691654/</a></li>
            <li>Little Seraph (<code>Anime/12433791-boy-9010985.png</code>) – <a href="https://pixabay.com/illustrations/boy-angel-little-angel-child-anime-9010985/">https://pixabay.com/illustrations/boy-angel-little-angel-child-anime-9010985/</a></li>
            <li>Mirror Lake (<code>Anime/thanh_nguyen_slq-girl-7877422.jpg</code>) – <a href="https://pixabay.com/illustrations/girl-baby-futuristic-fantasy-cute-7877422/">https://pixabay.com/illustrations/girl-baby-futuristic-fantasy-cute-7877422/</a></li>
            <li>Last Train to Summer (<code>Anime/glowgens-ai-generated-8331633.png</code>) – <a href="https://pixabay.com/illustrations/ai-generated-railway-landscape-8331633/">https://pixabay.com/illustrations/ai-generated-railway-landscape-8331633/</a></li>
            <li>Midnight Rooftops (<code>Anime/artmethodlab-lofi-8340329.jpg</code>) – <a href="https://pixabay.com/illustrations/lofi-city-night-moon-girl-clouds-8340329/">https://pixabay.com/illustrations/lofi-city-night-moon-girl-clouds-8340329/</a></li>
            <li>The Lantern Tree (<code>Anime/pixellabs-clouds-8992041.jpg</code>) – <a href="https://pixabay.com/illustrations/clouds-child-tree-childhood-8992041/">https://pixabay.com/illustrations/clouds-child-tree-childhood-8992041/</a></li>
            <li>Wings of Blue (<code>Anime/andsproject-girl-8880144.svg</code>) – <a href="https://pixabay.com/vectors/girl-blue-hair-pieces-mind-fell-8880144/">https://pixabay.com/vectors/girl-blue-hair-pieces-mind-fell-8880144/</a></li>
            <li>Falling Upward (<code>Anime/andsproject-girl-8435329_1920.png</code>) – <a href="https://pixabay.com/vectors/girl-angel-moon-clouds-fall-stars-8435329/">https://pixabay.com/vectors/girl-angel-moon-clouds-fall-stars-8435329/</a></li>
            <li>Blood Moon Drifter (<code>Anime/elg21-anime-10027371.jpg</code>) – <a href="https://pixabay.com/illustrations/anime-samurai-japan-katana-sword-10027371/">https://pixabay.com/illustrations/anime-samurai-japan-katana-sword-10027371/</a></li>
            <li>Butterfly Letters (<code>Anime/cr-ai-tive-ai-generated-8201925.png</code>) – <a href="https://pixabay.com/illustrations/ai-generated-woman-face-eyes-8201925/">https://pixabay.com/illustrations/ai-generated-woman-face-eyes-8201925/</a></li>
            <li>Neon Circuit (<code>Anime/sabrinabelle-ai-generated-8402016.jpg</code>) – <a href="https://pixabay.com/illustrations/ai-generated-woman-cyberpunk-anime-8402016/">https://pixabay.com/illustrations/ai-generated-woman-cyberpunk-anime-8402016/</a></li>
        </ol>

        <h3>Other images</h3>
        <ul>
            <li>Home banner (<code>Images/Banner.png</code>) – <a href="https://pixabay.com/illustrations/girl-music-headphones-lo-fi-8799169/">https://pixabay.com/illustrations/girl-music-headphones-lo-fi-8799169/</a></li>
            <li>Site logo (<code>Images/Logo.png</code>) – made by us in Figma.</li>
            <li>Login and sign up avatar (<code>Images/pokepeace_02.png</code>) – <a href="https://www.pokemon.jp/special/pokepeace/icon/">https://www.pokemon.jp/special/pokepeace/icon/</a></li>
        </ul>

        <h3>Text and AI use</h3>
        <p>The anime titles, authors, genres and descriptions were generated with Gemini AI.</p>

        <h3>Code and libraries</h3>
        <p>No external libraries or frameworks were used.</p>
    </main>

    <footer>
        <div class="footer-content">
            <div class="logo"></div>

            <div class="footer-group">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="home.php">Home</a></li>
                    <li><a href="list.php">My List</a></li>
                    <li><a href="Documentation.php">Documentation</a></li>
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
            <p>&copy; 2026 Daniel Das Neves Agostinho and Natsumi Shimosawa. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>