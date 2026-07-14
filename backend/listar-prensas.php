<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// Se o navegador enviar uma requisição de verificação prévia (OPTIONS), encerra aqui com sucesso
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

include_once 'conexao.php';

try {
    $query = "SELECT id, numero_prensa, nome, setor, status FROM prensas";
    $result = $pdo->prepare($query);
    $result->execute();
    
    $prensas = $result->fetchAll(PDO::FETCH_ASSOC);
    
    // Retorna os dados purinhos para o Angular consumir
    echo json_encode($prensas);
} catch(Exception $err) {
    echo json_encode(["erro" => "Erro ao listar: " . $err->getMessage()]);
}
?>