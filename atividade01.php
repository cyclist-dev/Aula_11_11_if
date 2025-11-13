
    <?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){

        $num = $_POST["num"];
        if($num >= 0){
            echo"$num é um número positivo.";
        }
        else{
            echo"$num é um número negativo.";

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
        <h2>Verifique um número:</h2>

        <form action="" method="post">

            <label for="num">Número</label>
            <input type="number" name="num" min=none required>
            <button type="submit">Verificar</button>

        </form>
    </div>

</body>

</html>