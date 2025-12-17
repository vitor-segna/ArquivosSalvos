<!-- esse código conecta o banco -->
 <?php
 $servername = "localhost";
 $database = "banco01";
 $username = "root";
 $password = "";

 //CRIA A CONEXÃO
 $conn = mysqli_connect($servername, $username,
                        $password, $database);
 //VERIFICAR CONEXÃO
 if(!$conn){
    die("falha na conexão: " . mysqli_connect_error());
 }    
 echo  "conectado com sucesso";

 $sql = "INSERT INTO pessoanova0 (
  idpessoanova2,
  pessoanova_nome,
  pessoanova_cpf,
  pessoanova_rg,
  pessoanova_endereco,
  pessoanova_bairro,
  pessoanova_cep
  )VALUES(
  '3',
  'Bia',
  '050.535.324-40',
  '40.705.600-4',
  'Rua Albino markioni',
  'Parisi',
  '22300-03'
  );";



 if(mysqli_query($conn, $sql)){
    echo "<br>Comando executado com sucesso";
 }else{
    echo "Error: " . $sql ."<br>" . mysqli_error($conn);
 }
 mysqli_close($conn)
 ?>

