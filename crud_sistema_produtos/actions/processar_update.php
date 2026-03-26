<?php
require "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"], $_POST["name"], $_POST["cate"], $_POST["preco"], $_POST["quant"])) {
    $id = $_POST['id'];
    $nome = $_POST['name'];
    $categoria = $_POST['cate'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quant'];

    try {
        $sql = "UPDATE produtos SET nome = :nome, categoria_id = :cate, preco = :preco, estoque = :quant WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindValue(':cate', $categoria, PDO::PARAM_INT);
        $stmt->bindValue(':preco', $preco, PDO::PARAM_STR); // 
        $stmt->bindValue(':quant', $quantidade, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        header("Location: ../index.php?status=sucesso_up");
        exit;

    } catch (PDOException $erro) {
        header("Location: ../index.php?status=erro_up");
        exit;
    }
} else {
    header("Location: ../index.php");
    exit;
}