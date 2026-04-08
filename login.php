<?php
include "config/config.php";
include "data/dados.php";

$erro = "";

if ($_POST) {
    $usuario_digitado = $_POST['usuario'];
    $senha_digitada = $_POST['senha'];

    foreach ($usuarios as $user) {
        if ($usuario_digitado == $user['usuario'] && $senha_digitada == $user['senha']) {
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['perfil'] = $user['perfil'];
            header("Location: pages/dashboard.php");
            exit;
        }
    }
    $erro = "Usuário ou senha incorretos!";
}
?>

<?php include "includes/header.php"; ?>

<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body">
                <h3 class="text-center">Login</h3>
                <?php if($erro): ?>
                    <div class="alert alert-danger"><?php echo $erro; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label>Usuário</label>
                        <input type="text" name="usuario" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Senha</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Entrar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>