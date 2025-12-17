<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exclusao</title>
</head>
<style>
  body {
  background-color: #b0b0b0;
  color: #fff;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
.navbar {
  background-color: #b6ff00;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 50px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}
.titulo-principal {
  text-align: center;
  padding: 40px 20px 20px;
  color: white;
}
.logo {
  font-size: 1.5rem;
  font-weight: bold;
  color: #ffffff;
  letter-spacing: 1px;
}
.nav-links {
  list-style: none;
  display: flex;
  gap: 100px;
  font-size: 25px;
}

.nav-links li a {
  text-decoration: none;
  color: #ffffff;
  font-weight: 500;
  transition: color 0.3s, transform 0.3s;
}

.nav-links li a:hover {
  color: #6dd100;
  transform: scale(1.1);
}
form.pp {
      background: rgba(255, 255, 255, 0.9);
      margin-top: 100px;
      padding: 150px 90px;
      border-radius: 30px;
      box-shadow: 4px 9px 15px rgba(114, 246, 78, 1);
      color: #6dd100;
      font-size: 1.2rem;
      text-align: center;
      transition: all 0.3s ease;
    }

    form.pp:hover {
      box-shadow: 0 6px 20px rgba(114, 246, 78, 1);
    }
    
    input {
      font-size: 4px;
      padding: 7px;
      border-radius: 6px;
      border: 2px solid #b6ff00;
      width: 55%;
      margin-top: 5px;
      margin-bottom: 15px;
      text-align: center;
      transition: border-color 0.3s;
      font-size: 15px;
    }

    input {
      outline: none;
      border-color: #6dd100;
      box-shadow: 0 0 8px rgba(114, 246, 78, 1);
      font-size: 15px;
    }
    .envia{
    font-size: 15px;
    }
</style>
<body>
    

 <header>
    <nav class="navbar">
      <div class="logo">BANCO X</div>
      <ul class="nav-links">
        <li><a href="http://localhost/aulaPHP1/bancoX/menu.php">Menu</a></li>
        <li><a href="http://localhost/aulaPHP1/bancoX/inclusao.php">Inclusão</a></li>
        <li><a href="http://localhost/aulaPHP1/bancoX/alteracao.php">Alteração</a></li>
        <li><a href="http://localhost/aulaPHP1/bancoX/consulta.php">Consulta</a></li>
      </ul>
    </nav>
    </header>    

     <form method="post" class="pp"> 
    <br>Digite o ID que deseja excluir:<input type="number" name="idusuario" required> <br><br>
   <br><br><br><input type="submit" name="Enviar" class="envia"><br><br>
  </form>


   <?php
 if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. ADICIONAR ID DO REGISTRO A SER excluido
    $idusuario = $_POST["idusuario"]; 

      $servername = "localhost";
      $database = "bancox";
      $username = "root";
      $password = "";

      $conn = mysqli_connect($servername, $username, $password, $database);

      if (!$conn) {
          echo "<p class='mensagem erro'>Falha na conexão: " . mysqli_connect_error() . "</p>";
          exit;
      }

     // 2. MUDAR PARA O COMANDO UPDATE COM CLÁUSULA WHERE
     $sql ="DELETE FROM usuario WHERE idusuario= '$idusuario'";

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