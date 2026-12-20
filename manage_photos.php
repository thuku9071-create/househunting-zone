<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

require_once __DIR__ . "/db.php";
if ($conn->connect_error) { die("Connection failed"); }

$uid = $_SESSION['user_id'];
$house_id = intval($_GET['id'] ?? 0);
$message = "";

// 1. Security Check: Does this house belong to this landlord?
$sql_check = "SELECT title FROM houses WHERE id = $house_id AND landlord_id = $uid";
$result_check = $conn->query($sql_check);
if ($result_check->num_rows == 0) {
    die("House not found or access denied. <a href='dashboard.php'>Go back</a>");
}
$house_title = $result_check->fetch_assoc()['title'];

// 2. Handle Delete Photo
if (isset($_GET['delete_photo'])) {
    $photo_id = intval($_GET['delete_photo']);
    // Get filename to delete from server
    $res = $conn->query("SELECT photo_url FROM house_photos WHERE id = $photo_id AND house_id = $house_id");
    if ($row = $res->fetch_assoc()) {
        $file_path = "uploads/" . $row['photo_url'];
        if (file_exists($file_path)) unlink($file_path); // Delete actual file
        $conn->query("DELETE FROM house_photos WHERE id = $photo_id");
        $message = "<p style='color:red; text-align:center;'>Photo deleted.</p>";
    }
}

// 3. Handle Upload Photo
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['new_photo'])) {
    $target_dir = "uploads/";
    $file_name = time() . "_" . basename($_FILES["new_photo"]["name"]);
    $target_file = $target_dir . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image
    $check = getimagesize($_FILES["new_photo"]["tmp_name"]);
    if ($check !== false && move_uploaded_file($_FILES["new_photo"]["tmp_name"], $target_file)) {
        $conn->query("INSERT INTO house_photos (house_id, photo_url) VALUES ($house_id, '$file_name')");
        $message = "<p style='color:green; text-align:center;'>Photo uploaded successfully!</p>";
    } else {
        $message = "<p style='color:red; text-align:center;'>Sorry, there was an error uploading your file.</p>";
    }
}

// Fetch current photos
$photos = $conn->query("SELECT * FROM house_photos WHERE house_id = $house_id");

include 'header.php';
?>

<div style="max-width:800px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,.1);">
    <h2 style="text-align:center; color:#2c3e50;">📷 Manage Photos for: <?= htmlspecialchars($house_title) ?></h2>
    <?= $message ?>

    <!-- Upload Form -->
    <div style="background:#f9f9f9; padding:20px; border-radius:8px; margin-bottom:30px; text-align:center;">
        <h3 style="margin-top:0;">Add New Photo</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="new_photo" accept="image/*" required style="margin-bottom:10px;">
            <br>
            <button type="submit" style="background:#8e44ad; color:#fff; padding:10px 20px; border:none; border-radius:5px; cursor:pointer; font-weight:bold;">Upload Photo</button>
        </form>
    </div>

    <!-- Existing Photos Grid -->
    <h3 style="text-align:center;">Current Photos</h3>
    <?php if ($photos->num_rows > 0): ?>
        <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:15px;">
            <?php while ($p = $photos->fetch_assoc()): ?>
                <div style="border:1px solid #ddd; border-radius:8px; overflow:hidden; position:relative;">
                    <img src="uploads/<?= htmlspecialchars($p['photo_url']) ?>" style="width:100%; height:150px; object-fit:cover;">
                    <div style="padding:10px; text-align:center;">
                        <a href="?id=<?= $house_id ?>&delete_photo=<?= $p['id'] ?>" onclick="return confirm('Delete this photo?');" style="color:#e74c3c; text-decoration:none; font-weight:bold;">🗑️ Delete</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p style="text-align:center; color:#888;">No photos uploaded yet.</p>
    <?php endif; ?>

    <div style="text-align:center; margin-top:30px;">
        <a href="dashboard.php" style="color:#3498db; text-decoration:none; font-weight:bold;">← Back to Dashboard</a>
    </div>
</div>

<?php include 'footer.php'; ?>
