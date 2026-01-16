<nav class="navbar navbar-app">
    <div class="container">
        <div class="navbar-brand">
            <a href="/public/index.php?page=dashboard"><?php echo APP_NAME; ?></a>
        </div>
        <div class="navbar-menu">
            <a href="/public/index.php?page=dashboard">Inicio</a>
            <a href="/public/index.php?page=courses">Cursos</a>
            <a href="/public/index.php?page=my-courses">Mis Cursos</a>
            <div class="navbar-user">
                <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="/public/index.php?page=logout" class="btn btn-sm">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</nav>
