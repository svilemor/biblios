<?php
// cabeçalho
$titulopagina = "BibliOS - Login";
require_once "templates/header.php";
require_once "config/conexao.php";
?>
<link rel="icon" href="img/open-book.png" />
<?php


$mensagemerro = "";
$classe_css = "";

// EDITAR BANCO DE DADOS

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['usuario'], $_POST['senha'], $_POST['acao'])) {
        $usuario = $_POST['usuario'];
        $senha = $_POST['senha'];
        $acao = $_POST['acao'];

        if ($acao == "acessar") {
            if (!empty($usuario) && !empty($senha)) {
                $conexao = conectar();
                $sql = "SELECT * FROM usuario WHERE usuario = ?";
                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($stmt, "s", $usuario);
                mysqli_stmt_execute($stmt);
                $resultado = mysqli_stmt_get_result($stmt);
                mysqli_close($conexao);

                if (mysqli_num_rows($resultado) > 0) {
                    $entrar = mysqli_fetch_assoc($resultado);
                    if ($entrar['senha'] == $senha) {
                        $_SESSION['usuariologado'] = $usuario;
                        $mensagemerro = "Login realizado com sucesso";
                        header('Location: index.php');
                        exit;
                    } else {
                        $mensagemerro = "Usuário ou Senha incorretos";
                    }
                } else {
                    $mensagemerro = "Usuário ou Senha incorretos";
                }
            } else {
                $mensagemerro = "Preencha o nome do usuário e a senha";
            }
        }
    }
}
?>

<div class="container">
    <h1>Acesso ao Sistema</h1>
    <form action="login.php" method="POST">
        <label>Usuário: </label> 
        <input type="text" name="usuario" placeholder="Usuário" required><br><br>
        <label>Senha: </label> 
        <input type="password" name="senha" placeholder="Senha" required> <br><br>
        <button type="submit" name="acao" value="acessar">Acessar</button>
    </form>
    <?php if (!empty($mensagemerro)): ?>
        <div class="mensagem <?= $classe_css ?>">
            <p><?= $mensagemerro ?></p>
        </div>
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