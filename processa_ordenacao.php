<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Verifica se a ação foi especificada
if (!isset($_GET['action'])) {
    header("Location: grafico.php?error=Ação não especificada");
    exit();
}

$action = $_GET['action'];
$message = '';

switch ($action) {
    case 'embaralhar':
        shell_exec('/var/www/html/mineracao/embaralhar.sh');
        $message = 'Dados embaralhados com sucesso!';
        break;
    case 'crescente':
        shell_exec('/var/www/html/mineracao/ordemcrescente.sh');
        $message = 'Dados ordenados em ordem crescente!';
        break;
    case 'decrescente':
        shell_exec('/var/www/html/mineracao/ordemdecrescente.sh');
        $message = 'Dados ordenados em ordem decrescente!';
        break;
    default:
        header("Location: grafico.php?error=Ação inválida");
        exit();
}

// Redireciona de volta para o gráfico com mensagem de sucesso
header("Location: grafico.php?success=" . urlencode($message));
exit();
?>
