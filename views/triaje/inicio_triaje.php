<?php include 'views/masters/Menu.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Triajes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #8b5cf6;
            --accent-color: #06b6d4;
            --light-color: #f8fafc;
            --dark-color: #1e293b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #3b82f6;
            --surface-color: #ffffff;
            --border-color: #e2e8f0;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
        }
        
        .header-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: var(--dark-color);
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            position: relative;
            overflow: hidden;
        }
        
        .header-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
        }
        
        .header-container h1 {
            font-weight: 700;
            margin: 0;
            display: inline-block;
            font-size: 2rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-add {
            background: linear-gradient(135deg, var(--accent-color), var(--primary-color));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            float: right;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 15px -3px rgba(6, 182, 212, 0.1), 0 4px 6px -2px rgba(6, 182, 212, 0.05);
            position: relative;
            overflow: hidden;
        }
        
        .btn-add::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(6, 182, 212, 0.1), 0 10px 10px -5px rgba(6, 182, 212, 0.04);
        }
        
        .btn-add:hover::before {
            left: 100%;
        }
        
        .card-table {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-bottom: none;
            font-weight: 600;
            padding: 1.25rem;
            text-transform: uppercase;
            font-size: 0.875rem;
            letter-spacing: 0.05em;
            position: relative;
        }
        
        .table thead th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-color), transparent);
        }
        
        .table tbody td {
            padding: 1rem 1.25rem;
            vertical-align: middle;
            border-top: 1px solid var(--border-color);
            font-weight: 500;
            color: var(--dark-color);
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(139, 92, 246, 0.05));
            transform: scale(1.01);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .badge-emergency {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.1);
        }
        
        .badge-urgent {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.1);
        }
        
        .badge-normal {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.1);
        }
        
        .action-link {
            color: var(--primary-color);
            margin: 0 8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            font-size: 1.1rem;
            padding: 8px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
        }
        
        .action-link:hover {
            color: white;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.1);
        }
        
        .action-link.delete {
            color: var(--danger-color);
        }
        
        .action-link.delete:hover {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--dark-color);
        }
        
        .empty-state i {
            font-size: 5rem;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .empty-state h4 {
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        
        .empty-state p {
            font-size: 1.1rem;
            opacity: 0.7;
        }
        
        .empty-state .btn {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.1);
        }
        
        .empty-state .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(99, 102, 241, 0.1);
        }
        
        /* Animaciones */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .header-container {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .card-table {
            animation: fadeInUp 0.6s ease-out 0.1s both;
        }
        
        @media (max-width: 768px) {
            .header-container {
                text-align: center;
                padding: 1.5rem;
            }
            
            .header-container h1 {
                font-size: 1.5rem;
                margin-bottom: 1rem;
            }
            
            .btn-add {
                float: none;
                display: block;
                margin: 0 auto;
                width: 100%;
                max-width: 300px;
            }
            
            .table-responsive {
                border-radius: 15px;
            }
            
            .action-link {
                width: 32px;
                height: 32px;
                font-size: 1rem;
                margin: 0 4px;
            }
        }
        
        /* Efectos adicionales */
        .table tbody tr:hover .badge-emergency,
        .table tbody tr:hover .badge-urgent,
        .table tbody tr:hover .badge-normal {
            transform: scale(1.05);
        }
        
        .card-table {
            position: relative;
        }
        
        .card-table::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
            border-radius: 20px;
        }
        
        .card-table:hover::before {
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="header-container">
            <h1><i class="fas fa-clipboard-list me-2"></i>Gestión de Triajes</h1>
            <a href="index.php?accion=crear_triaje" class="btn btn-add">
                <i class="fas fa-plus-circle me-2"></i>Registrar Triaje
            </a>
            <div class="clearfix"></div>
        </div>
        
        <div class="card card-table">
            <?php if (!empty($triajes)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Paciente</th>
                            <th>F. Cardiaca</th>
                            <th>P. Arterial</th>
                            <th>F. Respiratoria</th>
                            <th>Sat. O₂</th>
                            <th>Clasificación</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($triajes as $t): ?>
                        <tr>
                            <td><?= $t['id_triaje'] ?></td>
                            <td><strong><?= htmlspecialchars($t['nombre_paciente']) ?></strong></td>
                            <td><?= $t['frecuencia_cardiaca'] ?> bpm</td>
                            <td><?= $t['presion_arterial'] ?> mmHg</td>
                            <td><?= $t['frecuencia_respiratoria'] ?> rpm</td>
                            <td><?= $t['saturacion_oxigeno'] ?>%</td>
                            <td>
                                <?php 
                                $badgeClass = '';
                                if (strpos(strtolower($t['clasificacion']), 'emergencia') !== false) {
                                    $badgeClass = 'badge-emergency';
                                } elseif (strpos(strtolower($t['clasificacion']), 'urgente') !== false) {
                                    $badgeClass = 'badge-urgent';
                                } else {
                                    $badgeClass = 'badge-normal';
                                }
                                ?>
                                <span class="badge rounded-pill <?= $badgeClass ?>"><?= $t['clasificacion'] ?></span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($t['fecha'])) ?></td>
                            <td>
                                <a href="index.php?accion=editar_triaje&id=<?= $t['id_triaje'] ?>" class="action-link" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="index.php?accion=eliminar_triaje&id=<?= $t['id_triaje'] ?>" class="action-link delete" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este triaje?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                                <a href="#" class="action-link" title="Ver observaciones" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-content="<?= htmlspecialchars($t['observaciones']) ?>">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-clipboard"></i>
                <h4>No hay triajes registrados</h4>
                <p>Comienza agregando un nuevo triaje</p>
                <a href="index.php?accion=crear_triaje" class="btn btn-primary mt-2">
                    <i class="fas fa-plus-circle me-2"></i>Crear primer triaje
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Inicializar tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl, {
                trigger: 'hover focus'
            });
        });
    </script>
</body>
</html>