<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>manutenção</title>
</head>
<body>
<style>
  body{
    background: linear-gradient(135deg, #e0e6ed, #b0c4de, #90a4c4);
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
    color: #002244;
  }
  .pp{
    text-align: center;
    color: #003366;
    font-size: 22px;
    font-weight: 600;
  }

</style>

<form method="post" class="pp">
  ID da tabela para incluir:<input type="number" name="idd">
  ID da tabela para exluir:<input type="number" name="id">

    <input type="submit" value="Enviar">
</form>
    

   
   
    <?php
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $idd = $_POST["idd"];
        $id = $_POST["id"];

        $servername = "localhost";
        $database = "agencia";
        $username = "root";
        $password = "";

         $conn = mysqli_connect($servername, $username, $password, $database);

        if(!$conn){
          die("falha na conexão: " . mysqli_connect_error());
        }    
        echo  "conectado com sucesso";                
        
        $sql = "insert into manutencao (
        id_incluirTabela,
        id_excluitTabela
        )VALUES(
        '$idd',
        '$id'
        );";

       if(mysqli_query($conn, $sql)){
         echo "<br>Comando executado com sucesso";
       } else {
         echo "Error: " . $sql ."<br>" . mysqli_error($conn);
       }
       mysqli_close($conn);
    }
    ?>
</body>
</html>