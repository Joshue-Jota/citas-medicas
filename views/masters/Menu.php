<?php 
require_once __DIR__ . '/../../controllers/MenuController.php';

if (!isset($_SESSION['usuario'])) {
  header('Location: /CitasMedicas/login.php');
  exit; 
} 

$idPerfil = $_SESSION['usuario']['id_perfil']; 
$menuController = new MenuController(); 
$menuData = $menuController->construirMenu($idPerfil); 

// Rutas para redirección 
$rutasSubmenus = [ 
  'Gestión de Roles' => '/CitasMedicas/index.php?accion=roles',
  'Gestión de Usuarios' => '/CitasMedicas/index.php?accion=usuarios', 
  'Gestion de citas' => '/CitasMedicas/index.php?accion=citas', 
  'Inicio' => '/CitasMedicas/index.php?accion=inicio',
  'Gestión de Especialidades' => '/CitasMedicas/index.php?accion=especialidades', 
  'Citas Médicas' => '/CitasMedicas/index.php?accion=citas', 
  'Triaje' => '/CitasMedicas/index.php?accion=triaje', 
  'Tabla Cita' => '/CitasMedicas/index.php?accion=ver_citas', 
  'historial clinico' => '/CitasMedicas/index.php?accion=ver_historial', 
]; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Menú</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #00f0ff;
      --secondary-color: #7b2cbf;
      --dark-bg: #0d0f18;
      --menu-bg: #14172b;
      --menu-item-hover: #1e213a;
      --text-color: #e2e8f0;
      --text-muted: #94a3b8;
      --accent-color: #ff2d75;
      --transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
      --glow-effect: 0 0 10px rgba(0, 240, 255, 0.5);
    }
    
    body {
      font-family: 'Rajdhani', 'Segoe UI', sans-serif;
      background-color: var(--dark-bg);
      color: var(--text-color);
      margin: 0;
      padding: 0;
      display: flex;
      min-height: 100vh;
    }
    
    /* Menú lateral */
    .side-menu {
      width: 280px;
      background-color: var(--menu-bg);
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      display: flex;
      flex-direction: column;
      border-right: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 10px 0 30px rgba(0, 0, 0, 0.3);
      z-index: 1000;
      transition: var(--transition);
    }
    
    .menu-header {
      padding: 30px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      text-align: center;
    }
    
    .user-info {
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    
    .user-avatar {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 15px;
      font-size: 2rem;
      font-weight: bold;
      color: white;
      box-shadow: var(--glow-effect);
    }
    
    .user-name {
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 5px;
    }
    
    .user-role {
      font-size: 0.8rem;
      color: var(--primary-color);
      font-weight: 500;
    }
    
    .menu-container {
      flex: 1;
      overflow-y: auto;
      padding: 20px 0;
    }
    
    .menu-section {
      margin-bottom: 30px;
    }
    
    .menu-title {
      padding: 0 20px 10px;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      color: var(--text-muted);
      display: flex;
      align-items: center;
    }
    
    .menu-title i {
      margin-right: 10px;
      font-size: 1rem;
    }
    
    .menu-items {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    
    .menu-item {
      position: relative;
      overflow: hidden;
    }
    
    .menu-item a {
      display: flex;
      align-items: center;
      padding: 15px 20px;
      color: var(--text-color);
      text-decoration: none;
      font-size: 1rem;
      font-weight: 500;
      transition: var(--transition);
    }
    
    .menu-item a i {
      margin-right: 15px;
      font-size: 1.2rem;
      width: 24px;
      text-align: center;
    }
    
    .menu-item a:hover {
      background-color: var(--menu-item-hover);
      color: var(--primary-color);
      transform: translateX(5px);
    }
    
    .menu-item a:hover i {
      color: var(--primary-color);
    }
    
    .menu-item.active a {
      background-color: rgba(0, 240, 255, 0.1);
      color: var(--primary-color);
      border-left: 3px solid var(--primary-color);
    }
    
    .menu-item.active a i {
      color: var(--primary-color);
    }
    
    .submenu {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.5s ease-out;
      background-color: rgba(0, 0, 0, 0.2);
    }
    
    .submenu.show {
      max-height: 500px;
    }
    
    .submenu-item {
      padding-left: 50px;
    }
    
    .submenu-item a {
      padding: 12px 20px;
      font-size: 0.9rem;
      color: var(--text-muted);
    }
    
    .submenu-item a:hover {
      color: white;
    }
    
    .submenu-item.active a {
      color: var(--primary-color);
    }
    
    .menu-footer {
      padding: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .btn-logout {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      padding: 12px;
      background: linear-gradient(135deg, var(--accent-color), #ff6b9a);
      color: white;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 4px 15px rgba(255, 45, 117, 0.3);
    }
    
    .btn-logout:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(255, 45, 117, 0.4);
    }
    
    .btn-logout i {
      margin-right: 8px;
    }
    
    /* Contenido principal */
    .main-content {
      flex: 1;
      margin-left: 280px;
      min-height: 100vh;
      transition: var(--transition);
    }
    
    /* Efecto de partículas (opcional) */
    .particles {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -1;
    }
    
    .particle {
      position: absolute;
      background-color: rgba(0, 240, 255, 0.5);
      border-radius: 50%;
      animation: float 15s infinite linear;
    }
    
    @keyframes float {
      0% {
        transform: translateY(0) rotate(0deg);
        opacity: 1;
      }
      100% {
        transform: translateY(-1000px) rotate(720deg);
        opacity: 0;
      }
    }
    
    /* Responsive */
    .mobile-menu-btn {
      display: none;
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 1100;
      background-color: var(--menu-bg);
      color: var(--primary-color);
      border: none;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      font-size: 1.5rem;
      cursor: pointer;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
      transition: var(--transition);
    }
    
    .mobile-menu-btn:hover {
      transform: scale(1.1);
    }
    
    @media (max-width: 992px) {
      .side-menu {
        transform: translateX(-100%);
      }
      
      .side-menu.open {
        transform: translateX(0);
      }
      
      .main-content {
        margin-left: 0;
      }
      
      .mobile-menu-btn {
        display: flex;
        align-items: center;
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <!-- Botón para móvil -->
  <button class="mobile-menu-btn" id="mobileMenuBtn">
    <i class="bi bi-list"></i>
  </button>

  <!-- Menú lateral -->
  <aside class="side-menu" id="sideMenu">
    <div class="menu-header">
      <div class="user-info">
        <div class="user-avatar">
          <?= strtoupper(substr($_SESSION['usuario']['nombre'], 0, 1)) ?>
        </div>
        <div class="user-name"><?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></div>
      </div>
    </div>
    
    <div class="menu-container">
      <div class="menu-section">
        <div class="menu-title">
          <i class="bi bi-speedometer2"></i> PRINCIPAL
        </div>
        <ul class="menu-items">
          <li class="menu-item">
            <a href="views/inicio/inicio.php">
              <i class="bi bi-house"></i> Inicio
            </a>
          </li>
        </ul>
      </div>
      
      <?php foreach ($menuData as $menu => $submenus): ?>
        <div class="menu-section">
          <div class="menu-title">
            <i class="bi bi-collection"></i> <?= htmlspecialchars($menu) ?>
          </div>
          <ul class="menu-items">
            <?php foreach ($submenus as $submenu): ?>
              <?php $ruta = $rutasSubmenus[$submenu['nombre']] ?? '#'; ?>
              <li class="menu-item">
                <a href="<?= htmlspecialchars($ruta) ?>">
                  <i class="bi bi-<?= $submenu['icono'] ?? 'circle' ?>"></i> <?= htmlspecialchars($submenu['nombre']) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
    
    <div class="menu-footer">
      <button class="btn-logout" onclick="window.location.href='/CitasMedicas/logout.php'">
        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
      </button>
    </div>
  </aside>

  <!-- Contenido principal -->
  <main class="main-content" id="mainContent">
    <!-- Aquí iría el contenido dinámico de tu aplicación -->
  </main>

  <!-- Efecto de partículas (opcional) -->
  <div class="particles" id="particles"></div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Toggle menú móvil
    document.getElementById('mobileMenuBtn').addEventListener('click', function() {
      document.getElementById('sideMenu').classList.toggle('open');
    });
    
    // Cerrar menú al hacer clic en un enlace (en móvil)
    document.querySelectorAll('.side-menu a').forEach(link => {
      link.addEventListener('click', function() {
        if (window.innerWidth <= 992) {
          document.getElementById('sideMenu').classList.remove('open');
        }
      });
    });
    
    // Resaltar elemento activo
    document.addEventListener('DOMContentLoaded', function() {
      const currentPage = window.location.pathname + window.location.search;
      const menuItems = document.querySelectorAll('.menu-item a');
      
      menuItems.forEach(item => {
        if (item.getAttribute('href') === currentPage) {
          item.parentElement.classList.add('active');
          
          // Abrir submenú padre si existe
          const submenu = item.closest('.submenu');
          if (submenu) {
            submenu.classList.add('show');
          }
        }
      });
    });
    
    // Crear efecto de partículas (opcional)
    function createParticles() {
      const particlesContainer = document.getElementById('particles');
      const particleCount = 30;
      
      for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');
        
        // Tamaño aleatorio entre 2px y 6px
        const size = Math.random() * 4 + 2;
        particle.style.width = `${size}px`;
        particle.style.height = `${size}px`;
        
        // Posición aleatoria
        particle.style.left = `${Math.random() * 100}%`;
        particle.style.top = `${Math.random() * 100 + 100}%`;
        
        // Duración de animación aleatoria
        const duration = Math.random() * 10 + 10;
        particle.style.animationDuration = `${duration}s`;
        
        // Retraso aleatorio
        particle.style.animationDelay = `${Math.random() * 5}s`;
        
        particlesContainer.appendChild(particle);
      }
    }
    
    // Activar partículas (opcional)
    // createParticles();
  </script>
</body>
</html>