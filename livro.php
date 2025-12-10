<?php
// cabeçalho
$titulopagina = "BibliOS - Livros";
require_once "templates/header.php";
?>
<link rel="icon" href="img/open-book.png" />
<?php

//verificação de usuario logado
if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

// trecho de inclusão de livro
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nomeLivro'], $_POST['isbn'], $_POST['disponibilidade'], $_POST['genero'], $_POST['autor'], $_POST['acao'])) {
        $nomeLivro = $_POST['nomeLivro'];
        $isbn = $_POST['isbn'];
        $disponibilidade = (int) $_POST['disponibilidade'];
        $autor = $_POST['autor'];
        $genero = $_POST['genero'];
        $acao = $_POST['acao'];

        if ($acao == 'salvar') {
            $conexao = conectar();
            $sql = "INSERT INTO livro (nomeLivro, isbn, disponibilidade, autor, genero) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ssiss", $nomeLivro, $isbn, $disponibilidade, $autor, $genero);
            mysqli_stmt_execute($stmt);
            mysqli_close($conexao);

            header("Location: livro.php");
            exit;
        }
    }
}

// trecho de limpeza
if (isset($_GET['limpar']) && $_GET['limpar'] == 'true') {
    $_SESSION['grupoMensagem'] = [];
    header("Location: livro.php");
    exit;
}

// consulta livros no banco de dados
$conexao = conectar();
$livros = [];

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$campo = isset($_GET['campo']) ? $_GET['campo'] : 'nomeLivro';

if ($busca !== '') {
    $sql = "SELECT * FROM livro WHERE $campo LIKE ? ORDER BY nomeLivro";
    $stmt = mysqli_prepare($conexao, $sql);
    $termo_busca = "%" . $busca . "%";
    mysqli_stmt_bind_param($stmt, 's', $termo_busca);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT * FROM livro ORDER BY nomeLivro";
    $resultado = mysqli_query($conexao, $sql);
}
if ($resultado && mysqli_num_rows($resultado) > 0) {
    $livros = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
}
mysqli_close($conexao);

?>
<div class="page-layout-produto">
    <div class="form-container">
        <h1>Cadastro de Livros</h1>
        <form action="livro.php" method="POST">
            <p><label for="nomeLivro">Nome do Livro: </label>
                <input type="text" id="nomeLivro" name="nomeLivro" required>
            </p>
            <p><label for="isbn">ISBN: </label>
                <input type="text" id="isbn" name="isbn" required>
            </p>
            <p><label for="autor">Autor: </label>
                <input type="text" name="autor" id="autor">
            </p>
            <p><label for="genero">Gênero: </label>
                <input type="text" name="genero" id="genero">
            </p>
            <p><label for="disponibilidade">Disponibilidade: </label>
                <input type="number" name="disponibilidade" id="disponibilidade">
            </p>

            <button type="submit" name="acao" value="salvar">Salvar</button>
        </form>
    </div>

    <div class="list-container">
        <h1>Nossos Livros</h1>

        <!-- trecho de busca de livro -->
        <form action="livro.php" method="get" class="search-form">
            <input type="text" name="busca" placeholder="Buscar livros...">
            <select name="campo">
                <option value="nomeLivro" <?= $campo == 'nomeLivro' ? 'selected' : '' ?>>Título</option>
                <option value="autor" <?= $campo == 'autor' ? 'selected' : '' ?>>Autor</option>
                <option value="genero" <?= $campo == 'genero' ? 'selected' : '' ?>>Gênero</option>
            </select>
            <button type="submit" name="acao" value="buscar">Buscar</button>
            <?php if ($busca !== ''): ?>
                <button class="btn-clean"><a href="livro.php">Limpar Pesquisa</a></button>
            <?php endif; ?>
        </form>

        <!-- trecho de exibição dos livros OBS:TERMINAR DE FAZER(NÃO MODIFICADO AINDA)-->
        <?php if (count($livros) > 0): ?>
            <div class="product-grid">
                <?php foreach ($livros as $livro): ?>
                    <div class="product-card">
                        <h3><?= $livro['nomeLivro'] ?></h3>
                        <p><strong>ISBN:</strong> <?= $livro['isbn'] ?></p>
                        <p><strong>Autor:</strong> <?= $livro['autor'] ?></p>
                        <p><strong>Gênero:</strong> <?= $livro['genero'] ?></p>
                        <p><strong>Disponibilidade:</strong> <?= $livro['disponibilidade'] ?></p>
                        <div class="product-actions">
                            <a href="livro_editar.php?id=<?= $livro['idLivro'] ?>" class="btn-edit">Editar</a>
                            <a href="livro_excluir.php?id=<?= $livro['idLivro'] ?>" class="btn-delete"
                                onclick="return confirm('Tem certeza que deseja excluir este livro?')">Excluir</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Nenhum livro cadastrado no banco de dados.</p>
        <?php endif; ?>
    </div>
</div>
<a href="index.php">Voltar para página inicial</a>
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