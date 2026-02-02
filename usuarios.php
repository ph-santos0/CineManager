<?php
include 'db.php';
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if($check->num_rows == 0) {
        $conn->query("INSERT INTO users (username, password) VALUES ('$username', '$password')");
    }
    header("Location: usuarios.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Usuários</title>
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
            <a href="ranking.php">Ranking</a>
            <a href="usuarios.php" class="active">Usuários</a>
            <a href="logout.php" style="color: #e74c3c;">Sair</a>
        </nav>
    </header>
    <div class="container">
        <h2>Gerenciar Usuários</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Novo Usuário" required>
            <input type="password" name="password" placeholder="Senha" required>
            <button type="submit">Adicionar Admin</button>
        </form>

        <h3>Lista de Usuários</h3>
        <table>
            <tr><th>ID</th><th>Username</th></tr>
            <?php
            $result = $conn->query("SELECT * FROM users");
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td>{$row['id']}</td><td>{$row['username']}</td></tr>";
            }
            ?>
        </table>
        <small>* Por segurança, edição/exclusão de usuários desativada nesta demo.</small>
    </div>
</body>
</html>