<?php
/**
 * Modelo Course - Gestión de cursos
 */

require_once __DIR__ . '/../../config/database.php';

class Course {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Obtener todos los cursos publicados
     */
    public function getAll() {
        $sql = "SELECT c.*, l.name as language_name, l.flag_emoji,
                       u.full_name as teacher_name,
                       COUNT(DISTINCT ce.user_id) as enrolled_students
                FROM courses c
                INNER JOIN languages l ON c.language_id = l.id
                LEFT JOIN users u ON c.created_by = u.id
                LEFT JOIN course_enrollments ce ON c.id = ce.course_id
                WHERE c.is_published = TRUE
                GROUP BY c.id, l.id, u.id
                ORDER BY c.created_at DESC";

        $result = $this->db->query($sql);
        return $this->db->fetchAll($result) ?: [];
    }

    /**
     * Obtener curso por ID
     */
    public function getById($id) {
        $sql = "SELECT c.*, l.name as language_name, l.flag_emoji,
                       u.full_name as teacher_name,
                       COUNT(DISTINCT ce.user_id) as enrolled_students
                FROM courses c
                INNER JOIN languages l ON c.language_id = l.id
                LEFT JOIN users u ON c.created_by = u.id
                LEFT JOIN course_enrollments ce ON c.id = ce.course_id
                WHERE c.id = $1
                GROUP BY c.id, l.id, u.id";

        $result = $this->db->query($sql, [$id]);
        return $this->db->fetch($result);
    }

    /**
     * Obtener cursos por idioma
     */
    public function getByLanguage($languageId) {
        $sql = "SELECT c.*, l.name as language_name, l.flag_emoji,
                       COUNT(DISTINCT ce.user_id) as enrolled_students
                FROM courses c
                INNER JOIN languages l ON c.language_id = l.id
                LEFT JOIN course_enrollments ce ON c.id = ce.course_id
                WHERE c.language_id = $1 AND c.is_published = TRUE
                GROUP BY c.id, l.id
                ORDER BY c.difficulty, c.title";

        $result = $this->db->query($sql, [$languageId]);
        return $this->db->fetchAll($result) ?: [];
    }

    /**
     * Obtener cursos del estudiante
     */
    public function getByStudent($userId) {
        $sql = "SELECT c.*, l.name as language_name, l.flag_emoji,
                       ce.enrolled_at, ce.progress_percentage, ce.completed_at
                FROM courses c
                INNER JOIN languages l ON c.language_id = l.id
                INNER JOIN course_enrollments ce ON c.id = ce.course_id
                WHERE ce.user_id = $1
                ORDER BY ce.enrolled_at DESC";

        $result = $this->db->query($sql, [$userId]);
        return $this->db->fetchAll($result) ?: [];
    }

    /**
     * Inscribir estudiante en curso
     */
    public function enroll($userId, $courseId) {
        try {
            // Verificar si ya está inscrito
            $sql = "SELECT id FROM course_enrollments WHERE user_id = $1 AND course_id = $2";
            $result = $this->db->query($sql, [$userId, $courseId]);

            if ($this->db->fetch($result)) {
                return ['success' => false, 'message' => 'Ya estás inscrito en este curso'];
            }

            // Inscribir
            $sql = "INSERT INTO course_enrollments (user_id, course_id) VALUES ($1, $2)";
            $this->db->query($sql, [$userId, $courseId]);

            return ['success' => true, 'message' => 'Inscripción exitosa'];

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al inscribirse: ' . $e->getMessage()];
        }
    }

    /**
     * Verificar si el estudiante está inscrito
     */
    public function isEnrolled($userId, $courseId) {
        $sql = "SELECT COUNT(*) as count FROM course_enrollments
                WHERE user_id = $1 AND course_id = $2";
        $result = $this->db->query($sql, [$userId, $courseId]);
        $row = $this->db->fetch($result);
        return $row['count'] > 0;
    }

    /**
     * Crear nuevo curso
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO courses (language_id, title, description, level, difficulty, created_by, image_url, is_published)
                    VALUES ($1, $2, $3, $4, $5, $6, $7, $8) RETURNING id";

            $result = $this->db->query($sql, [
                $data['language_id'],
                $data['title'],
                $data['description'],
                $data['level'],
                $data['difficulty'],
                $data['created_by'],
                $data['image_url'] ?? null,
                $data['is_published'] ?? false
            ]);

            $row = $this->db->fetch($result);

            return ['success' => true, 'course_id' => $row['id']];

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al crear curso: ' . $e->getMessage()];
        }
    }

    /**
     * Actualizar progreso del curso
     */
    public function updateProgress($userId, $courseId) {
        try {
            // Calcular progreso basado en lecciones completadas
            $sql = "UPDATE course_enrollments
                    SET progress_percentage = (
                        SELECT COALESCE(
                            (COUNT(CASE WHEN sp.completed = TRUE THEN 1 END)::DECIMAL / NULLIF(COUNT(*), 0)) * 100,
                            0
                        )
                        FROM lessons l
                        LEFT JOIN student_progress sp ON l.id = sp.lesson_id AND sp.user_id = $1
                        WHERE l.course_id = $2
                    )
                    WHERE user_id = $1 AND course_id = $2";

            $this->db->query($sql, [$userId, $courseId]);
            return ['success' => true];

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al actualizar progreso'];
        }
    }

    /**
     * Obtener todos los idiomas disponibles
     */
    public function getLanguages() {
        $sql = "SELECT * FROM languages WHERE is_active = TRUE ORDER BY name";
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result) ?: [];
    }
}
