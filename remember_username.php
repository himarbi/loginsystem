<?php
header("Content-Type: application/json; charset=UTF-8");

$username = $_COOKIE["remembered_username"] ?? "";

echo json_encode([
    "username" => $username
]);
?>
