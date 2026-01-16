<?php
/**
 * Modelo Exercise - Gestión de ejercicios
 */

require_once __DIR__ . '/../../config/database.php';

class Exercise {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Obtener ejercicios de una lección
     */
    public function getByLesson($lessonId) {
        $sql = "SELECT * FROM exercises
                WHERE lesson_id = $1
                ORDER BY order_index";

        $result = $this->db->query($sql, [$lessonId]);
        return $this->db->fetchAll($result) ?: [];
    }

    /**
     * Obtener ejercicio por ID
     */
    public function getById($id) {
        $sql = "SELECT e.*, l.title as lesson_title, l.course_id
                FROM exercises e
                INNER JOIN lessons l ON e.lesson_id = l.id
                WHERE e.id = $1";

        $result = $this->db->query($sql, [$id]);
        return $this->db->fetch($result);
    }

    /**
     * Crear nuevo ejercicio
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO exercises (lesson_id, title, description, exercise_type, question, options, correct_answer, points, order_index, hints)
                    VALUES ($1, $2, $3, $4, $5, $6, $7, $8, $9, $10) RETURNING id";

            $result = $this->db->query($sql, [
                $data['lesson_id'],
                $data['title'],
                $data['description'] ?? null,
                $data['exercise_type'],
                $data['question'],
                $data['options'] ?? null, // JSON
                $data['correct_answer'],
                $data['points'] ?? 10,
                $data['order_index'],
                $data['hints'] ?? null
            ]);

            $row = $this->db->fetch($result);

            return ['success' => true, 'exercise_id' => $row['id']];

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al crear ejercicio: ' . $e->getMessage()];
        }
    }

    /**
     * Verificar respuesta
     */
    public function checkAnswer($exerciseId, $userAnswer) {
        $exercise = $this->getById($exerciseId);

        if (!$exercise) {
            return ['success' => false, 'message' => 'Ejercicio no encontrado'];
        }

        // Normalizar respuestas para comparación
        $correctAnswer = trim(strtolower($exercise['correct_answer']));
        $userAnswer = trim(strtolower($userAnswer));

        $isCorrect = ($correctAnswer === $userAnswer);
        $pointsEarned = $isCorrect ? $exercise['points'] : 0;

        return [
            'success' => true,
            'is_correct' => $isCorrect,
            'correct_answer' => $exercise['correct_answer'],
            'points_earned' => $pointsEarned,
            'hints' => $exercise['hints']
        ];
    }

    /**
     * Guardar respuesta del estudiante
     */
    public function saveAnswer($userId, $exerciseId, $answer, $isCorrect, $pointsEarned) {
        try {
            $sql = "INSERT INTO exercise_answers (user_id, exercise_id, answer, is_correct, points_earned)
                    VALUES ($1, $2, $3, $4, $5)";

            $this->db->query($sql, [$userId, $exerciseId, $answer, $isCorrect ? 'true' : 'false', $pointsEarned]);

            return ['success' => true];

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al guardar respuesta'];
        }
    }

    /**
     * Obtener estadísticas de ejercicios del estudiante
     */
    public function getStudentStats($userId, $lessonId) {
        $sql = "SELECT
                    COUNT(*) as total_attempts,
                    SUM(CASE WHEN is_correct THEN 1 ELSE 0 END) as correct_answers,
                    SUM(points_earned) as total_points
                FROM exercise_answers ea
                INNER JOIN exercises e ON ea.exercise_id = e.id
                WHERE ea.user_id = $1 AND e.lesson_id = $2";

        $result = $this->db->query($sql, [$userId, $lessonId]);
        $stats = $this->db->fetch($result);

        if ($stats && $stats['total_attempts'] > 0) {
            $stats['accuracy'] = round(($stats['correct_answers'] / $stats['total_attempts']) * 100, 2);
        } else {
            $stats['accuracy'] = 0;
        }

        return $stats;
    }

    /**
     * Obtener historial de respuestas del estudiante
     */
    public function getStudentHistory($userId, $exerciseId) {
        $sql = "SELECT * FROM exercise_answers
                WHERE user_id = $1 AND exercise_id = $2
                ORDER BY attempted_at DESC
                LIMIT 10";

        $result = $this->db->query($sql, [$userId, $exerciseId]);
        return $this->db->fetchAll($result) ?: [];
    }
}
