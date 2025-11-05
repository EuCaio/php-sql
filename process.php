<?php
require_once 'config.php';

// Verificar se o formulário foi enviado via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?erro=Método não permitido');
    exit;
}

// Obter e validar dados do formulário
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');

// Validações básicas
if (empty($nome)) {
    header('Location: index.php?erro=Nome é obrigatório');
    exit;
}

if (empty($email)) {
    header('Location: index.php?erro=E-mail é obrigatório');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?erro=E-mail inválido');
    exit;
}

// Conectar ao banco de dados
$conn = conectarDB();

// Preparar e executar a inserção
$stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
$stmt->bind_param("ss", $nome, $email);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: index.php?sucesso=1');
    exit;
} else {
    $erro = $conn->error;
    $stmt->close();
    $conn->close();
    
    // Verificar se é erro de e-mail duplicado
    if (strpos($erro, 'Duplicate entry') !== false || strpos($erro, '1062') !== false) {
        header('Location: index.php?erro=E-mail já cadastrado');
    } else {
        header('Location: index.php?erro=Erro ao cadastrar usuário: ' . urlencode($erro));
    }
    exit;
}
?>

