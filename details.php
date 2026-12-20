<?php
session_start();
require_once __DIR__ . "/db.php";
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$id = intval($_GET['id'] ?? 0);
$sql = "SELECT houses.*, users.phone_number, users.full_name FROM houses JOIN users ON houses.landlord_id = users.id WHERE houses.id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) { die("<h1 style='text-align:center;'>House not found. <a href='search.php'>Go back</a></h1>"); }
$house = $result->fetch_assoc();

$photo_sql = "SELECT photo_url FROM house_photos WHERE house_id = $id";
$photo_result = $conn->query($photo_sql);
$photos = [];
while ($p = $photo_result->fetch_assoc()) { $photos[] = $p['photo_url']; }

$phone = $house['phone_number'];
$clean_phone = str_replace(['+', ' ', '-'], '', $phone);
$wa_phone = (strpos($clean_phone, '0') === 0) ? '254' . substr($clean_phone, 1) : $clean_phone;
$message = urlencode("Hello " . $house['full_name'] . ", I saw your listing for '" . $house['title'] . "' on HouseHunting Zone. Is it still available?");
$wa_link = "https://wa.me/" . $wa_phone . "?text=" . $message;

include 'header.php';
?>

<style>
    .hero-gallery { margin-bottom: 25px; }
    .hero-main { width: 100%; height: 380px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .hero-thumbs { display: flex; gap: 10px; margin-top: 12px; overflow-x: auto; padding-bottom: 4px; }
    .hero-thumb { width: 90px; height: 70px; object-fit: cover; border-radius: 8px; cursor: pointer; border: 3px solid transparent; opacity: 0.7; transition: all 0.2s; flex-shrink: 0; }
    .hero-thumb:hover { opacity: 1; }
    .hero-thumb.active { opacity: 1; border-color: #3498db; }

    /* --- MOBILE POLISH FOR DETAILS PAGE --- */
    @media (max-width: 767px) {
        .hero-main { height: 240px; }
        .hero-thumb { width: 70px; height: 55px; }
        .house-info-grid { grid-template-columns: 1fr !important; }
        .wa-btn-large { padding: 15px !important; font-size: 1.1em !important; }
    }
    }
</style>

<div style="max-width:800px; margin:0 auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,.1);">
    <a href="search.php" style="display:inline-block; margin-bottom:20px; color:#3498db; text-decoration:none;">← Back to Search</a>
    
    <h1 style="color:#2c3e50; margin-top:0; text-transform: capitalize;"><?= htmlspecialchars($house['title']) ?></h1>
    <p style="color:#27ae60; font-weight:bold; font-size:1.5em; margin:10px 0;">Ksh <?= number_format($house['price']) ?> / month</p>

    <?php if (count($photos) > 0): ?>
        <div class="hero-gallery">
            <img id="mainPhoto" class="hero-main" src="uploads/<?= htmlspecialchars($photos[0]) ?>" alt="House Photo">
            <?php if (count($photos) > 1): ?>
                <div class="hero-thumbs">
                    <?php foreach ($photos as $i => $img): ?>
                        <img class="hero-thumb <?= $i === 0 ? 'active' : '' ?>" src="uploads/<?= htmlspecialchars($img) ?>" alt="Thumb" onclick="swapPhoto(this)">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div style="background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%); height:250px; display:flex; flex-direction:column; align-items:center; justify-content:center; border-radius:12px; margin-bottom:25px; color:#888;">
            <span style="font-size: 3em; margin-bottom: 10px;">🏠</span>
            <span>No photo available</span>
        </div>
    <?php endif; ?>    
    <!-- The class="house-info-grid" is already here! -->
    <div class="house-info-grid" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin:20px 0;">
        <div style="background:#f9f9f9; padding:12px; border-radius:6px; border-left:4px solid #3498db;"><strong style="display:block; color:#555; font-size:.85em;">🏘️ Area</strong><?= htmlspecialchars($house['area']) ?></div>
        <div style="background:#f9f9f9; padding:12px; border-radius:6px; border-left:4px solid #3498db;"><strong style="display:block; color:#555; font-size:.85em;">🚪 Nearest Gate</strong><?= $house['nearest_gate'] ?></div>
        <div style="background:#f9f9f9; padding:12px; border-radius:6px; border-left:4px solid #3498db;"><strong style="display:block; color:#555; font-size:.85em;">🚶 Distance</strong><?= htmlspecialchars($house['distance_to_campus']) ?></div>
        <div style="background:#f9f9f9; padding:12px; border-radius:6px; border-left:4px solid #3498db;"><strong style="display:block; color:#555; font-size:.85em;">🛏️ Room Type</strong><?= $house['room_type'] ?></div>
        <div style="background:#f9f9f9; padding:12px; border-radius:6px; border-left:4px solid #3498db;"><strong style="display:block; color:#555; font-size:.85em;">👥 Occupancy</strong><?= $house['occupancy'] ?></div>
        <div style="background:#f9f9f9; padding:12px; border-radius:6px; border-left:4px solid #3498db;"><strong style="display:block; color:#555; font-size:.85em;">💧 Water</strong><?= $house['water_payment'] ?></div>
    </div>

    <h3>Description</h3>
    <p style="line-height:1.6; color:#333;"><?= nl2br(htmlspecialchars($house['description'] ?: 'No detailed description provided.')) ?></p>

    <!-- The class="wa-btn-large" is already here! -->
    <a class="wa-btn-large" href="<?= $wa_link ?>" target="_blank" style="display:block; width:100%; text-align:center; background:#25D366; color:#fff; text-decoration:none; padding:18px; border-radius:8px; font-size:1.2em; font-weight:bold; margin-top:20px; box-shadow:0 4px 6px rgba(0,0,0,.1);">
        💬 Chat with Caretaker on WhatsApp
    </a>
</div>
<script>
function swapPhoto(el) {
    document.getElementById('mainPhoto').src = el.src;
    document.querySelectorAll('.hero-thumb').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}
</script>

<?php include 'footer.php'; ?>
