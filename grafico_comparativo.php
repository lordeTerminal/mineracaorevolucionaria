<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Lê o arquivo CSV
$arquivo = fopen("teste.csv", "r");
$labels = [];
$totais = [];
$gorjetas = [];

// Pular o cabeçalho (primeira linha)
$header = fgetcsv($arquivo, 1000, ",");

$contador = 1;
while (($linha = fgetcsv($arquivo, 1000, ",")) !== FALSE) {
    // Colunas do CSV:
    // [0] total | [1] gorjeta | [2] genero | [3] fumante | [4] dia | [5] refeicao | [6] numero_pessoas
    $total = (float)$linha[0];
    $gorjeta = (float)$linha[1];

    $labels[] = "Registro " . $contador++;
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
    <title>Gráfico Comparativo - Data Mining</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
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
            color: #6a11cb;
        }
        .chart-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin: 20px 0;
            height: 600px;
        }
        .info-box {
            background: #eef4ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 5px solid #6a11cb;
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
        .control-panel {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="w3-container">
    <div class="dashboard-header w3-center">
        <h1><i class="fa fa-chart-bar"></i> Análise Comparativa</h1>
        <h3>Total da Conta vs Gorjetas</h3>
    </div>

    <div class="icon-bar w3-center">
        <a href="dashboard.php" title="Dashboard"><i class="fa fa-home"></i></a>
        <a href="desviopadrao.php" title="Desvio Padrão"><i class="fa fa-chart-line"></i></a>
        <a href="dados.php" title="Dados Processados"><i class="fa fa-calculator"></i></a>
        <a href="raw.php" title="Dados Crus"><i class="fa fa-code"></i></a>
        <a href="grafico.php" title="Gráfico Simples"><i class="fa fa-bar-chart"></i></a>
        <a href="grafico_comparativo.php" title="Gráfico Comparativo"><i class="fa fa-columns"></i></a>
        <a href="adicionar.php" title="Adicionar Dados"><i class="fa fa-plus"></i></a>
        <a href="logout.php" title="Sair"><i class="fa fa-sign-out-alt"></i></a>
    </div>

    <div class="info-box">
        <h4><i class="fa fa-info-circle"></i> Sobre a Análise:</h4>
        <p>Este gráfico compara visualmente o valor total da conta com o valor da gorjeta para cada transação. As barras azuis representam o total e as laranjas representam as gorjetas.</p>
    </div>

    <div class="control-panel">
        <button class="w3-btn w3-blue" onclick="mudarVisualizacao('vertical')">
            <i class="fa fa-bars"></i> Barras Verticais
        </button>
        <button class="w3-btn w3-green" onclick="mudarVisualizacao('horizontal')">
            <i class="fa fa-bars"></i> Barras Horizontais
        </button>
        <button class="w3-btn w3-purple" onclick="alternarAgrupamento()">
            <i class="fa fa-exchange"></i> Alternar Visualização
        </button>
    </div>

    <div class="chart-container">
        <canvas id="graficoComparativo" height="100"></canvas>
    </div>

    <div class="w3-center" style="margin-top: 30px;">
        <button class="w3-btn w3-teal">
            <a href="dashboard.php" style="text-decoration:none; color:white;">
                <i class="fa fa-arrow-left"></i> Voltar ao Dashboard
            </a>
        </button>
        <button class="w3-btn w3-blue">
            <a href="grafico.php" style="text-decoration:none; color:white;">
                <i class="fa fa-bar-chart"></i> Gráfico Simples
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
    let graficoComparativo;
    let tipoVisualizacao = 'vertical';
    let agrupamento = 'lado';

    // Dados para o gráfico
    const dados = {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [
            {
                label: 'Total da Conta (R$)',
                data: <?php echo json_encode($totais); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            },
            {
                label: 'Gorjeta (R$)',
                data: <?php echo json_encode($gorjetas); ?>,
                backgroundColor: 'rgba(255, 159, 64, 0.7)',
                borderColor: 'rgba(255, 159, 64, 1)',
                borderWidth: 1
            }
        ]
    };

    // Configurações do gráfico
    const configuracao = {
        type: 'bar',
        data: dados,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'x',
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Registros de Transações',
                        font: {
                            weight: 'bold',
                            size: 14
                        }
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Valor (R$)',
                        font: {
                            weight: 'bold',
                            size: 14
                        }
                    },
                    beginAtZero: true
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: 'Comparação: Total da Conta vs Gorjetas',
                    font: {
                        size: 18,
                        weight: 'bold'
                    }
                },
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': R$ ' + context.raw.toFixed(2);
                        }
                    }
                }
            }
        }
    };

    // Inicializa o gráfico
    function inicializarGrafico() {
        const ctx = document.getElementById('graficoComparativo').getContext('2d');
        graficoComparativo = new Chart(ctx, configuracao);
    }

    // Função para mudar entre vertical/horizontal
    function mudarVisualizacao(tipo) {
        tipoVisualizacao = tipo;
        graficoComparativo.options.indexAxis = tipo === 'horizontal' ? 'y' : 'x';
        graficoComparativo.update();
    }

    // Função para alternar entre agrupado/stacked
    function alternarAgrupamento() {
        agrupamento = agrupamento === 'lado' ? 'empilhado' : 'lado';
        
        if (agrupamento === 'empilhado') {
            graficoComparativo.options.scales = {
                x: { stacked: true },
                y: { 
                    stacked: true,
                    title: {
                        display: true,
                        text: 'Valor Acumulado (R$)',
                        font: { weight: 'bold', size: 14 }
                    }
                }
            };
        } else {
            graficoComparativo.options.scales = {
                x: { stacked: false },
                y: { 
                    stacked: false,
                    title: {
                        display: true,
                        text: 'Valor (R$)',
                        font: { weight: 'bold', size: 14 }
                    }
                }
            };
        }
        
        graficoComparativo.update();
    }

    // Inicializa quando a página carrega
    document.addEventListener('DOMContentLoaded', inicializarGrafico);
</script>
</body>
</html>
