<!DOCTYPE html>
<html lang="pt-br>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <header>
        <h1>Resultado do processamento</h1>
    </header>
    <main>
        <?php 
        $nome = $_GET["nome"] ?? "Sem nome"; // ?? Operador coalescência nula caso não receba o valor.

        $sobrenome = $_GET["sobrenome"] ?? "desconhecido";
        //var_dump($_REQUEST); // $_GET | $_POST | $COOKIES

        $idade = $_GET["idade"] ?? "sem idade";

        echo "<p>É um prazer te conhecer, <strong>$nome $sobrenome</strong>! Este é o meu site!";
        echo "<p>Sua idade é <strong> $idade</strong>!";
        ?>
        <p><a href ="javascript:history.go(-1)">Voltar para a página anterior</a></p>
    </main>
</body>
</html>