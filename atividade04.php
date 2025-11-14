
    <?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){

        $temperatura = $_POST["temperatura"];
        if($temperatura >= 30){
            $mensagem = "Está quente hoje!";
        }
        else{
            $mensagem = "É um dia fresco.";

        }        
    }        
    ?>
    
    <!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 04</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div class="container">
        <h2>Medidor de calor em C°</h2>

        <form action="" method="post">
        
            <input type="number" name="temperatura" required>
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