<?php
session_start();
require_once __DIR__ . "/db.php";
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$gate      = $_GET['gate']      ?? 'All';
$area      = $_GET['area']      ?? 'All';
$room      = $_GET['room']      ?? 'All';
$occupancy = $_GET['occupancy'] ?? 'All';
$maxp      = intval($_GET['maxprice'] ?? 0);

$valid_gates = ['All','Gate A','Gate B','Gate C','Other'];
if (!in_array($gate, $valid_gates)) $gate = 'All';
$valid_areas = ['All','Kahawa','Nyeri View','Boma','Embassy','Nyaribo',"King'ong'o",'Other'];
if (!in_array($area, $valid_areas)) $area = 'All';
$valid_rooms = ['All','Bedsitter','Single Room','Self-contained','1 Bedroom'];
if (!in_array($room, $valid_rooms)) $room = 'All';
$valid_occupancies = ['All','1 person','2 people'];
if (!in_array($occupancy, $valid_occupancies)) $occupancy = 'All';

$where = ["status = 'Vacant'"];
if ($gate != 'All') $where[] = "nearest_gate = '" . $conn->real_escape_string($gate) . "'";
if ($area != 'All') $where[] = "area = '" . $conn->real_escape_string($area) . "'";
if ($room != 'All') $where[] = "room_type = '" . $conn->real_escape_string($room) . "'";
if ($occupancy != 'All') $where[] = "occupancy = '" . $conn->real_escape_string($occupancy) . "'";
if ($maxp > 0)      $where[] = "price <= " . $maxp;

    // --- PAGINATION MATH ---
    $items_per_page = 6; // Show 6 houses per page
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $items_per_page;

    // 1. Count total houses for the buttons
    $count_sql = "SELECT COUNT(*) as total FROM houses JOIN users ON houses.landlord_id = users.id WHERE " . implode(' AND ', $where);
    $count_result = $conn->query($count_sql);
    $total_rows = $count_result->fetch_assoc()['total'];
    $total_pages = ceil($total_rows / $items_per_page);

    // 2. Get only the houses for THIS page
    $sql = "SELECT houses.*, users.phone_number, users.full_name, (SELECT photo_url FROM house_photos WHERE house_id = houses.id LIMIT 1) as thumbnail FROM houses JOIN users ON houses.landlord_id = users.id WHERE " . implode(' AND ', $where);
    $sql .= " ORDER BY houses.id DESC LIMIT $items_per_page OFFSET $offset";
    $result = $conn->query($sql);
    $count = $total_rows; // Keep the "Showing X houses" text accurate
function sel($v, $cur) { return $v == $cur ? 'selected' : ''; }

include 'header.php'; 
?>

