<?php
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require rtrim($paths->systemDirectory, '\\/ ') . '/bootstrap.php';
$db = \Config\Database::connect();
$questionBuilder = $db->table('question_bank')->where('is_active', 1)->where('material_id', 28);
$quizQuestions = $questionBuilder->orderBy('RAND()')->get()->getResultArray();
echo "Count: " . count($quizQuestions) . "\n";
foreach($quizQuestions as $q) {
    echo $q['id'] . "\n";
}
