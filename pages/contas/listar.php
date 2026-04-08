<?php
include "../../config/config.php";
include "../../data/dados.php";
include "../../includes/header.php";
include "../../includes/menu.php";

// Segurança: só entra se estiver logado
if (!isset($_SESSION['usuario'])) {
    header("Location: ../../login.php");
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Listagem de Contas</h2>
    <a href="cadastrar.php" class="btn btn-primary">Nova Conta</a>
</div>

<table class="table table-hover table-striped shadow-sm bg-white">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Descrição</th>
            <th>Valor</th>
            <th>Tipo</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($contas as $conta): ?>
            <tr>
                <td><?php echo $conta['id']; ?></td>
                <td><?php echo $conta['descricao']; ?></td>
                <td>R$ <?php echo number_format($conta['valor'], 2, ',', '.'); ?></td>
                <td>
                    <span class="badge <?php echo ($conta['tipo'] == 'Pagar') ? 'bg-danger' : 'bg-success'; ?>">
                        <?php echo $conta['tipo']; ?>
                    </span>
                </td>
                <td><?php echo $conta['status']; ?></td>
                <td>
                    <a href="#" class="btn btn-sm btn-warning">Editar</a>
                    <a href="#" class="btn btn-sm btn-danger">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include "../../includes/footer.php"; ?>