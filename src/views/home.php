<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Aprende un nuevo idioma</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body class="home-page">
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1><?php echo APP_NAME; ?></h1>
            </div>
            <div class="navbar-menu">
                <a href="/public/index.php?page=login" class="btn btn-outline">Iniciar Sesión</a>
                <a href="/public/index.php?page=register" class="btn btn-primary">Registrarse</a>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>Aprende Idiomas de Forma Interactiva</h2>
                <p>Domina nuevos idiomas con lecciones estructuradas, ejercicios prácticos y seguimiento de tu progreso</p>
                <a href="/public/index.php?page=register" class="btn btn-primary btn-lg">Comenzar Ahora</a>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <h2>¿Por qué elegir nuestra plataforma?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📚</div>
                    <h3>Cursos Estructurados</h3>
                    <p>Aprende paso a paso con cursos diseñados por expertos</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">✍️</div>
                    <h3>Ejercicios Prácticos</h3>
                    <p>Practica con ejercicios interactivos y recibe retroalimentación inmediata</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Seguimiento de Progreso</h3>
                    <p>Visualiza tu avance y mantén la motivación</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🌍</div>
                    <h3>Múltiples Idiomas</h3>
                    <p>Elige entre una variedad de idiomas para aprender</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>¿Listo para comenzar tu aventura lingüística?</h2>
            <a href="/public/index.php?page=register" class="btn btn-primary btn-lg">Crear Cuenta Gratis</a>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 <?php echo APP_NAME; ?>. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>
