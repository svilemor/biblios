<?php
$titulo_pagina = 'Página Inicial';
require_once 'templates/header.php';
?>

<link rel="icon" href="img/open-book.png" />

<title>BibliOS Dashboard</title>
<link rel="icon" href="img/open-book.png" />

</head>
<!--COLOCAR LOGO -->

<div class="container">
  <?php if (isset($_SESSION['usuariologado'])): ?>
    <!-- Conteúdo para usuário LOGADO -->
    <h1>Bem-vindo de volta, <?= htmlspecialchars($_SESSION['usuariologado']) ?>!</h1>
    <p>Você está na área administrativa do sistema. Use o menu abaixo para navegar.</p>

    <div class="dashboard">
      <a href="livro.php" class="card">
        <h2>Gerenciar Livros</h2>
        <p>Adicionar, editar e visualizar o catálogo de livros.</p>
      </a>

      <a href="leitor.php" class="card">
        <h2>Gerenciar Leitores</h2>
        <p>Adicionar, editar e visualizar a carteira de leitores.</p>
      </a>

      <a href="movimento.php" class="card">
        <h2>Gerenciar Empréstimos</h2>
        <p>Registrar empréstimos, devoluções e visualizar histórico.</p>
      </a>
    </div>

  <?php else: ?>

    <h1>Bem-vindo à BibliOS</h1>
    <p>A sua biblioteca virtual!</p>
    <p>Para gerenciar o sistema, por favor, faça o login.</p>
    <a href="login.php" class="cta-button">Ir para o Login</a>
  <?php endif; ?>
</div>

<!-- Plugin VLibras -->
<div vw class="enabled">
  <div vw-access-button class="active"></div>
  <div vw-plugin-wrapper>
    <div class="vw-plugin-top-wrapper"></div>
  </div>
</div>

<script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
<script>
  new window.VLibras.Widget('https://vlibras.gov.br/app');
</script>

<?php require_once "templates/footer.php"; ?>