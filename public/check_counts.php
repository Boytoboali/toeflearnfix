<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=toeflearn;port=3306', 'root', '');
$stmt = $pdo->query("SELECT material_id, COUNT(*) as c FROM question_bank GROUP BY material_id");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($rows);
