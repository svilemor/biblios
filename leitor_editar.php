<?php
$titulopagina = "BibliOS - Leitor";
require_once "templates/header.php";
?>
<link rel="icon" href="img/open-book.png" />

<?php
// Verificação de login
if (!isset($_SESSION['usuariologado'])) {
    header('Location: login.php');
    exit;
}

// SALVAR EDIÇÃO 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        isset($_POST['idLeitor'], $_POST['nomeLeitor'], $_POST['nascimento'], $_POST['cpf'], $_POST['email'], $_POST['endereco'],  $_POST['telefone'], $_POST['acao'])) {

        $idLeitor = $_POST['idLeitor'];
        $nomeLeitor = $_POST['nomeLeitor'];
        $nascimento = $_POST['nascimento'];
        $cpf = $_POST['cpf'];
        $email = $_POST['email'];
        $endereco = $_POST['endereco'];
        $telefone = $_POST['telefone'];
        $acao = $_POST['acao'];

        if ($acao == 'salvar') {
            $conexao = conectar();
            $sql = "UPDATE leitor SET nomeLeitor = ?, nascimento = ?, cpf = ?, email = ?, endereco = ?, telefone = ? WHERE idLeitor = ?";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ssssssi",$nomeLeitor, $nascimento, $cpf, $email, $endereco, $telefone, $idLeitor );
            mysqli_stmt_execute($stmt);
            mysqli_close($conexao);

            header("Location: leitor.php");
            exit;
        }
    }
}

// BUSCAR LEITOR PARA EDITAR 
$id = isset($_GET['id']) ? $_GET['id'] : 0;
$leitor = null;

if ($id > 0) {
    $conexao = conectar();
    $sql = "SELECT * FROM leitor WHERE idLeitor = ?";
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $leitor = mysqli_fetch_assoc($resultado);
    mysqli_close($conexao);
}
if (!$leitor) {
    header('Location: leitor.php');
    exit;
}
?>

<div class="page-layout-produto">
    <div class="form-container">
        <h1>Edição de Leitores</h1>

        <form action="leitor_editar.php" method="POST">
            <input type="hidden" name="idLeitor" value="<?= $leitor['idLeitor'] ?>">
            <p><label>Nome:</label>
                <input type="text" name="nomeLeitor" value="<?= $leitor['nomeLeitor'] ?>" required>
            </p>
            <p><label>Nascimento:</label>
                <input type="date" name="nascimento" value="<?= $leitor['nascimento'] ?>" required>
            </p>
            <p><label>CPF:</label>
                <input type="text" name="cpf" value="<?= $leitor['cpf'] ?>" required>
            </p>
            <p><label>Email:</label>
                <input type="text" name="email" value="<?= $leitor['email'] ?>" required>
            </p>
            <p><label>Endereço:</label>
                <input type="text" name="endereco" value="<?= $leitor['endereco'] ?>" required>
            </p>
            <p><label>Telefone:</label>
                <input type="text" name="telefone" value="<?= $leitor['telefone'] ?>" required>
            </p>
            <button type="submit" name="acao" value="salvar">Salvar</button>
        </form>
    </div>
</div>

<?php require_once "templates/footer.php"; ?>