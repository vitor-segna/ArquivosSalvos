<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Escolha sua roupa </title>
  <style>
    * {
      background-color: rgba(197, 214, 228, 1);
    }

    h1 {
      color: white;
      text-align: center;
      padding: 24px;
      margin: 2px;
      border-radius: 20px;
      font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    }

    #ii {
      background-color: white;
    }

    .i0 {
      text-align: center;
      background-color: white;
      color: black;
    }
  </style>
</head>

<body>
  <h1>Escolha seu modelo de roupa: </h1>

  <form method="post" class="i0">
    Marca da roupa:<br><input type="text" name="marca"><br>
    <hr>
    Tamanho da roupa:<br><input type="text" name="tamanho"><br>
    <hr>
    Cor da roupa:<br><input type="text" name="cor"><br>
    <hr>
    Modelo da roupa:<br><input type="text" name="modelo"><br>
    <hr>
    Quantidade de roupas:<br><input type="text" name="quantidade"><br>
    <hr>
    Estado da roupa:<br><input type="text" name="estado"><br>
    <hr>
    <input id="ii" type="submit" value="Clique aqui para enviar">
  </form>



  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marca = $_POST["marca"];
    $tamanho = $_POST["tamanho"];
    $cor = $_POST["cor"];
    $modelo = $_POST["modelo"];
    $quantidade = $_POST["quantidade"];
    $estado = $_POST["estado"];

    $servername = "localhost";
    $database = "banco01";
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
    $sql = "SELECT * FROM roupa";
    $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");

    //loop para ler todos os registros
    $registro = mysqli_fetch_array($resultado);

    while ($linha = mysqli_fetch_assoc($resultado)) {
      echo $linha['roupa_marca'];
      echo $linha['roupa_tamanho'];
      echo $linha['roupa_cor'];
      echo $linha['roupa_modelo'];
      echo $linha['roupa_quantidade'];
      echo $linha['roupa_estado'];
    }
    mysqli_close($conn);



    if (mysqli_query($conn, $sql)) {
      echo "<br>Comando executado com sucesso";
    } else {
      echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
    mysqli_close($conn);
  }
  ?>

</body>
</html>