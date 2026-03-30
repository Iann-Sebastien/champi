<?php
// Configuration
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');

// Récupérer la méthode HTTP
$method = $_SERVER['REQUEST_METHOD'];

// Récupérer l'URI et nettoyer
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = trim($uri, '/');

// Diviser l'URI en segments
$segments = explode('/', $uri);

$tables = ["champignon", "habitat", "famille"];
// Router simple
if ($segments[0] === 'api' && in_array($segments[1], $tables)) {
    $db = __DIR__ . "/../../database/db.sqlite";
    $pdo = new PDO("sqlite:" . $db);
    
    $table = $segments[1];
    if ($method === 'GET' && !isset($segments[2])) {
        $stmt = $pdo->prepare("SELECT * FROM $table");
        $stmt->execute();
        $resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } elseif ($method === 'GET' && isset($segments[2])) {
        $stmt = $pdo->prepare("SELECT * FROM $table WHERE id=?");
        $stmt->execute([$segments[2]]);
        $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($resultat === false) {
            http_response_code(404);
            echo json_encode(['error' => 'Élément non trouvée']);
            die;
        }
    } elseif ($method === 'POST') {
        // POST /api/livre - Créer un livre
        // createLivre();

    } elseif ($method === 'PUT' && isset($segments[2])) {
        // PUT /api/livre/{id} - Modifier un livre
        // updateLivre($segments[2]);

    } elseif ($method === 'DELETE' && isset($segments[2])) {
        // DELETE /api/livre/{id} - Supprimer un livre
        // deleteLivre($segments[2]);

    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Route non trouvée']);
    }
    echo json_encode($resultat, JSON_PRETTY_PRINT);
    die;
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Endpoint non trouvé']);
}
