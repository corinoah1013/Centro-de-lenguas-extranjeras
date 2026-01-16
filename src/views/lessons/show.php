<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($lesson['title']); ?> - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <div class="container main-content">
        <div class="lesson-detail">
            <div class="lesson-header">
                <nav class="breadcrumb">
                    <a href="/public/index.php?page=dashboard">Inicio</a> /
                    <a href="/public/index.php?page=course&id=<?php echo $lesson['course_id']; ?>"><?php echo htmlspecialchars($lesson['course_title']); ?></a> /
                    <span><?php echo htmlspecialchars($lesson['title']); ?></span>
                </nav>

                <h1><?php echo htmlspecialchars($lesson['title']); ?></h1>
                <?php if ($lesson['description']): ?>
                    <p class="lesson-description"><?php echo htmlspecialchars($lesson['description']); ?></p>
                <?php endif; ?>

                <?php if ($lesson['duration_minutes']): ?>
                    <div class="lesson-meta">
                        <span>⏱️ Duración estimada: <?php echo $lesson['duration_minutes']; ?> minutos</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="lesson-content-area">
                <?php if ($lesson['video_url']): ?>
                    <div class="lesson-video">
                        <video controls width="100%">
                            <source src="<?php echo htmlspecialchars($lesson['video_url']); ?>" type="video/mp4">
                            Tu navegador no soporta video HTML5.
                        </video>
                    </div>
                <?php endif; ?>

                <?php if ($lesson['audio_url']): ?>
                    <div class="lesson-audio">
                        <audio controls>
                            <source src="<?php echo htmlspecialchars($lesson['audio_url']); ?>" type="audio/mpeg">
                            Tu navegador no soporta audio HTML5.
                        </audio>
                    </div>
                <?php endif; ?>

                <div class="lesson-content">
                    <?php echo nl2br(htmlspecialchars($lesson['content'])); ?>
                </div>
            </div>

            <?php if (!empty($exercises)): ?>
                <div class="exercises-section">
                    <h2>Ejercicios de Práctica</h2>
                    <p>Pon a prueba lo que has aprendido con estos ejercicios</p>

                    <div class="exercises-list">
                        <?php foreach ($exercises as $index => $exercise): ?>
                            <div class="exercise-card" data-exercise-id="<?php echo $exercise['id']; ?>">
                                <div class="exercise-header">
                                    <h3>Ejercicio <?php echo $index + 1; ?>: <?php echo htmlspecialchars($exercise['title']); ?></h3>
                                    <span class="exercise-points"><?php echo $exercise['points']; ?> puntos</span>
                                </div>

                                <?php if ($exercise['description']): ?>
                                    <p class="exercise-description"><?php echo htmlspecialchars($exercise['description']); ?></p>
                                <?php endif; ?>

                                <div class="exercise-question">
                                    <p><strong><?php echo htmlspecialchars($exercise['question']); ?></strong></p>
                                </div>

                                <?php if ($exercise['exercise_type'] === 'multiple_choice' && $exercise['options']): ?>
                                    <div class="exercise-options">
                                        <?php
                                        $options = json_decode($exercise['options'], true);
                                        foreach ($options as $optionKey => $optionValue):
                                        ?>
                                            <label class="option-label">
                                                <input type="radio" name="exercise_<?php echo $exercise['id']; ?>" value="<?php echo htmlspecialchars($optionValue); ?>">
                                                <span><?php echo htmlspecialchars($optionValue); ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="exercise-input">
                                        <input type="text" class="form-control" placeholder="Escribe tu respuesta aquí">
                                    </div>
                                <?php endif; ?>

                                <button class="btn btn-primary check-answer-btn" data-exercise-id="<?php echo $exercise['id']; ?>">
                                    Verificar Respuesta
                                </button>

                                <div class="exercise-feedback" style="display: none;"></div>

                                <?php if ($exercise['hints']): ?>
                                    <div class="exercise-hints" style="display: none;">
                                        <p><strong>💡 Pista:</strong> <?php echo htmlspecialchars($exercise['hints']); ?></p>
                                    </div>
                                    <button class="btn btn-sm btn-outline show-hint-btn">Ver Pista</button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="lesson-actions">
                <div class="lesson-nav">
                    <?php if ($prevLesson): ?>
                        <a href="/public/index.php?page=lesson&id=<?php echo $prevLesson['id']; ?>" class="btn btn-outline">
                            ← Lección Anterior
                        </a>
                    <?php endif; ?>

                    <button id="complete-lesson-btn" class="btn btn-success" data-lesson-id="<?php echo $lesson['id']; ?>">
                        Marcar como Completada
                    </button>

                    <?php if ($nextLesson): ?>
                        <a href="/public/index.php?page=lesson&id=<?php echo $nextLesson['id']; ?>" class="btn btn-outline">
                            Siguiente Lección →
                        </a>
                    <?php else: ?>
                        <a href="/public/index.php?page=course&id=<?php echo $lesson['course_id']; ?>" class="btn btn-outline">
                            Volver al Curso
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="/public/js/lesson.js"></script>
</body>
</html>
