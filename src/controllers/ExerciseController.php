<?php
/**
 * Controlador de Ejercicios
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/Exercise.php';
require_once __DIR__ . '/AuthController.php';

class ExerciseController {
    private $exerciseModel;

    public function __construct() {
        $this->exerciseModel = new Exercise();
    }

    /**
     * Verificar respuesta
     */
    public function checkAnswer() {
        AuthController::requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $exerciseId = $_POST['exercise_id'] ?? 0;
            $answer = $_POST['answer'] ?? '';

            $result = $this->exerciseModel->checkAnswer($exerciseId, $answer);

            if ($result['success']) {
                // Guardar respuesta
                $this->exerciseModel->saveAnswer(
                    $_SESSION['user_id'],
                    $exerciseId,
                    $answer,
                    $result['is_correct'],
                    $result['points_earned']
                );
            }

            header('Content-Type: application/json');
            echo json_encode($result);
            exit;
        }
    }

    /**
     * Obtener estadísticas
     */
    public function getStats() {
        AuthController::requireAuth();

        $lessonId = $_GET['lesson_id'] ?? 0;

        if ($lessonId) {
            $stats = $this->exerciseModel->getStudentStats($_SESSION['user_id'], $lessonId);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'stats' => $stats]);
            exit;
        }

        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'ID de lección requerido']);
        exit;
    }
}
