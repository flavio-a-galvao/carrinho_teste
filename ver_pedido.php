<?php
session_start();
require "db.php";

if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// Seleciona pedido
$stmt = $conn->prepare("SELECT * FROM pedidos WHERE id = ? AND cliente_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['cliente_id']);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();

if (!$pedido) {
    die("Pedido não encontrado.");
}

// Seleciona itens
$stmtItens = $conn->prepare("SELECT * FROM pedido_itens WHERE pedido_id = ?");
$stmtItens->bind_param("i", $id);
$stmtItens->execute();
$itens = $stmtItens->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Detalhes do Pedido</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Detalhes do Pedido #<?= $pedido['id'] ?></h1>
<div class="container">
<p>Total: R$ <?= number_format($pedido['total'],2,',','.') ?></p>
<p>Forma de Pagamento: <?= $pedido['forma_pagamento'] ?></p>
<p>Data: <?= $pedido['data_pedido'] ?></p>

<h2>Itens:</h2>
<table>
<tr><th>Produto</th><th>Qtd</th><th>Preço</th><th>Subtotal</th></tr>
<?php while($item = $itens->fetch_assoc()): ?>
<tr>
<td><?= $item['produto_nome'] ?></td>
<td><?= $item['quantidade'] ?></td>
<td>R$ <?= number_format($item['preco'],2,',','.') ?></td>
<td>R$ <?= number_format($item['subtotal'],2,',','.') ?></td>
</tr>
<?php endwhile; ?>
</table>
<br>
<a href="pedidos.php" class="btn">Voltar aos Pedidos</a>
</div>
</body>
</html>
