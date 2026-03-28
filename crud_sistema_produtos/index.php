<?php 
    include "config/conexao.php";
    $sql = "SELECT produtos.id, produtos.nome AS nome_produto, produtos.preco, produtos.estoque, categorias.nome AS nome_categoria FROM produtos INNER JOIN categorias ON produtos.categoria_id = categorias.id";

    $consulta = $pdo->prepare($sql);
    $consulta->execute();

    $produtos = $consulta->fetchAll(PDO::FETCH_OBJ);

    $totalProdutos = count($produtos);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CDN Tailwind -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- CDN Icon Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <title>Sistema Estoque - CRUD</title>
</head>
<body>
    <header class="w-full flex justify-between px-7 py-3.5 shadow items-center">
        <div>
            <h1 class="text-xl font-semibold text-[#101828]">Sistema de Produtos</h1>
        </div>
        <div class="flex gap-4">
            <a href="index.php" class="px-4 py-2 rounded-lg bg-blue-100 text-blue-700 items-center gap-2">
                <i class="fa-solid fa-list"></i>
                Listar Produtos
            </a>
            <a href="create.php" class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 items-center gap-2"> <i class="fa-solid fa-plus"></i> Adicionar Produto</a>
        </div>
    </header>
    <main class="py-7 px-9 flex flex-col justify-between gap-10 h-[calc(100vh-120px)] bg-gray-100">
        <div class="flex justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-[#101828]">Produtos Cadastrados</h1>
                <p class="text-gray-600">Gerencie todos os produtos do seu sistema</p>
            </div>
            <div class="h-10 px-4 bg-gray-200 items-center flex rounded-lg">
                <p class="text-black">
                    <?=$totalProdutos?> produtos
                </p>
            </div>
        </div>
        <div class="w-[99%] h-[90%] mx-auto shadow-xl rounded-2xl overflow-hidden border border-gray-200">
            <table class="w-full h-full">
                <thead class="bg-gray-100">
                    <tr class="rounded-lg">
                        <th class="px-6 py-4 text-left uppercase font-medium text-xs text-gray-500">ID</th>
                        <th class="px-6 py-4 text-left uppercase font-medium text-xs text-gray-500">Nome do produto</th>
                        <th class="px-6 py-4 text-left uppercase font-medium text-xs text-gray-500">Categoria</th>
                        <th class="px-6 py-4 text-left uppercase font-medium text-xs text-gray-500">Preço</th>
                        <th class="px-6 py-4 text-left uppercase font-medium text-xs text-gray-500">Estoque</th>
                        <th class="px-6 py-4 text-left uppercase font-medium text-xs text-gray-500">Ações</th>
                    </tr>
                </thead>
                <tbody class="text-start divide-y divide-gray-200 bg-white">
                    <?php foreach ($produtos as $produto): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm">
                                #<?= $produto->id ?>
                            </td>
                            <td class="px-6 py-4 font-medium text-sm">
                                <?= $produto->nome_produto?>
                            </td>
                            <td class="px-6 py-4 font-medium items-center flex text-sm h-full">
                                <div class="border-gray-200 border-1 rounded-2xl px-3 py-1 text-center items-center flex shadow"><?= $produto->nome_categoria ?></div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                 <?= "R$ " .
                                    number_format($produto->preco, 2, ",", ".");
                                ?>
                            </td>
                            <td class="px-6 py-4 font-medium text-sm">
                                <?= $produto->estoque . " unidades" ?>
                            </td>
                            <td class="px-6 py-4 flex gap-5 items-center">
                                <div class="flex h-full w-full gap-5 items-center justify-center">
                                    <a href="update.php?id=<?= $produto->id ?>" class="text-blue-600 font-medium text-sm">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                        Editar
                                    </a>
                                    <a href="actions/delete.php?id=<?= $produto->id ?>" onclick="return confirm('Deseja realmente excluir permanentemente o <?= $produto->nome_produto ?>?')" class="text-red-600 font-medium text-sm">
                                        <i class="fa-regular fa-trash-can"></i>
                                        Excluir
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
    <footer class="flex items-center justify-center py-4">
        <p class="text-gray-700">Sistema CRUD de Produtos - 2026</p>
    </footer>
</body>
</html>