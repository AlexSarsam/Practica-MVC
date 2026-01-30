<?php

require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/User.php'; // ¡Importante!

class AdminController {

    private $postModel;
    private $userModel; // Variable nueva

    public function __construct() {
        $this->postModel = new Post();
        $this->userModel = new User(); // Inicializamos modelo usuario
    }

    private function requireAdmin() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit();
        }
    }

    private function validateAndUploadImage($file) {
        if (!isset($file) || $file['error'] !== 0) {
            return null;
        }

        // Validar tamaño (máximo 5MB)
        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $maxSize) {
            $_SESSION['error'] = "La imagen no puede superar los 5MB.";
            return false;
        }

        // Validar tipo de archivo
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $fileType = mime_content_type($file['tmp_name']);
        
        if (!in_array($fileType, $allowedTypes)) {
            $_SESSION['error'] = "Solo se permiten imágenes JPG, PNG o GIF.";
            return false;
        }

        // Validar extensión
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
            $_SESSION['error'] = "Extensión de archivo no permitida.";
            return false;
        }

        // Generar nombre único y seguro
        $fileName = uniqid() . '_' . time() . '.' . $extension;
        $uploadDir = __DIR__ . '/../uploads/';
        
        // Crear directorio si no existe
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $uploadDir . $fileName)) {
            return $fileName;
        }

        return false;
    }

    // --- DASHBOARD ---
    public function dashboard() {
        $this->requireAdmin();
        include __DIR__ . '/../views/admin/dashboard.php';
    }

    // --- GESTIÓN DE POSTS (Lo que ya tenías) ---
    public function posts() {
        $this->requireAdmin();
        $posts = $this->postModel->all();
        include __DIR__ . '/../views/admin/post.php';
    }

    public function create() {
        $this->requireAdmin();
        include __DIR__ . '/../views/admin/create.php';
    }

    public function store() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $status = $_POST['status'] ?? 'published';
            $userId = $_SESSION['user_id'];

            // Validaciones
            if (empty($title) || empty($content)) {
                $_SESSION['error'] = "El título y el contenido son obligatorios.";
                header("Location: index.php?action=admin_create_post");
                exit();
            }

            if (strlen($title) < 5) {
                $_SESSION['error'] = "El título debe tener al menos 5 caracteres.";
                header("Location: index.php?action=admin_create_post");
                exit();
            }

            if (strlen($content) < 10) {
                $_SESSION['error'] = "El contenido debe tener al menos 10 caracteres.";
                header("Location: index.php?action=admin_create_post");
                exit();
            }

            // Procesar imagen
            $imagePath = $this->validateAndUploadImage($_FILES['image'] ?? null);
            
            if ($imagePath === false) {
                // Error en la imagen, ya se estableció el mensaje
                header("Location: index.php?action=admin_create_post");
                exit();
            }

            if ($this->postModel->store($title, $content, $userId, $status, $imagePath)) {
                $_SESSION['success'] = "Post creado exitosamente.";
            } else {
                $_SESSION['error'] = "Error al crear el post.";
            }
            
            header("Location: index.php?action=admin_posts");
            exit();
        }
    }

    public function edit() {
        $this->requireAdmin();
        $id = $_GET['id'];
        $post = $this->postModel->find($id);
        include __DIR__ . '/../views/admin/edit.php';
    }

    public function update() {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_GET['id'] ?? null;
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $status = $_POST['status'] ?? 'published';

            if (!$id) {
                $_SESSION['error'] = "ID de post no válido.";
                header("Location: index.php?action=admin_posts");
                exit();
            }

            // Validaciones
            if (empty($title) || empty($content)) {
                $_SESSION['error'] = "El título y el contenido son obligatorios.";
                header("Location: index.php?action=admin_edit_post&id=$id");
                exit();
            }

            if (strlen($title) < 5) {
                $_SESSION['error'] = "El título debe tener al menos 5 caracteres.";
                header("Location: index.php?action=admin_edit_post&id=$id");
                exit();
            }

            if (strlen($content) < 10) {
                $_SESSION['error'] = "El contenido debe tener al menos 10 caracteres.";
                header("Location: index.php?action=admin_edit_post&id=$id");
                exit();
            }

            // Procesar imagen si se subió
            $imagePath = $this->validateAndUploadImage($_FILES['image'] ?? null);
            
            if ($imagePath === false) {
                // Error en la imagen
                header("Location: index.php?action=admin_edit_post&id=$id");
                exit();
            }

            $this->postModel->update($id, $title, $content, $status, $imagePath);
            $_SESSION['success'] = "Post actualizado exitosamente.";
            
            header("Location: index.php?action=admin_posts");
            exit();
        }
    }

    public function delete() {
        $this->requireAdmin();
        $id = $_GET['id'] ?? null;
        if ($id) {
            if ($this->postModel->delete($id)) {
                $_SESSION['success'] = "Post eliminado exitosamente.";
            } else {
                $_SESSION['error'] = "Error al eliminar el post.";
            }
        }
        header("Location: index.php?action=admin_posts");
        exit();
    }

    public function togglePostStatus() {
        $this->requireAdmin();
        $id = $_GET['id'] ?? null;
        $status = $_GET['status'] ?? null;

        if (!$id || !in_array($status, ['published', 'draft'], true)) {
            $_SESSION['error'] = "Parámetros inválidos para cambiar estado.";
            header("Location: index.php?action=admin_posts");
            exit();
        }

        if ($this->postModel->setStatus($id, $status)) {
            $_SESSION['success'] = "Estado del post actualizado.";
        } else {
            $_SESSION['error'] = "No se pudo actualizar el estado del post.";
        }

        header("Location: index.php?action=admin_posts");
        exit();
    }


    
    public function users() {
        $this->requireAdmin();
        $users = $this->userModel->all(); // Pedimos todos los usuarios
        include __DIR__ . '/../views/admin/users.php';
    }

    public function deleteUser() {
        $this->requireAdmin();
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            if ($this->userModel->delete($id)) {
                $_SESSION['success'] = "Usuario eliminado exitosamente.";
            } else {
                $_SESSION['error'] = "Error al eliminar el usuario.";
            }
        }
        header("Location: index.php?action=admin_users");
        exit();
    }

    // --- GESTIÓN DE COMENTARIOS ---
    public function comments() {
        $this->requireAdmin();
        require_once __DIR__ . '/../models/Comment.php';
        $commentModel = new Comment();
        
        // Obtener todos los comentarios con información del usuario y post
        $query = "SELECT c.*, u.username, p.title as post_title 
                  FROM comments c 
                  INNER JOIN users u ON c.user_id = u.id 
                  INNER JOIN posts p ON c.post_id = p.id 
                  ORDER BY c.created_at DESC";
        
        $db = (new Database())->getConnection();
        $stmt = $db->query($query);
        $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        include __DIR__ . '/../views/admin/comments.php';
    }

    public function deleteComment() {
        $this->requireAdmin();
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            require_once __DIR__ . '/../models/Comment.php';
            $commentModel = new Comment();
            
            if ($commentModel->delete($id)) {
                $_SESSION['success'] = "Comentario eliminado exitosamente.";
            } else {
                $_SESSION['error'] = "Error al eliminar el comentario.";
            }
        }
        header("Location: index.php?action=admin_comments");
        exit();
    }
}
?>