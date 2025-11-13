<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $num3 = $_POST["num3"];

    if ($num1 >= $num2 && $num1 >= $num3) {
        $maior = $num1;
    } 
    else if ($num2 >= $num1 && $num2 >= $num3) {
        $maior = $num2;
    } 
    else {
        $maior = $num3;
    }

    $mensagem = "<h3>O maior número é: $maior</h3>";
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 06</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Verifique o maior valor</h1>
        <form action="" method="post">
            <label for="num1">Primeiro valor: </label>
            <input type="number" name="num1" required><br><br>

            <label for="num2">Segundo valor: </label>
            <input type="number" name="num2" required><br><br>

            <label for="num3">Terceiro valor: </label>
            <input type="number" name="num3" required><br><br>

            <input type="submit" value="Resultado:">
        </form>

        <?php 
        if (isset($mensagem)) {
            echo "<br><br>" . $mensagem;
        }
        ?>
    </div>
</body>

</html>