<?php
include 'db.php';
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - CineManager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo"><i class="fas fa-film"></i> CineManager</div>
        <nav>
            <a href="dashboard.php" class="active">Home</a>
            <a href="diretores.php">Diretores</a>
            <a href="filmes.php">Filmes</a>
            <a href="ranking.php">Ranking</a>
            <a href="usuarios.php">Usuários</a>
            <a href="logout.php" style="color: #e74c3c;">Sair</a>
        </nav>
    </header>
    
    <div class="container">
        <div class="card-box">
            <h1><i class="fas fa-video"></i> Acervo Pessoal</h1>
            <p class="welcome-text">
                Bem-vindo ao catálogo. Este sistema foi desenvolvido por
                <span class="author-highlight">Pedro Henrique Santos</span> como parte de sua jornada acadêmica e paixão por cinema.
            </p>
            
            <hr style="border-color: #333; margin: 30px 0;">

            <p style="color: #666; font-size: 0.9rem; margin-bottom: 15px;">Me conheça melhor:</p>
            <div class="social-area">
                <a href="https://github.com/ph-santos0" target="_blank" class="social-btn github">
                    <i class="fab fa-github"></i> GitHub
                </a>
                <a href="https://www.linkedin.com/in/ph-santos0" target="_blank" class="social-btn linkedin">
                    <i class="fab fa-linkedin"></i> LinkedIn
                </a>
                <a href="https://letterboxd.com/phtrash/stats" target="_blank" class="social-btn letterboxd">
                    <i class="fas fa-ticket-alt"></i> Letterboxd
                </a>
            </div>
            </div>

        <div class="menu-grid">
            <a href="diretores.php" class="menu-card">
                <i class="fas fa-user-tie fa-3x" style="color: #3498db;"></i>
                <h3>Gerenciar Diretores</h3>
            </a>
            <a href="filmes.php" class="menu-card">
                <i class="fas fa-film fa-3x" style="color: #e74c3c;"></i>
                <h3>Gerenciar Filmes</h3>
            </a>
            <a href="ranking.php" class="menu-card">
                <i class="fas fa-star fa-3x" style="color: #f1c40f;"></i>
                <h3>Ver Ranking</h3>
            </a>
            <a href="usuarios.php" class="menu-card">
                <i class="fas fa-users fa-3x" style="color: #2ecc71;"></i>
                <h3>Usuários</h3>
            </a>
        </div>
    </div>
</body>
</html>