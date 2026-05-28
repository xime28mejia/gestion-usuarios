<?php
require_once __DIR__ . '/../config/Database.php';

class Usuario {
    private $db;
    private $id;
    private $nombre;
    private $email;
    private $password;
    private $rol;
    private $activo;
    private $ultimo_acceso;
    private $created_at;
    private $updated_at;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Getters y Setters básicos
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }
    public function getPassword() { return $this->password; }
    public function setPassword($password) { $this->password = $password; }
    public function getRol() { return $this->rol; }
    public function setRol($rol) { $this->rol = $rol; }
    public function getActivo() { return $this->activo; }
    public function setActivo($activo) { $this->activo = $activo; }
    public function getUltimoAcceso() { return $this->ultimo_acceso; }
    public function setUltimoAcceso($ultimo_acceso) { $this->ultimo_acceso = $ultimo_acceso; }

    // Obtener todos los usuarios (solo admin)
    public function getAll() {
        $stmt = $this->db->prepare("SELECT id, nombre, email, rol, activo, ultimo_acceso, created_at FROM usuarios ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener usuario por ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT id, nombre, email, rol, activo, ultimo_acceso, created_at, updated_at, avatar FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear usuario
    public function create($data) {
        $this->nombre = $data['nombre'];
        $this->email = $data['email'];
        $this->password = password_hash($data['password'], PASSWORD_DEFAULT);
        $this->rol = $data['rol'] ?? 'user';
        $this->activo = $data['activo'] ?? 1;

        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre, email, password, rol, activo) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$this->nombre, $this->email, $this->password, $this->rol, $this->activo]);
    }

    // Actualizar datos (sin contraseña)
    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE usuarios SET nombre = ?, email = ?, rol = ?, activo = ? WHERE id = ?");
        return $stmt->execute([$data['nombre'], $data['email'], $data['rol'], $data['activo'], $id]);
    }

    // Actualizar solo la contraseña
    public function updatePassword($id, $newPassword) {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
        return $stmt->execute([$hashed, $id]);
    }

    // Eliminar usuario (hard delete)
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Actualizar último acceso
    public function updateLastAccess($id) {
        $stmt = $this->db->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Validación de datos
    public function validate($data, $isUpdate = false, $excludeId = null) {
        $errors = [];
        if (empty($data['nombre'])) $errors['nombre'] = 'El nombre es obligatorio';
        if (empty($data['email'])) $errors['email'] = 'El email es obligatorio';
        elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email inválido';
        elseif ($this->emailExists($data['email'], $excludeId)) $errors['email'] = 'El email ya está registrado';
        if (!$isUpdate && empty($data['password'])) $errors['password'] = 'La contraseña es obligatoria';
        elseif (!$isUpdate && strlen($data['password']) < 6) $errors['password'] = 'La contraseña debe tener al menos 6 caracteres';
        return $errors;
    }

    // Verificar si el email ya existe
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        $params = [$email];
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ? true : false;
    }

    // Obtener usuarios con paginación y búsqueda
    public function getAllPaginated($page = 1, $limit = 10, $search = '', $rol = '') {
        $offset = ($page - 1) * $limit;
        $sql = "SELECT id, nombre, email, rol, activo, ultimo_acceso, created_at 
                FROM usuarios WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (nombre LIKE ? OR email LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if (!empty($rol)) {
            $sql .= " AND rol = ?";
            $params[] = $rol;
        }

        $sql .= " ORDER BY id DESC LIMIT ? OFFSET ?";

        $stmt = $this->db->prepare($sql);

        $i = 1;
        foreach ($params as $param) {
            $stmt->bindValue($i++, $param, PDO::PARAM_STR);
        }
        $stmt->bindValue($i++, (int)$limit,  PDO::PARAM_INT);
        $stmt->bindValue($i,   (int)$offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Contar total de usuarios para la paginación
    public function countAll($search = '', $rol = '') {
        $sql = "SELECT COUNT(*) FROM usuarios WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (nombre LIKE ? OR email LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if (!empty($rol)) {
            $sql .= " AND rol = ?";
            $params[] = $rol;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    // Guardar avatar
    public function updateAvatar($id, $filename) {
        $stmt = $this->db->prepare("UPDATE usuarios SET avatar = ? WHERE id = ?");
        return $stmt->execute([$filename, $id]);
    }

}
?>