<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$DADOS = shell_exec('cat teste.csv');
?>
<!DOCTYPE html>
<html>
<head>
<title>Dados Puros - Data Mining</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #0078D7 0%, #1E477E 100%);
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
        color: #0078D7;
    }
    pre {
        white-space: pre-wrap;
        word-wrap: break-word;
        background: white;
        padding: 15px;
        border-radius: 5px;
        border-left: 4px solid #0078D7;
    }
</style>
</head>
<body>
<div class="w3-container">
  <div class="dashboard-header w3-center">
    <h1><i class="fa fa-code"></i> Dados Puros - Mineração</h1>
    <h3>Visualizando dados crus do sistema</h3>
  </div>

  <div class="icon-bar w3-center">
    <a href="dashboard.php" title="Dashboard"><i class="fa fa-home"></i></a>
    <a href="desviopadrao.php" title="Análise"><i class="fa fa-search"></i></a>
    <a href="dados.php" title="Dados Processados"><i class="fa fa-database"></i></a>
    <a href="raw.php" title="Dados Crus"><i class="fa fa-code"></i></a>
    <a href="logout.php" title="Sair"><i class="fa fa-sign-out-alt"></i></a>
  </div>

  <div class="w3-panel w3-blue">
    <h3><i class="fa fa-calendar"></i> Dados de 09/08/2025 até 15/08/2025</h3>
  </div>

  <div class="data-container">
    <pre><?php echo htmlspecialchars($DADOS); ?></pre>
  </div>

  <div class="w3-center" style="margin-top: 30px;">
    <button class="w3-btn w3-blue">
      <a href="dashboard.php" style="text-decoration:none; color:white;">
        <i class="fa fa-arrow-left"></i> Voltar ao Dashboard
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
