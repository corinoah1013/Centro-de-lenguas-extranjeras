<?php
/**
 * Controlador de Lecciones
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/Lesson.php';
require_once __DIR__ . '/../models/Exercise.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/AuthController.php';

class LessonController {
    private $lessonModel;
    private $exerciseModel;
    private $courseModel;

    public function __construct() {
        $this->lessonModel = new Lesson();
        $this->exerciseModel = new Exercise();
        $this->courseModel = new Course();
    }

    /**
     * Mostrar una lección
     */
    public function show($lessonId) {
        AuthController::requireAuth();

        $lesson = $this->lessonModel->getById($lessonId);

        if (!$lesson) {
            header('Location: /public/index.php?page=dashboard&error=not_found');
            exit;
        }

        // Verificar que el estudiante esté inscrito en el curso
        if (!$this->courseModel->isEnrolled($_SESSION['user_id'], $lesson['course_id'])) {
            header('Location: /public/index.php?page=course&id=' . $lesson['course_id']);
            exit;
        }

        // Actualizar último acceso
        $this->lessonModel->updateLastAccessed($_SESSION['user_id'], $lessonId);

        // Obtener ejercicios
        $exercises = $this->exerciseModel->getByLesson($lessonId);

        // Obtener lección siguiente y anterior
        $nextLesson = $this->lessonModel->getNext($lesson['course_id'], $lesson['order_index']);
        $prevLesson = $this->lessonModel->getPrevious($lesson['course_id'], $lesson['order_index']);

        require_once __DIR__ . '/../views/lessons/show.php';
    }

    /**
     * Marcar lección como completada
     */
    public function complete() {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $lessonId = $_POST['lesson_id'] ?? 0;
            $score = $_POST['score'] ?? null;

            $result = $this->lessonModel->markAsCompleted($_SESSION['user_id'], $lessonId, $score);

            // Actualizar progreso del curso
            $lesson = $this->lessonModel->getById($lessonId);
            if ($lesson) {
                $this->courseModel->updateProgress($_SESSION['user_id'], $lesson['course_id']);
            }

            header('Content-Type: application/json');
            echo json_encode($result);
            exit;
        }
    }
}
