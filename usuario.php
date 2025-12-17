<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>usuario</title>
    <link rel="stylesheet" href="usuario.css">
</head>
<body>
    

<form class="formulario" method="POST" action="">
        <label for="nome">Seu Nome:</label>
        <input type="text" id="nome" name="nome">
        
        <label for="idade">Idade:</label>
        <input type="number" id="idade" name="idade">
        
        <label for="endereco">Endereço:</label>
        <input type="text" id="endereco" name="endereco">
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email">
        
         <label for="tip">Tipo de Compra:</label>
        <input type="text" id="tip" name="tip">

          <label for="obra">ID da obra:</label>
        <input type="number" id="obra" name="obra">

        <div class="submit-button-container">
            <button type="submit" class="submit-button">Envie Dados</button>
        </div>

    </form>


    
        <header>
        <nav class="navbar">
        <div class="logo">Nacional</div>
        <ul class="nav-links">
        <li><a href="http://localhost/aulaPHP1/livraria/menu.php">Menu</a></li>
        <li><a href="http://localhost/aulaPHP1/livraria/emprestimo.php">Empréstimo</a></li>
        <li><a href="http://localhost/aulaPHP1/livraria/obra.php">Obra</a></li>
        </ul>
        </nav>
        </header>
 

        <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nome"];
        $idade = $_POST["idade"];
        $endereco = $_POST["endereco"];
        $email = $_POST["email"];
        $tip = $_POST["tip"];
        $obra = $_POST["obra"];
      
        $servername = "localhost";
        $database = "livraria";
        $username = "root";
        $password = "";

         $conn = mysqli_connect($servername, $username,
                                $password,   $database);

        if(!$conn){
        die("falha na conexão: " . mysqli_connect_error());
        }    
        echo  "conectado com sucesso";                
        
  
        $sql = "insert into usuarios(
        nome,
        idade,
        endereco,
        email,
        `tipo de compra`,
        obra_idobra
        )VALUES(
        '$nome',
        '$idade',
        '$endereco',
        '$email',
        '$tip',
        '$obra'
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