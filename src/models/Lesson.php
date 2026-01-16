<?php
/**
 * Modelo Lesson - Gestión de lecciones
 */

require_once __DIR__ . '/../../config/database.php';

class Lesson {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Obtener todas las lecciones de un curso
     */
    public function getByCourse($courseId) {
        $sql = "SELECT * FROM lessons
                WHERE course_id = $1
                ORDER BY order_index";

        $result = $this->db->query($sql, [$courseId]);
        return $this->db->fetchAll($result) ?: [];
    }

    /**
     * Obtener lección por ID
     */
    public function getById($id) {
        $sql = "SELECT l.*, c.title as course_title
                FROM lessons l
                INNER JOIN courses c ON l.course_id = c.id
                WHERE l.id = $1";

        $result = $this->db->query($sql, [$id]);
        return $this->db->fetch($result);
    }

    /**
     * Obtener lecciones con progreso del estudiante
     */
    public function getByCourseWithProgress($courseId, $userId) {
        $sql = "SELECT l.*,
                       sp.completed, sp.score, sp.last_accessed
                FROM lessons l
                LEFT JOIN student_progress sp ON l.id = sp.lesson_id AND sp.user_id = $1
                WHERE l.course_id = $2
                ORDER BY l.order_index";

        $result = $this->db->query($sql, [$userId, $courseId]);
        return $this->db->fetchAll($result) ?: [];
    }

    /**
     * Crear nueva lección
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO lessons (course_id, title, description, content, order_index, duration_minutes, video_url, audio_url)
                    VALUES ($1, $2, $3, $4, $5, $6, $7, $8) RETURNING id";

            $result = $this->db->query($sql, [
                $data['course_id'],
                $data['title'],
                $data['description'],
                $data['content'],
                $data['order_index'],
                $data['duration_minutes'] ?? null,
                $data['video_url'] ?? null,
                $data['audio_url'] ?? null
            ]);

            $row = $this->db->fetch($result);

            return ['success' => true, 'lesson_id' => $row['id']];

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al crear lección: ' . $e->getMessage()];
        }
    }

    /**
     * Marcar lección como completada
     */
    public function markAsCompleted($userId, $lessonId, $score = null) {
        try {
            // Verificar si ya existe progreso
            $sql = "SELECT id FROM student_progress WHERE user_id = $1 AND lesson_id = $2";
            $result = $this->db->query($sql, [$userId, $lessonId]);

            if ($this->db->fetch($result)) {
                // Actualizar
                $sql = "UPDATE student_progress
                        SET completed = TRUE, score = $3, completed_at = CURRENT_TIMESTAMP
                        WHERE user_id = $1 AND lesson_id = $2";
                $this->db->query($sql, [$userId, $lessonId, $score]);
            } else {
                // Insertar
                $sql = "INSERT INTO student_progress (user_id, lesson_id, completed, score, completed_at)
                        VALUES ($1, $2, TRUE, $3, CURRENT_TIMESTAMP)";
                $this->db->query($sql, [$userId, $lessonId, $score]);
            }

            return ['success' => true, 'message' => 'Lección completada'];

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al marcar lección: ' . $e->getMessage()];
        }
    }

    /**
     * Actualizar tiempo de acceso
     */
    public function updateLastAccessed($userId, $lessonId) {
        try {
            $sql = "INSERT INTO student_progress (user_id, lesson_id, last_accessed)
                    VALUES ($1, $2, CURRENT_TIMESTAMP)
                    ON CONFLICT (user_id, lesson_id)
                    DO UPDATE SET last_accessed = CURRENT_TIMESTAMP";

            $this->db->query($sql, [$userId, $lessonId]);

        } catch (Exception $e) {
            // No es crítico si falla
        }
    }

    /**
     * Obtener siguiente lección
     */
    public function getNext($courseId, $currentOrderIndex) {
        $sql = "SELECT * FROM lessons
                WHERE course_id = $1 AND order_index > $2
                ORDER BY order_index
                LIMIT 1";

        $result = $this->db->query($sql, [$courseId, $currentOrderIndex]);
        return $this->db->fetch($result);
    }

    /**
     * Obtener lección anterior
     */
    public function getPrevious($courseId, $currentOrderIndex) {
        $sql = "SELECT * FROM lessons
                WHERE course_id = $1 AND order_index < $2
                ORDER BY order_index DESC
                LIMIT 1";

        $result = $this->db->query($sql, [$courseId, $currentOrderIndex]);
        return $this->db->fetch($result);
    }
}
