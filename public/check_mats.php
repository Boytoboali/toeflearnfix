<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=toeflearn;port=3306', 'root', '');
$stmt = $pdo->query("SELECT m.id, m.title, m.question_material_id, q.group_code FROM learning_materials m LEFT JOIN question_groups q ON m.question_group_id = q.id");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($rows);
