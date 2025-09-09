<?php
session_start();
require "db.php";

if (!isset($_SESSION['cliente_id'])) {
    $_SESSION['msg'] = "Você precisa fazer login para adicionar produtos ao carrinho.";
    $_SESSION['url_redirecionamento'] = "carrinho.php";
    header("Location: login.php");
    exit;
}

$produtos = [
    1 => ["nome" => "Camisa", "preco" => 50.00],
    2 => ["nome" => "Calça", "preco" => 80.00],
    3 => ["nome" => "Tênis", "preco" => 120.00]
];

$id = $_GET['id'] ?? 0;

if (!isset($produtos[$id])) {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}
if (isset($_SESSION['carrinho'][$id])) {
    $_SESSION['carrinho'][$id]++;
} else {
    $_SESSION['carrinho'][$id] = 1;
}

header("Location: carrinho.php");
exit;
