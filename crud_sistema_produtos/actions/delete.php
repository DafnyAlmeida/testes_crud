<?php
include "../config/conexao.php";

if (isset($_GET["id"]) && !empty($_GET['id'])) {
    try {
        $id = $_GET["id"];

        $sql = "DELETE FROM produtos WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            header("Location: ../index.php?status=sucesso");
        } else {
            header("Location: ../index.php?status=erro");
        }
        exit;

    } catch (PDOException $erro) {
        header("Location: ../index.php?status=erro");
        exit;
    }
} else {
    header("Location: ../index.php");
    exit;
}

