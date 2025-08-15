<?php include 'views/masters/Menu.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de Roles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #5e35b1;
            --secondary-color: #4527a0;
            --success-color: #43a047;
            --danger-color: #e53935;
            --light-bg: #f5f5f5;
            --dark-color: #263238;
            --border-radius: 6px;
            --box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        body {
            background-color: #eceff1;
            font-family: 'Roboto', 'Helvetica Neue', Arial, sans-serif;
        }
        
        .roles-container {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
            margin-top: 2rem;
            border: 1px solid #e0e0e0;
        }
        
        .page-title {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.75rem;
        }
        
        .page-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }
        
        .table-responsive {
            border-radius: var(--border-radius);
            overflow: hidden;
            border: 1px solid #e0e0e0;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }
        
        .table th {
            font-weight: 600;
            padding: 1rem;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid #f0f0f0;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(94, 53, 177, 0.03);
        }
        
        .btn-action {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .btn-new {
            background-color: var(--success-color);
            border-color: var(--success-color);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.25rem;
            box-shadow: 0 2px 5px rgba(67, 160, 71, 0.3);
        }
        
        .btn-new:hover {
            background-color: #388e3c;
            border-color: #388e3c;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(67, 160, 71, 0.3);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--dark-color);
        }
        
        .empty-state i {
            font-size: 3rem;
            color: #b0bec5;
            margin-bottom: 1.5rem;
            opacity: 0.7;
        }
        
        .empty-state h4 {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .text-muted {
            color: #78909c !important;
        }
        
        @media (max-width: 768px) {
            .roles-container {
                padding: 1.25rem;
            }
            
            .page-title {
                font-size: 1.4rem;
            }
            
            .table th, .table td {
                padding: 0.75rem;
            }
            
            .btn-action {
                padding: 0.35rem 0.65rem;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="roles-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title mb-0">Administración de Roles</h1>
            <a href="index.php?accion=crear_rol" class="btn btn-success btn-new">
                <i class="fas fa-plus-circle"></i> Nuevo Rol
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre del Rol</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($roles)): ?>
                        <?php foreach ($roles as $rol): ?>
                        <tr>
                            <td class="fw-semibold">#<?= $rol['id_perfil'] ?></td>
                            <td><?= htmlspecialchars($rol['nombre']) ?></td>
                            <td class="text-end">
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="index.php?accion=editar_rol&id=<?= $rol['id_perfil'] ?>" 
                                       class="btn btn-primary btn-sm btn-action">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="index.php?accion=eliminar_rol&id=<?= $rol['id_perfil'] ?>" 
                                       class="btn btn-danger btn-sm btn-action"
                                       onclick="return confirm('¿Está seguro que desea eliminar este rol? Esta acción no se puede deshacer.')">
                                        <i class="fas fa-trash-alt"></i> Eliminar
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="empty-state">
                                <i class="fas fa-user-shield"></i>
                                <h4>No hay roles registrados</h4>
                                <p class="text-muted">Comience creando un nuevo rol</p>
                                <a href="index.php?accion=crear_rol" class="btn btn-success btn-new mt-2">
                                    <i class="fas fa-plus-circle"></i> Crear Primer Rol
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>