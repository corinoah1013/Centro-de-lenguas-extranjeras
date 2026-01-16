<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorar Cursos - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <div class="container main-content">
        <div class="page-header">
            <h1>Explorar Cursos</h1>
            <p>Descubre cursos de idiomas para todos los niveles</p>
        </div>

        <div class="filters">
            <select id="language-filter" class="form-control">
                <option value="">Todos los idiomas</option>
                <?php foreach ($languages as $lang): ?>
                    <option value="<?php echo $lang['id']; ?>"><?php echo htmlspecialchars($lang['flag_emoji'] . ' ' . $lang['name']); ?></option>
                <?php endforeach; ?>
            </select>

            <select id="level-filter" class="form-control">
                <option value="">Todos los niveles</option>
                <option value="beginner">Principiante</option>
                <option value="elementary">Elemental</option>
                <option value="intermediate">Intermedio</option>
                <option value="advanced">Avanzado</option>
                <option value="proficient">Experto</option>
            </select>
        </div>

        <?php if (empty($courses)): ?>
            <div class="empty-state">
                <p>No hay cursos disponibles en este momento</p>
            </div>
        <?php else: ?>
            <div class="courses-grid">
                <?php foreach ($courses as $course): ?>
                    <div class="course-card" data-language="<?php echo $course['language_id']; ?>" data-level="<?php echo $course['level']; ?>">
                        <div class="course-card-header">
                            <span class="language-badge"><?php echo htmlspecialchars($course['flag_emoji'] . ' ' . $course['language_name']); ?></span>
                            <span class="level-badge"><?php echo htmlspecialchars($course['level']); ?></span>
                        </div>

                        <?php if ($course['image_url']): ?>
                            <img src="<?php echo htmlspecialchars($course['image_url']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>">
                        <?php endif; ?>

                        <div class="course-card-body">
                            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($course['description'], 0, 120)); ?>...</p>

                            <div class="course-meta">
                                <span>⭐ Nivel <?php echo $course['difficulty']; ?>/5</span>
                                <span>👥 <?php echo $course['enrolled_students']; ?> estudiantes</span>
                            </div>

                            <a href="/public/index.php?page=course&id=<?php echo $course['id']; ?>" class="btn btn-primary btn-block">Ver Curso</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="/public/js/courses.js"></script>
</body>
</html>
