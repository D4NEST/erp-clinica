<?php
// controllers/AuthController.php
class AuthController {
    
    public function login() {
        // Si ya está logueado, redirigir al dashboard
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php?action=dashboard');
            exit;
        }

        // Procesar formulario de login
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            require_once 'models/Usuario.php';
            $usuario = new Usuario();
            $user = $usuario->login($email, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nombre'] = $user['nombre'];
                $_SESSION['user_rol'] = $user['rol'];
                $_SESSION['user_email'] = $user['email'];
                
                header('Location: index.php?action=dashboard');
                exit;
            } else {
                $error = "Credenciales incorrectas";
            }
        }
        
        // Mostrar vista de login
        require_once 'views/auth/login.php';
    }
}
?>