<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>agencia</title>
</head>
<body>
    <style
    >
    /* ===== ESTILO GERAL ===== */
    body {
        background: linear-gradient(135deg, #e0e6ed, #b0c4de, #90a4c4);
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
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

    /* ===== FORMULÁRIO ===== */
    form.pp {
        background: rgba(255, 255, 255, 0.95);
        margin-top: 40px;
        padding: 40px 60px;
        border-radius: 25px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
        text-align: center;
        width: 80%;
        max-width: 600px;
        color: #003366;
        font-size: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    input[type="number"],
    input[type="text"] {
        width: 80%;
        padding: 10px;
        font-size: 18px;
        margin: 10px 0;
        border-radius: 8px;
        border: 1px solid #ccc;
        outline: none;
        text-align: center;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    input[type="number"]:focus,
    input[type="text"]:focus {
        border-color: #0077dd;
        box-shadow: 0 0 8px rgba(0, 119, 221, 0.4);
    }

    /* ===== BOTÃO SUBMIT ===== */
    input.p {
        background: linear-gradient(to right, #004aad, #0077dd);
        color: white;
        font-size: 20px;
        border: none;
        border-radius: 10px;
        padding: 10px 25px;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
        transition:  0.3s, transform 0.2s;
        margin-top: 15px;
    }

    input.p:hover {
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

    /* ===== GARANTIR CENTRALIZAÇÃO DO UL ===== */
    ul.o {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        padding: 0;
        margin: 0;
    }
</style>
    
      <h1>Informe aqui sobre a agencia</h1>


    <form method="post" class="pp">   
     Numero da agencia:<br><input type="number" name="agencia"><br><br>
     Endereço da agencia:<br><input type="text" name="endereco"><br><br>
     ID da INSTITUIÇÃO:<br><input type="number" name="insti"><br><br>
    <input type="submit" name="Enviar"class="p">
      <button><a href="agenciamenu.php" target="_blanck" class="ii">MENU</a></button>
    </form>
  

    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $agencia = $_POST["agencia"];
        $endereco = $_POST["endereco"];
        $insti = $_POST["insti"];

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
        
  
        $sql = "insert into agencia (
        numero,
        endereco,
        instituicao_idinstituicao
        )VALUES(
        '$agencia',
        '$endereco',
        '$insti'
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