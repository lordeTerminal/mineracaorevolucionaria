<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

?>
<!DOCTYPE html>
<html>
<head>
<title>data mining</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>
<body>
<div class="w3-container">
  <h1>Ferramenta de mineração - Grandes Momentos! - Dashboard do <?php echo $_SESSION['user_name']; ?></h1>

  <div class="w3-padding w3-xlarge w3-teal">
    <a href="dashboard.php"><i class="fa fa-home"></i></a>
    <a href="desviopadrao.php"><i class="fa fa-search"></i></a>
    <a href="dados.php"><i class="fa fa-cloud"></i></a>
    <a href="raw.php"><i class="fa fa-trash"></i></a>
    <a href="logout.php"><i class="fa fa-sign-out-alt"></i></a>
    Seja bem vindo <?php echo $_SESSION['user_name']; ?> !
  </div>


<p>
  <button class="w3-btn w3-blue w3-xlarge">
    <a href="dados.php"><i class="fa fa-database"></i> Ver dados</a>
  </button>
</p>

<p>
  <button class="w3-btn w3-blue w3-xlarge">
    <a href="raw.php"><i class="fa fa-code"></i> Dados puros</a>
  </button>
</p>

<p>
  <button class="w3-btn w3-blue w3-xlarge">
    <a href="desviopadrao.php"><i class="fa fa-chart-line"></i> Desvio padrão</a>
  </button>
</p>

<p>
  <button class="w3-btn w3-blue w3-xlarge">
    <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Deslogar</a>
  </button>
</p>

</body>
</html>
