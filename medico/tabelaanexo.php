<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anexo</title>
</head>
<body>
    <style>
        body{
            background-color: #f2ebdf;
        }
        h1{
            text-align: center;
            font-family: monospace;
            font-size: 40px;
            color: #9a0526;
        }
        h2{
            text-align: center;
            font-family: monospace;
            font-size: 35px;
            color: #9a0526;
        }
        .ane{
            background-color: #9a0526;
            text-align: center;
            color: white;
            font-size: 30px;
        }
    </style>
    <h1>ANEXO📃📌</h1>
    <h2>Envie aqui o anexo:👇🏻</h2>
    
       <form method="post" class="ane">
     ID do Anexo:<br><input type="number" name="anexo"><br><br>    
     ID do Paciente:<br><input type="number" name="paciente"><br><br>
     ID do Prontuário:<br><input type="number" name="prontuario"><br><br>
     ID do Médico:<br><input type="number" name="medico"><br><br>
     ANEXO:<br><input type="file" name="anexar"><br><br>
     <input type="submit" name="Enviar">
    </form>


    <?php
    
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $anexo = $_POST["anexo"];
        $paciente = $_POST["paciente"];
        $prontuario = $_POST["prontuario"];
        $medico = $_POST["medico"];
        $anexar = $_POST["anexar"];
        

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
        
  
        $sql = "insert into anexo (
        id_paciente,
        id_prontuario,
        id_medico,
        anexo
        )VALUES(
        '$paciente',
        '$prontuario',
        '$medico',
        '$anexar'
        )";


       if(mysqli_query($conn, $sql)){
       echo "<br>Comando executado com sucesso";
       }else{
       echo "Error: " . $sql ."<br>" . mysqli_error($conn);
       }
       mysqli_close($conn);
      }

    ?>

    <button><a href="http://localhost/aulaPHP1/tabelaMenu.php">Clique e volte para o menu</a></button>
    <button><a href="http://localhost/aulaPHP1/tabelaanexoo.php">Clique e veja a tabela🫵🏻</a> </button>
</body>
</html>