<?php
require_once __DIR__ . '/../../models/Course.php';

$courseModel = new Course();
$myCourses = $courseModel->getByStudent($_SESSION['user_id']);
$languages = $courseModel->getLanguages();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <div class="container main-content">
        <div class="dashboard-header">
            <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>
            <p>Continúa tu aprendizaje o explora nuevos cursos</p>
        </div>

        <div class="dashboard-grid">
            <section class="dashboard-section">
                <div class="section-header">
                    <h2>Mis Cursos en Progreso</h2>
                    <a href="/public/index.php?page=my-courses" class="btn btn-sm">Ver todos</a>
                </div>

                <?php if (empty($myCourses)): ?>
                    <div class="empty-state">
                        <p>No estás inscrito en ningún curso todavía</p>
                        <a href="/public/index.php?page=courses" class="btn btn-primary">Explorar Cursos</a>
                    </div>
                <?php else: ?>
                    <div class="courses-grid">
                        <?php foreach (array_slice($myCourses, 0, 3) as $course): ?>
                            <div class="course-card">
                                <div class="course-card-header">
                                    <span class="language-badge"><?php echo htmlspecialchars($course['flag_emoji'] . ' ' . $course['language_name']); ?></span>
                                </div>
                                <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $course['progress_percentage']; ?>%"></div>
                                </div>
                                <p class="progress-text"><?php echo round($course['progress_percentage']); ?>% completado</p>
                                <a href="/public/index.php?page=course&id=<?php echo $course['id']; ?>" class="btn btn-sm btn-block">Continuar</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <section class="dashboard-section">
                <div class="section-header">
                    <h2>Idiomas Disponibles</h2>
                </div>
                <div class="languages-grid">
                    <?php foreach ($languages as $language): ?>
                        <a href="/public/index.php?page=courses&language=<?php echo $language['id']; ?>" class="language-card">
                            <span class="language-emoji"><?php echo htmlspecialchars($language['flag_emoji']); ?></span>
                            <h3><?php echo htmlspecialchars($language['name']); ?></h3>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="dashboard-section">
                <div class="section-header">
                    <h2>Acciones Rápidas</h2>
                </div>
                <div class="quick-actions">
                    <a href="/public/index.php?page=courses" class="action-card">
                        <span class="action-icon">🔍</span>
                        <h3>Explorar Cursos</h3>
                        <p>Descubre nuevos cursos de idiomas</p>
                    </a>
                    <a href="/public/index.php?page=my-courses" class="action-card">
                        <span class="action-icon">📚</span>
                        <h3>Mis Cursos</h3>
                        <p>Ver todos mis cursos inscritos</p>
                    </a>
                </div>
            </section>
        </div>
    </div>

    <script src="/public/js/main.js"></script>
</body>
</html>
