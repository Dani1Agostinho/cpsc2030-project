<?php
require "db.php";

// My List is only for logged-in users
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"] ?? null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "remove") {
    $animeId = $_POST["anime_id"] ?? null;
    if ($animeId !== null) {
        $delStmt = $pdo->prepare("DELETE FROM Liked_List WHERE user_id = ? AND AnimeID = ?");
        $delStmt->execute([$userId, $animeId]);
    }
    header("Location: list.php");
    exit;
}

// Query over two tables (like the SQL slides): Liked_List links users to anime
$stmt = $pdo->prepare(
    "SELECT Anime.AnimeID, Anime.Title, Anime.ImageURL, Anime.Genre, Anime.Author
     FROM Liked_List, Anime
     WHERE Liked_List.AnimeID = Anime.AnimeID AND Liked_List.user_id = ?
     ORDER BY Anime.Title"
);

$stmt->execute([$userId]);
$rows = $stmt->fetchAll();

?>