<?php
require "db.php";

// TEMPORARY: hardcoded test user until login sets $_SESSION['user_id']
$userId = $_SESSION["user_id"] ?? null;
$rows = [];
if ($userId !== null) {
    $stmt = $pdo->prepare(
        "SELECT Anime.AnimeID, Anime.Title, Anime.ImageURL, Anime.Genre, Anime,Author
         FROM Liked_List
         JOIN Anime ON Liked_List.AnimeID = Anime.AnimeID
         WHERE Liked_List.user_id = ?"
    );
    $stmt->execute([$userId]);
    $rows = $stmt->fetchAll();
}

?>