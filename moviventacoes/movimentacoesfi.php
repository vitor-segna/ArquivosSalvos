<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movimentos financeiros</title>
</head>
<body>
    <style>
      body{
        background-color: #a0b179;
      } 
      h1{
        color: white;
        text-align: center;
        font-family: monospace;
      } 
      h2{
        color: #4e4f3d;
        text-align: center;
        font-family: monospace;
      }
      .yy{
        text-align: center;
        color: aliceblue;
      }
      #pp{
        background-color: #cacda5;
        border-radius: 20px;
      }
      #po{
        color: #636851;
        border-radius: 300%;
      }
    </style>
    <h1>Aqui você vera as informações financeiras do cliente: </h1>
    <h2>Financeiro💸🧾</h2>
    <h2>Digite as informações financeiras do cliente:👇🏻</h2>

    <form method="post" enctype="multipart/form-data" class="yy">
     Digite o id do trabalhador que deseja informar:<br><input type="number" name="nomee" required><br><br>   
     Qual o salário do trabalhador:<br><input type="number" name="salario" required><br><br>
     Qual o valor de saque do trabalhador:<br><input type="number" name="saque" required><br><br>
     Qual o valor de deposito do trabalhador:<br><input type="number" name="deposito" required><br><br>
     Digite o saldo total da conta do trabalhador:<br><input type="number" name="saldo" required><br><br>
     Envie aqui as informações:<input type="submit" name="enviar" id="pp"><br><br>
     <button><a href="http://localhost/aulaPHP1/movimentacoesmenu.php" target="_blanck" id="po">Clique e volte para a página inicial</a></button>
      <button><a href="http://localhost/aulaPHP1/movimentacoesfin2.php" target="_blanck" id="po">Aqui esta a tabela das financas</a></button>
    </form>



     <?php
   if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $salario = $_POST["salario"];
        $saque = $_POST["saque"];
        $deposito = $_POST["deposito"];
        $saldo = $_POST["saldo"];
      

        $servername = "localhost";
        $database = "movimentacoes";
        $username = "root";
        $password = "";

         $conn = mysqli_connect($servername, $username,
                                $password,   $database);

        if(!$conn){
        die("falha na conexão: " . mysqli_connect_error());
        }    
        echo  "conectado com sucesso";                
        
  
        $sql = "insert into financas(
        salario_cliente,
        saque_cliente,
        deposito_cliente,
        saldo_cliente
        )VALUES(
        '$salario',
        '$saque',
        '$deposito',
        '$saldo'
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