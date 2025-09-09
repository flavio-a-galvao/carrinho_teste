<?php
session_start();
require "db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// Seleciona pedido
$stmt = $conn->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();

// Seleciona itens do pedido
$stmtItens = $conn->prepare("SELECT * FROM pedido_itens WHERE pedido_id = ?");
$stmtItens->bind_param("i", $id);
$stmtItens->execute();
$itens = $stmtItens->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Detalhes do Pedido - Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Detalhes do Pedido #<?= $pedido['id'] ?> - <?= $pedido['cliente_nome'] ?></h1>
<div class="container">
<p><strong>Pagamento:</strong> <?= $pedido['forma_pagamento'] ?></p>
<p><strong>Total:</strong> R$ <?= number_format($pedido['total'], 2, ',', '.') ?></p>
<p><strong>Data:</strong> <?= $pedido['data_pedido'] ?></p>
<h2>Itens:</h2>
<table>
<tr><th>Produto</th><th>Qtd</th><th>Preço</th><th>Subtotal</th></tr>
<?php while ($item = $itens->fetch_assoc()): ?>
<tr>
<td><?= $item['produto_nome'] ?></td>
<td><?= $item['quantidade'] ?></td>
<td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
<td>R$ <?= number_format($item['subtotal'], 2, ',', '.') ?></td>
</tr>
<?php endwhile; ?>
</table>
<div style="text-align:center; margin-top:20px;">
<a href="admin_pedidos.php" class="btn">Voltar</a>
</div>
</div>
</body>
</html>
