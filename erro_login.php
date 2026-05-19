<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro no Login</title>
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
            color: #e74c3c;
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
            background-color: #4a90e2;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        a:hover {
            background-color: #357abd;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="icone">❌</div>
        <h2>Erro no Login</h2>

        <?php
        $motivo = isset($_GET["motivo"]) ? $_GET["motivo"] : "";

        if ($motivo == "senha_incorreta") {
            echo "<p>Senha incorreta. Verifique e tente novamente.</p>";
        } elseif ($motivo == "usuario_nao_encontrado") {
            echo "<p>Usuário não encontrado. Verifique e tente novamente.</p>";
        } elseif ($motivo == "campos_vazios") {
            echo "<p>Por favor, preencha todos os campos.</p>";
        } else {
            echo "<p>Usuário ou senha inválidos. Tente novamente.</p>";
        }
        ?>

        <a href="index.html">Voltar ao Login</a>
    </div>

</body>
</html>
