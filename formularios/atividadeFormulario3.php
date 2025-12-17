<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário Trabalhador</title>
    <style>
        body {
            background-color: #b2f3c6ff;
        }

        h1 {
            text-align: center;
            color: #64d686ff;
        }

        form {
            text-align: center;
            font-family: Arial, sans-serif;
            color: #187333ff;
        }

        .ii {
            background-color: #187333ff;
            color: white;
            width: 570px;
            height: 70px;
            border-radius: 20px;
        }

        .ui {
            width: 500px;
            height: 350px;
            text-align: center;
            justify-content: center;
        }
    </style>
  
</head>


<body>

    <h1>SEU FORMULÁRIO TRABALHISTA: 🫵🏻🖥️</h1>
    <form method="post" enctype="multipart/form-data">
        Digite aqui o NOME do trabalhador: <br>
        <input type="text" name="nome" required><br><br>
        Digite aqui a LOCALIZÇÃO do trabalhador: <br>
        <input type="text" name="localizacao" required><br><br>
        Digite aqui algum DOCUMENTO PESSOAL: <br>
        <input type="text" name="doc"><br><br>
        Digite aqui a IDADE do trabalhador: <br>
        <input type="number" name="idade"><br><br>
        Digite a quantidade de HORAS TRABALHADAS: <br>
        <input type="number" name="hora"><br><br>
        Digite o valor do SALÁRIO POR HORAS: <br>
        <input type="number" name="salario"><br><br>
        Envie aqui o CURRÍCULO do trabalhador: <br>
        <input class="ii" type="file" name="documento"><br><br>

        <hr>
        <br><input type="submit" value="Aperte e Veja o seu Formulário:📄✍🏻"><br><br>

        <button><a href="http://localhost/aulaPHP1/continuacaoForm3.php" target="_blanck">VEJA AQUI A LISTA🤏🏻</a></button>
      
        <hr>
        <img class="ui" src="Adobe Express - file.png">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nome"];
        $localizacao = $_POST["localizacao"];
        $doc = $_POST["doc"];
        $idade = $_POST["idade"];
        $hora = $_POST["hora"];
        $salario = $_POST["salario"];
        $pasta_destino = "pasta/";
        $nome_arquivo = "";
        $arquivo = $_FILES["documento"];

        $salarioo = ($salario*$hora*30);


        if ($arquivo["error"] === UPLOAD_ERR_OK) {
            $nome_temp = $arquivo["tmp_name"];
            $nome_final = $pasta_destino . basename($arquivo["name"]);
            $nome_arquivo = basename($arquivo["name"]);


            if (!file_exists($pasta_destino)) {
                mkdir($pasta_destino, 0755, true); 
            }
            if (move_uploaded_file($nome_temp, $nome_final)) {
                echo "ARQUIVO ENVIADO COM SUCESSO";
            } else {
                echo "FALHA AO ENVIAR ARQUIVO";
            }
        } else {
            echo "❌ ERRO NO UPLOAD" . $arquivo["error"];
        }

        $linha = "$nome | $localizacao | $doc | $idade | $hora | $salarioo | $nome_arquivo\n";

        file_put_contents("arquivos/resgistro3.txt", $linha, FILE_APPEND);
    }
    ?>

</body>

</html>