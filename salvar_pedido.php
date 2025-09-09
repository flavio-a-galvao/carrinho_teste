<?php
session_start();
require "db.php";

if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

$produtos = [
    1 => ["nome"=>"Camisa","preco"=>50.00],
    2 => ["nome"=>"Calça","preco"=>80.00],
    3 => ["nome"=>"Tênis","preco"=>120.00]
];

$carrinho = $_SESSION['carrinho'] ?? [];
if (empty($carrinho)) {
    header("Location: carrinho.php");
    exit;
}

$cliente_id = $_SESSION['cliente_id'];
$cliente_nome = $_SESSION['cliente_nome'];
$pagamento = $_POST['pagamento'];
$total = 0;

foreach ($carrinho as $id => $qtd) {
    $total += $produtos[$id]['preco'] * $qtd;
}

// Inserir pedido
$stmt = $conn->prepare("INSERT INTO pedidos (cliente_id, cliente_nome, forma_pagamento, total) VALUES (?, ?, ?, ?)");
$stmt->bind_param("issd", $cliente_id, $cliente_nome, $pagamento, $total);
$stmt->execute();
$pedido_id = $stmt->insert_id;

// Inserir itens do pedido
foreach ($carrinho as $id => $qtd) {
    $nome = $produtos[$id]['nome'];
    $preco = $produtos[$id]['preco'];
    $subtotal = $preco * $qtd;

    $stmtItem = $conn->prepare("INSERT INTO pedido_itens (pedido_id, produto_nome, quantidade, preco, subtotal) VALUES (?, ?, ?, ?, ?)");
    $stmtItem->bind_param("isidd", $pedido_id, $nome, $qtd, $preco, $subtotal);
    $stmtItem->execute();
}

// Limpar carrinho
unset($_SESSION['carrinho']);

header("Location: pedidos.php");
exit;
