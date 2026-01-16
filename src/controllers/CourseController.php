<?php
/**
 * Controlador de Cursos
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Lesson.php';
require_once __DIR__ . '/AuthController.php';

class CourseController {
    private $courseModel;
    private $lessonModel;

    public function __construct() {
        $this->courseModel = new Course();
        $this->lessonModel = new Lesson();
    }

    /**
     * Mostrar catálogo de cursos
     */
    public function index() {
        AuthController::requireAuth();

        $courses = $this->courseModel->getAll();
        $languages = $this->courseModel->getLanguages();

        require_once __DIR__ . '/../views/courses/index.php';
    }

    /**
     * Mostrar detalles de un curso
     */
    public function show($courseId) {
        AuthController::requireAuth();

        $course = $this->courseModel->getById($courseId);

        if (!$course) {
            header('Location: /public/index.php?page=courses&error=not_found');
            exit;
        }

        $lessons = $this->lessonModel->getByCourseWithProgress($courseId, $_SESSION['user_id']);
        $isEnrolled = $this->courseModel->isEnrolled($_SESSION['user_id'], $courseId);

        require_once __DIR__ . '/../views/courses/show.php';
    }

    /**
     * Inscribirse en un curso
     */
    public function enroll() {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $courseId = $_POST['course_id'] ?? 0;

            $result = $this->courseModel->enroll($_SESSION['user_id'], $courseId);

            header('Content-Type: application/json');
            echo json_encode($result);
            exit;
        }
    }

    /**
     * Mis cursos
     */
    public function myCourses() {
        AuthController::requireAuth();

        $courses = $this->courseModel->getByStudent($_SESSION['user_id']);

        require_once __DIR__ . '/../views/courses/my-courses.php';
    }
}
