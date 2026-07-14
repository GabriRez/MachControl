<?php
// Permite que o Angular (que roda em outra porta) acesse esses dados (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

$host = "localhost";
$user = "root";
$pass = ""; // Coloque a senha do seu phpMyAdmin aqui se houver
$dbname = "mach_control";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $err) {
    echo json_encode(["erro" => "Falha na conexão: " . $err->getMessage()]);
    exit;
}
?>