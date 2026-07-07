<?php
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
$pdo = new PDO('mysql:host=127.0.0.1;dbname=toeflearn;port=3306', 'root', '');
$stmt = $pdo->query('SELECT * FROM assessment_attempts ORDER BY id DESC LIMIT 5');
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require rtrim($paths->systemDirectory, '\\/ ') . '/bootstrap.php';
$db = \Config\Database::connect();
$q = $db->table('question_bank')->where('material_id', 28)->get()->getResultArray();
echo count($q) . " questions fetched.\n";
foreach($q as $row) {
    echo $row['id'] . "\n";
}
