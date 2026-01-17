<?php
require_once '../app/core/Database.php';

$db = Database::getInstance();
$stmt = $db->query("SELECT COUNT(*) FROM students");
echo "Kết nối OK – Số sinh viên: " . $stmt->fetchColumn();
