<?php
session_start();
require "db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

// Seleciona todos os pedidos
$sql = "SELECT * FROM pedidos ORDER BY data_pedido DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Todos os Pedidos</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Todos os Pedidos</h1>
<div class="container">
<?php if ($result->num_rows > 0): ?>
    <?php while ($pedido = $result->fetch_assoc()): ?>
        <div class="produto">
            <h2>Pedido #<?= $pedido['id'] ?> - Cliente: <?= $pedido['cliente_nome'] ?></h2>
            <p><strong>Pagamento:</strong> <?= $pedido['forma_pagamento'] ?></p>
            <p><strong>Total:</strong> R$ <?= number_format($pedido['total'], 2, ',', '.') ?></p>
            <p><strong>Data:</strong> <?= $pedido['data_pedido'] ?></p>
            <a href="admin_ver_pedido.php?id=<?= $pedido['id'] ?>">Ver detalhes</a>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>Nenhum pedido encontrado.</p>
<?php endif; ?>
<div style="text-align:center; margin-top:20px;">
    <a href="logout_admin.php" class="btn">Sair</a>
</div>
</div>
</body>
</html>
