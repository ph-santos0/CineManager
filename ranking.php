<?php
include 'db.php';
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ranking - Favoritos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-film"></i> CineManager</div>
        <nav>
            <a href="dashboard.php">Home</a>
            <a href="diretores.php">Diretores</a>
            <a href="filmes.php">Filmes</a>
            <a href="ranking.php" class="active">Ranking</a>
            <a href="usuarios.php">Usuários</a>
            <a href="logout.php" style="color: #e74c3c;">Sair</a>
        </nav>
    </header>

    <div class="container">
        <h2>🏆 Top Filmes</h2>
        <table>
            <tr><th>#</th><th>Título</th><th>Diretor</th><th>Nota</th></tr>
            <?php
            $sql = "SELECT filmes.*, diretores.nome as dnome FROM filmes 
                    LEFT JOIN diretores ON filmes.diretor_id = diretores.id 
                    ORDER BY filmes.nota DESC, filmes.titulo ASC";
            $res = $conn->query($sql);
            $pos = 1;
            while($row = $res->fetch_assoc()){
                echo "<tr>
                        <td>{$pos}º</td>
                        <td>{$row['titulo']}</td>
                        <td>{$row['dnome']}</td>
                        <td>".getEstrelas($row['nota'])."</td>
                      </tr>";
                $pos++;
            }
            ?>
        </table>

        <br><br>

        <h2>🎬 Top Diretores (Média)</h2>
        <table>
            <tr><th>#</th><th>Nome</th><th>Nacionalidade</th><th>Nota Média</th></tr>
            <?php
            $sql = "SELECT diretores.*, AVG(filmes.nota) as media_notas 
                    FROM diretores 
                    LEFT JOIN filmes ON diretores.id = filmes.diretor_id 
                    GROUP BY diretores.id 
                    ORDER BY media_notas DESC";
            
            $res = $conn->query($sql);
            $pos = 1;
            
            while($row = $res->fetch_assoc()){
                $media = $row['media_notas'] ? $row['media_notas'] : 0;
                
                $mediaFormatada = number_format($media, 1, '.', '');
                
                $corNota = ($media >= 4) ? '#27ae60' : (($media >= 3) ? '#f39c12' : '#c0392b');

                echo "<tr>
                        <td>{$pos}º</td>
                        <td>{$row['nome']}</td>
                        <td>{$row['nacionalidade']}</td>
                        <td style='font-weight:bold; font-size: 1.2em; color: {$corNota};'>
                            {$mediaFormatada}
                        </td>
                      </tr>";
                $pos++;
            }
            ?>
        </table>
    </div>
</body>
</html>