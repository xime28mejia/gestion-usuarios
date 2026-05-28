<?php
class AuthMiddleware {
    public static function check() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=auth&action=login');
            exit();
        }
    }

    public static function adminOnly() {
        self::check();
        if ($_SESSION['user_rol'] !== 'admin') {
            http_response_code(403);
            die('Acceso denegado. Solo administradores.');
        }
    }
}
?>