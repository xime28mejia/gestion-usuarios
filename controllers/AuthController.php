<?php
require_once __DIR__ . '/../models/Auth.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    private $auth;
    private $usuarioModel;

    public function __construct() {
        $this->auth = new Auth();
        $this->usuarioModel = new Usuario();
    }

    public function showLogin() {
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            if ($this->auth->login($email, $password)) {
                $_SESSION['flash_success'] = 'Bienvenido ' . $_SESSION['user_nombre'];
                header('Location: index.php?controller=usuario&action=perfil');
                exit();
            } else {
                $_SESSION['flash_error'] = 'Email o contraseña incorrectos';
                header('Location: index.php?controller=auth&action=showLogin');
                exit();
            }
        }
    }

    public function logout() {
        $this->auth->logout();
        $_SESSION['flash_success'] = 'Sesión cerrada correctamente';
        header('Location: index.php?controller=auth&action=showLogin');
        exit();
    }

    public function showRegister() {
        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => trim($_POST['nombre']),
                'email' => trim($_POST['email']),
                'password' => $_POST['password'],
                'rol' => 'user',
                'activo' => 1
            ];
            $errors = $this->usuarioModel->validate($data, false);
            if (empty($errors)) {
                if ($this->usuarioModel->create($data)) {
                    $_SESSION['flash_success'] = 'Registro exitoso. Ya puedes iniciar sesión.';
                    header('Location: index.php?controller=auth&action=showLogin');
                    exit();
                } else {
                    $_SESSION['flash_error'] = 'Error al registrar usuario';
                }
            } else {
                $_SESSION['flash_errors'] = $errors;
            }
            header('Location: index.php?controller=auth&action=showRegister');
            exit();
        }
    }
}
?>