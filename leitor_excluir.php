<?php
// cabeçalho
$titulopagina = "BibliOS - Leitor";
require_once "templates/header.php";
?>
<link rel="icon" href="img/open-book.png" />
<?php
//verificação de usuário logado
if (!isset($_SESSION['usuariologado'])) {
    header('Location: leitor.php');
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id > 0) {
    $conexao = conectar();
    $sql = 'DELETE FROM leitor WHERE idLeitor = ?';
    $stmt = mysqli_prepare($conexao, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    mysqli_close($conexao);
}

header('Location: leitor.php');
exit;
?>