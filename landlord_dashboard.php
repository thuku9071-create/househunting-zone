<?php
session_start();
// 1. Security Check: Are they logged in?
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/db.php";
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$user_id = intval($_SESSION['user_id']);
$message = "";

// 2. Handle Delete Action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // CRITICAL: Only delete if this house actually belongs to this landlord
    $conn->query("DELETE FROM houses WHERE id = $id AND landlord_id = $user_id");
    $message = "<p style='color:red; text-align:center;'>House deleted successfully.</p>";
}

// 3. Handle Toggle Status Action (Vacant <-> Taken)
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $conn->query("UPDATE houses SET status = IF(status='Vacant', 'Taken', 'Vacant') WHERE id = $id AND landlord_id = $user_id");
    $message = "<p style='color:green; text-align:center;'>Status updated successfully.</p>";
}

// 4. Fetch only this landlord's houses
$sql = "SELECT * FROM houses WHERE landlord_id = $user_id ORDER BY created_at DESC";
$result = $conn->query($sql);

include 'header.php'; 
?>

<style>
    .dash-container { max-width: 900px; margin: 30px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,.1); }
    .dash-row { display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px solid #eee; }
    .dash-title { font-weight: bold; color: #2c3e50; font-size: 1.1em; }
    .status-badge { padding: 5px 10px; border-radius: 15px; font-size: 0.85em; font-weight: bold; }
    .status-Vacant { background: #d4edda; color: #155724; }
    .status-Taken { background: #f8d7da; color: #721c24; }
    .btn { text-decoration: none; padding: 8px 15px; border-radius: 5px; font-size: 0.9em; margin-left: 5px; display: inline-block; }
    .btn-toggle { background: #3498db; color: #fff; }
    .btn-delete { background: #e74c3c; color: #fff; }
</style>

<div class="dash-container">
    <h2 style="text-align:center; color:#2c3e50;">🛠️ My Listings Dashboard</h2>
    <?= $message ?>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($house = $result->fetch_assoc()): ?>
            <div class="dash-row">
                <div>
                    <div class="dash-title"><?= htmlspecialchars($house['title']) ?></div>
                    <div style="color:#777; font-size:0.9em;">Ksh <?= number_format($house['price']) ?> | <?= htmlspecialchars($house['area']) ?></div>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span class="status-badge status-<?= $house['status'] ?>"><?= $house['status'] ?></span>
                    <a class="btn btn-toggle" href="?toggle=<?= $house['id'] ?>">Toggle Status</a>
                    <a class="btn btn-delete" href="?delete=<?= $house['id'] ?>" onclick="return confirm('Are you sure you want to delete this house?');">Delete</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; color:#888;">You haven't listed any houses yet. <a href="add_house.php">Add one now!</a></p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
