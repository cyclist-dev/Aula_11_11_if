   <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num = $_POST["num"];

        if ($num <= 2000) {
            $mensagem = "Você está insento ao imposto de renda!";
        } else {
            $imposto = $num * 0.275;
            $mensagem = "O valor do imposto é: R$ $imposto.";
        }
    }
    ?>

   <!DOCTYPE html>
   <html lang="pt-br">

   <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>Atividade 07</title>
       <link rel="stylesheet" href="style.css">

   </head>

   <body>
       <div class="container">
           <h2>Calculo de IR</h2>

           <form action="" method="post">

               <label for="num">Salário:</label>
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