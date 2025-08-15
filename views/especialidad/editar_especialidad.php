<?php include 'views/masters/Menu.php'; ?>
<?php
    require_once 'config/Database.php';
    $db = new Database();
    $conn = $db->getConnection();

    // Validar la conexión
    if (!$conn) {
        die("Error de conexión a la base de datos.");
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Especialidad</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --warning-gradient: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            --success-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            --light-bg: #f8f9fa;
            --shadow-light: rgba(0, 0, 0, 0.1);
            --shadow-medium: rgba(0, 0, 0, 0.15);
            --shadow-heavy: rgba(0, 0, 0, 0.25);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 50%, #6c5ce7 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Efectos de fondo animados */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle, rgba(255, 255, 255, 0.1) 2px, transparent 2px),
                radial-gradient(circle, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 50px 50px, 20px 20px;
            animation: float 20s linear infinite;
            pointer-events: none;
            z-index: 1;
        }
        
        @keyframes float {
            0% { transform: translateX(-50px) translateY(-50px); }
            100% { transform: translateX(50px) translateY(50px); }
        }
        
        .container-main {
            margin-top: 80px;
            max-width: 800px;
            padding: 30px;
            position: relative;
            z-index: 2;
        }
        
        .card-form {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(255, 255, 255, 0.05),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            padding: 40px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }
        
        .card-form::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--warning-gradient);
            border-radius: 25px 25px 0 0;
        }
        
        .card-form::after {
            content: '';
            position: absolute;
            top: 20px;
            right: 20px;
            width: 100px;
            height: 100px;
            background: var(--success-gradient);
            border-radius: 50%;
            opacity: 0.1;
            z-index: -1;
        }
        
        .page-header {
            display: flex;
            align-items: center;
            margin-bottom: 35px;
            color: #2c3e50;
            position: relative;
        }
        
        .page-title {
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1.8rem;
            background: var(--dark-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .page-title i {
            background: var(--warning-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.6rem;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }
        
        .form-label {
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1rem;
        }
        
        .form-label i {
            color: #74b9ff;
            font-size: 1.1rem;
        }
        
        .form-control {
            background: rgba(255, 255, 255, 0.8);
            border: 2px solid rgba(116, 185, 255, 0.2);
            border-radius: 15px;
            padding: 16px 20px;
            font-size: 1rem;
            color: #2c3e50;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        
        .form-control:focus {
            outline: none;
            border-color: #74b9ff;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 
                0 0 0 3px rgba(116, 185, 255, 0.1),
                0 8px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        
        .form-control:hover {
            border-color: rgba(116, 185, 255, 0.4);
            background: rgba(255, 255, 255, 0.9);
        }
        
        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 35px;
        }
        
        .btn-cancel {
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid rgba(108, 92, 231, 0.2);
            padding: 14px 30px;
            border-radius: 50px;
            font-weight: 500;
            color: #6c5ce7;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            font-size: 0.95rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        
        .btn-cancel:hover {
            background: #6c5ce7;
            color: white;
            border-color: #6c5ce7;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(108, 92, 231, 0.3);
        }
        
        .btn-submit {
            background: var(--warning-gradient);
            border: none;
            padding: 14px 30px;
            border-radius: 50px;
            font-weight: 500;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            font-size: 0.95rem;
            box-shadow: 0 6px 20px rgba(252, 182, 159, 0.4);
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        .btn-submit:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(252, 182, 159, 0.5);
            filter: brightness(1.1);
        }
        
        .btn-submit:active {
            transform: translateY(-2px);
        }
        
        /* Animaciones de entrada */
        @keyframes slideInScale {
            0% {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .card-form {
            animation: slideInScale 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Efectos de campo oculto */
        input[type="hidden"] {
            display: none;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container-main {
                margin-top: 70px;
                padding: 20px;
            }
            
            .card-form {
                padding: 30px 25px;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .action-buttons {
                flex-direction: column-reverse;
                gap: 12px;
            }
            
            .btn-cancel, .btn-submit {
                width: 100%;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .card-form {
                padding: 25px 20px;
            }
            
            .page-title {
                font-size: 1.3rem;
            }
            
            .form-control {
                padding: 14px 16px;
            }
            
            .btn-cancel, .btn-submit {
                padding: 12px 24px;
            }
        }
        
        /* Efectos adicionales */
        .mb-4 {
            position: relative;
        }
        
        .mb-4::before {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--warning-gradient);
            transition: width 0.3s ease;
        }
        
        .mb-4:focus-within::before {
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container container-main">
        <div class="card-form">
            <div class="page-header">
                <h1 class="page-title">
                    <i class="fas fa-edit"></i> Editar Especialidad
                </h1>
            </div>
            
            <form method="POST" action="index.php?accion=actualizar_especialidad">
                <input type="hidden" name="id" value="<?= htmlspecialchars($especialidad['id_especialidad']) ?>">
                
                <div class="mb-4">
                    <label for="nombreEspecialidad" class="form-label">
                        <i class="fas fa-stethoscope me-1"></i> Nombre de la Especialidad
                    </label>
                    <input type="text" class="form-control" id="nombreEspecialidad" name="nombre" 
                           required value="<?= htmlspecialchars($especialidad['nombre']) ?>"
                           placeholder="Ingrese el nombre de la especialidad">
                </div>
                
                <div class="action-buttons">
                    <a href="index.php?accion=listar_especialidades" class="btn-cancel">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Actualizar Especialidad
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validación básica del formulario
        document.querySelector('form').addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombreEspecialidad').value.trim();
            
            if (nombre === '') {
                e.preventDefault();
                alert('Por favor ingrese el nombre de la especialidad');
                document.getElementById('nombreEspecialidad').focus();
            }
        });
    </script>
</body>
</html>