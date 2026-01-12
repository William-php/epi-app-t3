<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Estoque</title>
</head>
<body>
    <h1>Cadastro de Estoque</h1>
    <form action="/code/epi-app-t3/estoque/cadastro" method="POST">
        <label for="idProduto">Produto:</label>
        <select id="idProduto" name="idProduto" required>
            <?php if (isset($_SESSION['listaProduto'])): ?>
                <?php foreach ($_SESSION['listaProduto'] as $p): ?>
                    <option value="<?php echo $p->getId(); ?>"><?php echo htmlspecialchars($p->getNome()); ?></option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select><br><br>

        <label for="quantidade">Quantidade:</label>
        <input type="number" id="quantidade" name="quantidade" value="1" min="0" required><br><br>

        <label for="dataEntrada">Data de Entrada:</label>
        <input type="date" id="dataEntrada" name="dataEntrada" value="<?php echo date('Y-m-d'); ?>" required><br><br>

        <label for="dataSaida">Data de Saída:</label>
        <input type="date" id="dataSaida" name="dataSaida"><br><br>

        <button type="submit">Salvar</button>
    </form>

    <a href="/code/epi-app-t3/">Início</a>
</body>
</html>