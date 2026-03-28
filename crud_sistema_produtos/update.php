<?php 
    require "config/conexao.php";
    if (isset($_GET["id"]) && !empty($_GET["id"])) {
        $id = $_GET["id"];

        $sql = "SELECT * FROM produtos WHERE id = $id";

        $lista_cate = $pdo->query("SELECT * FROM categorias")->fetchAll(PDO::FETCH_OBJ);

        $consulta = $pdo->prepare($sql);
        $consulta->execute();

        $produto = $consulta->fetch(PDO::FETCH_OBJ);

    } else {
        header("Location: index.php?status=erro_up");
        exit;
    }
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
    
    <title>Sistema Estoque - Create</title>
</head>
<body class="min-h-screen flex flex-col bg-gray-100">
    <header class="w-full flex justify-between px-7 py-3.5 shadow items-center">
        <div>
            <h1 class="text-xl font-semibold text-[#101828]">Sistema de Produtos</h1>
        </div>
        <div class="flex gap-4">
            <a href="index.php" class="px-4 py-2 rounded-lg text-gray-700 items-center gap-2">
                <i class="fa-solid fa-list"></i>
                Listar Produtos
            </a>
            <a href="create.php" class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 items-center gap-2"> <i class="fa-solid fa-plus"></i> Adicionar Produto</a>
        </div>
    </header>
    <main class="flex-1 py-10 px-4 flex flex-col items-center">
        <div class="w-full max-w-2xl">
            <div class="flex">
                <p>
                    <strong class="flex gap-2 items-center font-medium text-sm hover:bg-gray-200 rounded-lg px-4 py-2">
                        <a href="index.php">
                            <i class="fa-solid fa-arrow-left"></i>
                            Voltar para lista
                        </a>
                    </strong>
                </p>
            </div>
            <div>
                <form action="actions/processar_update.php" method="post" class="border-gray-200 mt-7 rounded-2xl bg-white shadow p-6">
                    <input type="hidden" name="id" value="<?= $produto->id ?>">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="font-medium">Editar Produto</h1>
                            <p class="text-gray-600">Atualize as informações do produto "<?= $produto->nome ?>"</p>
                        </div>
                        <div class="bg-black text-white px-3 py-1 text-xs rounded-xl font-medium">
                            ID: <?= $produto->id?>
                        </div>
                    </div>
                    <div class="mt-5">
                        <div class="flex flex-col gap-1">
                            <label for="name" class="font-medium text-sm">
                                Nome do Produto *
                            </label>
                            <input type="text" name="name" id="name" class="bg-gray-100 rounded-lg py-2 px-3 text-sm" value="<?= htmlspecialchars($produto->nome) ?>" required>
                        </div>
                        <div class="flex flex-col gap-1 mt-3">
                            <label for="cate" class="font-medium text-sm">
                                Categoria *
                            </label>
                            <select class="bg-gray-100 rounded-lg py-2 px-3 text-sm" name="cate" id="cate" required>
                            <?php foreach($lista_cate as $categoria): ?>
                                <option value="<?= $categoria->id ?>" <?= ($categoria->id == $produto->categoria_id) ? 'selected' : '' ?>>
                                    <?= $categoria->nome ?>
                                </option>
                            <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1 mt-3">
                            <label for="preco" class="font-medium text-sm">
                                Preço (R$) *
                            </label>
                            <input class="bg-gray-100 rounded-lg py-2 px-3 text-sm" type="number" name="preco" id="preco" value="<?= htmlspecialchars($produto->preco) ?>" step="any" required>
                        </div>
                        <div class="flex flex-col gap-1 mt-3">
                            <label for="quant" class="font-medium text-sm">
                                Quantidade *
                            </label>
                            <input class="bg-gray-100 rounded-lg py-2 px-3 text-sm" type="number" name="quant" id="quant" value="<?= htmlspecialchars($produto->estoque) ?>" step="1" required>
                        </div>
                        <div class="mt-4 flex gap-3">
                            <button type="submit" class="bg-black px-4 py-1.5 text-white rounded-lg text-sm font-medium">
                                <i class="fa-solid fa-floppy-disk"></i>
                                Salvar Alterações
                            </button>
                            <a href="index.php" class="shadow border-gray-100 px-4 py-1.5 rounded-lg text-sm font-medium">
                                Cancelar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="bg-yellow-50 border-1 border-yellow-400 p-4 rounded-lg mt-4 text-xs text-yellow-800">
                <p>
                    <strong>Atenção:</strong> Ao salvar, as informações do produto serão atualizadas permanentemente no sistema.
                </p>
            </div>
        </div>
    </main>
    <footer class="flex items-center justify-center py-4 bg-white border-1 border-t-gray-300">
        <p class="text-gray-700">Sistema CRUD de Produtos - 2026</p>
    </footer>
</body>
</html>