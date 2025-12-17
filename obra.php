<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obra</title>
    <link rel="stylesheet" href="obra.css">
</head>
<body>
    
   

    <form class="formulario" method="POST" action="">
        <label for="nome">Nome da Obra:</label>
        <input type="text" id="nome" name="nome">
        
        <label for="introducao">Introdução da obra:</label>
        <input type="text" id="introducao" name="introducao">
        
        <label for="criacao">Data de criação da obra:</label>
        <input type="date" id="criacao" name="criacao">
        
        <label>Linguagem da obra:</label>
        <select name="linguagem">
        <option value="narrativo">Narrativo</option>    
        <option value="lirica">Lirica</option>
        <option value="dramatica">Dramática</option>
        <option value="fantasia">Fantasia</option>
        <option value="poetica">Poética</option>
        <option value="satirico">Satírico</option>
        </select>
        
        
        <label>Publico alvo da obra:</label>
        <select name="publico">
        <option value="infantil">Infantil- 0 a 10 anos</option>
        <option value="infanto">Infanto juvenil- 10 a 14 anos</option>
        <option value="jovem">Jovem Adulto- 14 a 21 anos</option>
        <option value="adulto">Adulto- 21 em diante</option>
        <option value="todos">Todos os públicos</option>
        </select>

        <label>ID da editora:</label>
        <select name="edi">
        <option value="1">1- Bloomsbury</option>
        <option value="2">2- WMF</option>
        <option value="3">3- Editora Brasiliense</option>
        <option value="4">3- Garnier</option>
        <option value="5">4- Editorial Record</option>    
        </select>
     

        <label >ID do autor:</label>
        <select name="aut">
        <option value="1">1- Joanne Rowling</option>    
        <option value="2">2- Andrzej Sapkowisk</option>    
        <option value="3">3- Jose Bento Monteiro Lobato</option>    
        <option value="4">4- Joaquim Machado de Assis</option>    
        <option value="5">5- Graciliano Ramos</option>    
        <option value="6">6- Miguel de Cervantes Saavedra</option>    
        <option value="7">7- Antoine de Sanit Exupery</option>    
        <option value="8">8- John Ronald Reuel Tolkin</option>    
        <option value="9">9- Mary Shelley</option>    
        <option value="10">10- Charles Lutwidge Dodgsonl</option>    
        </select>

        <div class="submit-button-container">
            <button type="submit" class="submit-button">Envie Dados</button>
        </div>

    </form>

     <header>
        <nav class="navbar">
        <div class="logo">Nacional</div>
        <ul class="nav-links">
        <li><a href="http://localhost/aulaPHP1/livraria/usuario.php">Usuário</a></li>
        <li><a href="http://localhost/aulaPHP1/livraria/emprestimo.php">Empréstimo</a></li>
        <li><a href="http://localhost/aulaPHP1/livraria/menu.php">Menu</a></li>
        </ul>
        </nav>
        </header>
 

    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST["nome"];
        $introducao = $_POST["introducao"];
        $criacao = $_POST["criacao"];
        $linguagem = $_POST["linguagem"];
        $publico = $_POST["publico"];
        $edi = $_POST["edi"];
        $aut = $_POST["aut"];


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
        
  
        $sql = "insert into obra(
        nome,
        introducao,
        criacao,
        linguagem,
        publico,
        editora_ideditora,
        autor_idautor
        )VALUES(
        '$nome',
        '$introducao',
        '$criacao',
        '$linguagem',
        '$publico',
        '$edi',
        '$aut'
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