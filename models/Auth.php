<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Usuario.php';

class Auth {
    private $db;
    private $usuarioModel;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->usuarioModel = new Usuario();
    }

    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ? AND activo = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nombre'] = $user['nombre'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_rol'] = $user['rol'];
            $this->usuarioModel->updateLastAccess($user['id']);
            return true;
        }
        return false;
    }

    public function logout() {
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
        }
        session_destroy();
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'nombre' => $_SESSION['user_nombre'],
                'email' => $_SESSION['user_email'],
                'rol' => $_SESSION['user_rol']
            ];
        }
        return null;
    }

    public function hasRole($role) {
        $user = $this->getCurrentUser();
        return $user && $user['rol'] === $role;
    }
}
?>