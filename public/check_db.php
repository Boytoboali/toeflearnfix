<?php
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require rtrim($paths->systemDirectory, '\\/ ') . '/bootstrap.php';
$db = \Config\Database::connect();
$res = $db->query("SELECT id, question_text, material_id FROM question_bank WHERE material_id IS NOT NULL LIMIT 20")->getResultArray();
print_r($res);
