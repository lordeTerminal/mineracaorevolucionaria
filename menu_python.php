<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Menu Python - Sistema de Mineração</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
    .dashboard-header { 
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); 
        color: white; 
        padding: 20px; 
        border-radius: 8px; 
        margin-bottom: 20px; 
    }
    .category-card { 
        background: white; 
        padding: 25px; 
        border-radius: 8px; 
        margin: 20px 0; 
        border-left: 5px solid #17a2b8;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .script-card { 
        background: #f8f9fa; 
        padding: 20px; 
        border-radius: 8px; 
        margin: 15px 0; 
        border: 1px solid #dee2e6;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .script-card:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }
    .btn-python { 
        background: #3776ab; 
        color: white; 
        padding: 10px 20px; 
        border: none; 
        border-radius: 5px; 
        cursor: pointer; 
        text-decoration: none; 
        display: inline-block; 
        transition: background 0.3s;
    }
    .btn-python:hover { 
        background: #2e5f8a; 
        color: white; 
        text-decoration: none;
    }
    .btn-info { 
        background: #17a2b8; 
        color: white; 
        padding: 8px 15px; 
        border: none; 
        border-radius: 5px; 
        cursor: pointer; 
        text-decoration: none; 
        display: inline-block; 
        font-size: 14px; 
        transition: background 0.3s;
    }
    .btn-info:hover { 
        background: #138496; 
        color: white; 
        text-decoration: none;
    }
    .python-icon { 
        color: #3776ab; 
        margin-right: 10px; 
        font-size: 20px;
    }
    .category-icon { 
        color: #17a2b8; 
        margin-right: 10px; 
        font-size: 24px;
    }
    .script-badge { 
        background: #6c757d; 
        color: white; 
        padding: 3px 8px; 
        border-radius: 12px; 
        font-size: 12px; 
        margin-left: 10px;
    }
    .feature-list { 
        margin: 10px 0; 
        padding-left: 20px;
    }
    .feature-list li { 
        margin: 5px 0; 
        color: #495057;
    }
</style>
</head>
<body>
<div class="w3-container">
  <div class="dashboard-header w3-center">
    <h1><i class="fa fa-python"></i> Menu de Scripts Python</h1>
    <h3>Central de Controle - Todos os PHP's que Invocam Python</h3>
  </div>

  <!-- Menu de Navegação -->
  <div class="w3-center w3-margin-bottom">
    <div class="w3-bar w3-light-grey w3-padding">
      <a href="dashboard.php" class="w3-bar-item w3-button"><i class="fa fa-home"></i> Dashboard</a>
      <a href="adicionar_linha.php" class="w3-bar-item w3-button"><i class="fa fa-plus"></i> Adicionar Linha</a>
      <a href="raw.php" class="w3-bar-item w3-button"><i class="fa fa-database"></i> Dados Crus</a>
    </div>
  </div>

  <!-- Categoria: Análise Básica -->
  <div class="category-card">
    <h2><i class="fa fa-chart-bar category-icon"></i> Análise Básica</h2>
    <p>Scripts fundamentais para análise de dados simples</p>
    
    <div class="script-card">
      <h3><i class="fa fa-calculator python-icon"></i> invocapython.php</h3>
      <p><strong>Descrição:</strong> Script básico de invocação Python para processamento simples</p>
      <div class="feature-list">
        <li>✅ Execução direta de scripts Python</li>
        <li>✅ Processamento básico de dados</li>
        <li>✅ Saída simples em texto</li>
      </div>
      <div class="w3-margin-top">
        <a href="invocapython.php" class="btn-python">
          <i class="fa fa-play"></i> Executar Script
        </a>
        <a href="ver_codigo.php?file=invocapython.php" class="btn-info">
          <i class="fa fa-code"></i> Ver Código
        </a>
      </div>
    </div>

    <div class="script-card">
      <h3><i class="fa fa-calculator python-icon"></i> relanumb.php</h3>
      <p><strong>Descrição:</strong> Processa múltiplas semanas e calcula correlações numéricas</p>
      <div class="feature-list">
        <li>✅ Processa semanas 1 a 4 automaticamente</li>
        <li>✅ Calcula matriz de correlações</li>
        <li>✅ Saída organizada por semana</li>
      </div>
      <div class="w3-margin-top">
        <a href="relanumb.php" class="btn-python">
          <i class="fa fa-play"></i> Executar Script
        </a>
        <a href="ver_codigo.php?file=relanumb.php" class="btn-info">
          <i class="fa fa-code"></i> Ver Código
        </a>
      </div>
    </div>
  </div>

  <!-- Categoria: Análise com Poder -->
  <div class="category-card">
    <h2><i class="fa fa-rocket category-icon"></i> Análise com Poder</h2>
    <p>Scripts avançados com análise detalhada e visualização</p>
    
    <div class="script-card">
      <h3><i class="fa fa-bolt python-icon"></i> invocapoder.php</h3>
      <p><strong>Descrição:</strong> Análise poderosa com Pandas - extrai colunas e correlações</p>
      <div class="feature-list">
        <li>✅ Identifica todas as colunas disponíveis</li>
        <li>✅ Calcula correlações entre variáveis numéricas</li>
        <li>✅ Interface web profissional</li>
        <li>✅ Detecção automática de coluna "lucro"</li>
      </div>
      <div class="w3-margin-top">
        <a href="invocapoder.php" class="btn-python">
          <i class="fa fa-play"></i> Executar Script
        </a>
        <a href="ver_codigo.php?file=invocapoder.php" class="btn-info">
          <i class="fa fa-code"></i> Ver Código
        </a>
      </div>
    </div>

    <div class="script-card">
      <h3><i class="fa fa-bolt python-icon"></i> poder.py</h3>
      <p><strong>Descrição:</strong> Script Python principal por trás do invocapoder.php</p>
      <div class="feature-list">
        <li>✅ Processamento com Pandas</li>
        <li>✅ Limpeza e normalização de dados</li>
        <li>✅ Cálculo de correlações matriciais</li>
      </div>
      <div class="w3-margin-top">
        <a href="ver_codigo.php?file=poder.py" class="btn-info">
          <i class="fa fa-code"></i> Ver Código Python
        </a>
      </div>
    </div>
  </div>

  <!-- Categoria: Análise Múltipla Avançada -->
  <div class="category-card">
    <h2><i class="fa fa-chart-line category-icon"></i> Análise Múltipla Avançada</h2>
    <p>Sistemas complexos com múltiplos arquivos e visualizações</p>
    
    <div class="script-card">
      <h3><i class="fa fa-layer-group python-icon"></i> invocapodermultiplo.php</h3>
      <p><strong>Descrição:</strong> Análise múltipla básica - processa 4 semanas em abas</p>
      <div class="feature-list">
        <li>✅ Interface com abas para cada semana</li>
        <li>✅ Processamento individual por arquivo</li>
        <li>✅ Layout organizado e responsivo</li>
      </div>
      <div class="w3-margin-top">
        <a href="invocapodermultiplo.php" class="btn-python">
          <i class="fa fa-play"></i> Executar Script
        </a>
        <a href="ver_codigo.php?file=invocapodermultiplo.php" class="btn-info">
          <i class="fa fa-code"></i> Ver Código
        </a>
      </div>
    </div>

    <div class="script-card">
      <h3><i class="fa fa-chart-line python-icon"></i> invocapodermultiplo_avancado.php</h3>
      <p><strong>Descrição:</strong> Versão avançada com gráficos overlapp e insights textuais</p>
      <div class="feature-list">
        <li>✅ Gráficos overlapp de múltiplas semanas</li>
        <li>✅ Análise textual automática de correlações</li>
        <li>✅ Insights inteligentes sobre relações entre colunas</li>
        <li>✅ Detecção de padrões e anomalias</li>
      </div>
      <div class="w3-margin-top">
        <a href="invocapodermultiplo_avancado.php" class="btn-python">
          <i class="fa fa-play"></i> Executar Script
        </a>
        <a href="ver_codigo.php?file=invocapodermultiplo_avancado.php" class="btn-info">
          <i class="fa fa-code"></i> Ver Código
        </a>
      </div>
    </div>

    <div class="script-card">
      <h3><i class="fa fa-robot python-icon"></i> invocapodermultiplo_revolucionario.php</h3>
      <p><strong>Descrição:</strong> Sistema revolucionário com detecção automática de novas colunas</p>
      <div class="feature-list">
        <li>🚨 Detecção automática de coluna "lucro"</li>
        <li>📊 Gráficos adaptativos baseados nos dados disponíveis</li>
        <li>💰 Análise específica de rentabilidade quando detecta lucro</li>
        <li>🎯 Sistema auto-adaptável que cresce com os dados</li>
      </div>
      <div class="w3-margin-top">
        <a href="invocapodermultiplo_revolucionario.php" class="btn-python">
          <i class="fa fa-play"></i> Executar Script
        </a>
        <a href="ver_codigo.php?file=invocapodermultiplo_revolucionario.php" class="btn-info">
          <i class="fa fa-code"></i> Ver Código
        </a>
      </div>
    </div>
  </div>

  <!-- Categoria: Scripts Python Avançados -->
  <div class="category-card">
    <h2><i class="fa fa-cogs category-icon"></i> Scripts Python Avançados</h2>
    <p>Os motores Python por trás da mágica</p>
    
    <div class="script-card">
      <h3><i class="fa fa-chart-bar python-icon"></i> poder_graficos.py</h3>
      <p><strong>Descrição:</strong> Geração de gráficos overlapp e análise básica</p>
      <div class="w3-margin-top">
        <a href="ver_codigo.php?file=poder_graficos.py" class="btn-info">
          <i class="fa fa-code"></i> Ver Código Python
        </a>
      </div>
    </div>

    <div class="script-card">
      <h3><i class="fa fa-chart-area python-icon"></i> poder_graficos_evoluido.py</h3>
      <p><strong>Descrição:</strong> Versão evoluída com detecção de lucro e múltiplos gráficos</p>
      <div class="feature-list">
        <li>✅ 4 gráficos em um único painel</li>
        <li>✅ Detecção automática de colunas novas</li>
        <li>✅ Análise específica de rentabilidade</li>
        <li>✅ Boxplot de distribuição de lucro</li>
      </div>
      <div class="w3-margin-top">
        <a href="ver_codigo.php?file=poder_graficos_evoluido.py" class="btn-info">
          <i class="fa fa-code"></i> Ver Código Python
        </a>
      </div>
    </div>
  </div>

  <!-- Resumo Estatístico -->
  <div class="w3-panel w3-light-blue w3-card-4">
    <h3><i class="fa fa-chart-pie"></i> Resumo do Sistema</h3>
    <div class="w3-row">
      <div class="w3-col m3 w3-center w3-padding">
        <h2>9</h2>
        <p>Scripts PHP</p>
      </div>
      <div class="w3-col m3 w3-center w3-padding">
        <h2>3</h2>
        <p>Scripts Python</p>
      </div>
      <div class="w3-col m3 w3-center w3-padding">
        <h2>4</h2>
        <p>Categorias</p>
      </div>
      <div class="w3-col m3 w3-center w3-padding">
        <h2>∞</h2>
        <p>Possibilidades</p>
      </div>
    </div>
  </div>
</div>
</body>
</html>
