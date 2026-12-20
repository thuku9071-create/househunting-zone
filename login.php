<?php
session_start();
require_once __DIR__ . "/db.php";
if ($conn->connect_error) { die("Connection failed"); }

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = $_POST['phone'];
    $pass = $_POST['password'];

    // 1. PREPARE the statement (The ? is a placeholder)
    $sql = "SELECT id, full_name, role, password FROM users WHERE phone_number = ? AND role = 'landlord'";
        // 1. Prepare the query (Order matters here: id, name, role, password)
    $stmt = $conn->prepare("SELECT id, full_name, role, password FROM users WHERE phone_number = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $stmt->store_result();

    // 2. Check if user exists
    if ($stmt->num_rows === 1) {
        // 3. Bind results in the EXACT same order as the SELECT query above
        $stmt->bind_result($db_id, $db_name, $db_role, $db_password);
        $stmt->fetch();
        
        // 4. Check if the typed password matches the secure hash
        if (password_verify($pass, $db_password)) {
            $_SESSION['user_id'] = $db_id;
            $_SESSION['user_name'] = $db_name;
            $_SESSION['role'] = $db_role;
            
            // 5. Send them to the right page
            if ($db_role == 'landlord') {
                header("Location: dashboard.php");
            } else {
                header("Location: search.php");
            }
            exit();
            
        } else {
            $error = "Invalid phone number or password.";
        }
    } else {
        $error = "Invalid phone number or password.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Landlord Login - HouseHunting Zone</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
        .login-box { background:#fff; padding:40px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,.1); width:300px; }
        h2 { text-align:center; color:#2c3e50; }
        input { width:100%; padding:10px; margin:10px 0; border:1px solid #ccc; border-radius:6px; box-sizing:border-box; }
        button { width:100%; background:#3498db; color:#fff; padding:12px; border:none; border-radius:6px; cursor:pointer; font-size:1em; }
        button:hover { background:#2980b9; }
        .error { color:red; text-align:center; font-size:.9em; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>🔒 Student/Landlord Login</h2>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="phone" placeholder="Phone Number (e.g., 0712345678)" required>
   <div style="display: flex; gap: 10px;">
       <input type="password" name="password" id="passInput" placeholder="Password" required style="flex: 1;">
       <button type="button" onclick="togglePass()" style="width: auto; background: #eee; color: #333; padding: 10px;">👁️ Show</button>
   </div>
            <button type="submit">Log In</button>
        </form>
        <p style="text-align:center; font-size:.8em; color:#888; margin-top:15px;">
            <a href="search.php" style="color:#3498db;">← Back to Student Search</a>
        </p>
                <p style="text-align:center; font-size:0.8em; margin-top:10px;">
            Don't have an account? <a href="register.php" style="color:#27ae60; font-weight:bold;">Register here</a>
        </p>
    </div>
   <script>
   function togglePass() {
       var x = document.getElementById("passInput");
       if (x.type === "password") {
           x.type = "text";
       } else {
           x.type = "password";
       }
   }
   </script>
</body>
</html>
