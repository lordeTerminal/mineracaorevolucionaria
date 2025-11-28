<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Processa cada semana e armazena os resultados
$resultados = [];
for ($semana = 1; $semana <= 4; $semana++) {
    $arquivo_csv = "semana$semana.csv";
    if (file_exists($arquivo_csv)) {
        $comando = "sudo python3 relanumb.py $arquivo_csv";
        $resultados[$semana] = shell_exec($comando);
    } else {
        $resultados[$semana] = "Arquivo $arquivo_csv não encontrado!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Análise Múltipla - Semanas 1-4</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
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
        color: #28a745;
    }
    pre {
        white-space: pre-wrap;
        word-wrap: break-word;
        background: white;
        padding: 15px;
        border-radius: 5px;
        border-left: 4px solid #28a745;
        font-family: 'Courier New', monospace;
        font-size: 14px;
    }
    .stats-card {
        background: #e8f5e9;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 5px solid #28a745;
    }
    .tab { 
        display: none; 
        animation: fadeEffect 1s;
    }
    @keyframes fadeEffect {
        from {opacity: 0;}
        to {opacity: 1;}
    }
    .tab-button {
        background: #f1f1f1;
        border: none;
        padding: 12px 20px;
        cursor: pointer;
        transition: 0.3s;
        border-radius: 5px 5px 0 0;
        margin-right: 5px;
    }
    .tab-button:hover {
        background: #ddd;
    }
    .tab-button.active {
        background: #28a745;
        color: white;
    }
</style>
</head>
<body>
<div class="w3-container">
  <div class="dashboard-header w3-center">
    <h1><i class="fa fa-calculator"></i> Análise Múltipla - Semanas 1 a 4</h1>
    <h3>Correlações entre variáveis numéricas por semana</h3>
  </div>

  <div class="icon-bar w3-center">
    <a href="dashboard.php" title="Dashboard"><i class="fa fa-home"></i></a>
    <a href="desviopadrao.php" title="Desvio Padrão"><i class="fa fa-search"></i></a>
    <a href="dados.php" title="Dados Processados"><i class="fa fa-calculator"></i></a>
    <a href="raw.php" title="Dados Crus"><i class="fa fa-code"></i></a>
    <a href="logout.php" title="Sair"><i class="fa fa-sign-out-alt"></i></a>
  </div>

  <div class="stats-card">
    <h3 class="w3-center"><i class="fa fa-calendar"></i> Análise por Semana</h3>
    <p class="w3-center">Selecione a semana para visualizar as correlações</p>
  </div>

  <!-- Abas -->
  <div class="w3-bar w3-light-grey">
    <?php for ($i = 1; $i <= 4; $i++): ?>
        <button class="w3-bar-item w3-button tab-button <?php echo $i == 1 ? 'active' : ''; ?>" 
                onclick="openTab(event, 'semana<?php echo $i; ?>')">
            Semana <?php echo $i; ?>
        </button>
    <?php endfor; ?>
  </div>

  <!-- Conteúdo das Abas -->
  <?php for ($i = 1; $i <= 4; $i++): ?>
    <div id="semana<?php echo $i; ?>" class="tab" style="<?php echo $i == 1 ? 'display:block;' : 'display:none;'; ?>">
        <div class="data-container">
            <h4><i class="fa fa-chart-line"></i> Resultados da Semana <?php echo $i; ?>:</h4>
            <pre><?php echo htmlspecialchars($resultados[$i] ?? 'Sem dados disponíveis'); ?></pre>
        </div>
    </div>
  <?php endfor; ?>

  <div class="w3-center" style="margin-top: 30px;">
    <button class="w3-btn w3-green">
      <a href="dashboard.php" style="text-decoration:none; color:white;">
        <i class="fa fa-arrow-left"></i> Voltar ao Dashboard
      </a>
    </button>
    <button class="w3-btn w3-blue">
      <a href="raw.php" style="text-decoration:none; color:white;">
        <i class="fa fa-database"></i> Ver Dados Crus
      </a>
    </button>
    <button class="w3-btn w3-red">
      <a href="logout.php" style="text-decoration:none; color:white;">
        <i class="fa fa-sign-out-alt"></i> Sair
      </a>
    </button>
  </div>
</div>

<script>
function openTab(evt, tabName) {
    var i, tabcontent, tabbuttons;
    
    // Esconde todos os conteúdos das abas
    tabcontent = document.getElementsByClassName("tab");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    
    // Remove a classe active de todos os botões
    tabbuttons = document.getElementsByClassName("tab-button");
    for (i = 0; i < tabbuttons.length; i++) {
        tabbuttons[i].className = tabbuttons[i].className.replace(" active", "");
    }
    
    // Mostra a aba atual e adiciona classe active ao botão
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " active";
}
</script>
</body>
</html>
