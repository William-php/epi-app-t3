<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Autorizar Saida</title>
</head>
<body>
    <h1>Autorizar Saida</h1>
    <form action="/code/epi-app-t3/saida/cadastro" method="POST">
        <label for="idPedido">Selecionar Pedido:</label>
        <select id="idPedido" name="idPedido" required>
            <option value="">Selecione um pedido</option>
            <?php if (isset($_SESSION['listaPedidoPendente']) && !empty($_SESSION['listaPedidoPendente'])): ?>
                <?php foreach ($_SESSION['listaPedidoPendente'] as $pedido): ?>
                    <?php
                        $produtosTexto = '';
                        if ($pedido->getItens()) {
                            $produtosLista = [];
                            foreach ($pedido->getItens() as $item) {
                                $produtosLista[] = htmlspecialchars($item->getProduto()->getNome()) . ' (' . $item->getQuantidade() . ')';
                            }
                            $produtosTexto = ' - Produtos: ' . implode(', ', $produtosLista);
                        }
                    ?>
                    <option value="<?php echo $pedido->getId(); ?>">
                        Solicitante: <?php echo $pedido->getSolicitanteId();?> | Pedido #<?php echo $pedido->getId(); ?> 
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <option value="">Nenhum pedido pendente</option>
            <?php endif; ?>
        </select><br><br>

        <label for="dataHora">Data e Hora da Saida:</label>
        <input type="datetime-local" id="dataHora" name="dataHora" value="<?php echo date('Y-m-d\TH:i'); ?>" required><br><br>

        <label for="observacao">Observação da Saida:</label>
        <textarea id="observacao" name="observacao"></textarea><br><br>

        <button type="submit">Autorizar Saida</button>
    </form>

    <a href="/code/epi-app-t3/">Início</a>
</body>
</html>