<style>
    .house-card {
        display: flex !important;
        flex-direction: column !important;
        height: 100% !important;
        background: #ffffff !important;
        border: 1px solid #e0e0e0 !important;
        border-radius: 8px !important;
        padding: 20px !important;
        box-sizing: border-box !important;
    }
  .filter-bar { background:#fff; max-width:800px; margin:0 auto 25px auto; padding:18px; padding-right: 15px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,.08); display:flex; flex-wrap:wrap; gap:12px; align-items:end; }
  .filter-bar label { font-size:.8em; color:#666; display:block; margin-bottom:4px; }
  .filter-bar select { padding:8px; border:1px solid #ccc; border-radius:6px; }
  .filter-bar button { background:#27ae60; color:#fff; border:none; padding:10px 18px; border-radius:6px; cursor:pointer; }
  .filter-bar a.clear { color:#c0392b; text-decoration:none; font-size:.9em; padding:10px; }
  
  .house-grid { display: grid; grid-template-columns: 1fr; gap: 20px; max-width: 1100px; margin: 0 auto; }
  @media (min-width: 768px) { .house-grid { grid-template-columns: 1fr 1fr; } }
  
echo "<h2 class='house-title'><a href='details.php?id=" . $row['id'] . "'>" . htmlspecialchars($row['title']) . "</a> " . $new_badge . "<span class='badge'>" . $row['room_type'] . "</span></h2>";
    echo "<p style='color:#27ae60; font-weight:bold; font-size:1.2em; margin: 10px 0;'>Ksh " . number_format($row['price']) . " / month</p>";  
.house-title a { color:#2c3e50; text-decoration:none; text-transform: capitalize; }
  .price { color:#27ae60; font-weight:bold; font-size:1.2em; }
  .details { color:#555; margin:4px 0; }
  .badge { background:#3498db; color:#fff; padding:3px 8px; border-radius:4px; font-size:.8em; white-space: nowrap; }
   .badge-new { background:#e67e22; color:#fff; }
  .count { text-align:center; color:#555; max-width:700px; margin:0 auto 10px auto; }
  .wa-btn { text-decoration:none; background:#25D366; color:#fff; padding:10px 20px; border-radius:20px; font-weight:bold; display:inline-block; box-shadow:0 2px 5px rgba(0,0,0,.1); }

  @media (max-width: 767px) {
    .filter-bar { display: grid !important; grid-template-columns: 1fr 1fr; gap: 10px; padding: 15px !important; }
    .filter-bar button, .filter-bar a.clear { grid-column: span 2; text-align: center; padding: 12px !important; font-size: 1.1em; }
    .filter-bar select { width: 100%; padding: 12px !important; font-size: 1em; }
.house-card { padding: 15px !important; display: flex !important; flex-direction: column !important; height: 100% !important; background: #fff; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box !important; }
  }
</style>

<h1 style="text-align:center; color:#2c3e50;">🏠 HouseHunting Zone</h1>

<form method="GET" class="filter-bar">
  <div><label>Nearest Gate</label>
    <select name="gate">
      <option value="All" <?= sel('All',$gate) ?>>All Gates</option>
      <option value="Gate A" <?= sel('Gate A',$gate) ?>>Gate A</option>
      <option value="Gate B" <?= sel('Gate B',$gate) ?>>Gate B</option>
      <option value="Gate C" <?= sel('Gate C',$gate) ?>>Gate C</option>
    </select>
  </div>
  <div><label>Area</label>
    <select name="area">
      <option value="All" <?= sel('All',$area) ?>>All Areas</option>
      <option value="Kahawa" <?= sel('Kahawa',$area) ?>>Kahawa</option>
      <option value="Nyeri View" <?= sel('Nyeri View',$area) ?>>Nyeri View</option>
      <option value="Boma" <?= sel('Boma',$area) ?>>Boma</option>
      <option value="Embassy" <?= sel('Embassy',$area) ?>>Embassy</option>
      <option value="Nyaribo" <?= sel('Nyaribo',$area) ?>>Nyaribo</option>
      <option value="King'ong'o" <?= sel("King'ong'o",$area) ?>>King'ong'o</option>
    </select>
  </div>
  <div><label>Room Type</label>
    <select name="room">
      <option value="All" <?= sel('All',$room) ?>>All Types</option>
      <option value="Bedsitter" <?= sel('Bedsitter',$room) ?>>Bedsitter</option>
      <option value="Single Room" <?= sel('Single Room',$room) ?>>Single Room</option>
      <option value="Self-contained" <?= sel('Self-contained',$room) ?>>Self-contained</option>
    </select>
  </div>
  <div><label>Occupancy</label>
    <select name="occupancy">
      <option value="All" <?= sel('All',$occupancy) ?>>Any</option>
      <option value="1 person" <?= sel('1 person',$occupancy) ?>>1 Person</option>
      <option value="2 people" <?= sel('2 people',$occupancy) ?>>2 People</option>
    </select>
  </div>
  <div><label>Max Budget (Ksh)</label>
    <select name="maxprice">
      <option value="0" <?= $maxp==0?'selected':'' ?>>Any</option>
      <option value="3000" <?= $maxp==3000?'selected':'' ?>>3,000</option>
      <option value="4000" <?= $maxp==4000?'selected':'' ?>>4,000</option>
      <option value="5000" <?= $maxp==5000?'selected':'' ?>>5,000</option>
      <option value="6000" <?= $maxp==6000?'selected':'' ?>>6,000</option>
    </select>
  </div>
  <button type="submit">🔍 Filter</button>
  <a class="clear" href="search.php">Clear</a>
</form>

<p class="count">Showing <strong><?= $count ?></strong> house<?= $count==1?'':'s' ?> matching your search.</p>

<?php
if ($count > 0) {
  echo "<div class='house-grid'>";
  while ($row = $result->fetch_assoc()) {
// Check if this house is favorited
$is_fav = false;
if (isset($_SESSION['user_id'])) {
    $fav_check = $conn->query("SELECT id FROM favorites WHERE user_id = " . intval($_SESSION['user_id']) . " AND house_id = " . $row['id']);
    if ($fav_check->num_rows > 0) $is_fav = true;
}
$heart = $is_fav ? '❤️' : '🤍';
$heart_link = isset($_SESSION['user_id']) ? "toggle_favorite.php?id=" . $row['id'] : "login.php";
    $phone = $row['phone_number'];
    $clean_phone = str_replace(['+', ' ', '-'], '', $phone);
    $wa_phone = (strpos($clean_phone, '0') === 0) ? '254' . substr($clean_phone, 1) : $clean_phone;
    $message = urlencode("Hello " . $row['full_name'] . ", I saw your listing for '" . $row['title'] . "' on HouseHunting Zone. Is it still available?");
    $wa_link = "https://wa.me/" . $wa_phone . "?text=" . $message;

    echo "<div class='house-card'>";
    
    if (!empty($row['thumbnail'])) {
        echo "<img src='uploads/" . htmlspecialchars($row['thumbnail']) . "' style='width:100%; height:200px; object-fit:cover; border-radius:6px 6px 0 0; margin-bottom:10px;'>";
    } else {
        echo "<div style='width:100%; height:180px; background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%); display:flex; flex-direction:column; align-items:center; justify-content:center; border-radius:6px 6px 0 0; margin-bottom:10px; color:#888;'>";
        echo "<span style='font-size: 2.5em; margin-bottom: 5px;'>🏠</span>";
        echo "<span style='font-size: 0.9em;'>No photo available</span>";
        echo "</div>";
    }

$is_new = (isset($row['created_at']) && strtotime($row['created_at']) > strtotime('-7 days'));
$new_badge = $is_new ? "<span class='badge badge-new'>🔥 NEW</span> " : "";
   echo "<h2 class='house-title'><a href='" . $heart_link . "' style='float:right; text-decoration:none; font-size:1.2em;'>" . $heart . "</a><a href='details.php?id=" . $row['id'] . "'>" . htmlspecialchars($row['title']) . "</a> " . $new_badge . "<span class='badge'>" . $row['room_type'] . "</span></h2>";
echo "<p style='color:#27ae60; font-weight:bold; font-size:1.2em; margin: 10px 0;'>Ksh " . number_format($row['price']) . " / month</p>";    
echo "<p class='details' style='text-transform: capitalize;'>📍 " . htmlspecialchars($row['location']) . "</p>";
    echo "<p class='details'>🏘️ Area: " . htmlspecialchars($row['area']) . "</p>";
    echo "<p class='details'>🚪 Nearest Gate: " . $row['nearest_gate'] . "</p>";
    echo "<p class='details'>🚶 " . htmlspecialchars($row['distance_to_campus']) . "</p>";
    echo "<p class='details'>👥 Occupancy: " . $row['occupancy'] . "</p>";
    echo "<p class='details'>💧 Water: " . $row['water_payment'] . " | ⚡ Electricity: " . $row['electricity_payment'] . "</p>";
      if (!empty($row['has_wifi'])) {
    echo "<p class='details' style='color:#27ae60; font-weight:bold;'>📶 Wi-Fi: Included in rent</p>";
}
    
    echo "<div style='text-align:center; margin-top:auto; border-top:1px solid #eee; padding-top:15px;'>";
    echo "<div class='wa-container'><a class='wa-btn' href='" . $wa_link . "' target='_blank'>💬 Chat on WhatsApp</a><span class='wa-tooltip'>⚠️ SAFETY FIRST:<br>Visit the house in person before sending any money!</span></div>";
echo "</div>";
echo "</div>";
}
echo "</div>";
} else {
  echo "<p style='text-align:center;color:#888;'>😕 No houses match those filters. Try widening your search.</p>";
}
$conn->close();
?>
    <!-- PAGINATION BUTTONS -->
    <?php if ($total_pages > 1): ?>
        <div style="text-align:center; margin: 30px 0;">
            <?php 
            $get_params = $_GET; // Keep current filters (gate, area, etc.)
            for ($i = 1; $i <= $total_pages; $i++): 
                $get_params['page'] = $i;
                $url = "search.php?" . http_build_query($get_params);
                $style = ($i == $page) ? "background:#3498db; color:#fff; border-color:#3498db;" : "background:#fff; color:#333;";
            ?>
                <a href="<?= $url ?>" style="display:inline-block; padding:8px 16px; margin:0 4px; text-decoration:none; border:1px solid #ddd; border-radius:4px; <?= $style ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
<?php include 'footer.php'; ?>
