REQUEST_METHOD$message = "";<?php
session_start();
// 1. Security: Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/db.php";
if ($conn->connect_error) { die("Connection failed"); }

$uid = intval($_SESSION['user_id']);
$message = "";
// 3. Fetch Current User Data
$user = $conn->query("SELECT * FROM users WHERE id = $uid")->fetch_assoc();

// Handle Password Change
if (isset($_POST['change_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    
    // Check if current password is correct
    if (password_verify($current_pass, $user['password'])) {
        if ($new_pass === $confirm_pass && strlen($new_pass) >= 6) {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password = '$hashed' WHERE id = $uid");
            $message = "<p style='color:green; text-align:center; font-weight:bold;'>✅ Password changed successfully!</p>";
        } else {
            $message = "<p style='color:red; text-align:center;'>New passwords do not match or are too short (min 6 chars).</p>";
        }
    } else {
        $message = "<p style='color:red; text-align:center;'>❌ Current password is incorrect.</p>";
    }
}

// 2. Handle Profile Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_profile'])) {
    $name = $conn->real_escape_string($_POST['full_name']);
    $phone = $conn->real_escape_string($_POST['phone_number']);
    
    $conn->query("UPDATE users SET full_name = '$name', phone_number = '$phone' WHERE id = $uid");
    $message = "<p style='color:green; text-align:center; font-weight:bold;'>✅ Profile updated successfully!</p>";
}


// 4. Fetch Favorites Count
$fav_count = $conn->query("SELECT COUNT(*) as c FROM favorites WHERE user_id = $uid")->fetch_assoc()['c'];

include 'header.php'; 
?>

<style>
    .student-dash { max-width: 900px; margin: 40px auto; display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
    .dash-card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,.08); }
    .dash-card h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
    .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
    .btn-save { background: #3498db; color: #fff; border: none; padding: 12px; width: 100%; border-radius: 5px; font-size: 1em; cursor: pointer; font-weight: bold; }
    .btn-save:hover { background: #2980b9; }
    
    .stat-box { background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center; margin-bottom: 20px; }
    .stat-num { font-size: 3em; font-weight: bold; color: #e74c3c; margin: 0; }
    .stat-label { color: #777; font-size: 0.9em; text-transform: uppercase; }
    .btn-fav { display: block; background: #e74c3c; color: #fff; text-align: center; padding: 12px; border-radius: 5px; text-decoration: none; font-weight: bold; }
    
    @media (max-width: 768px) { .student-dash { grid-template-columns: 1fr; } }
</style>

<h1 style="text-align:center; color:#2c3e50;">👋 Welcome, <?= htmlspecialchars($user['full_name']) ?>!</h1>
<?= $message ?>

<div class="student-dash">
    <!-- Left Side: Profile Settings -->
    <div class="dash-card">
        <h2>⚙️ My Profile Settings</h2>
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:#eee; cursor:not-allowed;">
                <small style="color:#888;">Email cannot be changed.</small>
            </div>
            <div class="form-group">
                <label>Phone Number (for WhatsApp)</label>
                <input type="text" name="phone_number" value="<?= htmlspecialchars($user['phone_number']) ?>" required>
            </div>
<button type="submit" name="save_profile" class="btn-save">Save Changes</button>
        </form>
<hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">
<h3 style="color: #2c3e50; margin-top: 0;">🔒 Change Password</h3>
<form method="POST">
    <div class="form-group">
        <label>Current Password</label>
        <input type="password" name="current_password" required>
    </div>
    <div class="form-group">
        <label>New Password</label>
        <input type="password" name="new_password" required minlength="6">
    </div>
    <div class="form-group">
        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required minlength="6">
    </div>
    <button type="submit" name="change_password" class="btn-save" style="background: #e67e22;">Update Password</button>
</form>
    </div>

    <!-- Right Side: Quick Stats & Actions -->
    <div class="dash-card">
        <h2>❤️ My Activity</h2>
        
        <div class="stat-box">
            <p class="stat-num"><?= $fav_count ?></p>
            <p class="stat-label">Houses Saved</p>
        </div>

        <a href="favorites.php" class="btn-fav">View My Saved Houses →</a>
        
        <div style="margin-top: 30px; text-align: center;">
            <a href="search.php" style="color: #3498db; text-decoration: none;">🔍 Search for more houses</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
