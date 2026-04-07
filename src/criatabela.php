<?php
require_once 'conecta.php';
$sql = "CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    quantidade INT DEFAULT 0
)";
$pdo->exec($sql);
//header("Location: relatorio.php?msg=tabela_pronta");
echo "<h2>Tabela criada com sucesso!</h2>";