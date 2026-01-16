<?php
/**
 * Modelo User - Gestión de usuarios
 */

require_once __DIR__ . '/../../config/database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Crear un nuevo usuario
     */
    public function create($username, $email, $password, $fullName, $role = 'student') {
        try {
            // Verificar si el usuario ya existe
            if ($this->existsByUsername($username)) {
                return ['success' => false, 'message' => 'El nombre de usuario ya existe'];
            }

            if ($this->existsByEmail($email)) {
                return ['success' => false, 'message' => 'El email ya está registrado'];
            }

            // Validar longitud de contraseña
            if (strlen($password) < PASSWORD_MIN_LENGTH) {
                return ['success' => false, 'message' => 'La contraseña debe tener al menos ' . PASSWORD_MIN_LENGTH . ' caracteres'];
            }

            // Hashear contraseña
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);

            // Insertar usuario
            $sql = "INSERT INTO users (username, email, password_hash, full_name, role)
                    VALUES ($1, $2, $3, $4, $5) RETURNING id";

            $result = $this->db->query($sql, [$username, $email, $passwordHash, $fullName, $role]);
            $row = $this->db->fetch($result);

            return [
                'success' => true,
                'message' => 'Usuario creado exitosamente',
                'user_id' => $row['id']
            ];

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al crear usuario: ' . $e->getMessage()];
        }
    }

    /**
     * Autenticar usuario
     */
    public function authenticate($username, $password) {
        try {
            $sql = "SELECT * FROM users WHERE username = $1 AND is_active = TRUE";
            $result = $this->db->query($sql, [$username]);
            $user = $this->db->fetch($result);

            if (!$user) {
                return ['success' => false, 'message' => 'Usuario o contraseña incorrectos'];
            }

            // Verificar contraseña
            if (!password_verify($password, $user['password_hash'])) {
                return ['success' => false, 'message' => 'Usuario o contraseña incorrectos'];
            }

            // Actualizar último login
            $this->updateLastLogin($user['id']);

            // No devolver el hash de contraseña
            unset($user['password_hash']);

            return [
                'success' => true,
                'message' => 'Autenticación exitosa',
                'user' => $user
            ];

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error de autenticación: ' . $e->getMessage()];
        }
    }

    /**
     * Obtener usuario por ID
     */
    public function getById($id) {
        $sql = "SELECT id, username, email, full_name, role, created_at, last_login
                FROM users WHERE id = $1 AND is_active = TRUE";
        $result = $this->db->query($sql, [$id]);
        return $this->db->fetch($result);
    }

    /**
     * Obtener usuario por username
     */
    public function getByUsername($username) {
        $sql = "SELECT id, username, email, full_name, role, created_at, last_login
                FROM users WHERE username = $1 AND is_active = TRUE";
        $result = $this->db->query($sql, [$username]);
        return $this->db->fetch($result);
    }

    /**
     * Verificar si existe username
     */
    private function existsByUsername($username) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE username = $1";
        $result = $this->db->query($sql, [$username]);
        $row = $this->db->fetch($result);
        return $row['count'] > 0;
    }

    /**
     * Verificar si existe email
     */
    private function existsByEmail($email) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = $1";
        $result = $this->db->query($sql, [$email]);
        $row = $this->db->fetch($result);
        return $row['count'] > 0;
    }

    /**
     * Actualizar último login
     */
    private function updateLastLogin($userId) {
        $sql = "UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = $1";
        $this->db->query($sql, [$userId]);
    }

    /**
     * Actualizar perfil de usuario
     */
    public function updateProfile($userId, $email, $fullName) {
        try {
            $sql = "UPDATE users SET email = $1, full_name = $2 WHERE id = $3";
            $this->db->query($sql, [$email, $fullName, $userId]);
            return ['success' => true, 'message' => 'Perfil actualizado correctamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al actualizar perfil: ' . $e->getMessage()];
        }
    }

    /**
     * Cambiar contraseña
     */
    public function changePassword($userId, $currentPassword, $newPassword) {
        try {
            // Verificar contraseña actual
            $sql = "SELECT password_hash FROM users WHERE id = $1";
            $result = $this->db->query($sql, [$userId]);
            $user = $this->db->fetch($result);

            if (!password_verify($currentPassword, $user['password_hash'])) {
                return ['success' => false, 'message' => 'La contraseña actual es incorrecta'];
            }

            // Validar nueva contraseña
            if (strlen($newPassword) < PASSWORD_MIN_LENGTH) {
                return ['success' => false, 'message' => 'La nueva contraseña debe tener al menos ' . PASSWORD_MIN_LENGTH . ' caracteres'];
            }

            // Actualizar contraseña
            $passwordHash = password_hash($newPassword, PASSWORD_BCRYPT);
            $sql = "UPDATE users SET password_hash = $1 WHERE id = $2";
            $this->db->query($sql, [$passwordHash, $userId]);

            return ['success' => true, 'message' => 'Contraseña actualizada correctamente'];

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al cambiar contraseña: ' . $e->getMessage()];
        }
    }

    /**
     * Obtener todos los usuarios (para administradores)
     */
    public function getAll($limit = 50, $offset = 0) {
        $sql = "SELECT id, username, email, full_name, role, created_at, last_login, is_active
                FROM users
                ORDER BY created_at DESC
                LIMIT $1 OFFSET $2";
        $result = $this->db->query($sql, [$limit, $offset]);
        return $this->db->fetchAll($result) ?: [];
    }
}
