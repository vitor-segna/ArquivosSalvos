<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pessoa</title>
    <link rel="stylesheet" href="./css/pessoa.css">
</head>
<body>

        <!--NAVBAR--->
        <header>
        <nav class="navbar">
        <div class="logo">BANCO</div>
        <ul class="nav-links">
        <li><a href="http://localhost/aulaPHP1/pessoa/menu.php">MENU</a></li>    
        <li><a href="http://localhost/aulaPHP1/pessoa/pessoaDocumento.php">Documento</a></li>
        <li><a href="http://localhost/aulaPHP1/pessoa/pessoaSituacao.php">Situacao</a></li>
        <li><a href="http://localhost/aulaPHP1/pessoa/tipoPessoa.php">Tipo Pessoa</a></li>
        <li><a href="http://localhost/aulaPHP1/pessoa/pessoaContaBancaria.php">Contas Bancarias</a></li>
        <li><a href="http://localhost/aulaPHP1/pessoa/pessoaTipoEndereco.php">Tipo Endereco</a></li>
        <li><a href="http://localhost/aulaPHP1/pessoa/pessoaEndereco.php">Pessoa endereco</a></li>
        </ul>
        </nav>
        </header>
     

        <!-- Formulário, com inputs -->
        <form class="formulario" method="POST" action="">
        <label for="nome">Pessoa Nome:</label>
        <input type="text" name="nome">
         
        <label for="sit">Situação:</label>
        <input type="text" name="sit">
        
        <label for="tel">Telefone:</label>
        <input type="number" name="tel">
        
        <label for="cel">Celular:</label>
        <input type="number" name="cel">
        
        <label for="email">Email:</label>
        <input type="email" name="email">
        
        <label for="dat">Data cadastro:</label>
        <input type="date" name="dat">
        
        <label for="peh">ID pessoa situação:</label>
        <input type="number" name="peh">

        <label for="pee">ID tipo pessoa:</label>
        <input type="number" name="pee">

        <label for="pesy">ID pessoa documento:</label>
        <input type="number" name="pesy">
        
 
        <!--CONTA BANCÁRIA-->
        <label for="cont">Banco:</label>    
        <input type="text" id="cont" name="cont">
        
        <label for="ag">Agência:</label>
        <input type="text" id="ag" name="ag">
        
        <label for="ge">Gerente:</label>
        <input type="text" id="ge" name="ge">
        
        <label for="id">ID pessoa:</label>
        <input type="number" id="id" name="id">
       

        <!--ENDEREÇO-->
        <label for="end">Endereço:</label>
        <input type="text" name="end">

        <label for="num">Número:</label>
        <input type="number" name="num">
        
        <label for="bai">Bairro:</label>
        <input type="text" name="bai">
        
        <label for="cdd">Cidade:</label>
        <input type="text" name="cdd">
        
        <label for="cep">CEP:</label>
        <input type="number" name="cep">
        
        <label for="obs">Observação:</label>
        <input type="text" name="obs">

        <label for="ott">Tipo endereco:</label>
        <input type="text" name="ott">
        
        <label for="pt">ID pessoa tipo endereco:</label>
        <input type="number" name="pt">

        <label for="hj">ID  pessoa:</label>
        <input type="number" name="hj">
     
         <!--BOTOES DE ENVIAR E LIMPAR OS DADOS-->
        <div class="submit-button-container">
        <button type="submit" class="submit-button">Enviar Dados 🚀</button>    

        <button type="reset" class="submit-button">Limpar Dados🚀</button>
        </div>
        </form>

   
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
        //variaveis da tabela pessoa
        $nome = $_POST["nome"];
        $sit = $_POST["sit"];
        $tel = $_POST["tel"];
        $cel = $_POST["cel"];
        $email = $_POST["email"];
        $dat = $_POST["dat"];
        $peh = $_POST["peh"];
        $pee = $_POST["pee"];
        $pesy = $_POST["pesy"];

        //variaveis da tabela endereco
        $end = $_POST["end"];
        $num = $_POST["num"];
        $bai = $_POST["bai"];
        $cdd = $_POST["cdd"];
        $cep = $_POST["cep"];
        $obs = $_POST["obs"];
        $ott = $_POST["ott"];
        $pt = $_POST["pt"];
        $hj = $_POST["hj"];

        //variaveis da tabela conta bancaria
        $cont= $_POST["cont"];
        $ag = $_POST["ag"];
        $ge = $_POST["ge"];
        $id = $_POST["id"];
      

        $servername = "localhost";
        $database = "pessoa";
        $username = "root";
        $password = "";


        //CONEXÃO BANCO TABELA PESSOA
        $conn = mysqli_connect($servername, $username, $password, $database);
        if (!$conn) {
        echo "<div class='mensagem erro'>Falha na conexão: " . mysqli_connect_error() . "</div>";
        die();
        }
        //insert pessoa
        $sql = " INSERT INTO tab_pessoa (
        pessoa_nome,
        pessoa_situacao,
        pessoa_telefone,
        pessoa_celular,
        pessoa_email,
        pessoa_data_cadastro,
        pessoa_situacao_idpessoa_situacao,
        tab_tipo_pessoa_idtab_tipo_pessoa,
        pessoa_documento_idpessoa_documento
        )VALUE(
        '$nome',
        '$sit',
        '$tel',
        '$cel',
        '$email',
        '$dat',
        '$peh',
        '$pee',
        '$pesy'
        )";
        if (mysqli_query($conn, $sql)) {
        echo "<br>Comando executado com sucesso✅";
        } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }



        //CONEXÃO BANCO TABELA ENDEREÇO
        $conn = mysqli_connect($servername, $username, $password, $database);
        if (!$conn) {
        echo "<div class='mensagem erro'>Falha na conexão: " . mysqli_connect_error() . "</div>";
        die();
        }
        //insert endereco
        $sql = " INSERT INTO pessoa_endereco (
        pessoa_endereco_end,
        pessoa_endereco_numero,
        pessoa_bairro,
        pessoa_cidade,
        pessoa_cep,
        pessoa_obs,
        pessoa_endereco_tipo,
        pessoa_tipo_endereco_idpessoa_tipo_endereco,
        tab_pessoa_idtab_pessoa
        )VALUE(
        '$end',
        '$num',
        '$bai',
        '$cdd',
        '$cep',
        '$obs',
        '$ott',
        '$pt',  
        '$hj'   
        )";
        if (mysqli_query($conn, $sql)) {
        echo "<br>Comando executado com sucesso✅";
        } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }

        

        //CONEXÃO BANCO TABELA CONTA BANCARIA
        $conn = mysqli_connect($servername, $username, $password, $database);
        if (!$conn) {
        echo "<div class='mensagem erro'>Falha na conexão: " . mysqli_connect_error() . "</div>";
        die();
        }
        // insert conta bancaria
        $sql = " INSERT INTO pessoa_contas_bancarias (
        pessoa_contas_banco,
        pessoa_contas_agencia,
        pessoa_contas_gerente,
        tab_pessoa_idtab_pessoa
        )VALUE(
        '$cont',
        '$ag',
        '$ge',
        '$id'   
        )";
        if (mysqli_query($conn, $sql)) {
        echo "<br>Comando executado com sucesso✅";
        } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }

        
        mysqli_close($conn);
        }
        ?>
        
</body>
</html>