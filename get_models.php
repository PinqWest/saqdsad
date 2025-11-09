<?php
require_once 'boot.php';

header('Content-Type: application/json');

if (!isset($_GET['brand_id'])) {
    echo json_encode([]);
    exit;
}

$brandId = (int)$_GET['brand_id'];
$models = pdo()->prepare("SELECT * FROM models WHERE brand_id = ? ORDER BY name");
$models->execute([$brandId]);

echo json_encode($models->fetchAll(PDO::FETCH_ASSOC));