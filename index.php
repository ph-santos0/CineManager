<?php
include 'db.php';
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($password == $row['password']) {
            $_SESSION['user'] = $username;
            header("Location: dashboard.php");
            exit;
        } else {
            $erro = "Senha incorreta.";
        }
    } else {
        $erro = "Usuário não encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - CineManager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body style="display:flex; align-items:center; min-height:100vh;">
    
    <div class="container login-container card-box">
        <h1 class="logo" style="margin-bottom: 30px; font-size: 2.5rem;">CineManager</h1>
        
        <?php if($erro) echo "<div class='alert'><i class='fas fa-exclamation-circle'></i> $erro</div>"; ?>
        
        <form method="POST" style="flex-direction: column; background: transparent; border: none; padding: 0;">
            <div style="width: 100%; margin-bottom: 15px;">
                <input type="text" name="username" placeholder="Usuário" required style="width: 100%; box-sizing: border-box;">
            </div>
            <div style="width: 100%; margin-bottom: 25px;">
                <input type="password" name="password" placeholder="Senha" required style="width: 100%; box-sizing: border-box;">
            </div>
            <button type="submit" style="width: 100%; padding: 15px;">ENTRAR</button>
        </form>
        
        <p style="margin-top: 20px; font-size: 0.8rem; color: #666;">
            Desenvolvido por Pedro Henrique Santos<br>
            Login Padrão: <strong>admin</strong> / <strong>1234</strong>
        </p>
    </div>

</body>
</html>