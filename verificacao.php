<?php
// --- 1. CONEXÃO AO BANCO ---
$host = 'localhost';
$dbname = 'livraria';
$user = 'root';
$pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //ordenando por data, da menor para maior
    $sql = "SELECT * FROM emprestimo 
            ORDER BY `data emprestimo` ASC, 
                     `data devolucao` ASC, 
                     tempo ASC";
            
    $stmt = $pdo->query($sql);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

$dataHoje = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Empréstimos</title>
     <link rel="stylesheet" href="verificacao.css">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .em-dia { background-color: #ccffcc; color: darkgreen; }
    </style>
</head>
<body>

    <h2>Controle de Empréstimos</h2>

    <table>
        <thead>
            <tr>
                <th>ID da Obra</th>
                <th>ID do Usuário</th>
                <th>Data Empréstimo</th>
                <th>Tempo</th>
                <th>Data Devolução</th>
                <th>Status</th>
            </tr>
               

        </thead>
        <tbody>
            <?php foreach ($resultados as $row): ?>
                <?php
                    // Lógica de atraso
                    $dataDevolucao = $row['data devolucao']; 
                    
                    if ($dataDevolucao < $dataHoje) {
                        $classeStatus = 'atrasado';
                        $textoStatus = 'EM ATRASO';
                    } else {
                        $classeStatus = 'em-dia';
                        $textoStatus = 'No Prazo';
                    }
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['nome_obra']) ?></td>
                    <td><?= htmlspecialchars($row['nome_usuarios']) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['data emprestimo'])) ?></td>
                    <td><?= htmlspecialchars($row['tempo']) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['data devolucao'])) ?></td>
                    <td class="<?= $classeStatus ?>">
                        <?= $textoStatus ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>