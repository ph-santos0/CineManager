<?php
include 'db.php';
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $ano = $_POST['ano'];
    $diretor_id = $_POST['diretor_id'];
    $nota = $_POST['nota'];
    $id = $_POST['id'];

    if ($id) {
        $conn->query("UPDATE filmes SET titulo='$titulo', ano='$ano', diretor_id='$diretor_id', nota='$nota' WHERE id=$id");
    } else {
        $conn->query("INSERT INTO filmes (titulo, ano, diretor_id, nota) VALUES ('$titulo', '$ano', '$diretor_id', '$nota')");
    }
    header("Location: filmes.php");
}

if (isset($_GET['del'])) {
    $conn->query("DELETE FROM filmes WHERE id=" . $_GET['del']);
    header("Location: filmes.php");
}

$editData = ['id'=>'', 'titulo'=>'', 'ano'=>'', 'diretor_id'=>'', 'nota'=>'5'];
if (isset($_GET['edit'])) {
    $result = $conn->query("SELECT * FROM filmes WHERE id=" . $_GET['edit']);
    $editData = $result->fetch_assoc();
}
$diretores = $conn->query("SELECT * FROM diretores");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Filmes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-film"></i> CineManager</div>
        <nav>
            <a href="dashboard.php">Home</a>
            <a href="diretores.php">Diretores</a>
            <a href="filmes.php" class="active">Filmes</a>
            <a href="ranking.php">Ranking</a>
            <a href="usuarios.php">Usuários</a>
            <a href="logout.php" style="color: #e74c3c;">Sair</a>
        </nav>
    </header>
    <div class="container">
        <h2>Gerenciar Filmes</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
            <input type="text" name="titulo" placeholder="Título" value="<?php echo $editData['titulo']; ?>" required>
            <input type="number" name="ano" placeholder="Ano" value="<?php echo $editData['ano']; ?>" required>
            
            <select name="diretor_id" required>
                <option value="">Diretor</option>
                <?php 
                $diretores->data_seek(0);
                while($dir = $diretores->fetch_assoc()): 
                    $sel = ($dir['id'] == $editData['diretor_id']) ? 'selected' : '';
                    echo "<option value='{$dir['id']}' $sel>{$dir['nome']}</option>";
                endwhile; ?>
            </select>

            <select name="nota" required>
                <option value="1" <?php if($editData['nota'] == 1) echo 'selected'; ?>>1 Estrela</option>
                <option value="2" <?php if($editData['nota'] == 2) echo 'selected'; ?>>2 Estrelas</option>
                <option value="3" <?php if($editData['nota'] == 3) echo 'selected'; ?>>3 Estrelas</option>
                <option value="4" <?php if($editData['nota'] == 4) echo 'selected'; ?>>4 Estrelas</option>
                <option value="5" <?php if($editData['nota'] == 5) echo 'selected'; ?>>5 Estrelas</option>
            </select>

            <button type="submit"><?php echo $editData['id'] ? 'Salvar' : 'Cadastrar'; ?></button>
        </form>

        <table>
            <tr><th>Título</th><th>Ano</th><th>Diretor</th><th>Avaliação</th><th>Ações</th></tr>
            <?php
            $sql = "SELECT filmes.*, diretores.nome as diretor_nome FROM filmes LEFT JOIN diretores ON filmes.diretor_id = diretores.id";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['titulo']}</td>
                        <td>{$row['ano']}</td>
                        <td>{$row['diretor_nome']}</td>
                        <td>" . getEstrelas($row['nota']) . "</td>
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