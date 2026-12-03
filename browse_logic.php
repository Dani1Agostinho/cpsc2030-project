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

$listMsg = "";

// Handle add/remove submission directly on browse.php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $animeId = $_POST["anime_id"] ?? $id;

    if (empty($_SESSION["user_id"])) {
        header("Location: browse.php?anime_id=$animeId&msg=notloggedin");
        exit;
    }

    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM Liked_List WHERE user_id = ? AND AnimeID = ?");
    $checkStmt->execute([$_SESSION["user_id"], $animeId]);
    $alreadyInList = $checkStmt->fetchColumn() > 0;

    if ($action === "add") {
        if ($alreadyInList) {
            header("Location: browse.php?anime_id=$animeId&msg=alreadyinlist");
            exit;
        }
        $insStmt = $pdo->prepare("INSERT INTO Liked_List (user_id, AnimeID) VALUES (?, ?)");
        $insStmt->execute([$_SESSION["user_id"], $animeId]);
        header("Location: browse.php?anime_id=$animeId&msg=added");
        exit;
    }
    if ($action === "remove") {
        if (!$alreadyInList) {
            header("Location: browse.php?anime_id=$animeId&msg=notinlist");
            exit;
        }
        $delStmt = $pdo->prepare("DELETE FROM Liked_List WHERE user_id = ? AND AnimeID = ?");
        $delStmt->execute([$_SESSION["user_id"], $animeId]);
        header("Location: browse.php?anime_id=$animeId&msg=removed");
        exit;
    }

}

//Count how many people like the anime 
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM Liked_List WHERE AnimeID = ?");
$countStmt->execute([$id]);
$likeCount = $countStmt->fetchColumn();

// Does the logged-in user already have this anime in their list?
$hasIt = false;
if (isset($_SESSION["user_id"])) {
    $hasStmt = $pdo->prepare("SELECT COUNT(*) FROM Liked_List WHERE user_id = ? AND AnimeID = ?");
    $hasStmt->execute([$_SESSION["user_id"], $id]);
    $hasIt = $hasStmt->fetchColumn() > 0;
}

?>