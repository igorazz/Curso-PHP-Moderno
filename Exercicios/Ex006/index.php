<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 6</title>
</head>
<body>
    <?php
    
    $ano = isset($_GET['an'])? $_GET['an'] : date('Y');
    $idade = 2026 - $ano;
    
    echo "Quem nasceu em $ano tem idade de $idade anos. <br>";
    $tipo = ($idade>=18 && $idade<65)? "Obrigatório": "Não obrigatório";
    echo "E dessa forma seu voto é: <strong>$tipo</strong>";
    
    ?>
</body>
</html>