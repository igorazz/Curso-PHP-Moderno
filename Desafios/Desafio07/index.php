<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio 07</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
    $min = 1380.60;
    $salario = (float) ($_GET['sal']?? 0);
    ?>

    <main>
        <h1>Informe seu salário</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="sal">Salário (R$)</label>
            <input type="number" name="sal" id="sal" value="<?=$salario?>"step="0.01">
            <p>Considerando o salário mínimo de <strong>R$<?=number_format($min, 2, ",", ".")?></strong></p>
            <input type="submit" value="Calcular">
        </form>
    </main>
    <section>
        <h2>Resultado Final</h2>
        <?php

            //Para a lógica abaixo, o intdiv não funciona, pois foi declarado na variavel min um número com vírgula
            //$tot = intdiv($salario,$min);

            //Em vez de intvdiv, foi utilizaado o floor() para arredondar a divisão para baixo
            $tot = floor($salario/$min);

            //Em vez de %, foi utilizado o fmod() para o resto com de decimais
            //CORREÇÃO: fmod() permite calcular o resto com números decimais
            $dif = fmod($salario, $min);

            echo "<p>Ganha $tot salários mínimos + R\$ ". number_format($dif, 2, ",", ".")." </p>"
        ?>
    </section>
</body>
</html>