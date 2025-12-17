<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabela anexo</title>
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
        .po{
         background-color: rgb(255, 99, 71);
         color: white;   
        }
    </style>
    <h1>TABELA ANEXO 📌</h1>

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
    $sql = "SELECT * FROM anexo";
    $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");



    echo"<table border='6' cellpadding='25' cellspacing='1'>";
    echo'<tr>';
    echo'<th> ID ANEXO </th>';
    echo'<th> ID PACIENTE </th>';
    echo'<th> ID PRONTUARIO </th>';
    echo'<th> ID MEDICO </th>';
    echo'<th> ANEXO </th>';
   
    echo'</tr>';

  
    while ($linha = mysqli_fetch_assoc($resultado)){
    echo '<tr>';
    echo '<td>' . $linha['idanexo'].'</td>';
    echo'<td>' . $linha['id_paciente'] . '</td>';
    echo'<td>' . $linha['id_prontuario'] . '</td>';
    echo'<td>' . $linha['id_medico'] . '</td>';
    echo'<td>' . $linha['anexo'] . '</td>';
    echo '</tr>';
    
    }
  
  mysqli_close($conn);
?>

 <button><a href="http://localhost/aulaPHP1/tabelaMenu.php" id="po">Clique e volte para o menu</a></button>
</body>
</html>