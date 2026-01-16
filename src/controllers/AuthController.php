<?php
/**
 * Controlador de Autenticación
 */

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Procesar login
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                return $this->sendResponse(false, 'Por favor complete todos los campos');
            }

            $result = $this->userModel->authenticate($username, $password);

            if ($result['success']) {
                // Establecer sesión
                $_SESSION['user_id'] = $result['user']['id'];
                $_SESSION['username'] = $result['user']['username'];
                $_SESSION['role'] = $result['user']['role'];
                $_SESSION['full_name'] = $result['user']['full_name'];
                $_SESSION['logged_in'] = true;

                return $this->sendResponse(true, 'Bienvenido ' . $result['user']['full_name'], [
                    'redirect' => '/public/index.php?page=dashboard'
                ]);
            }

            return $this->sendResponse(false, $result['message']);
        }

        // Mostrar formulario de login
        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Procesar registro
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';
            $fullName = trim($_POST['full_name'] ?? '');

            // Validaciones
            if (empty($username) || empty($email) || empty($password) || empty($fullName)) {
                return $this->sendResponse(false, 'Por favor complete todos los campos');
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->sendResponse(false, 'Email inválido');
            }

            if ($password !== $passwordConfirm) {
                return $this->sendResponse(false, 'Las contraseñas no coinciden');
            }

            $result = $this->userModel->create($username, $email, $password, $fullName);

            if ($result['success']) {
                return $this->sendResponse(true, 'Registro exitoso. Por favor inicie sesión', [
                    'redirect' => '/public/index.php?page=login'
                ]);
            }

            return $this->sendResponse(false, $result['message']);
        }

        // Mostrar formulario de registro
        require_once __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Cerrar sesión
     */
    public function logout() {
        session_destroy();
        header('Location: /public/index.php?page=login');
        exit;
    }

    /**
     * Verificar si el usuario está autenticado
     */
    public static function isAuthenticated() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Verificar si el usuario tiene un rol específico
     */
    public static function hasRole($role) {
        return self::isAuthenticated() && $_SESSION['role'] === $role;
    }

    /**
     * Redirigir si no está autenticado
     */
    public static function requireAuth() {
        if (!self::isAuthenticated()) {
            header('Location: /public/index.php?page=login');
            exit;
        }
    }

    /**
     * Enviar respuesta JSON
     */
    private function sendResponse($success, $message, $data = []) {
        $response = [
            'success' => $success,
            'message' => $message
        ];

        if (!empty($data)) {
            $response = array_merge($response, $data);
        }

        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}
