<?php
// Define o fuso horário
date_default_timezone_set('America/Sao_Paulo');

// Mapeamento de códigos SQLSTATE para mensagens amigáveis
$mensagensDeErro = [
    '23000' => "Este registro (e-mail ou ID) já existe ou faltam dados obrigatórios.",
    '42S02' => "Erro interno: A tabela de dados não foi encontrada.",
    '42S22' => "Erro de sistema: Uma coluna do banco de dados está faltando.",
    '08006' => "Não foi possível conectar ao servidor de banco de dados.",
    'HY000' => "Ocorreu um erro geral no banco de dados.",
];

// Configurações do banco de dados
$host = 'db';
$db   = 'app_db';
$user = 'app_user';
$pass = 'app_pass';
$charset = 'utf8mb4';//garante caracteres e emojis

// Data Source Name - define as configurações da conexão
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    // Em vez de mostrar o erro real, mostramos uma mensagem genérica
    exit("Erro ao conectar ao banco de dados. Tente novamente mais tarde.");
}