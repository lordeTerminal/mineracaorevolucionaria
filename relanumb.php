<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
echo "<h2>correlacao de dadoss processsamentoss multiploss</h2>";
for ($n = 1; $n <= 4; $n++) {
	$csv_entrada = "semana$n.csv";
	$arquivo_saida = "dados/p".($n);
	echo "<h3>processando $csv_entrada e indo para $arquivo_saida</h3>";
	$cmd = "sudo python3 relanumb.py $csv_entrada | tee $arquivo_saida";
	$saida = shell_exec($cmd);
	echo "<pre>$saida</pre>";
	echo "<br>";

}
echo "<a href='dashboard.php'>Voltar ao menu principal</a>";
?>
