<?php
header('Content-Type: application/json');

// Data dummy untuk test
echo json_encode([
    'success' => true, 
    'message' => 'Test berhasil!'
]);
exit();
?>