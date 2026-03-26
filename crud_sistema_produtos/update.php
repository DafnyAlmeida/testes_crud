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
<body>
    <header>
        <div></div>
        <div>
            <a href="index.php">Listar Produtos</a>
            <a href="create.php">Adicionar Produto</a>
        </div>
    </header>
    <main>
        <div>
            <p>
                <strong>
                    Voltar para lista
                </strong>
            </p>
        </div>
        <div>
            <form action="actions/processar_update.php" method="post">
                <input type="hidden" name="id" value="<?= $produto->id ?>">
                <div>
                    <div>
                        <h1>Editar Produto</h1>
                        <p>Atualize as informações do produto "<?= $produto->nome ?>"</p>
                    </div>
                    <div>
                        #<?= $produto->id?>
                    </div>
                </div>
                <div>
                    <div>
                        <label for="name">
                            Nome do Produto *
                        </label>
                        <input type="text" name="name" id="name" value="<?= htmlspecialchars($produto->nome) ?>" required>
                    </div>
                    <div>
                        <label for="cate">
                            Categoria *
                        </label>
                        <select name="cate" id="cate" required>
                        <?php foreach($lista_cate as $categoria): ?>
                            <option value="<?= $categoria->id ?>" <?= ($categoria->id == $produto->categoria_id) ? 'selected' : '' ?>>
                                <?= $categoria->nome ?>
                            </option>
                        <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="preco">
                            Preço (R$) *
                        </label>
                        <input type="number" name="preco" id="preco" value="<?= htmlspecialchars($produto->preco) ?>" step="any" required>
                    </div>
                    <div>
                        <label for="quant">
                            Quantidade *
                        </label>
                        <input type="number" name="quant" id="quant" value="<?= htmlspecialchars($produto->estoque) ?>" step="1" required>
                    </div>
                    <div>
                        <button type="submit">
                            Salvar Alterações
                        </button>
                        <a href="index.php">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
        <div>
            <p>
                <strong>Atenção:</strong> Ao salvar, as informações do produto serão atualizadas permanentemente no sistema.
            </p>
        </div>
    </main>
    <footer>
        <p>Sistema CRUD de Produtos - 2026</p>
    </footer>
</body>
</html>