<?php
// Lê o arquivo CSV
$arquivo = fopen("teste.csv", "r");
$totais = [];
$gorjetas = [];

// Pular o cabeçalho (primeira linha)
$header = fgetcsv($arquivo, 1000, ",");

while (($linha = fgetcsv($arquivo, 1000, ",")) !== FALSE) {
    // Colunas do CSV:
    // [0] total | [1] gorjeta | [2] genero | [3] fumante | [4] dia | [5] refeicao | [6] numero_pessoas
    $total = (float)$linha[0];
    $gorjeta = (float)$linha[1];

    $totais[] = $total;
    $gorjetas[] = $gorjeta;
}

fclose($arquivo);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gráfico de Gorjetas</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h2>Relação entre Valor da Conta e Gorjeta</h2>
    <canvas id="grafico"></canvas>

    <script>
        const ctx = document.getElementById('grafico').getContext('2d');
        const grafico = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($totais); ?>, // valores do total
                datasets: [{
                    label: 'Gorjeta (R$)',
                    data: <?php echo json_encode($gorjetas); ?>, // valores da gorjeta
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Valor Total da Conta (R$)'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Gorjeta (R$)'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>

