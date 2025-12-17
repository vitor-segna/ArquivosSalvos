<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medico</title>
</head>
<body>
    <style>
         body{
        background-color: #f2ebdf;
     }
     h1{
        color: rgb(255, 99, 71);
        text-align: center;
        font-family: monospace;
        font-size: 55px;
     }
     h2{
        color: rgb(255, 99, 71);
        text-align: center;
        font-family: monospace;
        font-size: 45px;
     }
     .oo{
        text-align: center;
        background-color: white;
        text-align: center;
        font-family: monospace;
        font-size: 25px;
     }
    </style>
    
<h1>🩺BEM VINDO(a)</h1>
<h2>Aqui você pode nos informar informações dos medicos:🧑🏼‍⚕️👨🏽‍⚕️👩🏻‍⚕️</h2>

    <form method="post" class="oo">
     ID do medico:<br><input type="number" name="id"><br><br>    
     Nome do medico:<br><input type="text" name="medico"><br><br>
     Especialidade do medico:<br><input type="text" name="especialidade"><br><br>
     CRM do medico:<br><input type="number" name="crm"><br><br>
     <input type="submit" name="Enviar">
    <button><a href="http://localhost/aulaPHP1/tabelaMedicoo.php" target="_blanck" id="po">Clique e veja a TABELA DOS MÉDICOS</a></button>
    </form>

   
    

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $idmedico = $_POST["id"];
        $medico = $_POST["medico"];
        $especialidade = $_POST["especialidade"];
        $crm = $_POST["crm"];
        

        $servername = "localhost";
        $database = "medicos";
        $username = "root";
        $password = "";

         $conn = mysqli_connect($servername, $username,
                                $password,   $database);

        if(!$conn){
        die("falha na conexão: " . mysqli_connect_error());
        }    
        echo  "conectado com sucesso";                
        
  
        $sql = "insert into medico (
        medico_nome,
        medico_especialidade,
        medico_crm
        )VALUES(
        '$medico',
        '$especialidade',
        '$crm'
        );";


       if(mysqli_query($conn, $sql)){
       echo "<br>Comando executado com sucesso";
       }else{
       echo "Error: " . $sql ."<br>" . mysqli_error($conn);
       }
       mysqli_close($conn);
      }
?>
</body>
</html>