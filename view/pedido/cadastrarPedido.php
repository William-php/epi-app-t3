<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Pedido</title>
</head>
<body>
    <h1>Fazer Pedido</h1>
    <form action="/code/epi-app-t3/pedido/cadastro" method="POST">
        <label for="dataHora">Data e Hora:</label>
        <input type="datetime-local" id="dataHora" name="dataHora" value="<?php echo date('Y-m-d\TH:i'); ?>" required><br><br>

        <label for="userSelect">Selecionar usuário do sistema:</label>
        <select id="userSelect">
            <option value="">-- selecione --</option>
            <?php if (isset($_SESSION['listaUsuario']) && !empty($_SESSION['listaUsuario'])): ?>
                <?php foreach ($_SESSION['listaUsuario'] as $u): ?>
                    <?php $display = htmlspecialchars(($u['nome_usuario'] ?? '') . ' ' . ($u['sobrenome_usuario'] ?? '') . ' (' . ($u['matricula_usuario'] ?? '') . ')'); ?>
                    <option value="<?php echo htmlspecialchars($u['matricula_usuario'] ?? ''); ?>"><?php echo $display; ?></option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <br><br>

        <label for="matricula">Matrícula do solicitante (preenchida automaticamente ao selecionar):</label>
        <input type="text" id="matricula" name="matricula" required placeholder="Ex: 12345"><br><br>

        <label for="status">Status:</label>
        <select id="status" name="status">
            <option value="PENDENTE">PENDENTE</option>
            <option value="APROVADO">APROVADO</option>
            <option value="REJEITADO">REJEITADO</option>
        </select><br><br>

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

        <button type="submit">Enviar Pedido</button>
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
        const userSelect = document.getElementById('userSelect');
        const matriculaInput = document.getElementById('matricula');
        if (userSelect) {
            userSelect.addEventListener('change', () => {
                matriculaInput.value = userSelect.value || '';
            });
        }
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