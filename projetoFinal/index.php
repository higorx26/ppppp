<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>VetSaúde - Cuidamos do Seu Amigo</title>
  <link rel="stylesheet" href="css/style1.css">
</head>
<body>
<header>
  <nav class="navbar">
    <div class="logo">
      <img src="imagem/PegadaIcon.png" alt="Logo VetSaúde" />
      VetSaúde
    </div>
    <ul class="nav-links">
      <li class="homeButton"><a href="index.php">Home</a></li>
      <li><a href="servicos.html">Serviços</a></li>
      <li><a href="sobrenos.html">Sobre Nós</a></li>

      <?php if(isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'cliente'): ?>
        <a href="agendar.php" class="actionButton" id="agendar-btn-nav">Agendar Consulta</a>
      <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="cadastro.php">Cadastro</a></li>
      <?php endif; ?>

    </ul>
  </nav>
</header>

<main>
  <section class="apresentacao">
    <div class="apresentacaoContent">
      <h1>Cuidamos dos Seus Melhores Amigos.</h1>
      <p>Bem-vindo à VetSaúde - Sua Parceira em Saúde Animal.<br>
      Cuidando de cães e gatos com amor e dedicação.</p>
      <div class="apresentacaoButtons">
        <a href="servicos.html" class="actionButton primary">Conheça Nossos Serviços</a>
        <?php if(isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] === 'cliente'): ?>
          <a href="agendar.php" class="actionButton secondary" id="primeiraConsultaButton">
            Agende já Sua Primeira Consulta
          </a>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>
</body>
</html>
