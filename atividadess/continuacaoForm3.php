<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML DOC</title>
</head>

<body>
    <form method="post" enctype="multipart/form-data">
        Pesquisar relatório: <input type="text" name="campo1">
        <input type="submit" value="filtrar"><br><br>
        Pesquise as HORAS trabalhadas(+35): <input type="text" name="campo2">
        <input type="submit" value="filtrar"><br><br><br>
        Pesquise o VALOR por horas: <input type="text" name="campo3">
        <input type="submit" value="filtrar"><br><br><br>
    </form>


    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["campo1"];
        $hora = $_POST["campo2"];
        $valor = $_POST["campo3"];

        $arquivo = 'arquivos/resgistro3.txt';

        if (file_exists($arquivo)) {
            $linhas = file($arquivo);
            $dados_linhas = [];
            $max_campos = 0;

            foreach ($linhas as $linha) {
                $dados = explode('|', trim($linha));
                $dados_linhas[] = $dados;
                if (count($dados) > $max_campos) {
                    $max_campos = count($dados);
                }
            }


            echo "<table border='3' celloadding='11' cellspacing='4'>";

            echo "<tr>";
            for ($i = 1; $i <= $max_campos; $i++) {
                echo "<th>Campo $i</th>";
            }

            foreach ($dados_linhas as $linha_dados) {

                if ($nome == $linha_dados[0] && $hora == $linha_dados[4] && $valor == $linha_dados[5] || $nome == null) {
                    echo "$linha_dados[0]", $nome;

                    echo "<tr>";
                    for ($i = 0; $i < $max_campos; $i++) {
                        $valor = isset($linha_dados[$i]) ? htmlspecialchars($linha_dados[$i]) : '';
                        echo "<td>$valor</td>";
                        if ($i == 7) {
                            echo "<td style='text-align:center;'><img src='./pasta/$valor' width='20%' height='0%'></td>";
                        }
                    }
                }


                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "Arquivo não encontrado.";
        }
    }
    ?>

</body>

</html>