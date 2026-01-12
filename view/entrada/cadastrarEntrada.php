<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Entrada</title>
</head>
<body>
    <h1>Cadastro de Entrada</h1>
    <form action="/code/epi-app-t3/entrada/cadastro" method="POST">
        <label for="dataHora">Data e Hora:</label>
        <input type="datetime-local" id="dataHora" name="dataHora" value="<?php echo date('Y-m-d\TH:i'); ?>" required><br><br>

        <label for="tipo">Tipo:</label>
        <input type="text" id="tipo" name="tipo"><br><br>

        <label for="observacao">Observação:</label>
        <textarea id="observacao" name="observacao"></textarea><br><br>

        <h3>Produtos</h3>

        <div id="produtosContainer">
            <!-- linhas adicionadas dinamicamente -->
        </div>

        <button type="button" id="addProdutoBtn">Adicionar produto</button>
        <br><br>

        <button type="submit">Salvar</button>
    </form>

    <a href="/code/epi-app-t3/">Início</a>

    <template id="produtoTemplate">
        <div class="produto-row">
            <select name="productId[]">
                <?php if (isset($_SESSION['listaProduto']) && !empty($_SESSION['listaProduto'])): ?>
                    <?php foreach ($_SESSION['listaProduto'] as $p): ?>
                        <option value="<?php echo $p->getId(); ?>"><?php echo htmlspecialchars($p->getNome()); ?></option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="0">Nenhum produto</option>
                <?php endif; ?>
            </select>
            <input type="number" name="quantidade[]" value="1" min="1" style="width:80px;" />
            <input type="text" name="observacaoProd[]" placeholder="Observação" />
            <button type="button" class="removeProdutoBtn">Remover</button>
        </div>
    </template>

    <script>
        const addBtn = document.getElementById('addProdutoBtn');
        const container = document.getElementById('produtosContainer');
        const template = document.getElementById('produtoTemplate');

        addBtn.addEventListener('click', () => {
            const clone = template.content.cloneNode(true);
            container.appendChild(clone);
        });

        container.addEventListener('click', (e) => {
            if (e.target && e.target.classList.contains('removeProdutoBtn')) {
                e.target.closest('.produto-row').remove();
            }
        });

        // adicionar uma linha inicial
        (function(){
            addBtn.click();
        })();
    </script>
</body>
</html>