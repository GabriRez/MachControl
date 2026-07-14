<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include_once 'conexao.php';

$query = "SELECT maquina, usuario, comentario, DATE_FORMAT(data_envio, '%d/%m/%Y %H:%i') as data FROM relatorios ORDER BY id DESC";
$result = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($result);
?>