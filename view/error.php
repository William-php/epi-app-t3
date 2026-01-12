<?php
    $msg = $_SESSION['errorMessage'] ?? null;
    if ($msg) {
        echo "<h1>Erro:</h1>";
        echo "<p>" . htmlspecialchars($msg) . "</p>";
        unset($_SESSION['errorMessage']);
    } else {
        echo "<h1>Essa página não existe no nosso sistema</h1>";
    }
?>