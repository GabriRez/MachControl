<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json; charset=UTF-8");

include_once 'conexao.php';

// Recebe os dados enviados pelo Angular
$dados = json_decode(file_get_contents("php://input"));

$usuarioInput = $dados->usuario ?? null;
$senhaInput   = $dados->senha ?? null;

if (!$usuarioInput || !$senhaInput) {
    echo json_encode(["sucesso" => false, "msg" => "Preencha todos os campos!"]);
    exit;
}

try {
    // Ajuste o nome da tabela e das colunas conforme o seu banco de dados
    $query = "SELECT id, nome, senha FROM usuarios WHERE nome = :usuario LIMIT 1";
    $result = $pdo->prepare($query);
    $result->bindParam(':usuario', $usuarioInput, PDO::PARAM_STR);
    $result->execute();
    
    $usuarioBanco = $result->fetch(PDO::FETCH_ASSOC);
    
    // Verifica se o usuário existe e se a senha está correta
    if ($usuarioBanco && $usuarioBanco['senha'] === $senhaInput) {
        echo json_encode([
            "sucesso" => true,
            "id" => $usuarioBanco['id'],
            "nome" => $usuarioBanco['nome']
        ]);
    } else {
        echo json_encode(["sucesso" => false, "msg" => "Usuário ou senha incorretos!"]);
    }

} catch(Exception $err) {
    echo json_encode(["sucesso" => false, "msg" => "Erro no servidor: " . $err->getMessage()]);
}
?>