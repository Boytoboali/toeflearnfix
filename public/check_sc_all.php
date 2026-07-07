<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=toeflearn;port=3306', 'root', '');
$stmt = $pdo->query("SELECT id, question_text, material_id, group_id FROM question_bank WHERE group_id = 7");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "Total SC questions (group_id=7): " . count($rows) . "\n";
foreach ($rows as $row) {
    echo "ID: {$row['id']}, Material: {$row['material_id']}, Text: {$row['question_text']}\n";
}
