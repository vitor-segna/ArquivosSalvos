<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Calculadora</title>
</head>
<body>
    <h2>Gerador de Tabuada</h2>
    <form method="post">
     Digite aqui o primeiro número: <input type="number" name="numero1" required>
     <br><br>
     Digite aqui o segundo número: <input type="number" name="numero2" required> 
     <br><br>
     Digite aqui a equação: <input type="text" name="textoequa" required>
     <br><br>
     <input type="submit" value="Gerar a sua Tabuada:">
</form>  

<?php
       if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $numero1 = $_POST["numero1"];
        $numero2 = $_POST["numero2"];
        $textoequa = $_POST["textoequa"];

         echo "<h3>O Resultado que ficou o seu calculo foi de: </h3>";
         echo "<ul>";
        

         if($textoequa == "1"){
            $numeroresultado = $numero1 + $numero2;
            echo "<li>$numero1 + $numero2 = $numeroresultado</li>";
         }
         if($textoequa == "2"){
            $numeroresultado = $numero1 - $numero2;
            echo "<li>$numero1 - $numero2 = $numeroresultado</li>";
         }
         if($textoequa == "3"){
            $numeroresultado = $numero1 / $numero2;
            echo "<li>$numero1 / $numero2 = $numeroresultado</li>";
         }
         if($textoequa == "4"){
            $numeroresultado = $numero1 * $numero2;
            echo "<li>$numero1 * $numero2 = $numeroresultado</li>";
         }
         echo"</ul>";
       }
    
    
       
?>
    
</body>
</html>