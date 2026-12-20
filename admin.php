<?php
session_start();
// SECURITY: Only allow User ID 1 (The first account created, usually the Admin)
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) {
    die("<h1 style='text-align:center; color:red; margin-top:50px;'>🚫 Access Denied. Admins only.</h1>");
}

require_once __DIR__ . "/db.php";
if ($conn->connect_error) { die("Connection failed"); }

$message = "";

// Handle Delete House
if (isset($_GET['delete_house'])) {
    $id = intval($_GET['delete_house']);
    $conn->query("DELETE FROM houses WHERE id = $id");
    $message = "<p style='color:red; text-align:center; font-weight:bold;'>House deleted.</p>";
}

// Handle Delete User
if (isset($_GET['delete_user'])) {
    $id = intval($_GET['delete_user']);
    // Don't let admin delete themselves
    if ($id != 1) {
        $conn->query("DELETE FROM users WHERE id = $id");
        $message = "<p style='color:red; text-align:center; font-weight:bold;'>User deleted.</p>";
    }
}

// Fetch Stats
$total_houses = $conn->query("SELECT COUNT(*) as c FROM houses")->fetch_assoc()['c'];
$total_users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$vacant_houses = $conn->query("SELECT COUNT(*) as c FROM houses WHERE status='Vacant'")->fetch_assoc()['c'];

// Fetch Data
$houses = $conn->query("SELECT houses.id, houses.title, houses.price, users.full_name as landlord FROM houses JOIN users ON houses.landlord_id = users.id ORDER BY houses.id DESC");
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");

include 'header.php';
?>

<style>
    .admin-container { max-width: 1000px; margin: 30px auto; padding: 20px; }
    .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px; }
    .stat-card { background: #fff; padding: 20px; border-radius: 10px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,.1); }
    .stat-num { font-size: 2.5em; font-weight: bold; color: #2c3e50; margin: 10px 0; }
    .stat-label { color: #777; font-size: 0.9em; text-transform: uppercase; }
    
    .section-title { border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; color: #2c3e50; }
    table { width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 40px; box-shadow: 0 2px 5px rgba(0,0,0,.05); }
    th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
    th { background: #f8f9fa; color: #555; font-weight: bold; }
    .btn-del { color: #e74c3c; text-decoration: none; font-weight: bold; }
    .btn-del:hover { text-decoration: underline; }
</style>

<div class="admin-container">
    <h1 style="text-align:center;">👮‍♂️ Admin Dashboard</h1>
    <?= $message ?>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Houses</div>
            <div class="stat-num"><?= $total_houses ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Users</div>
            <div class="stat-num"><?= $total_users ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Vacant Houses</div>
            <div class="stat-num" style="color:#27ae60;"><?= $vacant_houses ?></div>
        </div>
    </div>

    <!-- Manage Houses -->
    <h2 class="section-title">🏠 All Listings</h2>
    <table>
        <tr><th>ID</th><th>Title</th><th>Landlord</th><th>Price</th><th>Action</th></tr>
        <?php while ($h = $houses->fetch_assoc()): ?>
        <tr>
            <td><?= $h['id'] ?></td>
            <td><?= htmlspecialchars($h['title']) ?></td>
            <td><?= htmlspecialchars($h['landlord']) ?></td>
            <td>Ksh <?= number_format($h['price']) ?></td>
            <td><a class="btn-del" href="?delete_house=<?= $h['id'] ?>" onclick="return confirm('Delete this house?');">🗑️ Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- Manage Users -->
    <h2 class="section-title">👥 All Users</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr>
        <?php while ($u = $users->fetch_assoc()): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['full_name']) ?> <?= $u['id'] == 1 ? '(You)' : '' ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= ucfirst($u['role']) ?></td>
            <td>
                <?php if ($u['id'] != 1): ?>
                    <a class="btn-del" href="?delete_user=<?= $u['id'] ?>" onclick="return confirm('Delete this user?');">🗑️ Delete</a>
                <?php else: ?>
                    <span style="color:#aaa;">Protected</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include 'footer.php'; ?>
