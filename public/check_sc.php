<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=toeflearn;port=3306', 'root', '');
// Find the material for Short Conversation
$stmt = $pdo->query("SELECT m.id, m.title, m.question_material_id, m.question_group_id, g.group_code FROM learning_materials m JOIN question_groups g ON m.question_group_id = g.id WHERE g.group_code = 'SC'");
$mats = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($mats);

if (!empty($mats)) {
    $mat = $mats[0];
    $stmt = $pdo->prepare("SELECT id, question_text, material_id, group_id FROM question_bank WHERE material_id = ?");
    $stmt->execute([$mat['question_material_id']]);
    $qs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "\nQuestions for material_id " . $mat['question_material_id'] . ":\n";
    print_r($qs);
}
