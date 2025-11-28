<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Lê alguns dados do CSV para mostrar no gráfico miniaturizado
$arquivo = fopen("teste.csv", "r");
$totais = [];
$gorjetas = [];
$labels = [];

// Pular o cabeçalho (primeira linha)
$header = fgetcsv($arquivo, 1000, ",");

$contador = 0;
while (($linha = fgetcsv($arquivo, 1000, ",")) !== FALSE && $contador < 10) {
    // Pegar apenas os primeiros 10 registros para o gráfico miniaturizado
    $total = (float)$linha[0];
    $gorjeta = (float)$linha[1];
    
    $totais[] = $total;
    $gorjetas[] = $gorjeta;
    $labels[] = "Reg " . ($contador + 1);
    $contador++;
}

fclose($arquivo);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<title>Data Mining - Dashboard Avançado</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #0078D7 0%, #1E477E 100%);
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .btn-action {
        margin: 12px;
        padding: 18px 25px;
        border-radius: 12px;
        transition: all 0.3s;
        border: none;
        font-weight: bold;
    }
    .btn-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.3);
    }
    .icon-bar {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    .icon-bar a {
        margin: 0 18px;
        font-size: 26px;
        color: #2D5F8A;
        transition: all 0.3s;
        padding: 10px;
        border-radius: 50%;
    }
    .icon-bar a:hover {
        color: #0078D7;
        background: rgba(0, 120, 215, 0.1);
        transform: scale(1.1);
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin: 25px 0;
    }
    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        text-align: center;
        border-left: 5px solid #0078D7;
    }
    .stat-number {
        font-size: 2.5em;
        font-weight: bold;
        color: #0078D7;
        margin: 10px 0;
    }
    .mini-chart {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        margin: 20px 0;
        height: 300px;
    }
    .welcome-message {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 20px;
        border-radius: 12px;
        margin: 20px 0;
        text-align: center;
    }
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin: 25px 0;
    }
    .quick-action-btn {
        padding: 15px;
        border-radius: 10px;
        text-align: center;
        background: white;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        transition: all 0.3s;
        cursor: pointer;
        border: 2px solid transparent;
    }
    .quick-action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        border-color: #0078D7;
    }
