<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

require_once __DIR__ . "/db.php";
if ($conn->connect_error) { die("Connection failed"); }

$uid = $_SESSION['user_id'];
$house_id = intval($_GET['id'] ?? 0);
$message = "";

// 1. Fetch the house to edit
// SECURITY: We check landlord_id so a user can't edit someone else's house
$sql = "SELECT * FROM houses WHERE id = $house_id AND landlord_id = $uid";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("House not found or you don't have permission to edit it. <a href='dashboard.php'>Go back</a>");
}
$house = $result->fetch_assoc();

// 2. Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $price = intval($_POST['price']);
    $area = $conn->real_escape_string($_POST['area']);
    $gate = $conn->real_escape_string($_POST['gate']);
    $room = $conn->real_escape_string($_POST['room_type']);
    $distance = $conn->real_escape_string($_POST['distance']);
    $desc = $conn->real_escape_string($_POST['description']);
    $water = $conn->real_escape_string($_POST['water']);
    $elec = $conn->real_escape_string($_POST['electricity']);
    $occupancy = $conn->real_escape_string($_POST['occupancy']);

    $update_sql = "UPDATE houses SET 
        title='$title', price=$price, area='$area', nearest_gate='$gate', 
        room_type='$room', distance_to_campus='$distance', description='$desc',
        water_payment='$water', electricity_payment='$elec', occupancy='$occupancy'
        WHERE id=$house_id AND landlord_id=$uid";

    if ($conn->query($update_sql) === TRUE) {
        $message = "<p style='color:green; text-align:center; font-weight:bold;'>✅ House updated successfully!</p>";
        // Refresh the house data so the form shows the new values
        $house = $conn->query($sql)->fetch_assoc(); 
    } else {
        $message = "<p style='color:red; text-align:center;'>Error updating: " . $conn->error . "</p>";
    }
}

include 'header.php';
?>

<div style="max-width:600px; margin:40px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,.1);">
    <h2 style="text-align:center; color:#2c3e50;">✏️ Edit Listing</h2>
    <?= $message ?>

    <form method="POST">
        <div style="margin-bottom:15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">House Title</label>
            <input type="text" name="title" value="<?= htmlspecialchars($house['title']) ?>" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
        </div>

        <div style="display:flex; gap:15px; margin-bottom:15px;">
            <div style="flex:1;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Price (Ksh)</label>
                <input type="number" name="price" value="<?= $house['price'] ?>" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
            </div>
            <div style="flex:1;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Area</label>
                <input type="text" name="area" value="<?= htmlspecialchars($house['area']) ?>" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
            </div>
        </div>

        <div style="display:flex; gap:15px; margin-bottom:15px;">
            <div style="flex:1;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Nearest Gate</label>
                <select name="gate" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
                    <option value="Gate A" <?= $house['nearest_gate']=='Gate A'?'selected':'' ?>>Gate A</option>
                    <option value="Gate B" <?= $house['nearest_gate']=='Gate B'?'selected':'' ?>>Gate B</option>
                    <option value="Gate C" <?= $house['nearest_gate']=='Gate C'?'selected':'' ?>>Gate C</option>
                </select>
            </div>
            <div style="flex:1;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Room Type</label>
                <select name="room_type" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
                    <option value="Bedsitter" <?= $house['room_type']=='Bedsitter'?'selected':'' ?>>Bedsitter</option>
                    <option value="Single Room" <?= $house['room_type']=='Single Room'?'selected':'' ?>>Single Room</option>
                    <option value="Self-contained" <?= $house['room_type']=='Self-contained'?'selected':'' ?>>Self-contained</option>
                </select>
            </div>
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Distance to Campus</label>
            <input type="text" name="distance" value="<?= htmlspecialchars($house['distance_to_campus']) ?>" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
        </div>

        <div style="margin-bottom:15px;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">Description</label>
            <textarea name="description" rows="4" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;"><?= htmlspecialchars($house['description']) ?></textarea>
        </div>

        <div style="display:flex; gap:15px; margin-bottom:20px;">
            <div style="flex:1;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Water Payment</label>
                <input type="text" name="water" value="<?= htmlspecialchars($house['water_payment']) ?>" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
            </div>
            <div style="flex:1;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Electricity Payment</label>
                <input type="text" name="electricity" value="<?= htmlspecialchars($house['electricity_payment']) ?>" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
            </div>
        </div>

        <button type="submit" style="width:100%; background:#27ae60; color:#fff; padding:12px; border:none; border-radius:5px; font-size:1.1em; font-weight:bold; cursor:pointer;">Save Changes</button>
        <a href="dashboard.php" style="display:block; text-align:center; margin-top:15px; color:#777; text-decoration:none;">Cancel</a>
    </form>
</div>

<?php include 'footer.php'; ?>
