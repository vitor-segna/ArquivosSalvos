<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela pacientes</title>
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
    <h1>Aqui está a tabela dos pacientes:🤕🤒</h1>


    <?php

    $servername = "localhost";
    $database = "medicos";
    $username = "pessoa1";
    $password = "pessoa1";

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
    $sql = "SELECT * FROM paciente";
    $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");



    echo"<table border='6' cellpadding='25' cellspacing='1'>";
    echo'<tr>';
    echo'<th> IDPACIENTE </th>';
    echo'<th> NOME </th>';
    echo'<th> CPF </th>';
    echo'<th> NOME MÃE </th>';
    echo '<th> NASCIMENTO </th>';   
    echo'</tr>';

  
    while ($linha = mysqli_fetch_assoc($resultado)){
       echo '<tr>';
    echo '<td>' . $linha['idpaciente'].'</td>';
    echo'<td>' . $linha['paciente_nome'] . '</td>';
    echo'<td>' . $linha['paciente_cpf'] . '</td>';
    echo'<td>' . $linha['paciente_cpf'] . '</td>';
    echo '<td>' . $linha['paciente_nascimento'] . '</td>';
    echo '</tr>';
    
    }
  
  mysqli_close($conn);
?>
   <button><a href="http://localhost/aulaPHP1/tabelaMenu.php" target="_blanck" id="po">Clique e volte para o menu🫵🏻 </a></button>
    
</body>
</html>