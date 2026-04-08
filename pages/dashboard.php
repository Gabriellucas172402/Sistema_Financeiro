<?php
include "../config/config.php";
include "../includes/header.php"; 
include "../includes/menu.php";   


if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}
?>

<div class="row">
    <div class="col-md-12">
        <h2>Bem-vindo, <?php echo ucfirst($_SESSION['usuario']); ?>!</h2>
        <p class="text-muted">Perfil de acesso: <strong><?php echo $_SESSION['perfil']; ?></strong></p>
        <hr>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3 shadow">
            <div class="card-body">
                <h5 class="card-title">Contas a Receber</h5>
                <p class="card-text fs-2">R$ 2.500,00</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-danger mb-3 shadow">
            <div class="card-body">
                <h5 class="card-title">Contas a Pagar</h5>
                <p class="card-text fs-2">R$ 1.200,00</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3 shadow">
            <div class="card-body">
                <h5 class="card-title">Saldo Líquido</h5>
                <p class="card-text fs-2">R$ 1.300,00</p>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; 