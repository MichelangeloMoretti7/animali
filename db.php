<?php
$dbConfig = [
    "host" => "127.0.0.1",
    "name" => "cardealer_db",
    "username" => "root",
    "password" => ""
];

try {
    $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['name']};charset=utf8";
    $database = new PDO($dsn, $dbConfig['username'], $dbConfig['password']);
    $database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $err) {
    echo json_encode([
        "status" => "fail",
        "message" => "Errore durante la connessione al database",
        "details" => $err->getMessage()
    ]);
    die();
}
?>