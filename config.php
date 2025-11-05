<?php
// Configurações de conexão com o banco de dados
define('DB_HOST', 'db');
define('DB_NAME', 'usuarios_db');
define('DB_USER', 'usuario');
define('DB_PASS', 'senha123');

// Função para conectar ao banco de dados
function conectarDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Erro de conexão: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}