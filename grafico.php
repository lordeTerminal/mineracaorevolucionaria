<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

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
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gráfico de Gorjetas - Data Mining</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #ff6b6b 0%, #c44569 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .icon-bar {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .icon-bar a {
            margin: 0 15px;
            font-size: 24px;
            color: #2D5F8A;
            transition: color 0.3s;
        }
        .icon-bar a:hover {
            color: #ff6b6b;
        }
        .chart-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin: 20px 0;
        }
        .info-box {
            background: #fff5f5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 5px solid #ff6b6b;
        }
        .sort-buttons {
            margin: 20px 0;
            text-align: center;
        }
        .btn-sort {
            margin: 5px;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: transform 0.2s;
        }
        .btn-sort:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<div class="w3-container">
    <div class="dashboard-header w3-center">
        <h1><i class="fa fa-chart-bar"></i> Análise de Gorjetas</h1>
        <h3>Relação entre Valor da Conta e Gorjetas</h3>
    </div>

    <div class="icon-bar w3-center">
        <a href="dashboard.php" title="Dashboard"><i class="fa fa-home"></i></a>
        <a href="desviopadrao.php" title="Desvio Padrão"><i class="fa fa-chart-line"></i></a>
        <a href="dados.php" title="Dados Processados"><i class="fa fa-calculator"></i></a>
        <a href="raw.php" title="Dados Crus"><i class="fa fa-code"></i></a>
        <a href="grafico.php" title="Gráficos"><i class="fa fa-chart-bar"></i></a>
        <a href="adicionar.php" title="Adicionar Dados"><i class="fa fa-plus"></i></a>
        <a href="logout.php" title="Sair"><i class="fa fa-sign-out-alt"></i></a>
    </div>

    <?php
    // Mostra mensagem de sucesso
    if (isset($_GET['success'])) {
        echo '<div class="w3-panel w3-green w3-round">
            <h4><i class="fa fa-check-circle"></i> Sucesso!</h4>
            <p>' . htmlspecialchars($_GET['success']) . '</p>
        </div>';
    }
    
    // Mostra mensagem de erro
    if (isset($_GET['error'])) {
        echo '<div class="w3-panel w3-red w3-round">
            <h4><i class="fa fa-exclamation-circle"></i> Erro!</h4>
            <p>' . htmlspecialchars($_GET['error']) . '</p>
        </div>';
    }
    ?>

    <div class="info-box">
        <h4><i class="fa fa-info-circle"></i> Controles de Ordenação:</h4>
        <p>Use os botões abaixo para reorganizar os dados. O gráfico será atualizado automaticamente.</p>
    </div>

    <div class="sort-buttons">
        <a href="embaralha.php" class="w3-btn w3-purple btn-sort">
            <i class="fa fa-random"></i> Embaralhar Dados
        </a>
        <a href="ordemcrescente.php" class="w3-btn w3-blue btn-sort">
            <i class="fa fa-sort-amount-asc"></i> Ordem Crescente
        </a>
        <a href="ordemdecrescente.php" class="w3-btn w3-red btn-sort">
            <i class="fa fa-sort-amount-desc"></i> Ordem Decrescente
        </a>
    </div>

    <div class="chart-container">
        <canvas id="grafico" height="100"></canvas>
    </div>

    <div class="w3-center" style="margin-top: 30px;">
        <button class="w3-btn w3-teal">
            <a href="dashboard.php" style="text-decoration:none; color:white;">
                <i class="fa fa-arrow-left"></i> Voltar ao Dashboard
            </a>
        </button>
        <button class="w3-btn w3-blue">
            <a href="raw.php" style="text-decoration:none; color:white;">
                <i class="fa fa-database"></i> Ver Dados Crus
            </a>
        </button>
        <button class="w3-btn w3-green">
            <a href="adicionar.php" style="text-decoration:none; color:white;">
                <i class="fa fa-plus"></i> Adicionar Dados
            </a>
        </button>
    </div>
</div>

<script>
    const ctx = document.getElementById('grafico').getContext('2d');
    const grafico = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($totais); ?>, // valores do total
            datasets: [{
                label: 'Gorjeta (R$)',
                data: <?php echo json_encode($gorjetas); ?>, // valores da gorjeta
                backgroundColor: 'rgba(255, 107, 107, 0.6)',
                borderColor: 'rgba(255, 107, 107, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Valor Total da Conta (R$)',
                        font: {
                            weight: 'bold'
                        }
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Gorjeta (R$)',
                        font: {
                            weight: 'bold'
                        }
                    },
                    beginAtZero: true
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: 'Relação entre Valor da Conta e Gorjeta',
                    font: {
                        size: 16,
                        weight: 'bold'
                    }
                },
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });
</script>
</body>
</html>
