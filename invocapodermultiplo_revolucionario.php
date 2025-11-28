<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Executa o Python evoluído
$comando = "sudo python3 /var/www/html/mineracao/poder_graficos_evoluido.py 2>&1";
$output = shell_exec($comando);

// Sepeta o output por semanas
$partes = explode("=== SEMANA", $output);
array_shift($partes); // Remove a primeira parte
?>

<!DOCTYPE html>
<html>
<head>
<title>Análise Revolucionária - Com Detecção de Lucro</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
    .dashboard-header { background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
    .data-container { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; overflow-x: auto; }
    .insight-card { background: #e3f2fd; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 5px solid #2196F3; }
    .lucro-card { background: #e8f5e8; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 5px solid #4CAF50; }
    .novo-card { background: #fff3cd; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 5px solid #ffc107; }
    .graph-container { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; border: 2px solid #e0e0e0; }
    .tab { display: none; animation: fadeEffect 1s; }
    @keyframes fadeEffect { from {opacity: 0;} to {opacity: 1;} }
    .tab-button { background: #f1f1f1; border: none; padding: 12px 20px; cursor: pointer; transition: 0.3s; border-radius: 5px 5px 0 0; margin-right: 5px; }
    .tab-button:hover { background: #ddd; }
    .tab-button.active { background: #ff6b35; color: white; }
    .insight-icon { color: #2196F3; margin-right: 10px; }
    .lucro-icon { color: #4CAF50; margin-right: 10px; }
    .novo-icon { color: #ff9800; margin-right: 10px; }
</style>
</head>
<body>
<div class="w3-container">
  <div class="dashboard-header w3-center">
    <h1><i class="fa fa-rocket"></i> Análise Revolucionária - Detecção de Lucro</h1>
    <h3>Sistema inteligente que se adapta a novas colunas automaticamente</h3>
  </div>

  <!-- Alertas de Novas Colunas -->
  <?php
  // Detecta se há menção a colunas novas no output
  if (strpos($output, 'COLUNAS NOVAS DETECTADAS') !== false || strpos($output, 'lucro') !== false): ?>
  <div class="w3-panel w3-yellow w3-card-4">
    <h3><i class="fa fa-exclamation-triangle"></i> NOVAS COLUNAS DETECTADAS!</h3>
    <p>O sistema identificou automaticamente novas colunas nos dados. Análises específicas foram ativadas.</p>
  </div>
  <?php endif; ?>

  <!-- Menu de Navegação -->
  <div class="w3-center w3-margin-bottom">
    <div class="w3-bar w3-light-grey w3-padding">
      <a href="dashboard.php" class="w3-bar-item w3-button"><i class="fa fa-home"></i> Dashboard</a>
      <a href="invocapoder_multiplo.php" class="w3-bar-item w3-button"><i class="fa fa-table"></i> Análise Básica</a>
      <a href="invocapodermultiplo_avancado.php" class="w3-bar-item w3-button"><i class="fa fa-chart-line"></i> Análise Avançada</a>
      <a href="raw.php" class="w3-bar-item w3-button"><i class="fa fa-database"></i> Dados Crus</a>
    </div>
  </div>

  <!-- Gráficos Evoluídos -->
  <div class="graph-container">
    <h3><i class="fa fa-chart-bar"></i> Painel de Gráficos Inteligentes</h3>
    <p>Análises automáticas baseadas nas colunas disponíveis</p>
    <?php if (file_exists('graficos_evoluidos.png')): ?>
        <img src="graficos_evoluidos.png" alt="Gráficos Evoluídos" style="max-width: 100%; height: auto; border: 1px solid #ddd; border-radius: 5px;">
        <div class="w3-small w3-margin-top">
            <span class="w3-tag w3-green">Total vs Gorjeta</span>
            <span class="w3-tag w3-blue">Total vs Lucro</span>
            <span class="w3-tag w3-purple">Evolução Temporal</span>
            <span class="w3-tag w3-orange">Distribuição</span>
        </div>
    <?php else: ?>
        <div class="w3-panel w3-yellow">
            <p><i class="fa fa-exclamation-triangle"></i> Gráficos não disponíveis - verifique os dados</p>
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
            
            <!-- Detecção de Colunas Novas -->
            <?php
            if (isset($partes[$i-1])) {
                $semana_text = $partes[$i-1];
                
                // Verifica se há colunas novas
                if (strpos($semana_text, 'COLUNAS NOVAS:') !== false) {
                    echo "<div class='novo-card'>";
                    echo "<h4><i class='fa fa-star novo-icon'></i> Novas Colunas Detectadas!</h4>";
                    $linhas = explode("\n", $semana_text);
                    foreach ($linhas as $linha) {
                        if (strpos($linha, 'COLUNAS NOVAS:') !== false) {
                            echo "<p>" . htmlspecialchars(trim($linha)) . "</p>";
                        }
                    }
                    echo "</div>";
                }
            }
            ?>
            
            <!-- Insights de Lucro -->
            <div class="w3-margin-bottom">
                <h4><i class="fa fa-lightbulb-o"></i> Insights Inteligentes:</h4>
                <?php
                if (isset($partes[$i-1])) {
                    $semana_text = $partes[$i-1];
                    $linhas = explode("\n", $semana_text);
                    $insights_encontrados = false;
                    
                    foreach ($linhas as $linha) {
                        $linha_trim = trim($linha);
                        if (strpos($linha_trim, '💰') !== false || strpos($linha_trim, '🏆') !== false) {
                            echo "<div class='lucro-card'><i class='fa fa-money lucro-icon'></i> " . htmlspecialchars($linha_trim) . "</div>";
                            $insights_encontrados = true;
                        } elseif (strpos($linha_trim, '🎯') !== false || strpos($linha_trim, '📈') !== false) {
                            echo "<div class='insight-card'><i class='fa fa-chart-line insight-icon'></i> " . htmlspecialchars($linha_trim) . "</div>";
                            $insights_encontrados = true;
                        }
                    }
                    
                    if (!$insights_encontrados) {
                        echo "<div class='w3-panel w3-light-grey'>Nenhum insight significativo detectado.</div>";
                    }
                } else {
                    echo "<div class='w3-panel w3-red'>Dados da semana $i não disponíveis.</div>";
                }
                ?>
            </div>

            <!-- Tabela de Correlações -->
            <div>
                <h4><i class="fa fa-table"></i> Matriz de Correlações:</h4>
                <pre style="background: white; padding: 15px; border-radius: 5px; overflow-x: auto;">
<?php
if (isset($partes[$i-1])) {
    $semana_text = $partes[$i-1];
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

  <!-- Resumo Revolucionário -->
  <div class="data-container w3-margin-top">
    <h3><i class="fa fa-robot"></i> Sistema Inteligente de Análise</h3>
    <div class="w3-row">
        <div class="w3-col m4 w3-padding">
            <div class="w3-panel w3-blue w3-card-4">
                <h4>🔍 Detecção Automática</h4>
                <p>Identifica novas colunas como "lucro" automaticamente</p>
            </div>
        </div>
        <div class="w3-col m4 w3-padding">
            <div class="w3-panel w3-green w3-card-4">
                <h4>📊 Análise Contextual</h4>
                <p>Adapta gráficos e insights baseado nos dados disponíveis</p>
            </div>
        </div>
        <div class="w3-col m4 w3-padding">
            <div class="w3-panel w3-orange w3-card-4">
                <h4>🎯 Insights Específicos</h4>
                <p>Gera análises especializadas para cada tipo de coluna</p>
            </div>
        </div>
    </div>
    
    <?php if (strpos($output, 'lucro') !== false): ?>
    <div class="w3-panel w3-pale-green w3-leftbar w3-border-green">
        <h4><i class="fa fa-check-circle"></i> Modo Lucro Ativado!</h4>
        <p>O sistema detectou a coluna "lucro" e ativou análises específicas de rentabilidade, 
           top 5 maiores lucros, e correlações com outras variáveis.</p>
    </div>
    <?php endif; ?>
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
