<?php

require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Comment.php';

class PostController {
    
    private $postModel;
    private $commentModel;

    public function __construct() {
        
        $this->postModel = new Post();
        $this->commentModel = new Comment();
    }

    
    public function index() {
        
        $posts = $this->postModel->allPublished();
        
        
        include __DIR__ . '/../views/posts/index.php';
    }

    public function show($id) {
        
        $post = $this->postModel->find($id);
        
        if (!$post) {
            die("Post no encontrado");
        }

        $isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
        if (!$isAdmin && ($post['status'] ?? 'published') !== 'published') {
            die("Post no disponible");
        }
        
        // Obtener comentarios del post
        $comments = $this->commentModel->getByPostId($id);
        
        include __DIR__ . '/../views/posts/show.php';
    }

    public function addComment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post_id = $_POST['post_id'] ?? null;
            $user_id = $_SESSION['user_id'] ?? null;
            $content = trim($_POST['content'] ?? '');
            $imagePath = null;

            if (!$post_id || !$user_id || empty($content)) {
                $_SESSION['error'] = 'El comentario no puede estar vacío.';
                header("Location: index.php?action=show_post&id=$post_id");
                exit();
            }

            // Validar y procesar imagen si se subió
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                // Validar tamaño (máximo 5MB)
                $maxSize = 5 * 1024 * 1024;
                if ($_FILES['image']['size'] > $maxSize) {
                    $_SESSION['error'] = 'La imagen no puede superar los 5MB.';
                    header("Location: index.php?action=show_post&id=$post_id");
                    exit();
                }

                // Validar tipo de archivo
                $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                $fileType = mime_content_type($_FILES['image']['tmp_name']);
                
                if (!in_array($fileType, $allowedTypes)) {
                    $_SESSION['error'] = 'Solo se permiten imágenes JPG, PNG o GIF.';
                    header("Location: index.php?action=show_post&id=$post_id");
                    exit();
                }

                // Validar extensión
                $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                    $_SESSION['error'] = 'Extensión de archivo no permitida.';
                    header("Location: index.php?action=show_post&id=$post_id");
                    exit();
                }

                $uploadDir = __DIR__ . '/../uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $fileName = uniqid() . '_' . time() . '.' . $extension;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
                    $imagePath = $fileName;
                }
            }

            if ($this->commentModel->save($post_id, $user_id, $content, $imagePath)) {
                $_SESSION['success'] = 'Comentario agregado exitosamente';
            } else {
                $_SESSION['error'] = 'Error al agregar el comentario';
            }

            header("Location: index.php?action=show_post&id=$post_id");
            exit();
        }
    }

}