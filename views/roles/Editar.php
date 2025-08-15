<?php include 'views/masters/Menu.php'; ?>
<?php
require_once 'config/Database.php';
$db = new Database();
$conn = $db->getConnection();

if (!$conn) {
    die("Error de conexión a la base de datos.");
}

$id_perfil = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$perfil = $conn->query("SELECT * FROM perfil WHERE id_perfil = $id_perfil")->fetch(PDO::FETCH_ASSOC);

if (!$perfil) {
    die("Perfil no encontrado.");
}

$permisos_actuales = $conn->query("SELECT * FROM permiso WHERE id_perfil = $id_perfil")->fetchAll(PDO::FETCH_ASSOC);
$permisos_check = [];
$menus_con_permisos = [];
$submenus_con_permisos = [];

foreach ($permisos_actuales as $permiso) {
    $key = $permiso['id_menu'] . '_' . $permiso['id_sub_menu'] . '_' . $permiso['id_accion'];
    $permisos_check[$key] = true;
    if ($permiso['id_menu']) $menus_con_permisos[$permiso['id_menu']] = true;
    if ($permiso['id_sub_menu']) $submenus_con_permisos[$permiso['id_sub_menu']] = true;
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
    <title>Editar Rol: <?= htmlspecialchars($perfil['nombre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --success-color: #4cc9f0;
            --danger-color: #f72585;
            --light-bg: #f8f9fa;
            --dark-color: #212529;
            --border-radius: 8px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }
        
        .role-container {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
            margin-top: 2rem;
        }
        
        .page-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .page-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--primary-color);
        }
        
        .section-title {
            color: var(--secondary-color);
            font-weight: 500;
            margin: 2rem 0 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #eee;
        }
        
        .accordion-item {
            border-radius: var(--border-radius) !important;
            margin-bottom: 0.75rem;
            border: 1px solid #e9ecef;
            overflow: hidden;
        }
        
        .accordion-button {
            font-weight: 500;
            background-color: var(--light-bg);
            padding: 1rem 1.5rem;
        }
        
        .accordion-button:not(.collapsed) {
            background-color: var(--light-bg);
            color: var(--dark-color);
            box-shadow: none;
        }
        
        .accordion-button:focus {
            box-shadow: none;
            border-color: transparent;
        }
        
        .menu-checkbox {
            margin-right: 0.75rem;
            transform: scale(1.2);
        }
        
        .submenu-checkbox {
            margin-right: 0.5rem;
            transform: scale(1.1);
        }
        
        .acciones {
            background-color: #f8fafc;
            padding: 1rem;
            border-radius: var(--border-radius);
            margin-top: 0.5rem;
        }
        
        .form-check-input {
            margin-right: 0.5rem;
        }
        
        .form-check-label {
            font-weight: 400;
        }
        
        .no-submenus {
            color: #6c757d;
            font-style: italic;
            padding-left: 1.5rem;
        }
        
        .btn-submit {
            padding: 0.5rem 1.75rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .role-container {
                padding: 1.5rem;
            }
            
            .accordion-button {
                padding: 0.75rem 1rem;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="role-container">
        <h1 class="page-title">
            <i class="fas fa-user-shield me-2"></i>
            Editar Rol: <?= htmlspecialchars($perfil['nombre']) ?>
        </h1>
        
        <form method="POST" action="index.php?accion=actualizar_rol">
            <input type="hidden" name="id_perfil" value="<?= $id_perfil ?>">

            <div class="mb-4">
                <label class="form-label fw-semibold">Nombre del Rol:</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($perfil['nombre']) ?>" 
                       class="form-control form-control-lg" required>
            </div>

            <h4 class="section-title">
                <i class="fas fa-key me-2"></i>
                Configuración de Permisos
            </h4>
            
            <div class="accordion" id="accordionMenus">
                <?php foreach ($menus as $index => $menu): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading<?= $index ?>">
                            <button class="accordion-button <?= isset($menus_con_permisos[$menu['id_menu']]) ? '' : 'collapsed' ?>" 
                                    type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapse<?= $index ?>" 
                                    aria-expanded="<?= isset($menus_con_permisos[$menu['id_menu']]) ? 'true' : 'false' ?>" 
                                    aria-controls="collapse<?= $index ?>">
                                <input type="checkbox" class="form-check-input menu-checkbox" 
                                       data-menu="<?= $menu['id_menu'] ?>" 
                                       <?= isset($menus_con_permisos[$menu['id_menu']]) ? 'checked' : '' ?>>
                                <?= htmlspecialchars($menu['nombre']) ?>
                            </button>
                        </h2>
                        <div id="collapse<?= $index ?>" 
                             class="accordion-collapse collapse <?= isset($menus_con_permisos[$menu['id_menu']]) ? 'show' : '' ?>" 
                             aria-labelledby="heading<?= $index ?>" 
                             data-bs-parent="#accordionMenus">
                            <div class="accordion-body pt-3">
                                <?php if (!empty($submenus_by_menu[$menu['id_menu']])): ?>
                                    <?php foreach ($submenus_by_menu[$menu['id_menu']] as $submenu): ?>
                                        <div class="mb-3">
                                            <div class="d-flex align-items-center">
                                                <input type="checkbox" class="form-check-input submenu-checkbox"
                                                    data-submenu="<?= $submenu['id_sub_menu'] ?>"
                                                    data-menu="<?= $menu['id_menu'] ?>"
                                                    <?= isset($submenus_con_permisos[$submenu['id_sub_menu']]) ? 'checked' : '' ?>>
                                                <span class="fw-medium ms-2"><?= htmlspecialchars($submenu['nombre']) ?></span>
                                            </div>

                                            <div class="acciones mt-2" id="acciones-<?= $submenu['id_sub_menu'] ?>" 
                                                 style="display: <?= isset($submenus_con_permisos[$submenu['id_sub_menu']]) ? 'block' : 'none' ?>;">
                                                <?php foreach ($acciones as $accion): ?>
                                                    <div class="form-check ms-3 my-2">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="permisos[]" 
                                                               value="<?= $menu['id_menu'] ?>_<?= $submenu['id_sub_menu'] ?>_<?= $accion['id_accion'] ?>"
                                                               <?= isset($permisos_check[$menu['id_menu'].'_'.$submenu['id_sub_menu'].'_'.$accion['id_accion']]) ? 'checked' : '' ?>>
                                                        <label class="form-check-label">
                                                            <?= htmlspecialchars($accion['nombre']) ?>
                                                        </label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="no-submenus">Este menú no contiene submenús</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="d-flex justify-content-between mt-5">
                <a href="index.php?accion=roles" class="btn btn-outline-secondary btn-submit">
                    <i class="fas fa-arrow-left me-2"></i> Volver
                </a>
                <button type="submit" class="btn btn-primary btn-submit">
                    <i class="fas fa-save me-2"></i> Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Control de checkboxes de menú
    document.querySelectorAll('.menu-checkbox').forEach(menuCheckbox => {
        menuCheckbox.addEventListener('change', function() {
            const menuId = this.getAttribute('data-menu');
            const accordionItem = this.closest('.accordion-item');
            const collapse = accordionItem.querySelector('.accordion-collapse');
            
            if (this.checked) {
                collapse.classList.add('show');
                // Marcar todos los submenús y acciones
                accordionItem.querySelectorAll('.submenu-checkbox').forEach(cb => {
                    cb.checked = true;
                    const submenuId = cb.getAttribute('data-submenu');
                    document.getElementById('acciones-' + submenuId).style.display = 'block';
                });
                accordionItem.querySelectorAll('input[name="permisos[]"]').forEach(cb => cb.checked = true);
            } else {
                collapse.classList.remove('show');
                // Desmarcar todos los submenús y acciones
                accordionItem.querySelectorAll('.submenu-checkbox').forEach(cb => cb.checked = false);
                accordionItem.querySelectorAll('input[name="permisos[]"]').forEach(cb => cb.checked = false);
                accordionItem.querySelectorAll('.acciones').forEach(div => div.style.display = 'none');
            }
        });
    });

    // Control de checkboxes de submenú
    document.querySelectorAll('.submenu-checkbox').forEach(subCheckbox => {
        subCheckbox.addEventListener('change', function() {
            const submenuId = this.getAttribute('data-submenu');
            const accionesDiv = document.getElementById('acciones-' + submenuId);
            
            if (this.checked) {
                accionesDiv.style.display = 'block';
                // Marcar todas las acciones
                accionesDiv.querySelectorAll('input[name="permisos[]"]').forEach(cb => cb.checked = true);
            } else {
                accionesDiv.style.display = 'none';
                // Desmarcar todas las acciones
                accionesDiv.querySelectorAll('input[name="permisos[]"]').forEach(cb => cb.checked = false);
            }
            
            // Verificar si hay algún submenú marcado en el menú
            const menuId = this.getAttribute('data-menu');
            const accordionItem = this.closest('.accordion-item');
            const menuCheckbox = accordionItem.querySelector('.menu-checkbox');
            const hasCheckedSubmenu = Array.from(accordionItem.querySelectorAll('.submenu-checkbox')).some(cb => cb.checked);
            
            menuCheckbox.checked = hasCheckedSubmenu;
        });
    });

    // Control de checkboxes de acciones
    document.querySelectorAll('input[name="permisos[]"]').forEach(actionCheckbox => {
        actionCheckbox.addEventListener('change', function() {
            const submenuItem = this.closest('.acciones').previousElementSibling;
            const submenuCheckbox = submenuItem.querySelector('.submenu-checkbox');
            const accordionItem = this.closest('.accordion-item');
            const menuCheckbox = accordionItem.querySelector('.menu-checkbox');
            
            // Verificar si hay alguna acción marcada en el submenú
            const accionesDiv = this.closest('.acciones');
            const hasCheckedAction = Array.from(accionesDiv.querySelectorAll('input[name="permisos[]"]')).some(cb => cb.checked);
            
            submenuCheckbox.checked = hasCheckedAction;
            
            // Verificar si hay algún submenú marcado en el menú
            const hasCheckedSubmenu = Array.from(accordionItem.querySelectorAll('.submenu-checkbox')).some(cb => cb.checked);
            menuCheckbox.checked = hasCheckedSubmenu;
        });
    });
});
</script>
</body>
</html>