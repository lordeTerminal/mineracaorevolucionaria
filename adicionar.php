<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Dados do formulário
    $total = $_POST['total'];
    $gorjeta = $_POST['gorjeta'];
    $genero = $_POST['genero'];
    $fumante = $_POST['fumante'];
    $dia = $_POST['dia'];
    $refeicao = $_POST['refeicao'];
    $numero_pessoas = $_POST['numero_pessoas'];

    // Abre o arquivo no modo append (adicionar no final)
    $arquivo = fopen("teste.csv", "a");

    // Monta a linha
    $linha = [$total, $gorjeta, $genero, $fumante, $dia, $refeicao, $numero_pessoas];

    // Escreve no CSV
    fputcsv($arquivo, $linha);

    fclose($arquivo);

    echo "<p>Linha adicionada com sucesso!</p>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Linha no CSV</title>
</head>
<body>
    <h2>Adicionar Nova Linha</h2>
    <form method="post">
        Total: <input type="number" step="0.01" name="total" required><br><br>
        Gorjeta: <input type="number" step="0.01" name="gorjeta" required><br><br>
        Gênero: 
        <select name="genero">
            <option value="masculino">Masculino</option>
            <option value="feminino">Feminino</option>
        </select><br><br>
        Fumante: 
        <select name="fumante">
            <option value="sim">Sim</option>
            <option value="nao">Não</option>
        </select><br><br>
        Dia: <input type="text" name="dia" required><br><br>
        Refeição: 
        <select name="refeicao">
            <option value="almoço">Almoço</option>
            <option value="janta">Janta</option>
        </select><br><br>
        Número de Pessoas: <input type="number" name="numero_pessoas" required><br><br>

        <button type="submit">Adicionar</button>
    </form>
</body>
</html>

