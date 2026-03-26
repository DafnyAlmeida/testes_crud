<?php 
    include "config/conexao.php";
    $sql = "SELECT categorias.id, categorias.nome FROM categorias";

    $consulta = $pdo->prepare($sql);
    $consulta->execute();

    $categorias = $consulta->fetchAll(PDO::FETCH_OBJ);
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
            <form action="actions/processar_create.php" method="post">
                <div>
                    <h1>Adicionar Novo Produto</h1>
                    <p>Preencha os campos abaixo para cadastrar um novo produto no sistema</p>
                </div>
                <div>
                    <div>
                        <label for="name">
                            Nome do Produto *
                        </label>
                        <input type="text" name="name" id="name" placeholder="Ex: Notebook Dell Inspiron" required>
                    </div>
                    <div>
                        <label for="cate">
                            Categoria *
                        </label>
                        <select name="cate" id="cate" required>
                        <?php foreach($categorias as $categoria): ?>
                            <option value="<?= $categoria->id ?>"><?= $categoria->nome ?></option>
                        <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="preco">
                            Preço (R$) *
                        </label>
                        <input type="number" name="preco" id="preco" placeholder="0.00" step="any" required>
                    </div>
                    <div>
                        <label for="quant">
                            Quantidade *
                        </label>
                        <input type="number" name="quant" id="quant" placeholder="0" step="1" required>
                    </div>
                    <div>
                        <button type="submit" onclick="return alert('Item adicionado com sucesso!')">
                            Salvar Produto
                        </button>
                        <a href="index.php">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
        <div>
            <p>
                <strong>Dica:</strong> Certifique-se de preencher todos os campos obrigatórios (*) antes de salvar.
            </p>
        </div>
    </main>
    <footer>
        <p>Sistema CRUD de Produtos - 2026</p>
    </footer>
</body>
</html>