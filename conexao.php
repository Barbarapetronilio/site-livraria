<?php
// includes/conexao.php

$host = 'localhost';
$dbname = 'catalogo_db'; // Certifique-se que é o nome correto
$user = 'root'; // Usuário padrão do XAMPP/WAMP
$pass = ''; // Senha padrão (geralmente vazia)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Conexão bem-sucedida!"; // Remova esta linha após o teste inicial
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

?>