<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produto</title>
</head>
<body>
    <h1>Cadastro de Produto</h1>
    <form action="/code/epi-app-t3/produto/cadastro" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="discriminacao">Discriminação:</label>
        <textarea id="discriminacao" name="discriminacao"></textarea><br><br>

        <label for="tipo">Tipo:</label>
        <input type="text" id="tipo" name="tipo"><br><br>

        <label for="marca">Marca:</label>
        <input type="text" id="marca" name="marca"><br><br>

        <label for="dataRegistro">Data de Registro:</label>
        <input type="date" id="dataRegistro" name="dataRegistro" value="<?php echo date('Y-m-d'); ?>"><br><br>

        <label for="validade">Validade:</label>
        <input type="date" id="validade" name="validade"><br><br>

        <label for="ca">CA:</label>
        <input type="text" id="ca" name="ca"><br><br>

        <label for="caValidade">Validade do CA:</label>
        <input type="date" id="caValidade" name="caValidade"><br><br>

        <button type="submit">Salvar</button>
    </form>

    <a href="/code/epi-app-t3/">Início</a>
</body>
</html>