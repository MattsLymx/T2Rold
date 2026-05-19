<?php

// Configurações do banco de dados
$host     = "localhost";
$dbname   = "t2trabalhorold";
$dbuser   = "root";
$dbpass   = "";

// Conectar ao banco de dados
$conn = mysqli_connect($host, $dbuser, $dbpass, $dbname);

// Verificar conexão
if (!$conn) {
    die("Erro na conexão com o banco: " . mysqli_connect_error());
}

// Verificar se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capturar e sanitizar os dados do formulário
    $usuario = trim($_POST["usuario"]);
    $senha   = trim($_POST["senha"]);

    // Verificar se os campos não estão vazios
    if (empty($usuario) || empty($senha)) {
        header("Location: erro_login.php?motivo=campos_vazios");
        exit();
    }

    // Preparar a query com prepared statement (evita SQL Injection)
    $sql  = "SELECT id, usuario, senha FROM usuarios WHERE usuario = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $usuario);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    // Verificar se encontrou o usuário
    if (mysqli_num_rows($resultado) == 1) {
        $linha = mysqli_fetch_assoc($resultado);

        // Verificar a senha com password_verify (senha criptografada com password_hash)
        if (password_verify($senha, $linha["senha"])) {
            // Login bem-sucedido — iniciar sessão
            session_start();
            $_SESSION["usuario"] = $linha["usuario"];
            $_SESSION["id"]      = $linha["id"];

            header("Location: bem_vindo.php");
            exit();
        } else {
            // Senha incorreta
            header("Location: erro_login.php?motivo=senha_incorreta");
            exit();
        }
    } else {
        // Usuário não encontrado
        header("Location: erro_login.php?motivo=usuario_nao_encontrado");
        exit();
    }

    mysqli_stmt_close($stmt);

} else {
    // Acesso direto ao arquivo sem POST — redireciona para o login
    header("Location: index.html");
    exit();
}

mysqli_close($conn);
?>
