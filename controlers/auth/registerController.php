<?php
session_start();
require_once __DIR__ . '/../../Models/usuario.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreUsuario = trim($_POST['usuario'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validación básica
    if (empty($nombreUsuario) || empty($email) || empty($password)) {
        $_SESSION['error'] = 'Todos los campos son obligatorios.';
        header('Location: ../../views/auth/register.php');
        exit;
    }

    if ($password !== $password_confirm) {
        $_SESSION['error'] = 'Las contraseñas no coinciden.';
        header('Location: ../../views/auth/register.php');
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'El formato del correo no es válido.';
        header('Location: ../../views/auth/register.php');
        exit;
    }

    $usuarioModel = new Usuario();

    // Verificar si el correo ya existe
    if ($usuarioModel->emailExiste($email)) {
        $_SESSION['error'] = 'El correo electrónico ya está registrado.';
        header('Location: ../../views/auth/register.php');
        exit;
    }

    // Registrar al nuevo usuario
    if ($usuarioModel->registrar($nombreUsuario, $email, $password)) {
        $_SESSION['success'] = 'Registro exitoso. Ahora puedes iniciar sesión.';
        header('Location: ../../views/auth/login.php');
        exit;
    } else {
        $_SESSION['error'] = 'Ocurrió un error al intentar registrarte. Inténtalo más tarde.';
        header('Location: ../../views/auth/register.php');
        exit;
    }
} else {
    // Si no es POST, redirigir al formulario de registro
    header('Location: ../../views/auth/register.php');
    exit;
}
?>