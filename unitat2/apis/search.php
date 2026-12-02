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
    $env = parse_ini_file('../.db.env');
    $hostname = $env['HOST'];
    $dbname = $env['DBNAME'];
    $username = $env['USER'];
    $pw = $env['PASS'];
    $pdo = new PDO("mysql:host=$hostname;dbname=$dbname;charset=utf8mb4", $username, $pw, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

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