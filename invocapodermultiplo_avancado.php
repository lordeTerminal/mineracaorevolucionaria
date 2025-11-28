<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Executa o Python avançado
$comando = "sudo python3 /var/www/html/mineracao/poder_graficos.py 2>&1";
$output = shell_exec($comando);

// Sepeta o output por semanas
$partes = explode("=== SEMANA", $output);
array_shift($partes); // Remove a primeira parte (antes da semana 1)
?>

<!DOCTYPE html>
<html>
<head>
<title>Análise Avançada - Gráficos & Insights</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
    .dashboard-header { background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
    .data-container { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; overflow-x: auto; }
    .insight-card { background: #e3f2fd; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 5px solid #2196F3; }
    .graph-container { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; border: 2px solid #e0e0e0; }
    .tab { display: none; animation: fadeEffect 1s; }
    @keyframes fadeEffect { from {opacity: 0;} to {opacity: 1;} }
    .tab-button { background: #f1f1f1; border: none; padding: 12px 20px; cursor: pointer; transition: 0.3s; border-radius: 5px 5px 0 0; margin-right: 5px; }
    .tab-button:hover { background: #ddd; }
    .tab-button.active { background: #28a745; color: white; }
    .insight-icon { color: #2196F3; margin-right: 10px; }
</style>
</head>
<body>
<div class="w3-container">
  <div class="dashboard-header w3-center">
    <h1><i class="fa fa-chart-line"></i> Análise Avançada - Gráficos & Insights</h1>
    <h3>Visualização overlapp e análise textual das relações</h3>
  </div>

  <!-- Menu de Navegação -->
  <div class="w3-center w3-margin-bottom">
    <div class="w3-bar w3-light-grey w3-padding">
      <a href="dashboard.php" class="w3-bar-item w3-button"><i class="fa fa-home"></i> Dashboard</a>
      <a href="invocapoder_multiplo.php" class="w3-bar-item w3-button"><i class="fa fa-table"></i> Análise Básica</a>
      <a href="raw.php" class="w3-bar-item w3-button"><i class="fa fa-database"></i> Dados Crus</a>
    </div>
  </div>

  <!-- Gráfico Overlap -->
  <div class="graph-container">
    <h3><i class="fa fa-chart-area"></i> Gráfico Overlap - Total vs Gorjeta</h3>
    <p>Comparação visual entre as semanas (quando disponível)</p>
    <?php if (file_exists('grafico_overlap.png')): ?>
        <img src="grafico_overlap.png" alt="Gráfico Overlap" style="max-width: 100%; height: auto; border: 1px solid #ddd; border-radius: 5px;">
        <p><small>Pontos sobrepostos mostram padrões similares entre semanas</small></p>
    <?php else: ?>
        <div class="w3-panel w3-yellow">
            <p><i class="fa fa-exclamation-triangle"></i> Gráfico não disponível - verifique os dados</p>
        </div>
    <?php endif; ?>
  </div>

  <!-- Abas das Semanas -->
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
            <h3><i class="fa fa-calendar"></i> Análise da Semana <?php echo $i; ?></h3>
            
            <!-- Insights Textuais -->
            <div class="w3-margin-bottom">
                <h4><i class="fa fa-lightbulb-o"></i> Insights Descobertos:</h4>
                <?php
                // Extrai insights da semana
                if (isset($partes[$i-1])) {
                    $semana_text = $partes[$i-1];
                    $linhas = explode("\n", $semana_text);
                    $insights_encontrados = false;
                    
                    foreach ($linhas as $linha) {
                        if (strpos($linha, '📈') !== false || strpos($linha, '📊') !== false) {
                            echo "<div class='insight-card'><i class='fa fa-arrow-right insight-icon'></i> " . htmlspecialchars(trim($linha)) . "</div>";
                            $insights_encontrados = true;
                        }
                    }
                    
                    if (!$insights_encontrados) {
                        echo "<div class='w3-panel w3-light-grey'>Nenhuma correlação forte detectada nesta semana.</div>";
                    }
                } else {
                    echo "<div class='w3-panel w3-red'>Dados da semana $i não disponíveis.</div>";
                }
                ?>
            </div>

            <!-- Tabela de Correlações -->
            <div>
                <h4><i class="fa fa-table"></i> Tabela de Correlações:</h4>
                <pre style="background: white; padding: 15px; border-radius: 5px; overflow-x: auto;">
<?php
if (isset($partes[$i-1])) {
    $semana_text = $partes[$i-1];
    // Extrai a parte da tabela de correlações
    $linhas = explode("\n", $semana_text);
    $in_correlacao = false;
    foreach ($linhas as $linha) {
        if (strpos($linha, 'Correlações:') !== false) {
            $in_correlacao = true;
            continue;
        }
        if ($in_correlacao) {
            if (trim($linha) === '' || strpos($linha, 'Insights:') !== false) {
                break;
            }
            echo htmlspecialchars($linha) . "\n";
        }
    }
} else {
    echo "Dados não disponíveis para esta semana.";
}
?>
                </pre>
            </div>
        </div>
    </div>
  <?php endfor; ?>

  <!-- Resumo Geral -->
  <div class="data-container w3-margin-top">
    <h3><i class="fa fa-search"></i> Resumo das Descobertas</h3>
    <div class="w3-row">
        <div class="w3-col m6 w3-padding">
            <div class="w3-panel w3-blue w3-card-4">
                <h4>📈 Correlações Fortes</h4>
                <p>Relações diretas entre colunas (correlação > 0.7)</p>
            </div>
        </div>
        <div class="w3-col m6 w3-padding">
            <div class="w3-panel w3-green w3-card-4">
                <h4>📊 Correlações Moderadas</h4>
                <p>Relações perceptíveis (correlação > 0.5)</p>
            </div>
        </div>
    </div>
    <p class="w3-small"><i class="fa fa-info-circle"></i> Use as abas acima para ver análises detalhadas de cada semana</p>
  </div>
</div>

<script>
function openTab(evt, tabName) {
    var i, tabcontent, tabbuttons;
    tabcontent = document.getElementsByClassName("tab");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    tabbuttons = document.getElementsByClassName("tab-button");
    for (i = 0; i < tabbuttons.length; i++) {
        tabbuttons[i].className = tabbuttons[i].className.replace(" active", "");
    }
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " active";
}
</script>
</body>
</html>
