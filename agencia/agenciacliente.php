<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cliente</title>
</head>
<body>
    <style>
        /* ===== ESTILO GERAL ===== */
        body {
            background: linear-gradient(135deg, #e0e6ed, #b0c4de, #90a4c4);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            color: #002244;
        }

        /* ===== TÍTULO ===== */
        h1 {
            color: white;
            text-align: center;
            font-size: 40px;
            font-weight: 700;
            margin-top: 40px;
            text-shadow: 0 0 8px #00bfff, 0 0 15px rgba(0, 191, 255, 0.6);
            background: linear-gradient(to right, #003366, #0055aa);
            padding: 20px 0;
            border-radius: 0 0 25px 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        /* ===== CONTAINER ===== */
        .o {
            list-style-type: none;
            padding: 60px;
            margin: 60px auto;
            width: 60%;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.3);
        }

        /* ===== FORMULÁRIO ===== */
        .pp {
            text-align: center;
            color: #003366;
            font-size: 22px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"] {
            width: 80%;
            font-size: 18px;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            text-align: center;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus {
            border-color: #0077dd;
            box-shadow: 0 0 8px rgba(0, 119, 221, 0.4);
        }

        /* ===== BOTÃO SUBMIT ===== */
        input[type="submit"] {
            background: linear-gradient(to right, #004aad, #0077dd);
            color: white;
            font-size: 20px;
            border: none;
            border-radius: 10px;
            padding: 10px 30px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
        }

        input[type="submit"]:hover {
            background: linear-gradient(to right, #0066cc, #00aaff);
            transform: scale(1.05);
        }

        /* ===== BOTÃO MENU ===== */
        button {
            margin-top: 20px;
            background: linear-gradient(to right, #0055aa, #0077dd);
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
            transition: background 0.3s, transform 0.2s;
        }

        button:hover {
            background: linear-gradient(to right, #0077dd, #00aaff);
            transform: scale(1.05);
        }

        button a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 1px;
        }

    </style>

    <h1>Consulte aqui os clientes</h1>

    <ul class="o">
        <form method="post" class="pp">   
            Nome do cliente:<br><input type="text" name="nome"><br>
            Endereço do cliente:<br><input type="text" name="endereco"><br>
            CPF do cliente:<br><input type="number" name="cpf"><br>
            Data de nascimento:<br><input type="date" name="data"><br>
            <input type="submit" name="Enviar" class="pp">
            <br><br>
            <button><a href="agenciamenu.php" target="_blank" class="ii">MENU</a></button>
        </form>
    </ul>

    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nome"];
        $endereco = $_POST["endereco"];
        $cpf = $_POST["cpf"];
        $data = $_POST["data"];

        $servername = "localhost";
        $database = "agencia";
        $username = "root";
        $password = "";

         $conn = mysqli_connect($servername, $username, $password, $database);

        if(!$conn){
          die("falha na conexão: " . mysqli_connect_error());
        }    
        echo  "conectado com sucesso";                
        
        $sql = "insert into cliente (
        nome,
        endereco,
        cpf,
        nascimento
        )VALUES(
        '$nome',
        '$endereco',
        '$cpf',
        '$data'
        );";

       if(mysqli_query($conn, $sql)){
         echo "<br>Comando executado com sucesso";
       } else {
         echo "Error: " . $sql ."<br>" . mysqli_error($conn);
       }
       mysqli_close($conn);
    }
    ?>
</body>
</html>