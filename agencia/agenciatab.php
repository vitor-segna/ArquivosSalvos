<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agência</title>
    <style>
        body {
            background: linear-gradient(135deg, #e0e6ed, #b0c4de, #90a4c4);
            font-family: 'Segoe UI', sans-serif;
            color: #002244;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        h1 {
            color: #ffffff;
            background-color: #003366;
            padding: 20px 0;
            margin: 0;
            font-size: 2rem;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.4);
        }

        table {
            margin: 50px auto;
            border-collapse: collapse;
            width: 85%;
            background-color: #f8faff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 14px 20px;
            text-align: center;
            border-bottom: 1px solid #ccc;
            font-size: 1rem;
        }

        th {
            background-color: #004080;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        tr:nth-child(even) {
            background-color: #e6eef5;
        }

        tr:nth-child(odd) {
            background-color: #f5f9fc;
        }

        tr:hover {
            background-color: #cde3ff;
            transition: 0.3s;
        }

        td {
            color: #003366;
            font-weight: 500;
        }

        /* Bordas arredondadas no topo da tabela */
        table tr:first-child th:first-child {
            border-top-left-radius: 12px;
        }

        table tr:first-child th:last-child {
            border-top-right-radius: 12px;
        }

        /* Mensagem de conexão */
        p {
            font-size: 1rem;
            color: #003366;
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <h1>Tabela Agência</h1>
    
    <?php
    $servername = "localhost";
    $database = "agencia";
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
    echo "<p>Conectado com sucesso</p>";

    $sql = "SELECT * FROM agencia";
    $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");

    echo "<table>";
    echo "<tr>";
    echo "<th>ID AGÊNCIA</th>";
    echo "<th>NÚMERO</th>";
    echo "<th>ENDEREÇO</th>";
    echo "<th>ID INSTITUIÇÃO</th>";
    echo "</tr>";

    while ($linha = mysqli_fetch_assoc($resultado)){
        echo "<tr>";
        echo "<td>" . $linha['idagencia'] . "</td>";
        echo "<td>" . $linha['numero'] . "</td>";
        echo "<td>" . $linha['endereco'] . "</td>";
        echo "<td>" . $linha['instituicao_idinstituicao'] . "</td>";
        echo "</tr>";
    }

    mysqli_close($conn);
    ?>
</body>
</html>
