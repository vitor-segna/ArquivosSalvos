<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Conta Bancária</title>

  <style>
    /* ===== Fundo geral ===== */
    body {
      background: linear-gradient(135deg, #e0e6ed, #b0c4de, #90a4c4);
      font-family: 'Segoe UI', sans-serif;
      min-height: 100vh;
      margin: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    /* ===== Cabeçalho ===== */
    ul {
      list-style-type: none;
      padding: 20px;
      margin: 0;
      width: 100%;
      background: linear-gradient(to right, #003366, #0055aa);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
      text-align: center;
      border-radius: 0 0 12px 12px;
    }

    h1 {
      color: white;
      text-shadow: 0 0 8px #00bfff, 0 0 15px rgba(0, 191, 255, 0.5);
      font-size: 2.8rem;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin: 0;
    }

    /* ===== Formulário ===== */
    form.pp {
      background: rgba(255, 255, 255, 0.9);
      margin-top: 60px;
      padding: 40px 60px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
      color: #003366;
      font-size: 1.2rem;
      text-align: center;
      transition: all 0.3s ease;
    }

    form.pp:hover {
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
    }

    input[type="number"] {
      font-size: 1.1rem;
      padding: 8px;
      border-radius: 8px;
      border: 1px solid #ccc;
      width: 80%;
      margin-top: 5px;
      margin-bottom: 15px;
      text-align: center;
      transition: border-color 0.3s;
    }

    input[type="number"]:focus {
      outline: none;
      border-color: #0077dd;
      box-shadow: 0 0 8px rgba(0, 119, 221, 0.3);
    }

    /* ===== Botão enviar ===== */
    input[type="submit"] {
      background: linear-gradient(to right, #004aad, #0077dd);
      color: white;
      font-size: 1.2rem;
      border: none;
      border-radius: 10px;
      padding: 10px 25px;
      cursor: pointer;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
      transition: background 0.3s, transform 0.2s;
    }

    input[type="submit"]:hover {
      background: linear-gradient(to right, #0055cc, #0099ff);
      transform: scale(1.05);
    }

    /* ===== Botão menu ===== */
    .menu {
      display: block;
      margin: 40px auto;
      background: linear-gradient(to right, #0055aa, #0077dd);
      color: white;
      font-size: 1.2rem;
      border: none;
      border-radius: 10px;
      padding: 10px 25px;
      text-decoration: none;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
      transition: background 0.3s, transform 0.2s;
    }

    .menu:hover {
      background: linear-gradient(to right, #0077dd, #00aaff);
      transform: scale(1.05);
    }

    /* ===== Mensagens de feedback ===== */
    .mensagem {
      text-align: center;
      font-size: 1.1rem;
      margin-top: 20px;
      padding: 10px;
      border-radius: 8px;
      width: fit-content;
    }

    .sucesso {
      color: #005500;
      background: #ccffcc;
      border: 1px solid #00aa00;
    }

    .erro {
      color: #660000;
      background: #ffcccc;
      border: 1px solid #dd0000;
    }
  </style>
</head>

<body>

  <ul>
    <h1>Consulta de Informações de Conta Bancária</h1>
  </ul>

  <!-- Formulário -->
  <form method="post" class="pp">   
    Número da Conta:<br>
    <input type="number" name="conta" required><br>

    ID do Cliente:<br>
    <input type="number" name="cliente" required><br>

    ID da Agência:<br>
    <input type="number" name="insti" required><br>

    <input type="submit" value="Enviar">
  </form>

  <!-- Botão MENU -->
  <a href="agenciamenu.php" target="_blank" class="menu">MENU</a>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $conta = $_POST["conta"];
      $cliente = $_POST["cliente"];
      $insti = $_POST["insti"];

      $servername = "localhost";
      $database = "agencia";
      $username = "root";
      $password = "";

      $conn = mysqli_connect($servername, $username, $password, $database);

      if (!$conn) {
          echo "<p class='mensagem erro'>Falha na conexão: " . mysqli_connect_error() . "</p>";
          exit;
      }

      $sql = "INSERT INTO contabancaria (numero, cliente_idcliente, agencia_idagencia)
              VALUES ('$conta', '$cliente', '$insti')";

      if (mysqli_query($conn, $sql)) {
          echo "<p class='mensagem sucesso'>✅ Comando executado com sucesso!</p>";
      } else {
          echo "<p class='mensagem erro'>❌ Erro: " . mysqli_error($conn) . "</p>";
      }

      mysqli_close($conn);
  }
  ?>

</body>
</html>
