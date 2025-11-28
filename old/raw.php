<?php 

session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}


echo '<h2>dados 09/08/2025 ate 15/08/2025 </h2>';

$DADOS = shell_exec('cat teste.csv');

echo "<pre>$DADOS<pre>";
echo '<a href="logout.php">deslogar</a>';


?>
