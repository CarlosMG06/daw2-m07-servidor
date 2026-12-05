<?php
function consultarMySQL($consulta) {
    // Conectar, escollir BBDD, executar consulta
    $env = parse_ini_file('.db.env');
    $conn = mysqli_connect($env["HOST"], $env["USER"], $env["PASS"]);
    mysqli_select_db($conn, $env["DBNAME"]);
    $resultat = mysqli_query($conn, $consulta);
    // Gestió d'errors
    if (!$resultat) {
        $message  = 'Consulta invàlida: ' . mysqli_error($conn) . "\n";
        $message .= 'Consulta realitzada: ' . $consulta;
        die($message);
    }

    return $resultat;
}

function crearPDO($db = 'DBNAME') {
    $env = parse_ini_file('.db.env');
    $hostname = $env['HOST'];
    $dbname = $env[$db];
    $username = $env['USER'];
    $pw = $env['PASS'];
    $pdo = new PDO ("mysql:host=$hostname;dbname=$dbname","$username","$pw", [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    return $pdo;
}
?>