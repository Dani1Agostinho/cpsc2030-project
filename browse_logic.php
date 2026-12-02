<?php
require "db.php";

$id = $_GET['anime_id'] ?? null;

//Fetch selected anime
$stmt = $pdo->prepare("SELECT * FROM Anime WHERE AnimeID = ?");
$stmt->execute([$id]);
$anime = $stmt->fetch();

// No such anime (or no id in the URL): back to the home page
if (!$anime) {
    header("Location: home.php");
    exit;
}

//Count how many people like the anime 
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM Liked_List WHERE AnimeID = ?");
$countStmt->execute([$id]);
$likeCount = $countStmt->fetchColumn();

?>