<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $num = $_POST["num"];
    if ($num % 10 == 0) {
        $mensagem = "O último digito é 0!";
    } else {
        $mensagem = "O último digito não é 0";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 08</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div class="container">
        <h2>Último dígito é zero?</h2>

        <form action="" method="post">

            <input type="number" name="num" required>
            <button type="submit">Verificar</button>

        </form>

        <?php
        if (isset($mensagem)) {
            echo "<br><br>" . $mensagem;
        }
        ?>

    </div>


</body>

</html>