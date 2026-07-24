<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../Models/usuario.php';

class AuthController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = $_POST['full_name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            $terms = isset($_POST['terms']);

            if (empty($fullName) || empty($email) || empty($password) || empty($confirm)) {
                return ['success' => false, 'message' => 'Por favor completa todos los campos.'];
            }
            if ($password !== $confirm) {
                return ['success' => false, 'message' => 'Las contraseñas no coinciden.'];
            }
            if (!$terms) {
                return ['success' => false, 'message' => 'Debes aceptar los términos.'];
            }

            if ($this->usuarioModel->emailExiste($email)) {
                return ['success' => false, 'message' => 'El correo electrónico ya está registrado.'];
            }

            // Registrar con rol de cliente (3)
            $registrado = $this->usuarioModel->registrar($fullName, $email, $password, 3);

            if ($registrado) {
                return ['success' => true, 'message' => 'Cuenta creada con éxito. Redirigiendo a Iniciar Sesión...'];
            } else {
                return ['success' => false, 'message' => 'Hubo un error al registrar la cuenta.'];
            }
        }
        return null;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                return ['success' => false, 'message' => 'Ingresa tu correo y contraseña.'];
            }

            $user = $this->usuarioModel->getUserByEmail($email);

            if ($user && $this->usuarioModel->verifyPassword($password, $user['password'])) {
                // Login exitoso
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['id_rol'] ?? 3;

                $redirect = '../../public/index.php';
                if (isset($user['id_rol'])) {
                    if ($user['id_rol'] == 1) $redirect = '../views/Admin/dashboard.php';
                    else if ($user['id_rol'] == 2) $redirect = '../views/Vendedor/dashboard.php';
                    else $redirect = '../views/Cliente/dashboard.php';
                }
                return ['success' => true, 'message' => 'Acceso concedido. Cargando tu dashboard...', 'redirect' => $redirect];
            } else {
                return ['success' => false, 'message' => 'Credenciales incorrectas. Verifica tus datos.'];
            }
        }
        return null;
    }
}
?>