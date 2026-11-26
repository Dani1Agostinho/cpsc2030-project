<?php
require "db.php";

$id = $_GET['anime_id'];

$stmt = $pdo->prepare("SELECT * FROM Anime WHERE AnimeID = ?");
$stmt->execute([$id]);
$anime = $stmt->fetch();
?>