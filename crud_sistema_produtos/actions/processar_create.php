<?php
require "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST["name"];
    $preco = $_POST["preco"];
    $estoque = $_POST["quant"];
    $categoria = $_POST["cate"];
    
    $stmt = $pdo->prepare('INSERT INTO produtos (nome, preco, estoque, categoria_id) VALUES (:nome, :preco, :estoque, :categoria_id)');

    $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
    $stmt->bindValue(':preco', $preco, PDO::PARAM_INT);
    $stmt->bindValue(':estoque', $estoque, PDO::PARAM_INT);
    $stmt->bindValue(':categoria_id', $categoria, PDO::PARAM_INT);

    $stmt->execute();

    header("Location: ../index.php?status=adicionado");
    exit;
}