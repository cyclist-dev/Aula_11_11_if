<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $num = $_POST["num"];
    if ($num >= 0) {
        $mensagem = "$num é um número positivo.";
    } else {
        $mensagem = "$num é um número negativo.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 01</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div class="container">
        <h2>Verifique número positivo:</h2>

        <form action="" method="post">

            <input type="number" name="num" min=none required>
            <button type="submit">Verificar</button>

        </form>

        <?php echo "<br><br>" . $mensagem; ?>
    </div>

</body>

</html>