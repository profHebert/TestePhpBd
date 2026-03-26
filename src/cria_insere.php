<?php
require_once 'conecta.php';

try {
    // SQL para criar a tabela
    $sqlTabela = "CREATE TABLE IF NOT EXISTS USUARIOS (
        id_usuarios INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        senha VARCHAR(255) NOT NULL,
data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP,
ultima_atualizacao DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";

    // Executa a criação
    $pdo->exec($sqlTabela);
    echo "Tabela 'usuarios' verificada/criada com sucesso.<br>";

    // Dados para inserção
    $nome = "Ana Souza";
    $email = "ana.souza1@email.com";
    $senha="1234";
    $pass=password_hash($senha, PASSWORD_DEFAULT);

    // SQL com Prepared Statement para inserção
    $sqlInsert = "INSERT INTO USUARIOS (nome,email,senha) VALUES (:nome, :email, :senha)";
    $stmt = $pdo->prepare($sqlInsert);
    
    // Vincula os parâmetros e executa
    $stmt->execute([
        ':nome'  => $nome,
        ':email' => $email,
        ':senha' => $pass
    ]);

    echo "Usuário '$nome' inserido com sucesso! ID: " . $pdo->lastInsertId();

}
catch (\PDOException $e) {
    $codigo = $e->getCode();

    // Verifica se o código existe no nosso array
    if (array_key_exists($codigo, $mensagensDeErro)) {
        echo "<strong>Atenção:</strong> " . $mensagensDeErro[$codigo];
    } else {
        // Mensagem padrão para códigos que não mapeamos
        echo "Desculpe, ocorreu um erro inesperado (Código: $codigo).";
    }
}