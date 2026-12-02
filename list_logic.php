<?php
require "db.php";
// My List is only for logged-in users
if (empty($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"] ?? null;
$rows = [];
if ($userId !== null) {
    $stmt = $pdo->prepare(
        "SELECT Anime.AnimeID, Anime.Title, Anime.ImageURL, Anime.Genre, Anime.Author
         FROM Liked_List
         JOIN Anime ON Liked_List.AnimeID = Anime.AnimeID
         WHERE Liked_List.user_id = ?
         ORDER BY Anime.Title ASC"
    );
    $stmt->execute([$userId]);
    $rows = $stmt->fetchAll();
}

?>