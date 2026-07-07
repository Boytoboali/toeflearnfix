<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=toeflearn;port=3306', 'root', '');
$stmt = $pdo->query("SELECT q.id, q.question_text, a.audio_file FROM question_bank q LEFT JOIN listening_question_audio a ON q.id = a.question_id WHERE q.material_id = 28");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($rows);
