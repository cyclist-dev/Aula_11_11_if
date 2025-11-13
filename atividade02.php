
    <?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){

        $num = $_POST["num"];
        if($num % 2== 0){
            $mensagem = "$num é um numero par";
        }
        else{
            $mensagem = "$num é um numero ímpar";

        }
        
    }
    
        
    ?>
    
    <!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 02</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div class="container">
        <h2>Verifique se o número é par ou impar:</h2>

        <form action="" method="post">

            <label for="num">Número</label>
            <input type="number" name="num" required>
            <button type="submit">Verificar</button>

        </form>
        <?php echo "<br><br>" .$mensagem; ?>
       
    </div>

</body>

</html>