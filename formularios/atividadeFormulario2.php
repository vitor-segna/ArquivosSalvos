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
     <hr><hr>

     <?php
        $arquivo = 'arquivos/resgistro2.txt';

     if (file_exists($arquivo)){
     $linhas = file($arquivo);
     $dados_linhas = [];
     $max_campos = 0;

       foreach ($linhas as $linha){
     $dados = explode('|', trim($linha));
     $dados_linhas[] = $dados;
     if (count($dados) > $max_campos){
        $max_campos = count($dados);
     }
     }     

     echo "<table border='3' celloadding='11' cellspacing='4'>";

        echo "<tr>";
     for ($i = 1; $i <= $max_campos; $i++){
        echo "<th>Campo $i</th>";
     }

       foreach ($dados_linhas as $linha_dados){
        echo"<tr>";
        for ($i = 0; $i < $max_campos; $i++){
            $valor = isset($linha_dados[$i]) ? htmlspecialchars($linha_dados[$i]) : ''; 
            echo "<td>$valor</td>";
        }
        echo "</tr>";
     }
     echo "</table>";      
     } else {
        echo "Arquivo não encontrado.";
     }
     ?>
</form>
