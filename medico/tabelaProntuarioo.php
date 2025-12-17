<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela Prontuario</title>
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
    <h1>Aqui esta todas as suas informações de Prontuário: </h1>
    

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
    $sql = "SELECT * FROM prontuario";
    $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");



    echo"<table border='6' cellpadding='25' cellspacing='1'>";
    echo'<tr>';
    echo'<th> IDPRONTUARIO </th>';
    echo'<th> IDPACIENTE </th>';
    echo'<th> IDMEDICO </th>';
    echo'<th> CONSULTA </th>';
    echo'<th> REGISTRO </th>';
    echo'<th> SINTOMAS </th>';
    echo'<th> DESCRICAO </th>';
    echo'<th> PRESCRICAO </th>';
    echo '<th> OBSERVACAO </th>';   
    echo'</tr>';

  
    while ($linha = mysqli_fetch_assoc($resultado)){
       echo '<tr>';
    echo '<td>' . $linha['idprontuario'].'</td>';
    echo'<td>' . $linha['id_paciente'] . '</td>';
    echo'<td>' . $linha['id_medico'] . '</td>';
    echo'<td>' . $linha['data_consulta'] . '</td>';
    echo'<td>' . $linha['data_registro'] . '</td>';
    echo'<td>' . $linha['sintomas_paciente'] . '</td>';
    echo'<td>' . $linha['descricao_medico'] . '</td>';
    echo'<td>' . $linha['prescricao_medicamento'] . '</td>';
    echo'<td>' . $linha['observacao_prontuario'] . '</td>';
    echo '</tr>';
    
    }
  
  mysqli_close($conn);

    ?>
    <button><a href="http://localhost/aulaPHP1/tabelaMenu.php" target="_blanck" id="po">Clique e volte para o menu🫵🏻 </a></button>
</body>
</html>