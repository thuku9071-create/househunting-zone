   <?php
   $servername = "localhost";
   $username = "houseuser";
   $password = "password123";
   $dbname = "househunting_zone";

require_once __DIR__ . "/db.php";
   if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
   ?>

   <!DOCTYPE html>
   <html>
   <head>
       <title>HouseHunting Zone</title>
       <style>
           body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
           h1 { text-align: center; color: #333; }
           .house-card { 
               background: white; border: 1px solid #ddd; border-radius: 8px; 
               padding: 20px; margin: 15px auto; max-width: 600px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
           }
           .house-title { color: #2c3e50; margin-top: 0; }
           .price { color: #27ae60; font-weight: bold; font-size: 1.2em; }
           .details { color: #555; }
           .badge { background: #3498db; color: white; padding: 3px 8px; border-radius: 4px; font-size: 0.8em; }
       </style>
   </head>
   <body>

   <h1>🏠 HouseHunting Zone</h1>

   <?php
   $sql = "SELECT * FROM houses WHERE status = 'Vacant' ORDER BY created_at DESC";
   $result = $conn->query($sql);

   if ($result->num_rows > 0) {
       while($row = $result->fetch_assoc()) {
           echo "<div class='house-card'>";
           echo "<h2 class='house-title'>" . $row["title"] . " <span class='badge'>" . $row["room_type"] . "</span></h2>";
           echo "<p class='price'>Ksh " . number_format($row["price"]) . " / month</p>";
           echo "<p class='details'>📍 " . $row["location"] . "</p>";
        echo "<p class='details'>🚪 Nearest Gate: " . $row["nearest_gate"] . "</p>";
           echo "<p class='details'>🏘️ Area: " . $row["area"] . "</p>";
           echo "<p class='details'>🚶 " . $row["distance_to_campus"] . "</p>";
           echo "<p class='details'>💧 Water: " . $row["water_payment"] . " | ⚡ Electricity: " . $row["electricity_payment"] . "</p>";
           echo "</div>";
       }
   } else {
       echo "<p style='text-align:center;'>No vacant houses found right now.</p>";
   }
   $conn->close();
   ?>

   </body>
   </html>
