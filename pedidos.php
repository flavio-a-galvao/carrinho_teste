<?php
session_start();
require "db.php";

if (!isset($_SESSION['cliente_id'])) {
    $_SESSION['msg'] = "Você precisa fazer login para ver seus pedidos.";
    $_SESSION['url_redirecionamento'] = "pedidos.php";
    header("Location: login.php");
    exit;
}

$cliente_id = $_SESSION['cliente_id'];
$stmt = $conn->prepare("SELECT * FROM pedidos WHERE cliente_id = ? ORDER BY data_pedido DESC");
$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$pedidos = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Meus Pedidos</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Meus Pedidos</h1>
<div class="container">
<?php if($pedidos->num_rows > 0): ?>
    <?php while($pedido = $pedidos->fetch_assoc()): ?>
        <div class="produto">
            <h2>Pedido #<?= $pedido['id'] ?> - Total: R$ <?= number_format($pedido['total'],2,',','.') ?></h2>
            <p>Forma de Pagamento: <?= $pedido['forma_pagamento'] ?></p>
            <p>Data: <?= $pedido['data_pedido'] ?></p>
            <a href="ver_pedido.php?id=<?= $pedido['id'] ?>" class="btn">Ver detalhes</a>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>Você ainda não realizou nenhum pedido.</p>
<?php endif; ?>
<br>
<a href="index.php" class="btn">Voltar à Loja</a>
</div>
</body>
</html>
