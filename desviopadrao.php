<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$DADOS = shell_exec('/var/www/html/mineracao/desvio.sh');
?>
<!DOCTYPE html>
<html>
<head>
<title>Desvio Padrão - Data Mining</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #6f42c1 0%, #4a2d80 100%);
        color: white;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .data-container {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin: 20px 0;
        overflow-x: auto;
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
        color: #6f42c1;
    }
    pre {
        white-space: pre-wrap;
        word-wrap: break-word;
        background: white;
        padding: 15px;
        border-radius: 5px;
        border-left: 4px solid #6f42c1;
        font-family: 'Courier New', monospace;
        font-size: 14px;
        line-height: 1.5;
    }
    .stats-card {
        background: #e9ecef;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 5px solid #6f42c1;
    }
    .info-box {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        padding: 15px;
        margin: 15px 0;
    }
</style>
</head>
<body>
<div class="w3-container">
  <div class="dashboard-header w3-center">
    <h1><i class="fa fa-chart-line"></i> Análise de Desvio Padrão</h1>
    <h3>Medida de dispersão estatística dos dados</h3>
  </div>

  <div class="icon-bar w3-center">
    <a href="dashboard.php" title="Dashboard"><i class="fa fa-home"></i></a>
    <a href="desviopadrao.php" title="Desvio Padrão"><i class="fa fa-chart-line"></i></a>
    <a href="dados.php" title="Dados Processados"><i class="fa fa-calculator"></i></a>
    <a href="raw.php" title="Dados Crus"><i class="fa fa-code"></i></a>
    <a href="logout.php" title="Sair"><i class="fa fa-sign-out-alt"></i></a>
  </div>

  <div class="stats-card">
    <h3 class="w3-center"><i class="fa fa-calendar"></i> Período Analisado: 09/08/2025 até 15/08/2025</h3>
    <p class="w3-center">Cálculos de desvio padrão para avaliação da dispersão dos dados</p>
  </div>

  <div class="info-box w3-pale-purple">
    <h4><i class="fa fa-info-circle"></i> Sobre o Desvio Padrão:</h4>
    <p>O desvio padrão media a dispersão dos dados em relação à média. Valores mais altos indicam maior variabilidade, enquanto valores mais baixos indicam dados mais consistentes.</p>
  </div>

  <div class="data-container">
    <h4><i class="fa fa-calculator"></i> Resultados do Cálculo de Desvio Padrão:</h4>
    <pre><?php echo htmlspecialchars($DADOS); ?></pre>
  </div>

  <div class="w3-center" style="margin-top: 30px;">
    <button class="w3-btn w3-purple">
      <a href="dashboard.php" style="text-decoration:none; color:white;">
        <i class="fa fa-arrow-left"></i> Voltar ao Dashboard
      </a>
    </button>
    <button class="w3-btn w3-green">
      <a href="dados.php" style="text-decoration:none; color:white;">
        <i class="fa fa-calculator"></i> Ver Médias
      </a>
    </button>
    <button class="w3-btn w3-blue">
      <a href="raw.php" style="text-decoration:none; color:white;">
        <i class="fa fa-database"></i> Dados Crus
      </a>
    </button>
    <button class="w3-btn w3-red">
      <a href="logout.php" style="text-decoration:none; color:white;">
        <i class="fa fa-sign-out-alt"></i> Sair
      </a>
    </button>
  </div>
</div>
</body>
</html>
