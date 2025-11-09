<?php
require_once 'boot.php';

header('Content-Type: application/json');

if (!isset($_GET['year_id'])) {
    echo json_encode([]);
    exit;
}

$yearId = (int)$_GET['year_id'];
$engines = pdo()->prepare("SELECT * FROM engines WHERE year_id = ? ORDER BY name");
$engines->execute([$yearId]);

echo json_encode($engines->fetchAll(PDO::FETCH_ASSOC));