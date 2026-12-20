   <?php
   session_start();
   // If not logged in, kick them back to login
   if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

require_once __DIR__ . "/db.php";
   $uid = $_SESSION['user_id'];
require_once __DIR__ . "/db.php";
$uid = $_SESSION['user_id'];

// Handle Delete Action
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $conn->query("DELETE FROM houses WHERE id = $delete_id AND landlord_id = $uid");
    header("Location: dashboard.php");
    exit();
}

// Handle Status Update

   // Handle Status Update
   if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['<update_status'])) {
       $house_id = intval($_POST['house_id']);
       $new_status = $conn->real_escape_string($_POST['status']);
       // Only update if this house actually belongs to this landlord
       $conn->query("UPDATE houses SET status = '$new_status' WHERE id = $house_id AND landlord_id = $uid");
       header("Location: dashboard.php"); 
       exit();
   }

   // Fetch landlord's houses
   $houses = $conn->query("SELECT * FROM houses WHERE landlord_id = $uid ORDER BY created_at DESC");
   ?>
   <!DOCTYPE html>
   <html>
   <head>
       <title>My Dashboard - HouseHunting Zone</title>
       <style>
           body { font-family: Arial, sans-serif; background:#f4f4f4; padding:20px; }
           .container { max-width:800px; margin:0 auto; }
           .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
           .house-row { background:#fff; padding:15px; margin-bottom:10px; border-radius:8px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 2px 5px rgba(0,0,0,.05); }
           .house-info h3 { margin:0 0 5px 0; color:#2c3e50; }
           .house-info p { margin:0; color:#7f8c8d; font-size:.9em; }
           select { padding:8px; border-radius:4px; border:1px solid #ccc; margin-right:10px; }
           .btn-update { background:#27ae60; color:#fff; border:none; padding:8px 15px; border-radius:4px; cursor:pointer; }
           .btn-logout { background:#e74c3c; color:#fff; text-decoration:none; padding:8px 15px; border-radius:4px; }
           .btn-add { background:#3498db; color:#fff; text-decoration:none; padding:8px 15px; border-radius:4px; margin-right:10px;}
       </style>
   </head>
   <body>
       <div class="container">
           <div class="header">
               <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h2>
               <div>
                   <a href="add_house.php" class="btn-add">+ Add New House</a>
                   <a href="logout.php" class="btn-logout">Logout</a>
               </div>
           </div>

           <h3>Your Listings</h3>
           <?php if ($houses->num_rows > 0): ?>
               <?php while($row = $houses->fetch_assoc()): ?>
                   <div class="house-row">
                       <div class="house-info">
                           <h3><?= htmlspecialchars($row['title']) ?> <span style="font-size:.7em; background:#3498db; color:#fff; padding:2px 6px; border-radius:4px;"><?= $row['status'] ?></span></h3>
                           <p><?= htmlspecialchars($row['location']) ?> | Ksh <?= number_format($row['price']) ?></p>
                       </div>
                       <form method="POST" style="display:flex; align-items:center;">
                           <input type="hidden" name="house_id" value="<?= $row['id'] ?>">
                           <select name="status">
                               <option value="Vacant" <?= $row['status']=='Vacant'?'selected':'' ?>>Vacant</option>
                               <option value="Reserved" <?= $row['status']=='Reserved'?'selected':'' ?>>Reserved</option>
                               <option value="Taken" <?= $row['status']=='Taken'?'selected':'' ?>>Taken</option>
                           </select>
                           <button type="submit" name="update_status" class="btn-update">Update</button>    <a href="edit_house.php?id=<?= $house['id'] ?>" style="color: #f39c12; text-decoration: none; margin-right: 15px; font-weight: bold;">✏️ Edit</a>    <a href="manage_photos.php?id=<?= $house['id'] ?>" style="color: #8e44ad; text-decoration: none; margin-right: 15px; font-weight: bold;">📷 Photos</a> <a href="?delete=<?= $house['id'] ?>" onclick="return confirm('Are you sure you want to permanently delete this listing?');" style="color: #e74c3c; text-decoration: none; margin-left: 15px; font-weight: bold;">🗑️ Delete</a>
                       </form>
                   </div>
               <?php endwhile; ?>
           <?php else: ?>
               <p>You haven't listed any houses yet. <a href="add_house.php">Add your first house!</a></p>
           <?php endif; ?>
       </div>
   </body>
   </html>
