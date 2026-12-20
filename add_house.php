<?php
session_start();
// SECURITY: If not logged in, kick them to the login page
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
require_once __DIR__ . "/db.php";
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // We don't need real_escape_string anymore! Prepared statements handle it.
    $l_name = $_POST['l_name'];
    $l_phone = $_POST['l_phone'];
    $title = $_POST['title'];
    $location = $_POST['location'];
    $area = $_POST['area'];
    $gate = $_POST['gate'];
    $price = intval($_POST['price']);
    $room = $_POST['room'];
    $occupancy = $_POST['occupancy'];
    $water = $_POST['water'];
    $elec = $_POST['elec'];
    $dist = $_POST['dist'];
    $desc = $_POST['desc'];
       $wifi = isset($_POST['has_wifi']) ? 1 : 0;

    $landlord_id = 0;

   // Use the ID of the logged-in user. No more auto-creating accounts!
   $landlord_id = $_SESSION['user_id'];
    // 2. If not, create user (Securely)
    if ($landlord_id == 0) {
        $hashed_pass = password_hash('password123', PASSWORD_DEFAULT);
        $email = $l_phone . '@dekut.ac.ke';
        $stmt = $conn->prepare("INSERT INTO users (full_name, phone_number, email, password, role) VALUES (?, ?, ?, ?, 'landlord')");
        $stmt->bind_param("ssss", $l_name, $l_phone, $email, $hashed_pass);
        $stmt->execute();
        $landlord_id = $conn->insert_id;
        $stmt->close();
    }

    // 3. Insert House (Securely)
       $sql = "INSERT INTO houses (landlord_id, title, location, area, nearest_gate, price, room_type, occupancy, water_payment, electricity_payment, distance_to_campus, description, has_wifi, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Vacant')";
    $stmt = $conn->prepare($sql);
    // i=int, s=string. 
       $stmt->bind_param("issssissssssi", $landlord_id, $title, $location, $area, $gate, $price, $room, $occupancy, $water, $elec, $dist, $desc, $wifi);

    if ($stmt->execute()) {
        $new_house_id = $conn->insert_id;
        $stmt->close();

        // Photo upload loop
        if (isset($_FILES['photos']['name'][0]) && $_FILES['photos']['name'][0] !== '') {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $file_count = count($_FILES['photos']['name']);
            
            // Prepare photo insert once for efficiency
            $stmt_photo = $conn->prepare("INSERT INTO house_photos (house_id, photo_url) VALUES (?, ?)");

            for ($i = 0; $i < $file_count; $i++) {
                if ($_FILES['photos']['error'][$i] === 0) {
                    $filename = $_FILES['photos']['name'][$i];
                    $filetype = pathinfo($filename, PATHINFO_EXTENSION);
                    if (in_array(strtolower($filetype), $allowed)) {
                        $new_filename = uniqid('house_', true) . '.' . $filetype;
                        $upload_path = '/var/www/html/househunting/uploads/' . $new_filename;
                        if (move_uploaded_file($_FILES['photos']['tmp_name'][$i], $upload_path)) {
                            $stmt_photo->bind_param("is", $new_house_id, $new_filename);
                            $stmt_photo->execute();
                        }
                    }
                }
            }
            $stmt_photo->close();
        }
        $message = "<p style='color:green; font-weight:bold; text-align:center;'>✅ Success! House added. <a href='search.php'>View it</a></p>";
    } else {
        $message = "<p style='color:red;'>Error: " . $conn->error . "</p>";
        $stmt->close();
    }
}
include 'header.php';
?>

