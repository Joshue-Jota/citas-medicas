<?php
session_start();

// Verificar que el usuario esté autenticado
if (!isset($_SESSION['usuario'])) {
    header('Location: ../../login.php');
    exit;
}

// Obtener el idPerfil del usuario de sesión
$idPerfil = $_SESSION['usuario']['id_perfil'];

// Incluir el controlador del menú para construir el menú dinámico
require_once __DIR__ . '/../../controllers/MenuController.php';
$menuController = new MenuController();
$menuData = $menuController->construirMenu($idPerfil);

// Definir rutas para los submenús
$rutasSubmenus = [
    'Gestión de Roles' => '../roles/index.php',
    'Gestión de Usuarios' => '../usuarios/index.php',
    'Citas Médicas' => '../citas/index.php',
    'Inicio' => '../inicio/inicio.php'
];

require_once __DIR__ . '/../../views/masters/Menu.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #00ff88;
            --secondary-color: #00d9ff;
            --accent-color: #ff0080;
            --dark-bg: #0a0a0a;
            --card-bg: #1a1a1a;
            --border-color: #333;
            --text-primary: #ffffff;
            --text-secondary: #cccccc;
            --text-accent: #00ff88;
            --glow-color: #00ff88;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Exo 2', sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Animated background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(0, 255, 136, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 217, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(255, 0, 128, 0.1) 0%, transparent 50%);
            z-index: -1;
            animation: backgroundShift 20s ease-in-out infinite;
        }
        
        @keyframes backgroundShift {
            0%, 100% { transform: translateX(0) translateY(0); }
            25% { transform: translateX(-20px) translateY(-10px); }
            50% { transform: translateX(20px) translateY(-20px); }
            75% { transform: translateX(-10px) translateY(10px); }
        }
        
        /* Grid pattern overlay */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 255, 136, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 136, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: -1;
            animation: gridMove 30s linear infinite;
        }
        
        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }
        
        .container {
            max-width: 1400px;
            margin: 120px auto 40px;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, var(--card-bg) 0%, rgba(26, 26, 26, 0.9) 100%);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 4rem 2rem;
            margin-bottom: 50px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
        }
        
        .welcome-section::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color), var(--accent-color));
            border-radius: 20px;
            z-index: -1;
            opacity: 0.7;
            animation: borderGlow 3s ease-in-out infinite alternate;
        }
        
        @keyframes borderGlow {
            0% { opacity: 0.7; }
            100% { opacity: 1; }
        }
        
        .welcome-section h1 {
            font-family: 'Orbitron', monospace;
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(0, 255, 136, 0.5);
            animation: textGlow 2s ease-in-out infinite alternate;
        }
        
        @keyframes textGlow {
            0% { text-shadow: 0 0 30px rgba(0, 255, 136, 0.5); }
            100% { text-shadow: 0 0 40px rgba(0, 255, 136, 0.8), 0 0 60px rgba(0, 217, 255, 0.3); }
        }
        
        .welcome-section p {
            font-size: 1.3rem;
            color: var(--text-secondary);
            font-weight: 300;
            letter-spacing: 0.5px;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .feature-module {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 15px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            cursor: pointer;
        }
        
        .feature-module::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 136, 0.1), transparent);
            transition: left 0.6s;
        }
        
        .feature-module:hover::before {
            left: 100%;
        }
        
        .feature-module:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: var(--primary-color);
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.3),
                0 0 30px rgba(0, 255, 136, 0.2);
        }
        
        .feature-module .icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .feature-module .icon-wrapper::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: iconShine 3s linear infinite;
        }
        
        @keyframes iconShine {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .feature-module .icon-wrapper i {
            font-size: 2.5rem;
            color: var(--dark-bg);
            z-index: 1;
        }
        
        .feature-module h3 {
            font-family: 'Orbitron', monospace;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-accent);
            letter-spacing: 1px;
        }
        
        .feature-module p {
            color: var(--text-secondary);
            font-size: 1rem;
            line-height: 1.7;
            font-weight: 300;
        }
        
        .data-stream {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 120px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--primary-color), transparent);
            animation: dataFlow 2s linear infinite;
        }
        
        @keyframes dataFlow {
            0% { transform: translateX(-120px); }
            100% { transform: translateX(120px); }
        }
        
        .system-status {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 15px;
            padding: 2rem;
            margin-top: 40px;
            text-align: center;
            position: relative;
        }
        
        .system-status::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
            border-radius: 15px 15px 0 0;
            animation: statusBar 3s ease-in-out infinite;
        }
        
        @keyframes statusBar {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }
        
        .system-status h2 {
            font-family: 'Orbitron', monospace;
            color: var(--text-accent);
            margin-bottom: 1rem;
            font-size: 1.8rem;
        }
        
        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .status-dot {
            width: 12px;
            height: 12px;
            background: var(--primary-color);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--primary-color);
            animation: pulse 1.5s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.8; }
        }
        
        .glitch-effect {
            position: relative;
            display: inline-block;
        }
        
        .glitch-effect:hover::before {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 2px;
            color: var(--accent-color);
            background: var(--dark-bg);
            overflow: hidden;
            clip: rect(0, 900px, 0, 0);
            animation: glitch-skew 0.3s;
        }
        
        @keyframes glitch-skew {
            0% { transform: skew(0deg); }
            10% { transform: skew(-2deg); }
            20% { transform: skew(2deg); }
            30% { transform: skew(-1deg); }
            40% { transform: skew(1deg); }
            50% { transform: skew(0deg); }
            100% { transform: skew(0deg); }
        }
        
        @media (max-width: 768px) {
            .container {
                margin-top: 100px;
                padding: 0 15px;
            }
            
            .welcome-section {
                padding: 2.5rem 1.5rem;
            }
            
            .welcome-section h1 {
                font-size: 2.5rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .feature-module {
                padding: 2rem;
            }
        }
        
        @media (max-width: 480px) {
            .welcome-section h1 {
                font-size: 2rem;
            }
            
            .welcome-section p {
                font-size: 1.1rem;
            }
            
            .feature-module {
                padding: 1.5rem;
            }
            
            .feature-module .icon-wrapper {
                width: 60px;
                height: 60px;
            }
            
            .feature-module .icon-wrapper i {
                font-size: 2rem;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Sección de bienvenida -->
        <div class="welcome-section">
            <h1 class="glitch-effect" data-text="Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>">
                Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
            </h1>
            <p>Sistema de gestión avanzado - Interfaz de control centralizada</p>
            <div class="data-stream"></div>
        </div>
        
    </div>
</body>
</html>