<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') { exit(0); }

include_once 'conexao.php';

$dados = json_decode(file_get_contents("php://input"));

$maquina    = $dados->maquina ?? null;
$usuario    = $dados->usuario ?? null;
$comentario = $dados->comentario ?? null;

if (!$maquina || !$usuario || !$comentario) {
    echo json_encode(["sucesso" => false, "msg" => "Dados incompletos!"]);
    exit;
}

try {
    // Cria a tabela 'relatorios' se ela não existir
    $pdo->query("CREATE TABLE IF NOT EXISTS relatorios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        maquina VARCHAR(50),
        usuario VARCHAR(100),
        comentario TEXT,
        data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $query = "INSERT INTO relatorios (maquina, usuario, comentario) VALUES (:maquina, :usuario, :comentario)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':maquina', $maquina);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->bindParam(':comentario', $comentario);
    
    if($stmt->execute()) {
        echo json_encode(["sucesso" => true]);
    } else {
        echo json_encode(["sucesso" => false, "msg" => "Erro ao salvar no banco."]);
    }
} catch(Exception $e) {
    echo json_encode(["sucesso" => false, "msg" => $e->getMessage()]);
}
?>