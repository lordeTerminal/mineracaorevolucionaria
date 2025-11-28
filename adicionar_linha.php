<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$mensagem = "";
$erro = "";

// Processar o formulário se foi submetido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    $arquivo_selecionado = $_POST['arquivo'];
    $linha_dados = $_POST['linha_dados'];
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];
    
    // Verificar credenciais
    $servername = "localhost";
    $username = "root";
    $password = "golimar10*";
    $dbname = "fatec_cassino";
    
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $stmt = $conn->prepare("SELECT id, password FROM usuarios WHERE nome = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->bind_result($user_id, $stored_hashed_password);
    $stmt->fetch();
    
    if ($stored_hashed_password && password_verify($senha, $stored_hashed_password)) {
        // Credenciais corretas - adicionar linha
        if (file_exists($arquivo_selecionado)) {
            $linha_limpa = trim($linha_dados);
            // Verificar se a linha termina com quebra de linha
            if (substr($linha_limpa, -1) !== "\n") {
                $linha_limpa .= "\n";
            }
            
            if (file_put_contents($arquivo_selecionado, $linha_limpa, FILE_APPEND | LOCK_EX)) {
                $mensagem = "✅ Linha adicionada com sucesso ao arquivo: " . htmlspecialchars($arquivo_selecionado);
            } else {
                $erro = "❌ Erro ao escrever no arquivo. Verifique as permissões.";
            }
        } else {
            $erro = "❌ Arquivo não encontrado: " . htmlspecialchars($arquivo_selecionado);
        }
    } else {
        $erro = "❌ Credenciais inválidas! Acesso negado.";
    }
    
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Adicionar Linha - Sistema de Mineração</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
    .dashboard-header { 
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); 
        color: white; 
        padding: 20px; 
        border-radius: 8px; 
        margin-bottom: 20px; 
    }
    .form-container { 
        background: #f8f9fa; 
        padding: 30px; 
        border-radius: 8px; 
        margin: 20px 0; 
        border-left: 5px solid #dc3545;
    }
    .warning-box { 
        background: #fff3cd; 
        border: 2px solid #ffc107; 
        padding: 20px; 
        border-radius: 8px; 
        margin: 20px 0;
    }
    .success-box { 
        background: #d4edda; 
        border: 2px solid #28a745; 
        padding: 15px; 
        border-radius: 8px; 
        margin: 15px 0;
    }
    .error-box { 
        background: #f8d7da; 
        border: 2px solid #dc3545; 
        padding: 15px; 
        border-radius: 8px; 
        margin: 15px 0;
    }
    .form-group { 
        margin-bottom: 20px; 
    }
    .form-label { 
        font-weight: bold; 
        color: #343a40; 
        margin-bottom: 8px; 
        display: block;
    }
    .form-input, .form-select, .form-textarea { 
        width: 100%; 
        padding: 10px; 
        border: 2px solid #dee2e6; 
        border-radius: 5px; 
        font-size: 16px;
    }
    .form-textarea { 
        height: 100px; 
        font-family: 'Courier New', monospace;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus { 
        border-color: #dc3545; 
        outline: none; 
        box-shadow: 0 0 5px rgba(220, 53, 69, 0.3);
    }
    .btn-danger { 
        background: #dc3545; 
        color: white; 
        padding: 12px 30px; 
        border: none; 
        border-radius: 5px; 
        cursor: pointer; 
        font-size: 16px; 
        transition: background 0.3s;
    }
    .btn-danger:hover { 
        background: #c82333; 
    }
    .btn-secondary { 
        background: #6c757d; 
        color: white; 
        padding: 12px 30px; 
        border: none; 
        border-radius: 5px; 
        cursor: pointer; 
        font-size: 16px; 
        text-decoration: none; 
        display: inline-block; 
        transition: background 0.3s;
    }
    .btn-secondary:hover { 
        background: #5a6268; 
        color: white; 
        text-decoration: none;
    }
    .security-icon { 
        color: #dc3545; 
        margin-right: 10px; 
        font-size: 20px;
    }
    .file-info { 
        background: #e9ecef; 
        padding: 10px; 
        border-radius: 5px; 
        margin-top: 5px; 
        font-size: 14px; 
        color: #495057;
    }
</style>
</head>
<body>
<div class="w3-container">
  <div class="dashboard-header w3-center">
    <h1><i class="fa fa-database"></i> Adicionar Linha - Sistema de Mineração</h1>
    <h3>Área Restrita - Modificação de Dados</h3>
  </div>

  <!-- Menu de Navegação -->
  <div class="w3-center w3-margin-bottom">
    <div class="w3-bar w3-light-grey w3-padding">
      <a href="dashboard.php" class="w3-bar-item w3-button"><i class="fa fa-home"></i> Dashboard</a>
      <a href="invocapodermultiplo_revolucionario.php" class="w3-bar-item w3-button"><i class="fa fa-chart-line"></i> Análise Avançada</a>
      <a href="raw.php" class="w3-bar-item w3-button"><i class="fa fa-code"></i> Dados Crus</a>
    </div>
  </div>

  <!-- Mensagens de Sucesso/Erro -->
  <?php if ($mensagem): ?>
    <div class="success-box">
      <h4><i class="fa fa-check-circle"></i> Sucesso!</h4>
      <p><?php echo $mensagem; ?></p>
    </div>
  <?php endif; ?>
  
  <?php if ($erro): ?>
    <div class="error-box">
      <h4><i class="fa fa-exclamation-triangle"></i> Erro!</h4>
      <p><?php echo $erro; ?></p>
    </div>
  <?php endif; ?>

  <div class="form-container">
    <form method="POST" action="">
      <!-- Seleção de Arquivo -->
      <div class="form-group">
        <label class="form-label">
          <i class="fa fa-file-csv"></i> Selecione o Arquivo CSV:
        </label>
        <select name="arquivo" class="form-select" required>
          <option value="">-- Selecione um arquivo --</option>
          <option value="teste.csv">teste.csv (Dados Básicos)</option>
          <option value="semana1.csv">semana1.csv</option>
          <option value="semana2.csv">semana2.csv</option>
          <option value="semana3.csv">semana3.csv</option>
          <option value="semana4.csv">semana4.csv</option>
          <option value="lucrosemana1.csv">lucrosemana1.csv (Com Lucro)</option>
          <option value="lucrosemana2.csv">lucrosemana2.csv (Com Lucro)</option>
          <option value="lucrosemana3.csv">lucrosemana3.csv (Com Lucro)</option>
          <option value="lucrosemana4.csv">lucrosemana4.csv (Com Lucro)</option>
        </select>
        <div class="file-info">
          <i class="fa fa-info-circle"></i> Escolha o arquivo onde a linha será adicionada
        </div>
      </div>

      <!-- Dados da Linha -->
      <div class="form-group">
        <label class="form-label">
          <i class="fa fa-edit"></i> Dados da Linha (formato CSV):
        </label>
        <textarea name="linha_dados" class="form-textarea" placeholder="Exemplo: 45.50,7.50,masculino,sim,Domingo,almoço,2,15.80" required></textarea>
        <div class="file-info">
          <i class="fa fa-lightbulb-o"></i> Formato: total,gorjeta,genero,fumante,dia,refeicao,numero_pessoas,lucro (se aplicável)
        </div>
      </div>

      <!-- Aviso de Segurança -->
      <div class="warning-box">
        <h3><i class="fa fa-shield-alt security-icon"></i> AVISO DE SEGURANÇA</h3>
        <p><strong>ATENÇÃO, CAMARADA!</strong></p>
        <p>Fraudar ou adulterar dados é crime punível por lei federal.</p>
        <p>Se você está tentando fazer besteira, saiba que:</p>
        <ul>
          <li>✅ Eu sou ROOT - posso ver TUDO que acontece no sistema</li>
          <li>✅ O Professor Palha recebe alertas em tempo real</li>
          <li>✅ Todas as modificações são LOGADAS e AUDITADAS</li>
          <li>✅ Seu usuário e IP estão sendo monitorados</li>
        </ul>
        <p><strong>Pense bem antes de continuar!</strong></p>
      </div>

      <!-- Autenticação -->
      <div class="form-group">
        <label class="form-label">
          <i class="fa fa-user-shield"></i> Confirme Sua Identidade:
        </label>
        <div class="w3-row">
          <div class="w3-col m6 w3-padding-small">
            <input type="text" name="usuario" class="form-input" placeholder="Seu usuário" required>
          </div>
          <div class="w3-col m6 w3-padding-small">
            <input type="password" name="senha" class="form-input" placeholder="Sua senha" required>
          </div>
        </div>
        <div class="file-info">
          <i class="fa fa-lock"></i> Mesmo usuário e senha do login do sistema
        </div>
      </div>

      <!-- Botões -->
      <div class="w3-center" style="margin-top: 30px;">
        <button type="submit" name="confirmar" class="btn-danger">
          <i class="fa fa-exclamation-triangle"></i> CONFIRMAR ADIÇÃO DA LINHA
        </button>
        <a href="dashboard.php" class="btn-secondary">
          <i class="fa fa-times"></i> CANCELAR
        </a>
      </div>
    </form>
  </div>

  <!-- Informações de Ajuda -->
  <div class="w3-panel w3-light-grey w3-leftbar w3-border-grey" style="margin-top: 30px;">
    <h4><i class="fa fa-question-circle"></i> Como Usar:</h4>
    <p><strong>1.</strong> Selecione o arquivo CSV desejado</p>
    <p><strong>2.</strong> Digite os dados no formato correto (separados por vírgula)</p>
    <p><strong>3.</strong> Leia o aviso de segurança (sério mesmo!)</p>
    <p><strong>4.</strong> Confirme sua identidade com usuário e senha</p>
    <p><strong>5.</strong> Clique em "CONFIRMAR ADIÇÃO DA LINHA"</p>
    <p class="w3-small"><i class="fa fa-info-circle"></i> A nova linha será adicionada ao final do arquivo selecionado.</p>
  </div>
</div>
</body>
</html>
