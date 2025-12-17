<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finanças 2</title>
</head>
<body>
    <style>
        h1{
            text-align: center;
            color: white;
            font-family: monospace;
        }
        body{
            background-color: greenyellow;
        }
    </style>

     <h1>Aqui esta as informações financeiras do cliente:👇🏻💸</h1>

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
    $sql = "SELECT * FROM financas";
    $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");



    echo"<table border='6' cellpadding='25' cellspacing='1'>";
    echo'<tr>';
    echo'<th> IDCLIENTE </th>';
    echo'<th>SALARIO </th>';
    echo'<th> SAQUE </th>';
    echo'<th> DEPOSITO </th>';
    echo'<th> SALDO </th>';
   
    echo'</tr>';

  
    while ($linha = mysqli_fetch_assoc($resultado)){
       echo '<tr>';
    echo '<td>' . $linha['idfinancas'].'</td>';
    echo'<td>' . $linha['salario_cliente'] . '</td>';
    echo'<td>' . $linha['saque_cliente'] . '</td>';
    echo'<td>' . $linha['deposito_cliente'] . '</td>';
    echo'<td>' . $linha['saldo_cliente'] . '</td>';
    echo '</tr>';
    
    }
  
  mysqli_close($conn);
    ?>
     <button><a href="http://localhost/aulaPHP1/movimentacoesmenu.php" target="_blanck" id="po">Clique e volte para a página inicial</a></button>
</body>
</html>