<?php
session_start();
require "db.php";

if (!isset($_SESSION['cliente_id'])) {
    $_SESSION['msg'] = "Você precisa fazer login para ver o carrinho.";
    $_SESSION['url_redirecionamento'] = "carrinho.php";
    header("Location: login.php");
    exit;
}

$produtos = [
    1 => ["nome" => "Camisa", "preco" => 50.00],
    2 => ["nome" => "Calça", "preco" => 80.00],
    3 => ["nome" => "Tênis", "preco" => 120.00]
];

$carrinho = $_SESSION['carrinho'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Carrinho</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Meu Carrinho</h1>
<div class="container">
<?php if($carrinho): ?>
<table>
<tr><th>Produto</th><th>Qtd</th><th>Preço</th><th>Subtotal</th><th>Ações</th></tr>
<?php foreach($carrinho as $id => $qtd):
    $subtotal = $produtos[$id]['preco'] * $qtd;
    $total += $subtotal;
?>
<tr>
<td><?= $produtos[$id]['nome'] ?></td>
<td><?= $qtd ?></td>
<td>R$ <?= number_format($produtos[$id]['preco'],2,',','.') ?></td>
<td>R$ <?= number_format($subtotal,2,',','.') ?></td>
<td>
    <a href="alterar_carrinho.php?id=<?= $id ?>&acao=mais" class="btn">+</a>
    <a href="alterar_carrinho.php?id=<?= $id ?>&acao=menos" class="btn">-</a>
    <a href="remover_carrinho.php?id=<?= $id ?>" class="btn" style="background:red;">Remover</a>
</td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="3"><strong>Total</strong></td>
<td><strong>R$ <?= number_format($total,2,',','.') ?></strong></td>
<td></td>
</tr>
</table>
<br>
<a href="finalizar.php" class="btn">Finalizar Compra</a>
<?php else: ?>
<p>Seu carrinho está vazio.</p>
<?php endif; ?>
<br><br>
<a href="index.php" class="btn">Voltar para a Loja</a>
</div>
</body>
</html>
