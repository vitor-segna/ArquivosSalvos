<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade Banco</title>
</head>
<body>
  <style>
    body{
      background-color: #ffd700;
    }
    h1{
      color: white;
      font-family: monospace;
      text-align: center;
    }
    h2{
      color: white;
      font-family: monospace;
      text-align: center;
    }
    .i0{
      text-align: center;
       color: white;
    }
    .tt{
      background-color: #a87b05;
      color: white;
      border-radius: 20px;
      cur
    }
  </style>
    <h1>Bem Vindo ao preenchimento do formulário de empresas:📄</h1>
    <h2>Digite aqui os dados dos clientes:👨🏻‍💻👇🏻</h2>

  <form method="post" enctype="multipart/form-data" class="i0">
    Nome do cliente:<br><input type="text" name="nome" required><br>
    <hr>
    Email do cliente:<br><input type="text" name="email"><br>
    <hr>
    Telefone do cliente:<br><input type="text" name="telefone" required><br>
    <hr>
    Endereco do cliente:<br><input type="text" name="endereco"><br>
    <hr>
    Cidade do cliente:<br><input type="text" name="cidade" required><br>
    <hr>
     Estado do cliente:<br><input type="text" name="estado"><br>
    <hr>
    <input type="submit" name="enviar" class="tt"><br><br>
     <button><a href="http://localhost/aulaPHP1/movimentacoesmenu.php" target="_blanck" id="po">Clique e volte para a página inicial</a></button>



     <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nome"];
        $email = $_POST["email"];
        $telefone = $_POST["telefone"];
        $endereco = $_POST["endereco"];
        $cidade = $_POST["cidade"];
        $estado = $_POST["estado"];

        $servername = "localhost";
        $database = "movimentacoes";
        $username = "root";
        $password = "";

         $conn = mysqli_connect($servername, $username,
                                $password,   $database);

        if(!$conn){
        die("falha na conexão: " . mysqli_connect_error());
        }    
        echo  "conectado com sucesso";                
        
  
        $sql = "insert into movimentacoes (
        Nome_cliente,
        Email_cliente,
        Telefone_cliente,
        Endereco_cliente,
        Cidade_cliente,
        Estado_cliente 
        )VALUES(
        '$nome',
        '$email',
        '$telefone',
        '$endereco',
        '$cidade',
        '$estado'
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