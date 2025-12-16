<?php
require_once 'includes/config_session.inc.php'; // Include session handling and database config

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in.']);
    exit;
}

// Get the new score from the POST request
if (isset($_POST['score'])) {
    $newScore = (int) $_POST['score'];
    $userId = $_SESSION['user_id']; // Get the logged-in user's ID

    // Connect to the database
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=discord_db;charset=utf8mb4", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Update the score in the database
        $stmt = $pdo->prepare("UPDATE users SET score = :score WHERE id = :userId");
        $stmt->execute(['score' => $newScore, 'userId' => $userId]);

        echo json_encode(['status' => 'success', 'message' => 'Score updated']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'No score provided']);
}
?>