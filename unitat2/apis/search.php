<?php
header('Content-Type: application/json; charset=utf-8');

function sendJson($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$cityname = $_POST['name'] ?? "";
$country  = $_POST['country'] ?? "";

try {
    require_once '../db_utils.php';
    $pdo = crearPDO();

    // total
    $total = $pdo->prepare(
        'SELECT COUNT(*)
         FROM city ci
         JOIN country co ON ci.CountryCode = co.Code
         WHERE ci.Name LIKE :name AND co.Name like :country'
    );
    $total->bindValue(':name', "%$cityname%");
    $total->bindValue(':country', "%$country%");
    $total->execute();
    $total = $total->fetchColumn();

    $stmt = $pdo->prepare(
        'SELECT ci.Name, co.Name Country, ci.CountryCode, ci.District, ci.Population 
         FROM city ci
         JOIN country co ON ci.CountryCode = co.Code
         WHERE ci.Name LIKE :name AND co.Name like :country 
         ORDER BY ci.id
         LIMIT 100'
    );
    $stmt->bindValue(':name', "%$cityname%");
    $stmt->bindValue(':country', "%$country%");
    $stmt->execute();

    // Carreguem totes les dades en RAM
    $rows = $stmt->fetchAll();

    sendJson([
        'status' => "OK",
        'data'    => $rows,
        'meta'    => [
            'page'        => 1,
            'per_page'    => 100,
            'total'       => $total,
            'total_pages' => (int)ceil($total/100),
        ],
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage()); // log intern
    sendJson(['success' => false, 'message' => 'Error intern'], 500);
}