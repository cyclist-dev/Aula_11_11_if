 <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $salario = floatval($_POST["salario"]);
        $valor_compra = floatval($_POST["valor"]);
        $limite = $salario * 0.4;

        if ($valor_compra <= $limite) {
            $mensagem = "<h3>Crédito aprovado!</h3>";
        } else {
            $mensagem = "<h3>Crédito não aprovado!</h3>";
        }
    } else {
        $mensagem = "";
    }

    ?>

 <!DOCTYPE html>

 <html lang="pt-br">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Exercício 10</title>
     <link rel="stylesheet" href="style.css">
 </head>

 <body>
     <div class="container">
         <h1>Verificação de compra</h1>
         <form action="" method="post">

             <label for="salario">Salário </label>
             <input type="number" name="salario" id="salario" required><br><br>

             <label for="valor">Valor da compra </label>
             <input type="number" name="valor" id="valor" required><br><br>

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