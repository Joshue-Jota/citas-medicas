<?php include 'views/masters/Menu.php'; ?>
<?php
require_once 'config/Database.php';
$db = new Database();
$conn = $db->getConnection();

if (!$conn) {
    die("Error de conexión a la base de datos.");
}

$menus = $conn->query("SELECT * FROM menu")->fetchAll(PDO::FETCH_ASSOC);
$submenus = $conn->query("SELECT * FROM sub_menu")->fetchAll(PDO::FETCH_ASSOC);
$acciones = $conn->query("SELECT * FROM acciones")->fetchAll(PDO::FETCH_ASSOC);

$submenus_by_menu = [];
foreach ($submenus as $sub) {
    $submenus_by_menu[$sub['id_menu']][] = $sub;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Rol | Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #6c5ce7;
            --secondary-color: #5649c0;
            --accent-color: #00cec9;
            --light-bg: #f8f9fa;
            --card-shadow: 0 5px 25px -5px rgba(0, 0, 0, 0.08);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #2d3436;
        }
        
        .main-container {
            max-width: 1200px;
            margin: 2.5rem auto;
            padding: 0 20px;
        }
        
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            transition: var(--transition);
            background-color: white;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.75rem 2rem;
            border-bottom: none;
        }
        
        .card-body {
            padding: 2.5rem;
        }
        
        h1 {
            color: white;
            font-weight: 700;
            margin-bottom: 0;
            font-size: 1.75rem;
        }
        
        .form-label {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
        }
        
        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.85rem 1.25rem;
            transition: var(--transition);
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2);
        }
        
        .accordion {
            --bs-accordion-border-color: transparent;
            --bs-accordion-btn-focus-box-shadow: none;
            --bs-accordion-active-color: var(--primary-color);
        }
        
        .accordion-button {
            background-color: #f8fafc;
            border-radius: 10px !important;
            padding: 1.25rem;
            font-weight: 600;
            color: #2d3748;
            border: 2px solid #edf2f7;
            margin-bottom: 0.75rem;
        }
        
        .accordion-button:not(.collapsed) {
            background-color: #f8fafc;
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .accordion-button::after {
            background-size: 1.1rem;
        }
        
        .accordion-body {
            padding: 1.25rem;
        }
        
        .form-check-input {
            width: 1.25em;
            height: 1.25em;
            margin-top: 0.15em;
            border: 2px solid #cbd5e0;
        }
        
        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.25);
        }
        
        .actions-container {
            background-color: #f8fafc;
            border-radius: 10px;
            padding: 1.25rem;
            margin-top: 0.75rem;
            border-left: 4px solid var(--accent-color);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            border-radius: 10px;
            padding: 0.85rem 2rem;
            font-weight: 600;
            transition: var(--transition);
            letter-spacing: 0.5px;
            box-shadow: 0 4px 14px -4px rgba(108, 92, 231, 0.4);
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px -4px rgba(108, 92, 231, 0.4);
        }
        
        .btn-outline-secondary {
            border-radius: 10px;
            padding: 0.85rem 2rem;
            font-weight: 600;
            transition: var(--transition);
            border: 2px solid #e2e8f0;
            color: #4a5568;
        }
        
        .btn-outline-secondary:hover {
            transform: translateY(-2px);
            background-color: #f8fafc;
            border-color: #cbd5e0;
        }
        
        .no-submenus {
            color: #718096;
            font-style: italic;
            padding: 0.75rem 0;
            font-size: 0.95rem;
        }
        
        /* Animaciones */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .accordion-collapse {
            animation: fadeInUp 0.35s ease-out;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                margin: 1.5rem auto;
            }
            
            .card-body {
                padding: 1.75rem;
            }
            
            .card-header {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
<div class="main-container">
    <div class="card">
        <div class="card-header">
            <h1><i class="fas fa-user-tag me-2"></i>Crear Nuevo Rol</h1>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?accion=guardar_rol">
                <div class="mb-4">
                    <label class="form-label">Nombre del Rol</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Administrador, Editor, etc." required>
                    <div class="form-text">Ingrese un nombre descriptivo para el rol</div>
                </div>

                <h4 class="mb-3"><i class="fas fa-key me-2"></i>Asignar Permisos</h4>
                <div class="accordion mb-4" id="permissionsAccordion">
                    <?php foreach ($menus as $index => $menu): ?>
                        <div class="accordion-item mb-3 border-0">
                            <h2 class="accordion-header" id="heading<?= $index ?>">
                                <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $index ?>" aria-expanded="false" aria-controls="collapse<?= $index ?>">
                                    <input type="checkbox" class="form-check-input me-3 menu-checkbox" data-menu="<?= $menu['id_menu'] ?>">
                                    <span class="fw-medium"><?= htmlspecialchars($menu['nombre']) ?></span>
                                </button>
                            </h2>
                            <div id="collapse<?= $index ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $index ?>" data-bs-parent="#permissionsAccordion">
                                <div class="accordion-body pt-2">
                                    <?php if (!empty($submenus_by_menu[$menu['id_menu']])): ?>
                                        <?php foreach ($submenus_by_menu[$menu['id_menu']] as $submenu): ?>
                                            <div class="mb-3 ps-2">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input submenu-checkbox" data-submenu="<?= $submenu['id_sub_menu'] ?>" data-menu="<?= $menu['id_menu'] ?>">
                                                    <label class="form-check-label fw-medium"><?= htmlspecialchars($submenu['nombre']) ?></label>
                                                </div>
                                                <div class="actions-container mt-2" id="acciones-<?= $submenu['id_sub_menu'] ?>" style="display: none;">
                                                    <h6 class="mb-2 text-muted"><small>ACCIONES DISPONIBLES</small></h6>
                                                    <?php foreach ($acciones as $accion): ?>
                                                        <div class="form-check ms-3">
                                                            <input class="form-check-input" type="checkbox" name="permisos[]" value="<?= $menu['id_menu'] ?>_<?= $submenu['id_sub_menu'] ?>_<?= $accion['id_accion'] ?>">
                                                            <label class="form-check-label"><?= htmlspecialchars($accion['nombre']) ?></label>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="no-submenus">Este menú no contiene submenús</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                    <a href="index.php?accion=roles" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Regresar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Guardar Rol
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejo de checkboxes de menú
    document.querySelectorAll('.menu-checkbox').forEach(menuCheckbox => {
        menuCheckbox.addEventListener('change', function() {
            const menuId = this.getAttribute('data-menu');
            const collapse = this.closest('.accordion-item').querySelector('.accordion-collapse');
            
            if (this.checked) {
                // Abre el acordeón si está cerrado
                if (collapse.classList.contains('collapse')) {
                    new bootstrap.Collapse(collapse, {toggle: true});
                }
            } else {
                // Desmarca todos los checkboxes hijos
                collapse.querySelectorAll('input[type="checkbox"]').forEach(cb => {
                    cb.checked = false;
                    // Oculta los contenedores de acciones si son submenús
                    if (cb.classList.contains('submenu-checkbox')) {
                        const submenuId = cb.getAttribute('data-submenu');
                        document.getElementById('acciones-' + submenuId).style.display = 'none';
                    }
                });
            }
        });
    });

    // Manejo de checkboxes de submenú
    document.querySelectorAll('.submenu-checkbox').forEach(subCheckbox => {
        subCheckbox.addEventListener('change', function() {
            const submenuId = this.getAttribute('data-submenu');
            const accionesDiv = document.getElementById('acciones-' + submenuId);
            
            if (this.checked) {
                accionesDiv.style.display = 'block';
                // Animación suave
                accionesDiv.style.opacity = '0';
                accionesDiv.style.transform = 'translateY(15px)';
                setTimeout(() => {
                    accionesDiv.style.transition = 'all 0.35s cubic-bezier(0.4, 0, 0.2, 1)';
                    accionesDiv.style.opacity = '1';
                    accionesDiv.style.transform = 'translateY(0)';
                }, 10);
            } else {
                // Desmarca todas las acciones
                accionesDiv.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
                // Animación al ocultar
                accionesDiv.style.transition = 'all 0.35s cubic-bezier(0.4, 0, 0.2, 1)';
                accionesDiv.style.opacity = '0';
                accionesDiv.style.transform = 'translateY(15px)';
                setTimeout(() => {
                    accionesDiv.style.display = 'none';
                }, 350);
            }
        });
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>