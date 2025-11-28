<?php
session_start(); // Inicia a sessão

$servername = "localhost";
$username = "root";
$password = "golimar10*";
$dbname = "fatec_cassino";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Obter dados do formulário
$nome = $_POST['nome'];
$password_entered = $_POST['password'];

// Preparar e executar a consulta
$stmt = $conn->prepare("SELECT id, password FROM usuarios WHERE nome = ?");
$stmt->bind_param("s", $nome);
$stmt->execute();
$stmt->bind_result($user_id, $stored_hashed_password);
$stmt->fetch();

if ($stored_hashed_password && password_verify($password_entered, $stored_hashed_password)) {
    // Senha correta, define variáveis de sessão
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_name'] = $nome;

    // Redireciona para o dashboard
    header("Location: dashboard.php");
    exit();
} else {
    // Senha incorreta ou usuário não encontrado - redireciona com erro
    header("Location: login.html?error=1");
    exit();
}

$stmt->close();
$conn->close();
?>
