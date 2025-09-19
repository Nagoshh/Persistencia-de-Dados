<?php
// conexao.php
$host = 'localhost';
$db   = 'aula_php';
$user = 'root';
$pass = ''; // XAMPP padrão é vazio
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false, // importante por segurança
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Em produção NÃO exibir a mensagem de erro completa na tela.
    error_log('DB Connection Error: ' . $e->getMessage());
    die('Erro na conexão com o banco de dados. Veja os logs.');
} 

