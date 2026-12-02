<?php
header('Content-Type: application/json; charset=utf-8');

function sendJson($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$cityname     = $_POST['name'] ?? "";
$country_code = $_POST['country_code'] ?? "";
$district     = $_POST['district'] ?? "";
$population   = $_POST['population'] ?? 0;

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

    $stmt = $pdo->prepare(
        'INSERT INTO city 
        (Name, CountryCode, District, Population) 
         VALUES 
        (:name, :country, :district, :population)'
    );
    $stmt->bindValue(':name', $cityname);
    $stmt->bindValue(':country', $country_code);
    $stmt->bindValue(':district', $district);
    $stmt->bindValue(':population', $population, PDO::PARAM_INT);
    $stmt->execute();

    // Carreguem totes les dades en RAM
    $rows = $stmt->fetchAll();

    sendJson([
        'status' => "OK",
        'data'   => $rows,
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage()); // log intern
    sendJson(['success' => false, 'message' => 'Error intern'], 500);
}