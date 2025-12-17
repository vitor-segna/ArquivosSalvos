<?php
// Incluímos a conexão logo no início para usar nos selects e no insert
include 'conexao.php';

// Verifica se a conexão existe, senão cria uma (caso o conexao.php falhe)
if (!isset($conn)) {
    $servername = "localhost";
    $database = "livraria";
    $username = "root";
    $password = "";
    $conn = mysqli_connect($servername, $username, $password, $database);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Empréstimo</title>
    <link rel="stylesheet" href="emprestimo.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">Nacional</div>
            <ul class="nav-links">
                <li><a href="http://localhost/aulaPHP1/livraria/usuario.php">Usuário</a></li>
                <li><a href="http://localhost/aulaPHP1/livraria/menu.php">Menu</a></li>
                <li><a href="http://localhost/aulaPHP1/livraria/obra.php">Obra</a></li>
                <li><a href="http://localhost/aulaPHP1/livraria/verificacao.php">Verifica Emprestimo</a></li>
            </ul>
        </nav>
    </header>

    <form class="formulario" method="POST" action="">
        <h2>Novo Empréstimo</h2>
        
        <label for="data">Data de empréstimo:</label>
        <input type="date" id="data" name="data" required>
        
        <label for="tempo">Tempo de empréstimo (dias):</label>
        <input type="text" id="tempo" name="tempo" placeholder="Ex: 7 dias">
        
        <label for="dat">Data de devolução:</label>
        <input type="date" id="dat" name="dat">
        
        <label>Está conservado?</label>
        <select name="conservado">
            <option value="SIM">SIM</option>
            <option value="NAO">NÃO</option>  
        </select>
        
        <label>Tem alguma penalidade?</label>
        <select name="penalidade">
            <option value="NAO">NÃO</option>
            <option value="SIM">SIM</option>
        </select>

        <label for="obra">Selecione a Obra:</label>
        <select name="obra" id="obra" required>
            <option value="">Selecione uma Obra</option>
            <?php
            $sqlObras = "SELECT idobra, nome FROM obra ORDER BY nome"; 
            $resO = $conn->query($sqlObras);
            
            if ($resO) {
                while ($o = $resO->fetch_assoc()) {
                    $idObra = $o['idobra'];
                    $nomeObra = htmlspecialchars($o['nome']); 
                    echo "<option value='$idObra'>$nomeObra</option>";
                }
            }
            ?>
        </select>


        <label>Nome do Usuário</label>
        <select name="usuario" id="usuario" required>
            <option value="">Selecione um Usuário</option>
            <?php
            $sqlUsuarios = "SELECT idusuarios, nome FROM usuarios ORDER BY nome";
            $resU = $conn->query($sqlUsuarios);
            if ($resU) {
                while ($u = $resU->fetch_assoc()) {
                    $id = $u['idusuarios'];
                    $nome = htmlspecialchars($u['nome']);
                    echo "<option value='$id'>$nome</option>";
                }
            }
            ?>


        </select> <div class="submit-button-container">
            <button type="submit" class="submit-button">Cadastrar Empréstimo</button>
        </div>
    </form>



    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $data = $_POST["data"];
        $tempo = $_POST["tempo"];
        $dat = $_POST["dat"];
        $conservado = $_POST["conservado"];
        $penalidade = $_POST["penalidade"];
        $obra = $_POST["obra"];
        $usuario = $_POST["usuario"];
      
        // Se a conexão caiu, reconecta
        if(!$conn){
             $conn = mysqli_connect("localhost", "root", "", "livraria");
        }

        $sql = "INSERT INTO emprestimo(
            `data emprestimo`,
            tempo,
            `data devolucao`,
            `conservado/SIM/NAO`,
            `penalidade/SIM/NAO`,
            nome_obra,
            nome_usuarios
        ) VALUES (
            '$data',
            '$tempo',
            '$dat',
            '$conservado',
            '$penalidade',
            '$obra',
            '$usuario'
        );";

       if(mysqli_query($conn, $sql)){
           echo "<script>alert('Empréstimo realizado com sucesso!'); window.location.href='emprestimo.php';</script>";
       } else {
           echo "<p style='color:red; text-align:center;'>Erro: " . $sql ."<br>" . mysqli_error($conn) . "</p>";
       }
       mysqli_close($conn);
    }
    ?>
</body>
</html>