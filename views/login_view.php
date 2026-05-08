<?php $mensagem = $mensagem ?? "" ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login MVC sem Framework</title>
</head>
<body>
    <h1>Exemplo de Login (MVC)</h1>

    <form method="post" action="">
        <label for="email">E-mail</label><br>
        <input type="email" id="email" name="email" required/><br><br>

        <label for="senha">Senha</label><br>
        <input type="password" id="senha" name="senha" required/><br><br>

        <button type="submit">Entrar</button>
    </form>

    <p><?php echo htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8"); ?></p>
</body>
</html>