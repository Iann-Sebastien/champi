<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if (isset($_GET['table'])) {
    $table = $_GET['table'];
    $db = __DIR__ . "/../../database/db.sqlite";
    $pdo = new PDO("sqlite:" . $db);
    $data = [];
    $sql = [];
    $sql[] = "SELECT *";
    $sql[] = "FROM {$table}";
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql[] = "WHERE id=?";
        $data[] = $id;
    }
    if (isset($_GET['order'])) {
        $order = $_GET['order'];
        $sql[] = "ORDER BY $order";
    }
    $sql = implode(" ", $sql);
    var_dump($sql);
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    $resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $tables = ["champignon", "habitat", "famille"];
    $resultat = [];
    foreach($tables as $table) {
        $resultat[$table . "_url"] = "/api/index.php?table=$table";
    }
    // $resultat = [
    //     "champignon_url" => "/api/index.php?table=champignon",
    //     "habitat_url" => "/api/index.php?table=habitat",
    //     "famille_url" => "/api/index.php?table=famille",
    // ];
}

echo json_encode($resultat);
exit;