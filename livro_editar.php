<?php
// cabeçalho
$titulopagina = "BibliOS - Livros";
require_once "templates/header.php";
?>
<link rel="icon" href="img/open-book.png" />
<?php

// verificação de usuario logado
if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

// bloco de edição no banco de dados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['nomeLivro'], $_POST['idLivro'], $_POST['isbn'], $_POST['disponibilidade'], $_POST['autor'], $_POST['genero'], $_POST['acao'])) {
        $nomeLivro = $_POST['nomeLivro'];
        $idLivro = (int) $_POST['idLivro'];
        $isbn = $_POST['isbn'];
        $disponibilidade = (int) $_POST['disponibilidade'];
        $autor = $_POST['autor'];
        $genero = $_POST['genero'];
        $acao = $_POST['acao'];

        if ($acao == 'salvar') {
            $conexao = conectar();
            $sql = "UPDATE livro SET nomeLivro = ?, isbn = ?, disponibilidade = ?, autor = ?, genero = ? WHERE idLivro = ?";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ssissi", $nomeLivro, $isbn, $disponibilidade, $autor, $genero, $idLivro);
            mysqli_stmt_execute($stmt);
            mysqli_close($conexao);

            header("Location: livro.php");
            exit;
        }
    }
}

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$livro = null;

if ($id > 0) {
    $conexao = conectar();
    $sql = "SELECT * FROM livro WHERE idLivro = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $livro = mysqli_fetch_assoc($resultado);
    mysqli_close($conexao);
}

// Se o Livro não for encontrado, redireciona
if (!$livro) {
    header('Location: livro.php');
    exit;
}

?>
<div class="page-layout-produto">
    <div class="form-container">
        <h1>Edição de Livros</h1>
        <form action="livro_editar.php" method="POST">
            <input type="hidden" id="idLivro" name="idLivro" value="<?= $livro['idLivro'] ?>" required></p>
            <p><label for="nomeLivro">Nome do Livro:</label>
                <input type="text" id="nomeLivro" name="nomeLivro" value="<?= $livro['nomeLivro'] ?>" required>
            </p>
            <p><label for="isbn">ISBN:</label>
                <input type="text" id="isbn" name="isbn" value="<?= $livro['isbn'] ?>" required>
            </p>
            <p><label for="autor">Autor:</label>
                <input type="text" id="autor" name="autor" value="<?= $livro['autor'] ?>" required>
            </p>
            <p><label for="genero">Gênero:</label>
                <input type="text" name="genero" id="genero" value="<?= $livro['genero'] ?>" required>
            </p>
            <p><label for="disponibilidade">disponibilidade:</label>
                <input type="text" name="disponibilidade" id="disponibilidade" value="<?= $livro['disponibilidade'] ?>" required>
            </p>
            <button type="submit" name="acao" value="salvar">Salvar</button>
        </form>
    </div>
</div>
<?php require_once "templates/footer.php"; ?>