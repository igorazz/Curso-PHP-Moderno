<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Coleta e Limpeza
    $nome = htmlspecialchars($_POST['nome']);
    $idade = (int)$_POST['idade'];

    // 2. Validação de Idade
    if ($idade >= 18) {
        $status = "maior de idade";
    } else {
        $status = "menor de idade";
    }

    // 3. Salvando em arquivo (Log)
    // O parâmetro FILE_APPEND evita que o arquivo seja sobrescrito
    $linha = "Nome: $nome | Idade: $idade | Status: $status" . PHP_EOL;
    file_put_contents('usuarios.txt', $linha, FILE_APPEND);

    // 4. Exibição
    echo "<h1>Resultado</h1>";
    echo "Olá, <strong>$nome</strong>. Você é $status.<br>";
    echo "Seus dados foram salvos com sucesso!";
    
    echo "<br><br><a href='index.php'>Voltar</a>";

} else {
    header("Location: index.php"); // Redireciona se acessarem direto
    exit();
}
?>