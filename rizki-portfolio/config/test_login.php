<?php
require_once 'config/database.php';
$conn = getConnection();

$result = $conn->query("SELECT * FROM users");
echo "<pre>";
print_r($result->fetch_assoc());
echo "</pre>";
?>