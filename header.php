<?php 
// Start session safely if it hasn't started yet
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HouseHunting Zone</title>
<style>
    
    body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0; }
    .navbar { background:#2c3e50; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 5px rgba(0,0,0,.1); }
    .logo { color:#fff; font-size:1.4em; font-weight:bold; text-decoration:none; }
    .nav-links a { color:#fff; text-decoration:none; margin-left:20px; font-size:0.95em; }
    .nav-links a:hover { color:#3498db; }
    .btn-login { background:#3498db; padding:8px 15px; border-radius:4px; }
    .btn-logout { background:#e74c3c; padding:8px 15px; border-radius:4px; }
    .container { max-width:800px; margin:20px auto; padding:0 20px; }
        /* Floating Warning Tooltip */
    .wa-container { position: relative; display: inline-block; }
    .wa-container .wa-tooltip {
        visibility: hidden; width: 240px; background-color: #e74c3c; color: #fff; text-align: center; border-radius: 8px; padding: 10px; 
        position: absolute; z-index: 10; bottom: 130%; left: 50%; margin-left: -120px; opacity: 0; transition: opacity 0.3s; 
        font-size: 0.85em; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.2); line-height: 1.4;
    }
    .wa-container .wa-tooltip::after {
        content: ""; position: absolute; top: 100%; left: 50%; margin-left: -8px; border-width: 8px; border-style: solid; border-color: #e74c3c transparent transparent transparent;
    }
    .wa-container:hover .wa-tooltip { visibility: visible; opacity: 1; }
</style>
</head>
<body>

<nav class="navbar">
    <a href="search.php" class="logo">🏠 HouseHunting Zone</a>
    <div class="nav-links" style="display: flex; align-items: center; gap: 15px;">
        <a href="search.php" style="color:#fff; text-decoration:none;">Search Houses</a>

                <?php if (isset($_SESSION['user_id'])): ?>
            <a href="favorites.php" style="color:#fff; text-decoration:none;">❤️ Favorites</a>
            <a href="student_dashboard.php" style="color:#fff; text-decoration:none;">👤 My Profile</a>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'landlord'): ?>
                <?php if ($_SESSION['user_id'] == 1): ?>
                    <a href="admin.php" style="color:#fff; text-decoration:none;">👮‍♂️ Admin</a>
                <?php endif; ?>
                <a href="dashboard.php" style="color:#fff; text-decoration:none;">🏠 Dashboard</a>
                <a href="add_house.php" style="color:#fff; text-decoration:none;">➕ List a House</a>
            <?php endif; ?>

            <a href="logout.php" style="color:#fff; text-decoration:none; background:#e74c3c; padding:8px 15px; border-radius:4px;">Logout</a>
        <?php else: ?>
            <a href="login.php" style="color:#fff; text-decoration:none; background:#3498db; padding:8px 15px; border-radius:4px;">Login</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
