<?php
session_start();

// Se não estiver logado, redireciona para o login
if (!isset($_SESSION["usuario"])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        .icone {
            font-size: 60px;
            margin-bottom: 20px;
        }

        h2 {
            color: #27ae60;
            margin-bottom: 10px;
        }

        p {
            color: #555555;
            margin-bottom: 30px;
            font-size: 15px;
        }

        a {
            display: inline-block;
            padding: 10px 24px;
            background-color: #e74c3c;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        a:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="icone">✅</div>
        <h2>Login realizado com sucesso!</h2>
        <p>Bem-vindo, <strong><?php echo htmlspecialchars($_SESSION["usuario"]); ?></strong>!</p>
        <a href="sair.php">Sair</a>
    </div>

</body>
</html>
