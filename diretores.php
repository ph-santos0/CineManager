<?php
include 'db.php';
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $nacionalidade = $_POST['nacionalidade'];
    $id = $_POST['id'];

    if ($id) {
        $conn->query("UPDATE diretores SET nome='$nome', nacionalidade='$nacionalidade' WHERE id=$id");
    } else {
        $conn->query("INSERT INTO diretores (nome, nacionalidade) VALUES ('$nome', '$nacionalidade')");
    }
    header("Location: diretores.php");
}

if (isset($_GET['del'])) {
    $conn->query("DELETE FROM diretores WHERE id=" . $_GET['del']);
    header("Location: diretores.php");
}

$editData = ['id'=>'', 'nome'=>'', 'nacionalidade'=>''];
if (isset($_GET['edit'])) {
    $result = $conn->query("SELECT * FROM diretores WHERE id=" . $_GET['edit']);
    $editData = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Diretores</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-film"></i> CineManager</div>
        <nav>
            <a href="dashboard.php">Home</a>
            <a href="diretores.php" class="active">Diretores</a>
            <a href="filmes.php">Filmes</a>
            <a href="ranking.php">Ranking</a>
            <a href="usuarios.php">Usuários</a>
            <a href="logout.php" style="color: #e74c3c;">Sair</a>
        </nav>
    </header>
    <div class="container">
        <h2>Gerenciar Diretores</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
            <input type="text" name="nome" placeholder="Nome" value="<?php echo $editData['nome']; ?>" required>
            <input type="text" name="nacionalidade" placeholder="País" value="<?php echo $editData['nacionalidade']; ?>" required>
            
            <button type="submit"><?php echo $editData['id'] ? 'Salvar' : 'Cadastrar'; ?></button>
            <?php if($editData['id']): ?> <a href="diretores.php" style="margin-left:10px; padding-top:10px;">Cancelar</a> <?php endif; ?>
        </form>

        <table>
            <tr><th>ID</th><th>Nome</th><th>Nacionalidade</th><th>Média (Filmes)</th><th>Ações</th></tr>
            <?php
            // --- MÁGICA DO SQL AQUI ---
            // Fazemos LEFT JOIN com filmes e calculamos a média (AVG)
            $sql = "SELECT diretores.*, AVG(filmes.nota) as media_notas 
                    FROM diretores 
                    LEFT JOIN filmes ON diretores.id = filmes.diretor_id 
                    GROUP BY diretores.id";
            
            $result = $conn->query($sql);
            
            while ($row = $result->fetch_assoc()) {
                // Se não tiver filmes, a média vem NULL, transformamos em 0
                $media = $row['media_notas'] ? $row['media_notas'] : 0;
                
                // Formata o numero: 4.75
                $mediaFormatada = number_format($media, 2, '.', ''); 
                
                // Arredonda para desenhar as estrelas (4.7 vira 5 estrelas visuais, mas mostra 4.75 no texto)
                $estrelasVisuais = getEstrelas(round($media));

                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nome']}</td>
                        <td>{$row['nacionalidade']}</td>
                        <td>
                            <strong>{$mediaFormatada}</strong> 
                            {$estrelasVisuais}
                        </td>
                        <td>
                            <a href='?edit={$row['id']}' class='btn-edit'>Editar</a>
                            <a href='?del={$row['id']}' class='btn-del'>Excluir</a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>
    <script src="script.js"></script>
</body>
</html>