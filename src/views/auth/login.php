<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <h1><?php echo APP_NAME; ?></h1>
                <p>Aprende un nuevo idioma hoy</p>
            </div>

            <div id="message-container"></div>

            <form id="login-form" class="auth-form">
                <h2>Iniciar Sesión</h2>

                <div class="form-group">
                    <label for="username">Usuario</label>
                    <input type="text" id="username" name="username" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Iniciar Sesión</button>

                <div class="auth-footer">
                    <p>¿No tienes cuenta? <a href="/public/index.php?page=register">Regístrate aquí</a></p>
                </div>
            </form>
        </div>
    </div>

    <script src="/public/js/auth.js"></script>
</body>
</html>