</style>
</head>
<body>
<div class="w3-container">
  <div class="dashboard-header w3-center">
    <h1><i class="fa fa-cube"></i> Sistema de Mineração - Grandes Momentos!</h1>
    <h3>Dashboard de <?php echo $_SESSION['user_name']; ?></h3>
    <p>Centro de controle para análise de dados de restaurante</p>
  </div>

  <div class="welcome-message">
    <h3><i class="fa fa-rocket"></i> Bem-vindo ao Painel de Controle!</h3>
    <p>Explore as ferramentas de análise e visualize insights dos seus dados</p>
  </div>

  <div class="icon-bar w3-center">
    <a href="menu_python.php" title="Menu Python"><i class="fa fa-home"></i></a>
    <a href="grafico.php" title="Gráfico Simples"><i class="fa fa-bar-chart"></i></a>
    <a href="grafico_comparativo.php" title="Gráfico Comparativo"><i class="fa fa-columns"></i></a>
    <a href="desviopadrao.php" title="Análise Estatística"><i class="fa fa-calculator"></i></a>
    <a href="dados.php" title="Dados Processados"><i class="fa fa-database"></i></a>
    <a href="raw.php" title="Dados Crus"><i class="fa fa-code"></i></a>
    <a href="adicionar.php" title="Adicionar Dados"><i class="fa fa-plus"></i></a>
    <a href="logout.php" title="Sair"><i class="fa fa-sign-out-alt"></i></a>
  </div>

  <!-- Estatísticas Rápidas -->
  <div class="stats-grid">
    <div class="stat-card">
      <i class="fa fa-database fa-2x"></i>
      <h4>Total de Registros</h4>
      <div class="stat-number"><?php echo count($totais) + 1; ?></div>
      <p>Dados disponíveis para análise</p>
    </div>
    
    <div class="stat-card">
      <i class="fa fa-money fa-2x"></i>
      <h4>Média de Total</h4>
      <div class="stat-number">R$ <?php echo number_format(array_sum($totais) / count($totais), 2); ?></div>
      <p>Valor médio por conta</p>
    </div>
    
    <div class="stat-card">
      <i class="fa fa-gift fa-2x"></i>
      <h4>Média de Gorjetas</h4>
      <div class="stat-number">R$ <?php echo number_format(array_sum($gorjetas) / count($gorjetas), 2); ?></div>
      <p>Valor médio de gorjetas</p>
    </div>
  </div>

  <!-- Gráfico Miniaturizado -->
  <div class="mini-chart">
    <h3 class="w3-center"><i class="fa fa-line-chart"></i> Visão Geral dos Dados</h3>
    <canvas id="miniChart"></canvas>
  </div>

  <!-- Ações Rápidas -->
  <div class="quick-actions">
    <div class="quick-action-btn" onclick="window.location.href='grafico.php'">
      <i class="fa fa-bar-chart fa-2x"></i>
      <h4>Gráfico Simples</h4>
      <p>Visualize gorjetas vs totais</p>
    </div>
    
    <div class="quick-action-btn" onclick="window.location.href='grafico_comparativo.php'">
      <i class="fa fa-columns fa-2x"></i>
      <h4>Gráfico Comparativo</h4>
      <p>Compare totais e gorjetas</p>
    </div>
    
    <div class="quick-action-btn" onclick="window.location.href='desviopadrao.php'">
      <i class="fa fa-calculator fa-2x"></i>
      <h4>Análise Estatística</h4>
      <p>Desvio padrão e métricas</p>
    </div>
    
    <div class="quick-action-btn" onclick="window.location.href='adicionar.php'">
      <i class="fa fa-plus fa-2x"></i>
      <h4>Adicionar Dados</h4>
      <p>Inserir novos registros</p>
    </div>
  </div>

  <!-- Botões Principais -->
  <div class="w3-row-padding w3-center">
    <div class="w3-quarter">
      <button class="w3-btn w3-blue w3-xlarge btn-action w3-block">
        <a href="dados.php" style="text-decoration:none; color:white;">
          <i class="fa fa-calculator"></i><br>Dados Processados
        </a>
      </button>
    </div>
    
    <div class="w3-quarter">
      <button class="w3-btn w3-green w3-xlarge btn-action w3-block">
        <a href="raw.php" style="text-decoration:none; color:white;">
          <i class="fa fa-code"></i><br>Dados Crus
        </a>
      </button>
    </div>
    
    <div class="w3-quarter">
      <button class="w3-btn w3-orange w3-xlarge btn-action w3-block">
        <a href="grafico_comparativo.php" style="text-decoration:none; color:white;">
          <i class="fa fa-chart-bar"></i><br>Gráficos
        </a>
      </button>
    </div>
    
    <div class="w3-quarter">
      <button class="w3-btn w3-purple w3-xlarge btn-action w3-block">
        <a href="adicionar.php" style="text-decoration:none; color:white;">
          <i class="fa fa-plus-circle"></i><br>Adicionar
        </a>
      </button>
    </div>
  </div>

  <div class="w3-center" style="margin-top: 30px;">
    <button class="w3-btn w3-red w3-xlarge btn-action">
      <a href="logout.php" style="text-decoration:none; color:white;">
        <i class="fa fa-sign-out-alt"></i> Sair do Sistema
      </a>
    </button>
  </div>
</div>

<script>
    // Gráfico miniaturizado para o dashboard
    const miniCtx = document.getElementById('miniChart').getContext('2d');
    const miniChart = new Chart(miniCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [
                {
                    label: 'Total (R$)',
                    data: <?php echo json_encode($totais); ?>,
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Gorjeta (R$)',
                    data: <?php echo json_encode($gorjetas); ?>,
                    borderColor: 'rgba(255, 159, 64, 1)',
                    backgroundColor: 'rgba(255, 159, 64, 0.2)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
</body>
</html>
