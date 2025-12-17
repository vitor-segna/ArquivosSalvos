<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>bancaria</title>
    <link rel="stylesheet" href="./css/banca.css">
</head>


<body>
    

    <header>
        <nav class="navbar">
            <div class="logo">BANCO</div>
            <ul class="nav-links">
                <li><a href="http://localhost/aulaPHP1/pessoa/menu.php">MENU</a></li> 
                <li><a href="http://localhost/aulaPHP1/pessoa/pessoaSituacao.php">Situacao</a></li>
                <li><a href="http://localhost/aulaPHP1/pessoa/tipoPessoa.php">Tipo Pessoa</a></li>
                <li><a href="http://localhost/aulaPHP1/pessoa/Pessoa.php">Pessoa</a></li>
                <li><a href="http://localhost/aulaPHP1/pessoa/pessoaDocumento.php">Documento</a></li>
                <li><a href="http://localhost/aulaPHP1/pessoa/pessoaTipoEndereco.php">Tipo endereco</a></li>
                <li><a href="http://localhost/aulaPHP1/pessoa/pessoaEndereco.php">Pessoa endereco</a></li>
            </ul>
        </nav>
    </header>

    <form class="formulario" method="POST" action="">
        <label for="cont">Banco:</label>
        <input type="text" id="cont" name="cont">
        
        <label for="ag">Agência:</label>
        <input type="text" id="ag" name="ag">
        
        <label for="ge">Gerente:</label>
        <input type="text" id="ge" name="ge">
        
        <label for="id">ID pessoa:</label>
        <input type="number" id="id" name="id">
        
    
        <div class="submit-button-container">
            <button type="submit" class="submit-button">
                Enviar Dados 🚀
            </button>
        </div>
    </form>
  <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $cont = $_POST["cont"];
        $ag = $_POST["ag"];
        $ge = $_POST["ge"];
        $id = $_POST["id"];

        $servername = "localhost";
        $database = "pessoa";
        $username = "root";
        $password = "";

         $conn = mysqli_connect($servername, $username,
                                $password,   $database);

        if(!$conn){
        die("falha na conexão: " . mysqli_connect_error());
        }    
        echo  "conectado com sucesso";                
        
  
        $sql = "insert into pessoa_contas_bancarias (
        pessoa_contas_banco,
        pessoa_contas_agencia,
        pessoa_contas_gerente,
        tab_pessoa_idtab_pessoa
        )VALUES(
        '$cont',
        '$ag',
        '$ge',
        '$id'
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