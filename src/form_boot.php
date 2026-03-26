<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Simplificado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center vh-100 bg-light">

    <form action="validar.php" method="POST" class="bg-white p-5 rounded shadow" style="width: 100%; max-width: 400px;">
        
        <h2 class="text-center mb-4">Entrar</h2>

        <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Senha</label>
            <input type="password" name="senha" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Acessar Sistema</button>
        
        <p class="text-center mt-3 mb-0">
            <small><a href="#" class="text-decoration-none">Esqueci a senha</a></small>
        </p>

    </form>

</body>
</html>