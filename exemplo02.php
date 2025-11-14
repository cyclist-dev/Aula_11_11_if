<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo 02</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Verifique sua Média</h2>

        <form method="POST">
            <label for="nota1">Digite a primeira nota:</label>
            <input type="number" step="0.01" name="nota1" id="nota1" required>

            <label for="nota2">Digite a segunda nota:</label>
            <input type="number" step="0.01" name="nota2" id="nota2" required>

            <button type="submit">Calcular Média</button>
        </form>

    </div>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nota1 = $_POST["nota1"];
        $nota2 = $_POST["nota2"];
        $media = ($nota1 + $nota2) / 2;
        if ($media >= 7) {
            echo "Sua média é: " . $media . "<br>" . "Você foi aprovado!";
        } else {
            echo "Sua média é: " . $media . "<br>" . "Você foi reprovado!";
        }
    }
    ?>

</body>

</html>