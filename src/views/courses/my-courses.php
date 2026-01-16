<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Cursos - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <div class="container main-content">
        <div class="page-header">
            <h1>Mis Cursos</h1>
            <p>Continúa aprendiendo donde lo dejaste</p>
        </div>

        <?php if (empty($courses)): ?>
            <div class="empty-state">
                <p>No estás inscrito en ningún curso todavía</p>
                <a href="/public/index.php?page=courses" class="btn btn-primary">Explorar Cursos</a>
            </div>
        <?php else: ?>
            <div class="courses-grid">
                <?php foreach ($courses as $course): ?>
                    <div class="course-card">
                        <div class="course-card-header">
                            <span class="language-badge"><?php echo htmlspecialchars($course['flag_emoji'] . ' ' . $course['language_name']); ?></span>
                            <?php if ($course['completed_at']): ?>
                                <span class="badge badge-success">✓ Completado</span>
                            <?php endif; ?>
                        </div>

                        <div class="course-card-body">
                            <h3><?php echo htmlspecialchars($course['title']); ?></h3>

                            <div class="progress-section">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $course['progress_percentage']; ?>%"></div>
                                </div>
                                <p class="progress-text"><?php echo round($course['progress_percentage']); ?>% completado</p>
                            </div>

                            <div class="course-dates">
                                <small>Inscrito: <?php echo date('d/m/Y', strtotime($course['enrolled_at'])); ?></small>
                            </div>

                            <a href="/public/index.php?page=course&id=<?php echo $course['id']; ?>" class="btn btn-primary btn-block">
                                Continuar Curso
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
