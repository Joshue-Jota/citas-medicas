<?php
session_start();
$usuarios = $_SESSION['id_usuario'] ?? null;

if (!$usuarios) {
    echo "No hay usuario logueado.";
    exit;
}

require_once '../../config/Database.php';

$db = new Database();
$pdo = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nueva_clave'])) {
    $nuevaClave = $_POST['nueva_clave'];
    $id_usuario = $usuarios;

    try {
        // Actualizamos clave y ponemos requiere_cambio a 0
        $sql = "UPDATE usuario SET clave = ?, requiere_cambio = 0 WHERE id_usuario = ?";
        $stmt = $pdo->prepare($sql);
        $resultado = $stmt->execute([$nuevaClave, $id_usuario]);

        header('Content-Type: application/json');
        if ($resultado) {
            echo json_encode(['success' => true, 'message' => 'Clave cambiada con éxito']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No se pudo actualizar la clave']);
        }
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Error BD: ' . $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cambiar clave</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet' />
    <style>
        /* Aquí va tu CSS */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background: url('../../img/muro.png'); background-size: cover; }
        .wrapper { width: 420px; background-color: transparent; border: 2px solid rgba(255, 255, 255, 0.2); backdrop-filter: blur(15px); box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); color: #fff; border-radius: 10px; padding: 30px 40px; }
        .wrapper h1 { font-size: 36px; text-align: center; }
        .wrapper .input-box { width: 100%; height: 50px; position: relative; margin: 30px 0; }
        .input-box input { width: 100%; height: 100%; background: transparent; border: none; outline: none; border: 2px solid rgba(255, 255, 255, 0.2); border-radius: 40px; font-size: 16px; color: #fff; padding: 20px 45px 20px 20px; }
        .input-box input::placeholder { color: #fff; }
        .input-box i { position: absolute; right: 20px; top: 50%; transform: translateY(-50%); font-size: 20px; }
        .wrapper .btn { width: 100%; height: 45px; border: none; outline: none; background: #fff; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); font-size: 16px; font-weight: 600; border-radius: 40px; cursor: pointer; color: #333; }
        .mensaje { text-align: center; margin-top: 10px; font-weight: 600; }
        .mensaje.success { color: lightgreen; }
        .mensaje.error { color: #ff5c5c; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h1>Cambia clave</h1>
        <form id="formClave">
            <div class="input-box">
                <input type="password" id="nueva_clave" name="nueva_clave" required placeholder="Nueva contraseña" />
                <i class='bx bxs-lock-alt'></i>
            </div>
            <button type="submit" class="btn">Cambiar clave</button>
        </form>
        <div id="mensaje" class="mensaje"></div>
    </div>

    <script>
        const form = document.getElementById('formClave');
        const mensajeDiv = document.getElementById('mensaje');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(form);

            try {
                const res = await fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();

                if (data.success) {
                    mensajeDiv.textContent = data.message;
                    mensajeDiv.className = 'mensaje success';
                    // Redirigir a login.php después de 2 segundos
                    setTimeout(() => {
                        window.location.href = '../../login.php';
                    }, 2000);
                } else {
                    mensajeDiv.textContent = data.message;
                    mensajeDiv.className = 'mensaje error';
                }
            } catch (error) {
                mensajeDiv.textContent = 'Error en la conexión con el servidor.';
                mensajeDiv.className = 'mensaje error';
            }
        });
    </script>
</body>
</html>






























































