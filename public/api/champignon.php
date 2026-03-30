<?php
$db = __DIR__ . "/../../database/db.sqlite";
$pdo = new PDO("sqlite:" . $db);
$stmt = $pdo->prepare("SELECT * FROM champignon");
$stmt->execute();
$champignons = $stmt->fetchAll(PDO::FETCH_ASSOC);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
echo json_encode($champignons);