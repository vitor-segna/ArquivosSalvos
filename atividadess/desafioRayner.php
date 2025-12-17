<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos inscritos: </title>
    <style>
        *{
            background-color: rgba(173, 210, 239, 1);
        }
         h1{
            color: white;
            text-align: center;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
         }
         h2{
            color: white;
            text-align: center;
            font-family: Arial, Helvetica, sans-serif;
         }
    </style>
</head>
<body>
    <h1>Alunos inscritos na Escola: </h1>
    <h2>Por favor insira aqui as informações dos alunos: </h2>

  
    <form method="post">
    Nome do aluno:<br><input type="text" name="alunos" required ><br><hr>
    CPF do aluno:<br><input type="text" name="cpf" required><br><hr>
    RG do aluno:<br><input type="text" name="rg" required><br><hr>
    Endereço do aluno:<br><input type="text" name="endereco" required><br><hr>
    Bairro do aluno:<br><input type="text" name="bairro" required><br><hr>
    CEP do aluno:<br><input type="text" name="cep" required><br><hr>
    <input type="submit" value="Clique aqui para enviar">
    </form> 
         

    
    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["alunos"];
        $cpf = $_POST["cpf"];
        $rg = $_POST["rg"];
        $endereco = $_POST["endereco"];
        $bairro = $_POST["bairro"];
        $cep = $_POST["cep"];

        $pasta_destino = "/pasta";
     

        $servername = "localhost";
        $database = "banco01";
        $username = "root";
        $password = "";

         $conn = mysqli_connect($servername, $username,
                                $password,   $database);

        if(!$conn){
        die("falha na conexão: " . mysqli_connect_error());
        }    
        echo  "conectado com sucesso";                
        

         
         $sql = "insert pessoanova9 (
          idpessoanova,
          pessoanova_nome,
          pessoanova_cpf,
          pessoanova_rg,
          pessoanova_endereco,
          pessoanova_bairro,
          pessoanova_cep
          )VALUES(
          '$nome',
          '$cpf',
          '$rg',
          '$endereco',
          '$bairro',
          '$cep'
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

