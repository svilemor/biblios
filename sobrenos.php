<?php
// cabeçalho
$titulopagina = "BibliOS - Sobre Nós";
require_once "templates/header.php";
?>
<link rel="icon" href="img/open-book.png" />
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sobre Nós - BibliOS</title>

</head>

<body>
<center>
  <header>
    <div>
      <img src="img/logo.png" width="120px" alt="Logo BibliOS" />
    </div>
    <h3>BibliOS - Sua Biblioteca Digital</h3>
  </header>
</center>
  <br /><br />
 <div class="container">
  <main>
    <h2>Sobre Nós</h2>
    <p>
      A <strong>BibliOS</strong> é mais do que uma simples coleção de livros
      online; é a biblioteca digital inovadora e acessível da nossa escola,
      projetada para transformar a maneira como alunos e professores interagem
      com o conhecimento. Nosso objetivo é democratizar o acesso à informação,
      oferecendo um universo de recursos educacionais na ponta dos seus dedos,
      24 horas por dia, 7 dias por semana.
    </p>

    <p>
      Na bibliOS, sua comunidade escolar encontra um vasto e crescente acervo
      digital. Ele é cuidadosamente organizado para incluir uma seleção
      diversificada de livros e e-books, abrangendo desde a literatura
      clássica e contemporânea até títulos que complementam diretamente o
      currículo. Além disso, a plataforma disponibiliza materiais didáticos
      essenciais, como apostilas e guias de estudo, juntamente com recursos
      multimídia dinâmicos — vídeos educativos, audiolivros, podcasts e
      infográficos — que tornam o processo de aprendizagem mais envolvente.
      Professores e alunos também têm acesso a periódicos e revistas
      atualizadas, essenciais para pesquisa e aprofundamento.
    </p>

    <p>
      Acreditamos firmemente que a educação moderna exige flexibilidade e
      inclusão, e a bibliOS foi desenvolvida para atender a essa necessidade.
      Ela garante acessibilidade ilimitada, permitindo que você diga adeus aos
      limites físicos da biblioteca tradicional e acesse todo o conteúdo de
      qualquer dispositivo — computador, tablet ou smartphone. Nosso design
      intuitivo e recursos interativos visam incentivar o hábito da leitura e
      da pesquisa autônoma, capacitando cada aluno a ser o protagonista do seu
      próprio aprendizado. Para os educadores, a plataforma oferece um
      poderoso suporte, facilitando a busca rápida por materiais de apoio, a
      montagem de planos de aula ricos em recursos digitais e a indicação de
      leituras específicas para as turmas. Por fim, ao digitalizar nosso
      acervo, reforçamos nosso compromisso com a sustentabilidade, reduzindo o
      consumo de papel.
    </p>

    <p>
      A BibliOS é o futuro do aprendizado em nossa escola. Conecte-se ao
      conhecimento, explore novas ideias e prepare-se para o sucesso acadêmico
      com a sua biblioteca digital! <br />
      <br />Seja bem-vindo à BibliOS. O conhecimento está a apenas um clique
      de distância!
    </p>
  </main>
  </div>

  <a href="index.php">⬅ Voltar para a página inicial</a>
</body>
<footer>© 2025 BibliOS - Sistema de Biblioteca Digital</footer>

</html>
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