<?php
session_start();
require "db.php";

$errorMsg = "";

$isLoggedIn = !empty($_SESSION["user_id"]);
$currentUser = $_SESSION["username"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $fullname = trim($_POST["fullname"] ?? "");
  $username = trim($_POST["username"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  if (strlen($fullname) < 3) {
    $errorMsg = "Full name must be at least 3 characters.";
  } else if (strlen($username) < 3) {
    $errorMsg = "Username must be at least 3 characters.";
  } else if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errorMsg = "Please enter a valid email address.";
  } else if (strlen($password) < 8) {
    $errorMsg = "Password must be at least 8 characters.";
  } else {
    $checkStmt = $pdo->prepare("SELECT user_id FROM Users WHERE Username = ? OR Email = ?");
    $checkStmt->execute([$username, $email]);

    if ($checkStmt->fetch()) {
      $errorMsg = "That username or email is already taken.";
    } else {
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      $insertStmt = $pdo->prepare(
        "INSERT INTO Users (Full_Name, Username, Email, Password) VALUES (?, ?, ?, ?)"
      );
      $insertStmt->execute([$fullname, $username, $email, $hashedPassword]);

      $_SESSION["user_id"] = $pdo->lastInsertId();
      $_SESSION["username"] = $username;

      header("Location: home.php");
      exit;
    }
  }
}

?>