<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=toeflearn;port=3306', 'root', '');
$stmt = $pdo->query("SHOW CREATE TABLE question_bank");
print_r($stmt->fetch(PDO::FETCH_ASSOC));
