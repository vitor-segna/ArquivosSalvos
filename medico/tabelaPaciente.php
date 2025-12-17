<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pacientes</title>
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
     .ii{
        text-align: center;
        background-color: rgb(255, 99, 71);
        font-family: monospace;
        font-size: 25px;
        color: white;
     }
     #oo{
      background-color: white;
      color: rgb(255, 99, 71);
      font-size: 24px;
     }
    </style>


    <h1>BEM VINDO(a)</h1>
    <h2>Aqui você pode nos informar informações dos pacientes:🧾✍🏻</h2> 
    
    <form method="post" class="ii">
     ID do paciente:<br><input type="number" name="id"><br><br>    
     Nome paciente:<br><input type="text" name="nome"><br><br>
     CPF do paciente:<br><input type="number" name="cpf"><br><br>
     Nome da mãe do paciente:<br><input type="text" name="mae"><br><br>
     Nascimento do paciente:<br><input type="date" name="nascimento"><br><br>
     <input type="submit" name="Enviar" id="oo">
     <button><a href="http://localhost/aulaPHP1/tabelaPacientee.php" target="_blanck" id="oo">Clique e veja a TABELA DOS PACIENTES</a></button>

    </form>

       

       <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $idpaciente = $_POST["id"];
        $nome = $_POST["nome"];
        $cpf = $_POST["cpf"];
        $mae = $_POST["mae"];
        $nascimento = $_POST["nascimento"];
        

        $servername = "localhost";
        $database = "medicos";
        $username = "pessoa1";
        $password = "pessoa1";

         $conn = mysqli_connect($servername, $username,
                                $password,   $database);

        if(!$conn){
        die("falha na conexão: " . mysqli_connect_error());
        }    
        echo  "conectado com sucesso";                
        
  
        $sql = "insert into paciente (
        paciente_nome,
        paciente_cpf,
        paciente_mae,
        paciente_nascimento
        )VALUES(
        '$nome',
        '$cpf',
        '$mae',
        '$nascimento'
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