<?php
header('Content-Type: application/json');
require_once 'db.php';

$method = isset($_GET['action']) ? $_GET['action'] : null;

function sendResponse($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

switch ($method) {

    case 'lista':
        try {
            $query = "SELECT id, modello, marca, anno, stato FROM veicoli WHERE stato = :stato";
            $stmt = $database->prepare($query);
            $stmt->execute(['stato' => 'disponibile']);
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            sendResponse($data);
        } catch (PDOException $ex) {
            sendResponse([
                "status" => "error",
                "message" => "Problema nel recupero dei dati",
                "debug" => $ex->getMessage()
            ], 500);
        }
        break;

    default:
        sendResponse([
            "status" => "error",
            "message" => "Endpoint non valido"
        ], 404);
}
?>