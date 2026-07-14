<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json; charset=UTF-8");

include_once 'conexao.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode(["erro" => "ID nao fornecido"]);
    exit;
}

try {
    $query = "SELECT nome, status, setor, numero_prensa FROM prensas WHERE id = :id LIMIT 1";
    $result = $pdo->prepare($query);
    $result->bindParam(':id', $id, PDO::PARAM_INT);
    $result->execute();
    
    $prensa = $result->fetch(PDO::FETCH_ASSOC);
    echo json_encode($prensa ? $prensa : ["nome" => "Não encontrada"]);
} catch(Exception $err) {
    echo json_encode(["erro" => $err->getMessage()]);
}
?>