
    <?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){

        $num = $_POST["num"];
        if($num >= 100){
            $mensagem = "Você ganhou um desconto!";
        }
        else{
            $mensagem = "Não há desconto nesta compra.";

        }
        
    }
    
        
    ?>
    
    <!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 03</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div class="container">
        <h2>Verifique se há descontos na compra:</h2>

        <form action="" method="post">

            <label for="num">Valor da compra:</label>
            <input type="number" name="num" required>
            <button type="submit">Verificar</button>

        </form>
        <?php echo "<br><br>" .$mensagem; ?>
       
    </div>

</body>

</html>