<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>consulta</title>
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
h1{
    text-align: center;
    font-size: 35px;
    color: #b6ff00;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
}
table {
    margin: 50px auto;
    border-collapse: collapse;
    width: 80%;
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
    background-color: #b6ff00;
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

table tr:first-child th:first-child {
    border-top-left-radius: 12px;
}

table tr:first-child th:last-child {
    border-top-right-radius: 12px;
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
        <li><a href="http://localhost/aulaPHP1/bancoX/exclusao.php">Exclusão</a></li>
      </ul>
    </nav>
    </header>    

    <h1>TABELA</h1>

     <?php
        $servername = "localhost";
        $database = "bancox";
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

        $sql = "SELECT * FROM usuario";
        $resultado = mysqli_query($conn, $sql) or die("Erro ao retornar dados");

        echo "<table>";
        echo "<tr>";
        echo "<th>ID USUARIO</th>";
        echo "<th>NOME</th>";
        echo "<th>CPF</th>";
        echo "<th>EMAIL</th>";
        echo "<th>TELEFONE </th>";
        echo "<th>NOME USUARIO </th>";
        echo "<th>SENHA USUARIO </th>";
        echo "<th>SENHA </th>";
        echo "</tr>";

        while ($linha = mysqli_fetch_assoc($resultado)){
        echo "<tr>";
        echo "<td>" . $linha['idusuario'] . "</td>";
        echo "<td>" . $linha['nome'] . "</td>";
        echo "<td>" . $linha['cpf'] . "</td>";
        echo "<td>" . $linha['email'] . "</td>";
        echo "<td>" . $linha['telefone'] . "</td>";
        echo "<td>" . $linha['nomeUsuario'] . "</td>";
        echo "<td>" . $linha['senhaUsuario'] . "</td>";
        echo "<td>" . $linha['senha'] . "</td>";
            echo "</tr>";
        }

        mysqli_close($conn);
    ?>
</body>
</html>