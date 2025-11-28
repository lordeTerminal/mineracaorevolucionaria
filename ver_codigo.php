<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Lista de arquivos permitidos para visualização
$arquivos_permitidos = [
    'poder.py' => 'Python - Análise Poderosa',
    'poder_graficos.py' => 'Python - Geração de Gráficos', 
    'poder_graficos_evoluido.py' => 'Python - Análise Evoluída',
    'relanumb.py' => 'Python - Correlações Numéricas',
    'invocapoder.php' => 'PHP - Invocação Poderosa',
    'invocapodermultiplo.php' => 'PHP - Análise Múltipla',
    'invocapodermultiplo_avancado.php' => 'PHP - Análise Avançada',
    'invocapodermultiplo_revolucionario.php' => 'PHP - Sistema Revolucionário',
    'relanumb.php' => 'PHP - Correlações Múltiplas',
    'adicionar_linha.php' => 'PHP - Adicionar Linha',
    'menu_python.php' => 'PHP - Menu Python'
];

// Obter arquivo solicitado
$arquivo = $_GET['file'] ?? '';
$conteudo = '';
$linguagem = '';
$titulo = '';

if ($arquivo && isset($arquivos_permitidos[$arquivo]) && file_exists($arquivo)) {
    $conteudo = htmlspecialchars(file_get_contents($arquivo));
    $titulo = $arquivos_permitidos[$arquivo];
    
    // Determinar linguagem para syntax highlighting
    if (pathinfo($arquivo, PATHINFO_EXTENSION) === 'py') {
        $linguagem = 'python';
    } else {
        $linguagem = 'php';
    }
} else {
    $erro = "Arquivo não encontrado ou não permitido.";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Visualizar Código - <?php echo $titulo ?: 'Sistema de Mineração'; ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/atom-one-dark.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/python.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/languages/php.min.js"></script>
<style>
    .dashboard-header { 
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); 
        color: white; 
        padding: 20px; 
        border-radius: 8px; 
        margin-bottom: 20px; 
    }
    .code-container { 
        background: #282c34; 
        padding: 0; 
        border-radius: 8px; 
        margin: 20px 0; 
        overflow: auto;
        max-height: 70vh;
    }
    .file-header { 
        background: #21252b; 
        color: #abb2bf; 
        padding: 15px 20px; 
        border-radius: 8px 8px 0 0; 
        border-bottom: 1px solid #3e4451;
        font-family: 'Courier New', monospace;
    }
    .code-content { 
        padding: 20px; 
        margin: 0;
        font-family: 'Courier New', monospace;
        font-size: 14px;
        line-height: 1.5;
    }
    .btn-secondary { 
        background: #6c757d; 
        color: white; 
        padding: 10px 20px; 
        border: none; 
        border-radius: 5px; 
        cursor: pointer; 
        text-decoration: none; 
        display: inline-block; 
        transition: background 0.3s;
        margin: 5px;
    }
    .btn-secondary:hover { 
        background: #5a6268; 
        color: white; 
        text-decoration: none;
    }
    .btn-success { 
        background: #28a745; 
        color: white; 
        padding: 10px 20px; 
        border: none; 
        border-radius: 5px; 
        cursor: pointer; 
        text-decoration: none; 
        display: inline-block; 
        transition: background 0.3s;
        margin: 5px;
    }
    .btn-success:hover { 
        background: #1e7e34; 
        color: white; 
        text-decoration: none;
    }
    .stats-bar { 
        background: #e9ecef; 
        padding: 10px 15px; 
        border-radius: 5px; 
        margin: 10px 0; 
        font-family: 'Courier New', monospace;
        font-size: 14px;
    }
    .language-badge { 
        background: #007bff; 
        color: white; 
        padding: 3px 8px; 
        border-radius: 12px; 
        font-size: 12px; 
        margin-left: 10px;
    }
    .python-badge { background: #3776ab; }
    .php-badge { background: #777bb4; }
</style>
</head>
<body>
<div class="w3-container">
  <div class="dashboard-header w3-center">
    <h1><i class="fa fa-code"></i> Visualizador de Código</h1>
    <h3>Inspecionando o coração do sistema</h3>
  </div>

  <!-- Menu de Navegação -->
  <div class="w3-center w3-margin-bottom">
    <div class="w3-bar w3-light-grey w3-padding">
      <a href="dashboard.php" class="w3-bar-item w3-button"><i class="fa fa-home"></i> Dashboard</a>
      <a href="menu_python.php" class="w3-bar-item w3-button"><i class="fa fa-python"></i> Menu Python</a>
      <a href="raw.php" class="w3-bar-item w3-button"><i class="fa fa-database"></i> Dados Crus</a>
    </div>
  </div>

  <?php if (isset($erro)): ?>
    <div class="w3-panel w3-red w3-card-4">
      <h3><i class="fa fa-exclamation-triangle"></i> Erro!</h3>
      <p><?php echo $erro; ?></p>
      <div class="w3-margin-top">
        <a href="menu_python.php" class="btn-secondary">
          <i class="fa fa-arrow-left"></i> Voltar ao Menu Python
        </a>
      </div>
    </div>
  <?php else: ?>
    <!-- Cabeçalho do Arquivo -->
    <div class="file-header">
      <h3 style="margin:0; color: #61afef;">
        <i class="fa fa-file-code-o"></i> <?php echo $arquivo; ?>
        <span class="language-badge <?php echo $linguagem === 'python' ? 'python-badge' : 'php-badge'; ?>">
          <?php echo strtoupper($linguagem); ?>
        </span>
      </h3>
      <p style="margin:5px 0 0 0; color: #5c6370;"><?php echo $titulo; ?></p>
    </div>

    <!-- Estatísticas do Código -->
    <div class="stats-bar">
      <i class="fa fa-info-circle"></i> 
      <?php 
        $linhas = substr_count($conteudo, "\n") + 1;
        $tamanho = strlen($conteudo);
        echo "Linhas: $linhas | Tamanho: " . number_format($tamanho) . " bytes | ";
        echo "Modificado: " . date('d/m/Y H:i:s', filemtime($arquivo));
      ?>
    </div>

    <!-- Conteúdo do Código -->
    <div class="code-container">
      <pre class="code-content"><code class="language-<?php echo $linguagem; ?>"><?php echo $conteudo; ?></code></pre>
    </div>

    <!-- Botões de Ação -->
    <div class="w3-center" style="margin-top: 20px;">
      <a href="menu_python.php" class="btn-secondary">
        <i class="fa fa-arrow-left"></i> Voltar ao Menu Python
      </a>
      
      <?php if ($linguagem === 'php'): ?>
        <a href="<?php echo $arquivo; ?>" class="btn-success">
          <i class="fa fa-play"></i> Executar Script
        </a>
      <?php endif; ?>
      
      <button onclick="copiarCodigo()" class="btn-secondary">
        <i class="fa fa-copy"></i> Copiar Código
      </button>
      
      <a href="<?php echo $arquivo; ?>" download class="btn-secondary">
        <i class="fa fa-download"></i> Baixar Arquivo
      </a>
    </div>

    <!-- Informações Adicionais -->
    <div class="w3-panel w3-light-grey w3-leftbar w3-border-grey" style="margin-top: 30px;">
      <h4><i class="fa fa-lightbulb-o"></i> Dicas de Navegação:</h4>
      <p><strong>Para scripts PHP:</strong> Use "Executar Script" para ver o resultado em ação</p>
      <p><strong>Para scripts Python:</strong> Estes são executados pelos PHP's correspondentes</p>
      <p><strong>Sintaxe colorida:</strong> O código é destacado automaticamente para melhor leitura</p>
    </div>
  <?php endif; ?>
</div>

<script>
// Aplicar syntax highlighting
hljs.highlightAll();

// Função para copiar código
function copiarCodigo() {
    const codigo = `<?php echo addslashes($conteudo); ?>`;
    navigator.clipboard.writeText(codigo).then(function() {
        alert('Código copiado para a área de transferência!');
    }, function(err) {
        console.error('Erro ao copiar: ', err);
    });
}

// Números de linha (opcional - pode ser pesado para arquivos grandes)
function adicionarNumerosLinha() {
    const pre = document.querySelector('.code-content');
    const linhas = pre.textContent.split('\n');
    pre.innerHTML = linhas.map((linha, i) => 
        `<span style="color: #5c6370; margin-right: 15px; user-select: none;">${(i + 1).toString().padStart(3, ' ')}</span>${linha}`
    ).join('\n');
}

// Descomente a linha abaixo se quiser números de linha (pode ser lento para arquivos grandes)
// adicionarNumerosLinha();
</script>
</body>
</html>
