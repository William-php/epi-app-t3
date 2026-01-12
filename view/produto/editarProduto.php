<?php


$produtos;
$produtoAtual;
if (isset($_SESSION["listaProduto"])) {
    $produtos = $_SESSION["listaProduto"];
    
    
    if (isset($_GET['idProduto'])) {
        foreach ($produtos as $p) {
            if ($p->getId() == $_GET['idProduto']) {
                $produtoAtual = $p;
                break;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
</head>
<body>
    <h1>Editar Produto</h1>

    <?php if ($produtoAtual): ?>
        <form action="/code/epi-app-t3/produto/edita" method="POST">
            <input type="hidden" name="idProduto" value="<?php echo $produtoAtual->getId(); ?>">

            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($produtoAtual->getNome()); ?>" required><br><br>

            <label for="discriminacao">Discriminação:</label>
            <textarea id="discriminacao" name="discriminacao"><?php echo htmlspecialchars($produtoAtual->getDiscriminacao()); ?></textarea><br><br>

            <label for="tipo">Tipo:</label>
            <input type="text" id="tipo" name="tipo" value="<?php echo htmlspecialchars($produtoAtual->getTipo()); ?>"><br><br>

            <label for="marca">Marca:</label>
            <input type="text" id="marca" name="marca" value="<?php echo htmlspecialchars($produtoAtual->getMarca()); ?>"><br><br>

            <label for="dataRegistro">Data de Registro:</label>
            <input type="date" id="dataRegistro" name="dataRegistro" value="<?php echo htmlspecialchars($produtoAtual->getDataRegistro()); ?>"><br><br>

            <label for="validade">Validade:</label>
            <input type="date" id="validade" name="validade" value="<?php echo htmlspecialchars($produtoAtual->getValidade() ?? ''); ?>"><br><br>

            <label for="ca">CA:</label>
            <input type="text" id="ca" name="ca" value="<?php echo htmlspecialchars($produtoAtual->getCa() ?? ''); ?>"><br><br>

            <label for="caValidade">Validade do CA:</label>
            <input type="date" id="caValidade" name="caValidade" value="<?php echo htmlspecialchars($produtoAtual->getCaValidade() ?? ''); ?>"><br><br>

            <button type="submit">Atualizar</button>
        </form>
    <?php else: ?>
        <p>Erro: produto não encontrado.</p>
    <?php endif; ?>

    <a href="/code/epi-app-t3/produto/lista">Voltar para a lista</a>
</body>
</html>