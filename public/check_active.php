<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=toeflearn;port=3306', 'root', '');
$stmt = $pdo->query("SELECT id, is_active FROM question_bank WHERE material_id = 28");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Total: " . count($rows) . "\n";
print_r($rows);
