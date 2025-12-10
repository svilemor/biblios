<?php
$titulopagina = "BibliOS - Movimentos";
require_once "templates/header.php";
require_once 'config/conexao.php';

if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

$mensagem = "";

$conexao = conectar();

$sqllivro = 'SELECT idLivro, nomeLivro, isbn, disponibilidade, autor, genero FROM livro ORDER BY nomeLivro';
$resultado = mysqli_query($conexao, $sqllivro);
$lista_livros = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

$sqlleitor = 'SELECT idLeitor, nomeLeitor, nascimento, cpf, email, telefone FROM leitor ORDER BY nomeLeitor';
$resultado = mysqli_query($conexao, $sqlleitor);
$lista_leitores = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

$sqlmovimento = '
SELECT 
movimento.*, 
livro.nomeLivro, 
livro.disponibilidade AS disponibilidadeLivro,
leitor.nomeLeitor
FROM movimento  
INNER JOIN Leitor ON movimento.idLeitor = leitor.idLeitor 
INNER JOIN livro ON movimento.idLivro = livro.idLivro 
ORDER BY dataMovimento DESC 
';
$resultado = mysqli_query($conexao, $sqlmovimento);
$lista_movimentos = mysqli_fetch_all($resultado, MYSQLI_ASSOC);

mysqli_close($conexao);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao'], $_POST['idLivro'])) {

    $idLivro = (int) $_POST['idLivro'];
    $acao = $_POST['acao'];

    $conexao = conectar();
    $sql = 'SELECT disponibilidade FROM livro WHERE idLivro = ?';
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $idLivro);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $livro = mysqli_fetch_assoc($resultado);
    mysqli_close($conexao);

    if (!$livro) {
        $mensagem = 'Livro não encontrado.';
    } else {
        $disponibilidade_atual = (int) $livro['disponibilidade'];

        if ($acao == 'registrar' && isset($_POST['idLeitor'], $_POST['previsaoDevolucao'], $_POST['observacao'])) {

            if ($disponibilidade_atual > 0) {

                $idLeitor = (int) $_POST['idLeitor'];
                $previsaoDevolucao = $_POST['previsaoDevolucao'];
                $observacao = $_POST['observacao'];
                $tipoMovimento = 'Empréstimo';
                $disponibilidade_movimento = $disponibilidade_atual;

                $novadisponibilidade = $disponibilidade_atual - 1;

                $conexao = conectar();
                $sql = 'UPDATE livro SET disponibilidade = ? WHERE idLivro = ?';
                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($stmt, 'ii', $novadisponibilidade, $idLivro);
                mysqli_stmt_execute($stmt);
                mysqli_close($conexao);

                $conexao = conectar();
                $sql = 'INSERT INTO movimento (idLivro, idLeitor, tipoMovimento, dataMovimento, disponibilidade, observacao, previsaoDevolucao) VALUES (?, ?, ?, NOW(), ?, ?, ?)';
                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($stmt, 'iissss', $idLivro, $idLeitor, $tipoMovimento, $disponibilidade_movimento, $observacao, $previsaoDevolucao);
                mysqli_stmt_execute($stmt);
                mysqli_close($conexao);

                $mensagem = 'Acervo atualizado. Nova disponibilidade: ' . $novadisponibilidade;
            } else {
                $mensagem = 'Livro indisponível para empréstimo.';
            }

        } elseif ($acao == 'devolucao' && isset($_POST['idMovimento'])) {

            $idMovimento = (int) $_POST['idMovimento'];
            $novadisponibilidade = $disponibilidade_atual + 1;

            $conexao = conectar();
            $sql = 'UPDATE livro SET disponibilidade = ? WHERE idLivro = ?';
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, 'ii', $novadisponibilidade, $idLivro);
            mysqli_stmt_execute($stmt);

            $sql = 'UPDATE movimento SET dataDevolucao = NOW() WHERE idMovimento = ?';
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, 'i', $idMovimento);
            mysqli_stmt_execute($stmt);
            mysqli_close($conexao);

            $mensagem = 'Devolução registrada com sucesso. Nova disponibilidade: ' . $novadisponibilidade;
        }
    }

    header("Location: movimento.php");
    exit;
}

?>
<div class="page-layout-produto">
    <div class="form-container">
        <h1>Registrar Movimentação</h1>
        <form action="movimento.php" method="post">

            <label for="">Livro:</label>
            <select name="idLivro" required>
                <option value="">Escolha um Livro</option>
                <?php foreach ($lista_livros as $itemlivro): ?>
                    <option value="<?= $itemlivro['idLivro'] ?>">
                        <?= $itemlivro['nomeLivro'] ?>
                        (Disponibilidade: <?= $itemlivro['disponibilidade'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="">Leitor:</label>
            <select name="idLeitor" required>
                <option value="">Escolha um Leitor</option>
                <?php foreach ($lista_leitores as $itemLeitor): ?>
                    <option value="<?= $itemLeitor['idLeitor'] ?>">
                        <?= $itemLeitor['nomeLeitor'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="">Previsão de Devolução:</label>
            <input type="date" name="previsaoDevolucao" required>
            <br><br>

            <label for="">Observação:</label>
            <input type="text" name="observacao">

            <button type="submit" name="acao" value="registrar">Registrar Empréstimo</button>
        </form>
    </div>

    <div class="list-container">
        <h1>Nossos Movimentos</h1>

        <?php if (count($lista_movimentos) > 0): ?>
            <div class="product-grid">
                <?php foreach ($lista_movimentos as $movimento): ?>
                    <div class="product-card">
                        <h3><?= $movimento['nomeLivro'] ?></h3>
                        <p><strong>Leitor:</strong><span><?= $movimento['nomeLeitor'] ?></span></p>

                        <p><strong>Tipo:</strong>
                        <span><?= $movimento['tipoMovimento'] ?></span></p>

                        <p><strong>Disponibilidade Registrada:</strong>
                        <span><?= $movimento['disponibilidade'] ?></span></p>

                        <p><strong>Data de Empréstimo:</strong>
                        <span><?= $movimento['dataMovimento'] ?></span></p>

                        <p><strong>Observação:</strong>
                        <span><?= $movimento['observacao'] ?></span></p>

                        <p><strong>Previsão de Devolução:</strong>
                        <span><?= $movimento['previsaoDevolucao'] ?></span></p>

                        <p><strong>Data de Devolução:</strong>
                        <span><?= $movimento['dataDevolucao'] ? $movimento['dataDevolucao'] : 'Pendente' ?></span></p>

                        <?php if (empty($movimento['dataDevolucao'])): ?>
                            <div class="product-actions">
                                <form action="movimento.php" method="post">
                                    <input type="hidden" name="acao" value="devolucao">
                                    <input type="hidden" name="idLivro" value="<?= $movimento['idLivro'] ?>">
                                    <input type="hidden" name="idMovimento" value="<?= $movimento['idMovimento'] ?>">
                                    <button type="submit">Registrar Devolução</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Nenhum movimento cadastrado no banco de dados.</p>
        <?php endif; ?>
    </div>
</div>

<a href="index.php">Voltar para página inicial</a>
<?php require_once "templates/footer.php"; ?>