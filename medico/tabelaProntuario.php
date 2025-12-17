<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prontuario</title>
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
     .pp{
      text-align: center;
      font-family: monospace;
      font-size: 25px;
      color: white;
     }
     .po{
      background-color: rgb(255, 99, 71);
      font-family: monospace;
      color: white;
     }
  </style>
    <h1>BEM VINDO(a)</h1>
    <h2>Aqui você pode nos informar informações do prontuário:⚕️📄</h2>
    
       <form method="post" class="pp">
     ID do prontuario:<br><input type="number" name="prontu"><br><br>    
     ID do paciente:<br><input type="number" name="pac"><br><br>
     ID do medico:<br><input type="number" name="med"><br><br>
     Data da consulta:<br><input type="date" name="consulta"><br><br>
     Data do registro:<br><input type="date" name="registro"><br><br>
     Quais são os sintomas do paciente?:<br><input type="text" name="sintomas"><br><br>
     Descrição do médico:<br><input type="text" name="descricao"><br><br>
     Prescição do medicamento:<br><input type="text" name="medicamento"><br><br>
     Observação do prontuario:<br><input type="text" name="observacao"><br><br>
     <input type="submit" name="Enviar">
    </form>


    <?php
     if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $prontu = $_POST["prontu"];
        $pac = $_POST["pac"];
        $med = $_POST["med"];
        $consulta = $_POST["consulta"];
        $registro = $_POST["registro"];
        $sintomas = $_POST["sintomas"];
        $descricao = $_POST["descricao"];
        $medicamento = $_POST["medicamento"];
        $observacao = $_POST["observacao"];
        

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
        
  
        $sql = "insert into prontuario (
        id_paciente,
        id_medico,
        data_consulta,
        data_registro,
        sintomas_paciente,
        descricao_medico,
        prescricao_medicamento,
        observacao_prontuario
        )VALUES(
        '$pac',
        '$med',
        '$consulta',
        '$registro',
        '$sintomas',
        '$descricao',
        '$medicamento',
        '$observacao'
        );";


       if(mysqli_query($conn, $sql)){
       echo "<br>Comando executado com sucesso";
       }else{
       echo "Error: " . $sql ."<br>" . mysqli_error($conn);
       }
       mysqli_close($conn);
      }
    ?>
     <button><a href="http://localhost/aulaPHP1/tabelaProntuarioo.php" target="_blanck" class="po">Clique e veja a tabela de prontuario</a></button>
     <button><a href="http://localhost/aulaPHP1/tabelaMenu.php" target="_blanck" class="po">Clique e volte para o menu</a></button>
      
</body>
</html>