<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inclusão</title>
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
        <li><a href="http://localhost/aulaPHP1/bancoX/alteracao.php">Alteração</a></li>
        <li><a href="http://localhost/aulaPHP1/bancoX/exclusao.php">Exclusão</a></li>
        <li><a href="http://localhost/aulaPHP1/bancoX/consulta.php">Consulta</a></li>
      </ul>
    </nav>
  </header>

    
 <form method="post" class="pp"> 
  Nome:<input type="text" name="nome" ><br>
  CPF usuário:<input type="number" name="cpf" required><br>
  E-mail usuário:<input type="email" name="email" ><br>
  Telefone usuário:<input type="number" name="telefone"><br>
  Senha:<input type="number" name="senha" required><br>
  <input type="submit" name="Enviar" class="envia"><br><br>
</form>

 <?php 

    if($_SERVER["REQUEST_METHOD"] == "POST"){
       
       $nome = $_POST["nome"];
       $cpf = $_POST["cpf"];
       $email = $_POST["email"];
       $tel = $_POST["telefone"];
       $senha = $_POST["senha"];
  
        


        $servername = "localhost";
        $database = "bancox";
        $username = "root";
        $password = "";


 //Remove espaços em branco do nome para embaralhar apenas os caracteres
        $nomeSemEspacos = str_replace('', '', $nome);

       // 2. Embaralha a string para 'nomeBanco_usu'
        $nomeBanco_usu = str_shuffle($nomeSemEspacos);

       // 3. Embaralha novamente para 'senhaBanco_usu'
        $senhaBanco_usu = str_shuffle($nomeSemEspacos);


        $conn = mysqli_connect($servername, $username,$password,$database);

        if(!$conn){
            echo "<div class='mensagem erro'>Falha na conexão: " . mysqli_connect_error() . "</div>";
            die();
        }
        
        $sql = " INSERT INTO usuario (
            nome,
            cpf,
            email,
            telefone,
            nomeUsuario,
            senhaUsuario,
            senha
            )VALUE(
            '$nome',
            '$cpf',
            '$email',
            '$tel',
            '$nomeBanco_usu',
            '$senhaBanco_usu',
            '$senha'
            
            
        )";


// Comando SQL para CRIAR o usuário no servidor MySQL (usuário do banco)
$sql_create_user = "CREATE USER '{$nomeBanco_usu}'@'localhost' IDENTIFIED BY '{$senhaBanco_usu}'";

//  Comando SQL para CONCEDER privilégios ao novo usuário do banco
// SELECT para que ele consiga consultar os dados
$sql_grant = "GRANT SELECT, INSERT, UPDATE, DELETE ON bancox.usuario TO '{$nomeBanco_usu}'@'localhost'";


$sucesso = true;

//  Executa o INSERT na tabela da aplicação 
if (mysqli_query($conn, $sql)) {
    echo"<br>Usuário da aplicação cadastrado com sucesso.";
} else {
    echo"<br>Error ao cadastrar usuário da aplicação: " . mysqli_error($conn);
    $sucesso = false;
}

// Executa CREATE USER se o INSERT foi bem-sucedido
if ($sucesso && mysqli_query($conn, $sql_create_user)) { //sql
    echo"<br>Usuário do banco de dados **'{$nomeBanco_usu}'** criado com sucesso.";
} else if ($sucesso) {
    echo"<br>Error ao criar usuário do banco (pode já existir): " . mysqli_error($conn);
    $sucesso = false;
}

// Executa GRANT se o CREATE USER foi bem-sucedido
if ($sucesso && mysqli_query($conn, $sql_grant_user)) { //sql
    echo"<br>Privilégios concedidos ao usuário do banco **'{$nomeBanco_usu}'**.";
} else if ($sucesso) {
    echo"<br>Error ao conceder privilégios: " . mysqli_error($conn);
}

mysqli_close($conn); 

 } 
    ?>

</body>
</html>