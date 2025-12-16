<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

require_once 'config_session.inc.php';
require_once 'dbh.inc.php';

$username = $_POST["username"] ?? "";
$pwd = $_POST["pwd"] ?? "";

if (empty($username) || empty($pwd)) {
    header("Location: ../login.php?error=emptyinput");
    exit;
}

// Fetch user from database
$stmt = $pdo->prepare("SELECT id, username, pwd FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($pwd, $user["pwd"])) {
    header("Location: ../login.php?error=wronglogin");
    exit;
}

// ===============================
// LOGIN SUCCESS → SET SESSION
// ===============================
$_SESSION["user_id"] = $user["id"];
$_SESSION["user_username"] = $user["username"];

header("Location: ../index.php");
exit;
