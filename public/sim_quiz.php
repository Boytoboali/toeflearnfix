<?php
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require rtrim($paths->systemDirectory, '\\/ ') . '/bootstrap.php';
$db = \Config\Database::connect();

$materialId = 94;
$material = $db->table('learning_materials lm')
    ->select('lm.id, lm.title, lm.description, lm.question_material_id, lm.question_group_id')
    ->where('lm.id', $materialId)
    ->get()->getRowArray();

$questionMaterialId = (int) ($material['question_material_id'] ?? 0);
$questionGroup = $db->table('question_groups')->where('id', (int) $material['question_group_id'])->get()->getRowArray();

$questionBuilder = $db->table('question_bank')->where('is_active', 1);

if ($questionGroup['group_type'] === 'listening' && $questionGroup['group_code'] === 'SC') {
    $questionBuilder = $questionBuilder->where('material_id', $questionMaterialId);
}
$quizQuestions = $questionBuilder->get()->getResultArray();
echo "Count: " . count($quizQuestions) . "\n";
