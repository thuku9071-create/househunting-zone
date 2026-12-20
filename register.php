<?php
require_once __DIR__ . "/db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['full_name'];
    $phone = $_POST['phone_number'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Check if phone number is already taken
    $check = $conn->prepare("SELECT id FROM users WHERE phone_number = ?");
    $check->bind_param("s", $phone);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "<p style='color:red; text-align:center;'>❌ That phone number is already registered!</p>";
    } else {
        // Hash the password for security
        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
        $email = $phone . '@dekut.ac.ke'; // Auto-generate a dummy email

        // Insert the new user
        $stmt = $conn->prepare("INSERT INTO users (full_name, phone_number, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $phone, $email, $hashed_pass, $role);

        if ($stmt->execute()) {
            $message = "<p style='color:green; text-align:center; font-weight:bold;'>✅ Account created! <a href='login.php'>Click here to Login</a></p>";
        } else {
            $message = "<p style='color:red; text-align:center;'>Error: " . $conn->error . "</p>";
        }
        $stmt->close();
    }
    $check->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - HouseHunting Zone</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0;">

<div style="background:#fff; padding:40px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,.1); width:100%; max-width:400px;">
    <h2 style="text-align:center; color:#2c3e50;">🏠 Create Account</h2>
    <?= $message ?>
    
    <form method="POST">
        <label style="display:block; margin-top:15px; font-weight:bold;">Full Name</label>
        <input type="text" name="full_name" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box;">

        <label style="display:block; margin-top:15px; font-weight:bold;">Phone Number</label>
        <input type="text" name="phone_number" placeholder="e.g. 0712345678" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box;">

        <label style="display:block; margin-top:15px; font-weight:bold;">Password</label>
        <input type="password" name="password" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box;">

        <label style="display:block; margin-top:15px; font-weight:bold;">I am a:</label>
        <select name="role" required style="width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box;">
            <option value="student">Student (Looking for a house)</option>
            <option value="landlord">Landlord (Listing a house)</option>
        </select>

        <button type="submit" style="width:100%; background:#3498db; color:#fff; padding:12px; border:none; border-radius:6px; font-size:1.1em; margin-top:20px; cursor:pointer;">Register</button>
    </form>
    
    <p style="text-align:center; margin-top:20px;">Already have an account? <a href="login.php">Login here</a></p>
</div>

</body>
</html>