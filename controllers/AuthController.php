<?php

require_once __DIR__ . '/../models/Usuario.php';

class AuthController
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = new Usuario();
            if ($usuario->login($_POST['usuario'], $_POST['password'])) {
                $_SESSION['user_id'] = $usuario->getId();
                $_SESSION['usuario'] = $usuario->getUsuario();
                $_SESSION['nombres'] = $usuario->getNombres();
                $_SESSION['apellidos'] = $usuario->getApellidos();
                $_SESSION['rol'] = $usuario->getRol();
                $_SESSION['id_persona'] = $usuario->getIdPersona();
                $_SESSION['estudiante_id'] = $usuario->getEstudianteId();
                $_SESSION['docente_id'] = $usuario->getDocenteId();
                header('Location: index.php?controller=dashboard&action=index');
                exit;
            } else {
                $error = "Credenciales incorrectas";
                require_once __DIR__ . '/../views/auth/login.php';
            }
        } else {
            require_once __DIR__ . '/../views/auth/login.php';
        }
    }

    public function logout()
    {
        session_destroy();
        header('Location: index.php?controller=auth&action=login');
        exit;
    }
}
