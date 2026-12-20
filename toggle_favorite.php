
<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

require_once __DIR__ . "/db.php";
if ($conn->connect_error) { die("Connection failed"); }

$uid = intval($_SESSION['user_id']);
$house_id = intval($_GET['id'] ?? 0);

if ($house_id > 0) {
    // Check if already favorited
    $check = $conn->query("SELECT id FROM favorites WHERE user_id = $uid AND house_id = $house_id");
    
    if ($check->num_rows > 0) {
        // Remove from favorites
        $conn->query("DELETE FROM favorites WHERE user_id = $uid AND house_id = $house_id");
    } else {
        // Add to favorites
        $conn->query("INSERT INTO favorites (user_id, house_id) VALUES ($uid, $house_id)");
    }
}

// Send them back to the search page
header("Location: search.php");
exit();
?>
