<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Auth.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class UsuarioController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    //Index
    public function index() {
        AuthMiddleware::adminOnly();
        
        $page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $rol    = isset($_GET['rol']) ? trim($_GET['rol']) : '';
        $limit  = 10;

        $usuarios = $this->usuarioModel->getAllPaginated($page, $limit, $search, $rol);
        $total    = $this->usuarioModel->countAll($search, $rol);
        $totalPages = ceil($total / $limit);

        require_once __DIR__ . '/../views/usuarios/index.php';
    }

    // Mostrar formulario para crear usuario (admin)
    public function create() {
        AuthMiddleware::adminOnly();
        require_once __DIR__ . '/../views/usuarios/create.php';
    }

    // Guardar nuevo usuario (admin)
    public function store() {
        AuthMiddleware::adminOnly();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => trim($_POST['nombre']),
                'email' => trim($_POST['email']),
                'password' => $_POST['password'],
                'rol' => $_POST['rol'] ?? 'user',
                'activo' => isset($_POST['activo']) ? 1 : 0
            ];
            $errors = $this->usuarioModel->validate($data, false);
            if (empty($errors)) {
                if ($this->usuarioModel->create($data)) {
                    $_SESSION['flash_success'] = 'Usuario creado exitosamente';
                    header('Location: index.php?controller=usuario&action=index');
                    exit();
                } else {
                    $_SESSION['flash_error'] = 'Error al crear usuario';
                }
            } else {
                $_SESSION['flash_errors'] = $errors;
            }
            header('Location: index.php?controller=usuario&action=create');
            exit();
        }
    }

    // Editar usuario (admin)
    public function edit($id) {
        AuthMiddleware::adminOnly();
        $usuario = $this->usuarioModel->getById($id);
        if (!$usuario) {
            $_SESSION['flash_error'] = 'Usuario no encontrado';
            header('Location: index.php?controller=usuario&action=index');
            exit();
        }
        require_once __DIR__ . '/../views/usuarios/edit.php';
    }

    // Actualizar usuario (admin)
    public function update($id) {
        AuthMiddleware::adminOnly();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => trim($_POST['nombre']),
                'email' => trim($_POST['email']),
                'rol' => $_POST['rol'],
                'activo' => isset($_POST['activo']) ? 1 : 0
            ];
            $errors = [];
            if (empty($data['nombre'])) $errors['nombre'] = 'Nombre obligatorio';
            if (empty($data['email'])) $errors['email'] = 'Email obligatorio';
            elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email inválido';
            elseif ($this->usuarioModel->emailExists($data['email'], $id)) $errors['email'] = 'Email ya registrado';
            
            if (empty($errors)) {
                if ($this->usuarioModel->update($id, $data)) {
                    $_SESSION['flash_success'] = 'Usuario actualizado correctamente';
                } else {
                    $_SESSION['flash_error'] = 'Error al actualizar';
                }
            } else {
                $_SESSION['flash_errors'] = $errors;
            }
            header('Location: index.php?controller=usuario&action=edit&id=' . $id);
            exit();
        }
    }

    // Eliminar usuario (admin)
    public function delete($id) {
        AuthMiddleware::adminOnly();
        if ($id == $_SESSION['user_id']) {
            $_SESSION['flash_error'] = 'No puedes eliminar tu propio usuario';
        } else {
            if ($this->usuarioModel->delete($id)) {
                $_SESSION['flash_success'] = 'Usuario eliminado';
            } else {
                $_SESSION['flash_error'] = 'Error al eliminar';
            }
        }
        header('Location: index.php?controller=usuario&action=index');
        exit();
    }

    // Ver perfil propio
    public function perfil() {
        AuthMiddleware::check();
        $id = $_SESSION['user_id'];
        $usuario = $this->usuarioModel->getById($id);
        require_once __DIR__ . '/../views/usuarios/perfil.php';
    }

    // Actualizar perfil propio
    public function updatePerfil() {
        AuthMiddleware::check();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_SESSION['user_id'];
            $data = [
                'nombre' => trim($_POST['nombre']),
                'email' => trim($_POST['email']),
            ];
            $errors = [];
            if (empty($data['nombre'])) $errors['nombre'] = 'Nombre obligatorio';
            if (empty($data['email'])) $errors['email'] = 'Email obligatorio';
            elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email inválido';
            elseif ($this->usuarioModel->emailExists($data['email'], $id)) $errors['email'] = 'Email ya registrado';
            
            if (empty($errors)) {
                $current = $this->usuarioModel->getById($id);
                $updateData = [
                    'nombre' => $data['nombre'],
                    'email' => $data['email'],
                    'rol' => $current['rol'],
                    'activo' => $current['activo']
                ];
                if ($this->usuarioModel->update($id, $updateData)) {
                    $_SESSION['user_nombre'] = $data['nombre'];
                    $_SESSION['user_email'] = $data['email'];
                    $_SESSION['flash_success'] = 'Perfil actualizado';
                } else {
                    $_SESSION['flash_error'] = 'Error al actualizar perfil';
                }
            } else {
                $_SESSION['flash_errors'] = $errors;
            }
            header('Location: index.php?controller=usuario&action=perfil');
            exit();
        }
    }

    // Mostrar formulario cambio de contraseña
    public function changePassword() {
        AuthMiddleware::check();
        require_once __DIR__ . '/../views/usuarios/change_password.php';
    }

    // Actualizar contraseña
    public function updatePassword() {
        AuthMiddleware::check();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            $auth = new Auth();
            $user = $auth->getCurrentUser();
            $stmt = Database::getInstance()->getConnection()->prepare("SELECT password FROM usuarios WHERE id = ?");
            $stmt->execute([$user['id']]);
            $hash = $stmt->fetchColumn();
            
            if (!password_verify($currentPassword, $hash)) {
                $_SESSION['flash_error'] = 'Contraseña actual incorrecta';
            } elseif (strlen($newPassword) < 6) {
                $_SESSION['flash_error'] = 'La nueva contraseña debe tener al menos 6 caracteres';
            } elseif ($newPassword !== $confirmPassword) {
                $_SESSION['flash_error'] = 'Las contraseñas no coinciden';
            } else {
                if ($this->usuarioModel->updatePassword($user['id'], $newPassword)) {
                    $_SESSION['flash_success'] = 'Contraseña actualizada';
                } else {
                    $_SESSION['flash_error'] = 'Error al actualizar contraseña';
                }
            }
            header('Location: index.php?controller=usuario&action=changePassword');
            exit();
        }
    }

    // Subir avatar
    public function uploadAvatar() {
        AuthMiddleware::check();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_SESSION['user_id'];

            if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['flash_error'] = 'Error al subir el archivo';
                header('Location: index.php?controller=usuario&action=perfil');
                exit();
            }

            $file     = $_FILES['avatar'];
            $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $maxSize  = 2 * 1024 * 1024; // 2MB

            if (!in_array($ext, $allowed)) {
                $_SESSION['flash_error'] = 'Solo se permiten imágenes JPG, PNG, GIF o WEBP';
                header('Location: index.php?controller=usuario&action=perfil');
                exit();
            }

            if ($file['size'] > $maxSize) {
                $_SESSION['flash_error'] = 'La imagen no puede pesar más de 2MB';
                header('Location: index.php?controller=usuario&action=perfil');
                exit();
            }

            $filename = 'avatar_' . $id . '_' . time() . '.' . $ext;
            $destino  = BASE_PATH . '/assets/uploads/' . $filename;

            if (move_uploaded_file($file['tmp_name'], $destino)) {
                // Borrar avatar anterior si existe
                $current = $this->usuarioModel->getById($id);
                if (!empty($current['avatar'])) {
                    $old = BASE_PATH . '/assets/uploads/' . $current['avatar'];
                    if (file_exists($old)) unlink($old);
                }
                $this->usuarioModel->updateAvatar($id, $filename);
                $_SESSION['flash_success'] = 'Avatar actualizado correctamente';
            } else {
                $_SESSION['flash_error'] = 'Error al guardar la imagen';
            }

            header('Location: index.php?controller=usuario&action=perfil');
            exit();
        }
    }

}
?>