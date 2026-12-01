<?php
session_start();

require "db.php";

$errorMsg = "";

$isLoggedIn = !empty($_SESSION["user_id"]);
$currentUser = $_SESSION["username"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mode = $_POST["mode"] ?? "login";
    $fullname = trim($_POST["fullname"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    if ($mode === "signout") {
        if (empty($_SESSION["user_id"])) {
            $errorMsg = "You are not signed in.";
        } else {
            $_SESSION = [];
            session_destroy();
            header("Location: login.php");
            exit;
        }
    }else {
        // Login check (by username or email)
        if (($username === "" && $email === "") || $password === "") {
            $errorMsg = "Please enter your username/email and password.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM Users WHERE Username = ? OR Email = ?");
            $stmt->execute([$username, $email]);
            $user = $stmt->fetch();

            // password_verify works for hashed passwords; fallback check supports plain text in seed data if any
            $validPassword = false;
            if ($user) {
                if (password_verify($password, $user["Password"]) || $password === $user["Password"]) {
                    $validPassword = true;
                }
            }

            if ($validPassword) {
                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["username"] = $user["Username"];

                header("Location: home.php");
                exit;
            } else {
                $errorMsg = "Invalid login details.";
            }
        }
    }
}
?>