<div style="max-width:600px; margin:0 auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,.1);">
    <h1 style="text-align:center; color:#2c3e50;">🏠 List a New House</h1>
    <?= $message ?>
   <style>
       input, select, textarea {
           padding: 15px !important; 
           font-size: 1.1em !important;
       }
   </style>
    <form method="POST" enctype="multipart/form-data">
        <h3 style="color:#3498db; border-bottom:1px solid #eee; padding-bottom:10px;">Landlord Details</h3>
        <label style="display:block; margin-top:15px; font-weight:bold;">Full Name</label><input type="text" name="l_name" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px;">
        <label style="display:block; margin-top:15px; font-weight:bold;">Phone Number</label><input type="text" name="l_phone" placeholder="e.g. +254 712 345 678" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px;">      <h3 style="color:#3498db; border-bottom:1px solid #eee; padding-bottom:10px; margin-top:25px;">House Details</h3>
        <label style="display:block; margin-top:15px; font-weight:bold;">Title</label><input type="text" name="title" placeholder="e.g.  Greenview Hostels" required
        <label style="display:block; margin-top:15px; font-weight:bold;">Specific Location</label><input type="text" name="location" placeholder="e.g. 200m past Boma Stage, near OLA Petrol Station" required
        <label style="display:block; margin-top:15px; font-weight:bold;">Area</label>   <input type="text" name="area" list="area_suggestions" required placeholder="e.g. Kahawa, Boma, Nyeri View, Embassy" style="width:100%; padding:15px !important; font-size: 1.1em !important; margin-top:5px; border:1px solid #ccc; border-radius:6px;">
        <datalist id="area_suggestions"><option value="Kahawa"><option value="Nyeri View"><option value="Boma"><option value="Embassy"><option value="Nyaribo"><option value="King'ong'o"></datalist>

        <label style="display:block; margin-top:15px; font-weight:bold;">Nearest Gate</label>
        <select name="gate" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px;"><option value="Gate A">Gate A</option><option value="Gate B">Gate B</option><option value="Gate C">Gate C</option><option value="Other">Other</option></select>

        <label style="display:block; margin-top:15px; font-weight:bold;">Price (Ksh)</label><input type="number" name="price" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px;">
        
        <label style="display:block; margin-top:15px; font-weight:bold;">Room Type</label>
        <select name="room" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px;"><option value="Bedsitter">Bedsitter</option><option value="Single Room">Single Room</option><option value="Self-contained">Self-contained</option><option value="1 Bedroom">1 Bedroom</option></select>

        <!-- THIS IS THE NEW OCCUPANCY DROPDOWN -->
        <label style="display:block; margin-top:15px; font-weight:bold;">Occupancy</label>
        <select name="occupancy" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px;">
            <option value="1 person">1 Person</option>
            <option value="2 people">2 People</option>
        </select>

        <div style="margin: 15px 0;">
            <label style="cursor:pointer; font-weight:bold; display:block;">
                <input type="checkbox" name="has_wifi" value="1" style="width:auto !important; margin-right:10px;"> 
                📶 Wi-Fi Included in Rent
            </label>
        </div>
        <label style="display:block; margin-top:15px; font-weight:bold;">Water</label>
        <select name="water" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px;"><option value="Included in Rent">Included</option><option value="Paid Separately">Paid Separately</option></select>
        <label style="display:block; margin-top:15px; font-weight:bold;">Electricity</label>
        <select name="elec" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px;"><option value="Included in Rent">Included</option><option value="Paid Separately">Paid Separately</option></select>

        <label style="display:block; margin-top:15px; font-weight:bold;">Distance to Campus</label><input type="text" name="dist" placeholder="e.g. 5 mins walk" required
        <label style="display:block; margin-top:15px; font-weight:bold;">Description</label><textarea name="desc" rows="4" style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px;"></textarea>

        <label style="display:block; margin-top:15px; font-weight:bold;">Upload Photos (Hold Ctrl to select multiple)</label><input type="file" name="photos[]" accept="image/*" multiple style="margin-top:5px;">

        <button type="submit" style="width:100%; background:#27ae60; color:#fff; padding:15px; border:none; border-radius:6px; font-size:1.1em; margin-top:20px; cursor:pointer;">Add House to Database</button>
    </form>
</div>
<?php include 'footer.php'; ?>
