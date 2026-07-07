<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=toeflearn;port=3306', 'root', '');
$stmt = $pdo->query("SELECT * FROM question_groups WHERE group_code = 'SC'");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($rows);
