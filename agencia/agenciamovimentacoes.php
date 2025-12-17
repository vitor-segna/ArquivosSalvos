<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>movimentacoes</title>
</head>
<body>
    <style>
    /* ===== ESTILO GERAL ===== */
    body {
        background: linear-gradient(135deg, #e0e6ed, #b0c4de, #90a4c4);
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 100vh;
        color: #002244;
    }

    /* ===== TÍTULO ===== */
    h1 {
        text-align: center;
        font-size: 38px;
        color: white;
        text-shadow: 0 0 8px #003366, 0 0 15px rgba(0, 85, 170, 0.6);
        background: linear-gradient(to right, #003366, #0055aa);
        padding: 20px 0;
        border-radius: 0 0 20px 20px;
        margin-top: 40px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        width: 80%;
        max-width: 700px;
    }

    /* ===== CONTAINER FORMULÁRIO ===== */
    ul.t {
        display: flex;
        justify-content: center;
        width: 100%;
        padding: 0;
        margin: 0;
    }

    form.pp {
        background: rgba(255, 255, 255, 0.95);
        margin-top: 40px;
        padding: 40px 60px;
        border-radius: 25px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
        text-align: center;
        width: 80%;
        max-width: 650px;
        color: #003366;
        font-size: 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    input[type="text"],
    input[type="number"],
    input[type="date"],
    input[type="time"] {
        width: 80%;
        padding: 10px;
        font-size: 16px;
        margin: 8px 0;
        border-radius: 8px;
        border: 1px solid #ccc;
        outline: none;
        text-align: center;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    input[type="date"]:focus,
    input[type="time"]:focus {
        border-color: #0077dd;
        box-shadow: 0 0 8px rgba(0, 119, 221, 0.4);
    }

    /* ===== BOTÃO SUBMIT ===== */
    input.i {
        background: linear-gradient(to right, #004aad, #0077dd);
        color: white;
        font-size: 18px;
        border: none;
        border-radius: 10px;
        padding: 10px 25px;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
        transition: 0.3s, transform 0.2s;
        margin-top: 15px;
    }

    input.i:hover {
        background: linear-gradient(to right, #0055cc, #0099ff);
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
        transition: 0.3s, transform 0.2s;
        cursor: pointer;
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
    }
</style>
    
    <h1>Consulte aqui as movimentações</h1>

     <ul class="t">
     <form method="post" class="pp">   
     Descrição sobre as movimentações:<br><input type="text" name="desc"><br><br>
     Valor das movimentações:<br><input type="number" name="valor"><br><br>
     Pagamento:<br><input type="number" name="pag"><br><br>
     Data:<br><input type="date" name="data"><br><br>
     Horario:<br><input type="time" name="hora"><br><br>
     ID da CONTA BANCÁRIA:<br><input type="number" name="banca"><br><br>
     ID da AGÊNCIA BANCÁRIA:<br><input type="number" name="agenc"><br><br>
    <input type="submit" name="Enviar"class="i">
      <button><a href="agenciamenu.php" target="_blanck" class="ii">MENU</a></button>
    </form>
    </ul>


    
    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $desc = $_POST["desc"];
        $valor = $_POST["valor"];
        $pag = $_POST["pag"];
        $data = $_POST["data"];
        $hora = $_POST["hora"];
        $banca = $_POST["banca"];
        $agenc = $_POST["agenc"];

        $servername = "localhost";
        $database = "agencia";
        $username = "root";
        $password = "";

         $conn = mysqli_connect($servername, $username,
                                $password,   $database);

        if(!$conn){
        die("falha na conexão: " . mysqli_connect_error());
        }    
        echo  "conectado com sucesso";                
        
  
        $sql = "insert into movimentacoes (
        descricao,
        valor,
        pagamento,
        data,
        hora,
        contabancaria_idcontabancaria,
        agencia_idagencia
        )VALUES(
        '$desc',
        '$valor',
        '$pag',
        '$data',
        '$hora',
        '$banca',
        '$agenc'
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