<?php
require_once 'boot.php';

header('Content-Type: application/json');

if (!isset($_GET['model_id'])) {
    echo json_encode([]);
    exit;
}

$modelId = (int)$_GET['model_id'];
$years = pdo()->prepare("SELECT * FROM years WHERE model_id = ? ORDER BY year DESC");
$years->execute([$modelId]);

echo json_encode($years->fetchAll(PDO::FETCH_ASSOC));