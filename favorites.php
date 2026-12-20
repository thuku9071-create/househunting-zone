<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

require_once __DIR__ . "/db.php";
if ($conn->connect_error) { die("Connection failed"); }

$uid = intval($_SESSION['user_id']);

// Fetch only the houses this specific student has favorited
$sql = "SELECT houses.*, users.phone_number, users.full_name, 
        (SELECT photo_url FROM house_photos WHERE house_id = houses.id LIMIT 1) as thumbnail 
        FROM favorites 
        JOIN houses ON favorites.house_id = houses.id 
        JOIN users ON houses.landlord_id = users.id 
        WHERE favorites.user_id = $uid 
        ORDER BY favorites.id DESC";
$result = $conn->query($sql);
$count = $result->num_rows;

include 'header.php'; 
?>

<style>
  .house-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; max-width: 1100px; margin: 0 auto; }
  .house-card { background:#fff; border:1px solid #ddd; border-radius:8px; padding:20px; box-shadow:0 2px 5px rgba(0,0,0,.1); display: flex; flex-direction: column; }
  .house-title { color:#2c3e50; margin-top:0; }
  .house-title a { color:#2c3e50; text-decoration:none; text-transform: capitalize; }
  .price { color:#27ae60; font-weight:bold; font-size:1.2em; }
  .details { color:#555; margin:4px 0; }
  .badge { background:#3498db; color:#fff; padding:3px 8px; border-radius:4px; font-size:.8em; white-space: nowrap; }
  .wa-btn { text-decoration:none; background:#25D366; color:#fff; padding:10px 20px; border-radius:20px; font-weight:bold; display:inline-block; box-shadow:0 2px 5px rgba(0,0,0,.1); }
  .empty-msg { text-align:center; color:#888; margin-top:50px; font-size:1.2em; }
  .empty-msg a { color:#3498db; text-decoration:none; }
</style>

<h1 style="text-align:center; color:#2c3e50;">❤️ My Saved Houses</h1>

<?php if ($count > 0): ?>
  <p style="text-align:center; color:#555;">You have saved <strong><?= $count ?></strong> house<?= $count==1?'':'s' ?>.</p>
  
  <div class="house-grid">
  <?php while ($row = $result->fetch_assoc()): 
      $phone = $row['phone_number'];
      $clean_phone = str_replace(['+', ' ', '-'], '', $phone);
      $wa_phone = (strpos($clean_phone, '0') === 0) ? '254' . substr($clean_phone, 1) : $clean_phone;
      $message = urlencode("Hello " . $row['full_name'] . ", I saw your listing for '" . $row['title'] . "' on HouseHunting Zone. Is it still available?");
      $wa_link = "https://wa.me/" . $wa_phone . "?text=" . $message;
  ?>
    <div class="house-card">
      <?php if (!empty($row['thumbnail'])): ?>
        <img src="uploads/<?= htmlspecialchars($row['thumbnail']) ?>" style="width:100%; height:200px; object-fit:cover; border-radius:6px 6px 0 0; margin-bottom:10px;">
      <?php else: ?>
        <div style="width:100%; height:180px; background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%); display:flex; flex-direction:column; align-items:center; justify-content:center; border-radius:6px 6px 0 0; margin-bottom:10px; color:#888;">
          <span style="font-size: 2.5em; margin-bottom: 5px;">🏠</span>
          <span style="font-size: 0.9em;">No photo available</span>
        </div>
      <?php endif; ?>

      <h2 class="house-title">
        <a href="toggle_favorite.php?id=<?= $row['id'] ?>" style="float:right; text-decoration:none; font-size:1.5em; margin-top:-5px;">❤️</a>
        <a href="details.php?id=<?= $row['id'] ?>"><?= htmlspecialchars($row['title']) ?></a> 
        <span class="badge"><?= $row['room_type'] ?></span>
      </h2>
      
      <p class="price">Ksh <?= number_format($row['price']) ?> / month</p>
      <p class="details">📍 <?= htmlspecialchars($row['location']) ?></p>
      <p class="details">🏘️ Area: <?= htmlspecialchars($row['area']) ?></p>
      <p class="details">🚶 <?= htmlspecialchars($row['distance_to_campus']) ?></p>
      
      <div style="text-align:center; margin-top:auto; border-top:1px solid #eee; padding-top:15px;">
        <a class="wa-btn" href="<?= $wa_link ?>" target="_blank">💬 Chat on WhatsApp</a>
      </div>
    </div>
  <?php endwhile; ?>
  </div>

<?php else: ?>
  <div class="empty-msg">
    <p>You haven't saved any houses yet.</p>
    <p>Go to the <a href="search.php">Search Page</a> and click the 🤍 heart on houses you like!</p>
  </div>
<?php endif; ?>

<?php include 'footer.php'; ?>
