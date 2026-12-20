<?php
$conn = new mysqli("sql300.infinityfree.com", "if0_43571970", "dmBTuKe20lu", "if0_43571970_househunting");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
