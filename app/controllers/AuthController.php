<?php
require_once APP_PATH . '/models/Usuario.php';

class AuthController {
    private Usuario $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    public function login(): void {
        if (isLoggedIn()) {
            header('Location: ' . BASE_URL . '/dashboard/index');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? null;
            if (!csrf_verify($token)) {
                $_SESSION['flash_error'] = 'Token de seguridad inválido. Intenta de nuevo.';
                header('Location: ' . BASE_URL . '/auth/login');
                exit;
            }

            $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $_SESSION['flash_error'] = 'Ingresa tu correo y contraseña.';
                header('Location: ' . BASE_URL . '/auth/login');
                exit;
            }

            $user = $this->usuarioModel->findByEmail($email);

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $_SESSION['flash_error'] = 'Credenciales incorrectas.';
                header('Location: ' . BASE_URL . '/auth/login');
                exit;
            }

            if ($user['estado'] !== 'activo') {
                $_SESSION['flash_error'] = 'Tu cuenta se encuentra inactiva o bloqueada.';
                header('Location: ' . BASE_URL . '/auth/login');
                exit;
            }

            // Regenerar ID de sesión para prevenir fijación de sesión
            session_regenerate_id(true);
            $this->usuarioModel->updateLastAccess((int)$user['id']);

            $_SESSION['user'] = [
                'id'         => (int)$user['id'],
                'email'      => $user['email'],
                'rol_id'     => (int)$user['rol_id'],
                'rol_nombre' => $user['rol_nombre'],
            ];

            $_SESSION['flash_success'] = '¡Bienvenido a ' . APP_NAME . '!';
            header('Location: ' . BASE_URL . '/dashboard/index');
            exit;
        }

        $pageTitle = 'Iniciar sesión';
        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/auth/login.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function register(): void {
        if (isLoggedIn()) {
            header('Location: ' . BASE_URL . '/dashboard/index');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_verify($_POST['csrf_token'] ?? null)) {
                $_SESSION['flash_error'] = 'Token de seguridad inválido.';
                header('Location: ' . BASE_URL . '/auth/register');
                exit;
            }

            $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '');
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash_error'] = 'El correo electrónico no es válido.';
                header('Location: ' . BASE_URL . '/auth/register');
                exit;
            }

            if (strlen($password) < 8) {
                $_SESSION['flash_error'] = 'La contraseña debe tener al menos 8 caracteres.';
                header('Location: ' . BASE_URL . '/auth/register');
                exit;
            }

            if ($password !== $passwordConfirm) {
                $_SESSION['flash_error'] = 'Las contraseñas no coinciden.';
                header('Location: ' . BASE_URL . '/auth/register');
                exit;
            }

            if ($this->usuarioModel->emailExists($email)) {
                $_SESSION['flash_error'] = 'Este correo ya está registrado.';
                header('Location: ' . BASE_URL . '/auth/register');
                exit;
            }

            // Por defecto, auto-registro crea cuenta con rol Afiliado (id = 4)
            $this->usuarioModel->create(4, $email, $password);

            $_SESSION['flash_success'] = 'Cuenta creada con éxito. Ahora puedes iniciar sesión.';
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        $pageTitle = 'Registro de Afiliado';
        require_once APP_PATH . '/views/layouts/header.php';
        require_once APP_PATH . '/views/auth/register.php';
        require_once APP_PATH . '/views/layouts/footer.php';
    }

    public function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        header('Location: ' . BASE_URL . '/auth/login');
        exit;
    }
}
