<?php
// cabeçalho
$titulopagina = "BibliOS - Leitor";
require_once "templates/header.php";
?>
<link rel="icon" href="img/open-book.png" />

<?php
// Verificação de usuário logado
if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

$mensagem = "";

// CADASTRAR LEITOR 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['nomeLeitor'], $_POST['nascimento'], $_POST['cpf'], $_POST['email'], $_POST['endereco'], $_POST['telefone'], $_POST['acao'])) {

        $nomeLeitor = $_POST['nomeLeitor'];
        $nascimento = $_POST['nascimento'];
        $cpf = $_POST['cpf'];
        $email = $_POST['email'];
        $endereco = $_POST['endereco'];
        $telefone = $_POST['telefone'];
        $acao = $_POST['acao'];

        if ($acao == 'salvar') {

            $conexao = conectar();

            $sql = "INSERT INTO leitor (nomeLeitor, nascimento, cpf, email, endereco, telefone) 
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ssssss", $nomeLeitor, $nascimento, $cpf, $email, $endereco, $telefone);

            mysqli_stmt_execute($stmt);
            mysqli_close($conexao);

            header("Location: leitor.php");
            exit;
        }
    }
}

//  LIMPAR BUSCA 
if (isset($_GET['limpar']) && $_GET['limpar'] == true) {
    $_SESSION['grupoMensagem'] = [];
    header("Location: leitor.php");
    exit;
}

//  CONSULTAR LEITORES 
$conexao = conectar();
$leitores = [];

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$campo = isset($_GET['campo']) ? $_GET['campo'] : 'nomeLeitor';

if ($busca !== '') {
    $sql = "SELECT * FROM leitor WHERE $campo LIKE ? ORDER BY nomeLeitor";
    $stmt = mysqli_prepare($conexao, $sql);
    $termo_busca = "%" . $busca . "%";
    mysqli_stmt_bind_param($stmt, 's', $termo_busca);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

} else {
    $sql = "SELECT * FROM leitor ORDER BY nomeLeitor";
    $resultado = mysqli_query($conexao, $sql);
}

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $leitores = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
}

mysqli_close($conexao);
?>
<div>
<div class="page-layout-produto">
 
    <div class="form-container">
        <h1>Cadastro de Leitores</h1>

        <form action="leitor.php" method="POST">
            <label>Nome:</label>
            <input type="text" name="nomeLeitor" required><br><br>

            <label>Nascimento:</label>
            <input type="date" name="nascimento" required><br><br>

            <label>CPF:</label>
            <input type="text" name="cpf"><br><br>

            <label>Email:</label>
            <input type="text" name="email" required><br><br>

            <label>Endereço:</label>
            <input type="text" name="endereco" required><br><br>

            <label>Telefone:</label>
            <input type="text" name="telefone" required><br><br>

            <button type="submit" name="acao" value="salvar">Salvar</button>
        </form>
    </div>

    <div class="list-container">

        <h1>Nossos Leitores</h1>

        <form action="leitor.php" method="get" class="search-form">
            <input type="text" name="busca" placeholder="Buscar leitores...">

            <select name="campo">
                <option value="nomeLeitor" <?= $campo == 'nomeLeitor' ? 'selected' : '' ?>>Nome</option>
                <option value="telefone" <?= $campo == 'telefone' ? 'selected' : '' ?>>Telefone</option>
                <option value="email" <?= $campo == 'email' ? 'selected' : '' ?>>Email</option>
            </select>

            <button type="submit" name="acao" value="buscar">Buscar</button>

            <?php if ($busca !== ''): ?>
                <button class="btn-clean"><a href="livro.php">Limpar Pesquisa</a></button>
            <?php endif; ?>
        </form>

        <?php if (count($leitores) > 0): ?>
            <div class="product-grid">
                <?php foreach ($leitores as $leitor): ?>
                    <div class="product-card">
                        <h3><?= $leitor['nomeLeitor'] ?></h3>
                        <p><strong>Nascimento:</strong> <?= $leitor['nascimento'] ?></p>
                        <p><strong>CPF:</strong> <?= $leitor['cpf'] ?></p>
                        <p><strong>Email:</strong> <?= $leitor['email'] ?></p>
                        <p><strong>Endereço:</strong> <?= $leitor['endereco'] ?></p>
                        <p><strong>Telefone:</strong> <?= $leitor['telefone'] ?></p>

                        <div class="product-actions">
                            <a href="leitor_editar.php?id=<?= $leitor['idLeitor'] ?>" class="btn-edit">Editar</a>
                            <a href="leitor_excluir.php?id=<?= $leitor['idLeitor'] ?>" class="btn-delete"
                                onclick="return confirm('Tem certeza que deseja excluir este leitor?')">Excluir</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <p>Nenhum leitor cadastrado.</p>
        <?php endif; ?>
    </div>
</div>
    <div>
    <a href="index.php">Voltar para página principal</a>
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
</div>