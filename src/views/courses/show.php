<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['title']); ?> - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <div class="container main-content">
        <div class="course-detail">
            <div class="course-header">
                <div class="course-info">
                    <span class="language-badge"><?php echo htmlspecialchars($course['flag_emoji'] . ' ' . $course['language_name']); ?></span>
                    <h1><?php echo htmlspecialchars($course['title']); ?></h1>
                    <p class="course-description"><?php echo htmlspecialchars($course['description']); ?></p>

                    <div class="course-stats">
                        <span>📊 Nivel: <?php echo htmlspecialchars($course['level']); ?></span>
                        <span>⭐ Dificultad: <?php echo $course['difficulty']; ?>/5</span>
                        <span>👥 <?php echo $course['enrolled_students']; ?> estudiantes</span>
                    </div>

                    <?php if (!$isEnrolled): ?>
                        <button id="enroll-btn" class="btn btn-primary btn-lg" data-course-id="<?php echo $course['id']; ?>">
                            Inscribirse en este Curso
                        </button>
                    <?php else: ?>
                        <div class="alert alert-success">Ya estás inscrito en este curso</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="lessons-section">
                <h2>Contenido del Curso</h2>

                <?php if (empty($lessons)): ?>
                    <p>Este curso aún no tiene lecciones disponibles</p>
                <?php else: ?>
                    <div class="lessons-list">
                        <?php foreach ($lessons as $lesson): ?>
                            <div class="lesson-item <?php echo $lesson['completed'] ? 'completed' : ''; ?>">
                                <div class="lesson-info">
                                    <div class="lesson-number"><?php echo $lesson['order_index']; ?></div>
                                    <div class="lesson-details">
                                        <h3><?php echo htmlspecialchars($lesson['title']); ?></h3>
                                        <p><?php echo htmlspecialchars($lesson['description']); ?></p>
                                        <?php if ($lesson['duration_minutes']): ?>
                                            <span class="lesson-duration">⏱️ <?php echo $lesson['duration_minutes']; ?> minutos</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="lesson-actions">
                                    <?php if ($lesson['completed']): ?>
                                        <span class="badge badge-success">✓ Completada</span>
                                        <?php if ($lesson['score']): ?>
                                            <span class="badge">Puntuación: <?php echo round($lesson['score']); ?>%</span>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                    <?php if ($isEnrolled): ?>
                                        <a href="/public/index.php?page=lesson&id=<?php echo $lesson['id']; ?>" class="btn btn-sm">
                                            <?php echo $lesson['completed'] ? 'Revisar' : 'Comenzar'; ?>
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-sm" disabled>🔒 Inscríbete para acceder</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="/public/js/course-detail.js"></script>
</body>
</html>
