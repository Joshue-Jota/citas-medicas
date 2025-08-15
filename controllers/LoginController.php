<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/LoginModel.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = $_POST['correo'];
    $clave  = $_POST['clave'];
    $modelo = new LoginModel();
    $usuario = $modelo->validarUsuario($correo, $clave);

    if ($usuario) {
        // Si el usuario debe cambiar clave (requiere_cambio = 1), lo guardamos en sesión temporal
        if ($usuario['requiere_cambio'] == 1) {
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['temp_usuario'] = $usuario;
            header('Location: ../views/usuarios/CambiarClave.php');
            exit;
        }

        // Si no requiere cambio, guardamos sesión y vamos al inicio normal
        $_SESSION['usuario'] = $usuario;
        header('Location: ../views/inicio/inicio.php');
        exit;
    } else {
        header('Location: ../login.php?error=1');
        exit;
    }
}
?>