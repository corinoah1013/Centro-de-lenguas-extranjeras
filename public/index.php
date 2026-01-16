<?php
/**
 * Punto de entrada principal de la aplicación
 * Centro de Lenguas Extranjeras
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/controllers/AuthController.php';
require_once __DIR__ . '/../src/controllers/CourseController.php';
require_once __DIR__ . '/../src/controllers/LessonController.php';
require_once __DIR__ . '/../src/controllers/ExerciseController.php';

// Obtener la página solicitada
$page = $_GET['page'] ?? 'home';
$id = $_GET['id'] ?? null;

// Enrutamiento simple
switch ($page) {
    case 'home':
        if (AuthController::isAuthenticated()) {
            header('Location: /public/index.php?page=dashboard');
            exit;
        }
        require_once __DIR__ . '/../src/views/home.php';
        break;

    case 'login':
        if (AuthController::isAuthenticated()) {
            header('Location: /public/index.php?page=dashboard');
            exit;
        }
        $authController = new AuthController();
        $authController->login();
        break;

    case 'register':
        if (AuthController::isAuthenticated()) {
            header('Location: /public/index.php?page=dashboard');
            exit;
        }
        $authController = new AuthController();
        $authController->register();
        break;

    case 'logout':
        $authController = new AuthController();
        $authController->logout();
        break;

    case 'dashboard':
        AuthController::requireAuth();
        require_once __DIR__ . '/../src/views/dashboard/index.php';
        break;

    case 'courses':
        $courseController = new CourseController();
        $courseController->index();
        break;

    case 'course':
        if ($id) {
            $courseController = new CourseController();
            $courseController->show($id);
        } else {
            header('Location: /public/index.php?page=courses');
        }
        break;

    case 'enroll':
        $courseController = new CourseController();
        $courseController->enroll();
        break;

    case 'my-courses':
        $courseController = new CourseController();
        $courseController->myCourses();
        break;

    case 'lesson':
        if ($id) {
            $lessonController = new LessonController();
            $lessonController->show($id);
        } else {
            header('Location: /public/index.php?page=dashboard');
        }
        break;

    case 'complete-lesson':
        $lessonController = new LessonController();
        $lessonController->complete();
        break;

    case 'check-answer':
        $exerciseController = new ExerciseController();
        $exerciseController->checkAnswer();
        break;

    case 'exercise-stats':
        $exerciseController = new ExerciseController();
        $exerciseController->getStats();
        break;

    default:
        http_response_code(404);
        echo "<h1>404 - Página no encontrada</h1>";
        break;
}
