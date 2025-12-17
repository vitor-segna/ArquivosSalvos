<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de dados</title>
</head>
<body>
  <style>
    body{
      background-color: #89cdf6;
    }
    h1{
      text-align: center;
      font-family: monospace;
      color: white;
    }
  
  </style>
    <h1>Aqui está a tabela com as informações dos clientes:💼🧾</h1>


    <?php
    $servername = "localhost";
    $database = "movimentacoes";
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
    $sql = "SELECT * FROM movimentacoes";
    $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");



    echo"<table border='8.5' cellpadding='35' cellspacing='2.5'>";
    echo'<tr>';
    echo'<th> IDCLIENTE </th>';
    echo'<th> NOME </th>';
    echo'<th> EMAIL </th>';
    echo'<th> TELEFONE </th>';
    echo'<th> ENDERECO </th>';
    echo'<th> CIDADE </th>';
    echo'<th> ESTADO </th>';
    echo'</tr>';

  
    while ($linha = mysqli_fetch_assoc($resultado)){
       echo '<tr>';
    echo '<td>' . $linha['idmovimentacoes'] . '</td>'; 
    echo'<td>' . $linha['Nome_cliente'] . '</td>';
    echo'<td>' . $linha['Email_cliente'] . '</td>';
    echo'<td>' . $linha['Telefone_cliente'] . '</td>';
    echo'<td>' . $linha['Endereco_cliente'] . '</td>';
    echo'<td>'. $linha['Cidade_cliente'] . '</td>';
    echo '<td>' . $linha['Estado_cliente'] . '</td>';
    echo '</tr>';
    
    }
  
  mysqli_close($conn);
    ?>

      <form>
         <button><a href="http://localhost/aulaPHP1/movimentacoesmenu.php" target="_blanck">Clique e volte para a tela inicial🤏🏻</a></button>
      </form>
</body>
</html>