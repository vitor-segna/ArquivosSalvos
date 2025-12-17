<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DADOS PESSOAIS ATIVIDADE NOVA</title>
    <style>
    body {
        background-color: #ADD8E6;
    }
    h1{
        text-align: center;
        color: #00A8ff;
    }
    form{
        color: #0316bbff;
        text-align: center;
        font-family: Arial, sans-serif;
    }

    </style>
</head>
<body>

        <h1>ESTE É O SEU FORMULÁRIO</h1>
        <form method="post">
     Por Favor digite aqui o seu Nome: <input type="text" name="nome" required>
     <br><br>
     Por Favor digite aqui a sua Idade: <input type="number" name="idade" required> 
     <br><br>
     Por Favor digite aqui o seu Endereço: <input type="text" name="endereco" required>
     <br><br>
     Por Favor digite a sua data de Nascimento(xx/xx/xxxx): <input type="date" name="nascimento" required>
     <br><br>
     Por Favor digite o seu Email: <input type="text" name="email" required>
     <br><br>
     Por Favor Digite algum Documento Pessoal: <input type="text" name="documento" required>
     <br><br>
     <input type="submit" value="Aperte e Veja o seu Formulário:📄✍🏻">
</form>

 <?php
       
       
       if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $nome1 = $_POST["nome"];
        $idade2 = $_POST["idade"];
        $endereco3 = $_POST["endereco"];
        $nascimento4 = $_POST["nascimento"];
        $email5 = $_POST["email"];
        $documento6 = $_POST["documento"];
       
      echo "O seu nome é: " . $nome1 . "<br>";
      echo "A sua idade é: " . $idade2 . "<br>";
      echo "Seu Endereço: " . $endereco3 . "<br>";
      echo "Sua Data de Nascimento: " . $nascimento4 . "<br>";
      echo "Seu Email: " . $email5 . "<br>";
      echo "Seu Documento: " . $documento6 . "<br>";
       }

       //Monta a Linha de registros
       $linha = "$nome1 | $email5 | $endereco3 |$nascimento4 | $documento6\n";
       //Grava no arquivo
       file_put_contents("./arquivos/resgistro1.txt", $linha, FILE_APPEND);
       file_put_contents("./arquivos/resgistro2.txt", $linha, FILE_APPEND);
      
      

 ?>


</body>
</html>