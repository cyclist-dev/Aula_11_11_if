
    <?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){

        $num = $_POST["num"];
        if($num % 10 == 0 ){
            $mensagem = "Múltiplo de 10!";
        }
        else{
            $mensagem = "Não é múltiplo de 10.";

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
        <h2>Verifique se é multiplo de 10</h2>

        <form action="" method="post">

            <label for="num">Número:</label>
            <input type="number" name="num" required>
            <button type="submit">Verificar</button>

        </form>
        <?php echo "<br><br>" .$mensagem; ?>
       
    </div>

</body>

</html>