<?php
session_start();


$tipo = $_GET['tipo'] ?? '';

if ($tipo === 'login' && !isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit();
}

if ($tipo === 'cadastro' && !isset($_SESSION['cadastro_sucesso'])) {
    header("Location: cadastro.php");
    exit();
}

if ($tipo === 'cadastro') {
    unset($_SESSION['cadastro_sucesso']);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sucesso</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
        }
        .sucesso {
            color: #28a745;
            font-size: 48px;
            margin-bottom: 20px;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        p {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .botoes {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            cursor: pointer;
        }
        .btn-primary {
            background-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-success {
            background-color: #28a745;
        }
        .btn-success:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sucesso">✓</div>
        
        <?php if ($tipo === 'cadastro'): ?>
            <h1>Cadastro Realizado com Sucesso!</h1>
            <p>Parabéns! Sua conta foi criada com sucesso. Agora você pode fazer login no sistema.</p>
            <div class="botoes">
                <a href="login.php" class="btn btn-primary">Fazer Login</a>
            </div>
            
        <?php elseif ($tipo === 'login'): ?>
            <h1>Login Realizado com Sucesso!</h1>
            <p>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>! Você está logado no sistema.</p>
            <div class="botoes">
                <a href="dashboard.php" class="btn btn-success">Ir para Dashboard</a>
                <a href="logout.php" class="btn btn-primary">Sair</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>