<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela médicos </title>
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
</style>


    <h1>Aqui está a tabela dos médicos:🥼👨🏻‍⚕️</h1>




<?php

    $servername = "localhost";
    $database = "medicos";
    $username = "root";
    $password = "";

    $conn = mysqli_connect(
      $servername,
      $username,
      $password,
      $database
    );

    if (!$conn) {
      die("falha na conexão: " . mysqli_connect_error());
    }
    echo "conectado com sucesso";

    //verifica escolha de campos
    $sql = "SELECT * FROM medico";
    $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");



    echo"<table border='6' cellpadding='25' cellspacing='1'>";
    echo'<tr>';
    echo'<th> IDMEDICO </th>';
    echo'<th> NOME </th>';
    echo'<th> ESPECIALIDADE </th>';
    echo'<th> CRM </th>';
   
    echo'</tr>';

  
    while ($linha = mysqli_fetch_assoc($resultado)){
       echo '<tr>';
    echo '<td>' . $linha['idmedico'].'</td>';
    echo'<td>' . $linha['medico_nome'] . '</td>';
    echo'<td>' . $linha['medico_especialidade'] . '</td>';
    echo'<td>' . $linha['medico_crm'] . '</td>';
    echo '</tr>';
    
    }
  
  mysqli_close($conn);
?>
<button><a href="http://localhost/aulaPHP1/tabelaMenu.php" target="_blanck" id="po">Clique e volte para o menu🫵🏻 </a></button>
</body>
</html>