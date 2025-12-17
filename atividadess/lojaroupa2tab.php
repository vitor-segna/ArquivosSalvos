<?php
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


    echo"<table border='3' cellpadding='8' cellspacing='0'>";
    echo'<tr>';
    echo'<th> IDROUPA </th>';
    echo'<th> MARCA </th>';
    echo'<th> TAMANHO </th>';
    echo'<th> COR </th>';
    echo'<th> MODELO </th>';
    echo'<th> QUANTIDADE </th>';
    echo'<th> ESTADO </th>';
    echo'</tr>';

  
    while ($linha = mysqli_fetch_assoc($resultado)){

    echo '<tr><td>' . $linha['idroupa'].'</tr>';
    echo'<tr>' . $linha['roupa_marca'] . '</tr>';
    echo'<tr>' . $linha['roupa_tamanho'] . '</tr>';
    echo'<tr>' . $linha['roupa_cor'] . '</tr>';
    echo'<tr>' . $linha['roupa_modelo'] . '</tr>';
    echo'<tr>'. $linha['roupa_quantidade'] . '</tr>';
    echo'<tr>' . $linha['roupa_estado'] . '</td></tr>';
    
    }

    while ($linha = mysqli_fetch_assoc($resultado)){

      echo $linha["idroupa"];
      echo $linha["roupa_marca"];
      echo $linha["roupa_tamanho"];
      echo $linha["roupa_cor"];
      echo $linha["roupa_modelo"];
      echo $linha["roupa_quantidade"];
      echo $linha["roupa_estado"];

      mysqli_close($conn);
    }

  
    ?>