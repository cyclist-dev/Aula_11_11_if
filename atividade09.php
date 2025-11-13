<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $distancia = $_POST["distancia"];
        $tipo = $_POST["tipo"];

    if ($tipo == "curta") {
        $valor = $distancia * 0.50;
    } 
    else if ($tipo == "longa"){
        $valor = $distancia * 0.35;
    }

    $mensagem = "O valor da viagem é R$ " . number_format(num: $valor, decimals: 2);
}


?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 09</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div class="container">
        <h2>Verifique o valor da viagem</h2>

        <form action="" method="post">



            <label for="tipo">Tipo de viagem:</label>
            <select name="tipo" id="tipo" required>
                <option value= "">Selecione</option>                
                <option value= "curta">Curta</option>                
                <option value= "longa">Longa</option>
                
            </select>

            <label for="distancia">Distância</label>
            <input type="number" name="distancia" step= "0.1"required>

            <button type="submit">Calcular</button>

        </form>
        <?php echo "<br><br>" . $mensagem; ?>

    </div>

</body>

</html>