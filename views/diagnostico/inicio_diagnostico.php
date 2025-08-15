<?php include 'views/masters/Menu.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnóstico Médico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #f093fb;
            --success-color: #4ecdc4;
            --danger-color: #ff6b6b;
            --warning-color: #feca57;
            --dark-color: #2c3e50;
            --light-bg: #f8f9fa;
            --card-shadow: 0 20px 40px rgba(0,0,0,0.1);
            --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-accent: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-success: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
        }
        
        * {
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        
        .diagnostico-container {
            margin-top: 100px;
            max-width: 1000px;
            padding: 0 20px;
        }
        
        .diagnostico-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--card-shadow);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .diagnostico-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.15);
        }
        
        .card-header {
            background: var(--gradient-primary);
            padding: 2rem;
            border-bottom: none;
            position: relative;
            overflow: hidden;
        }
        
        .card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/><circle cx="10" cy="50" r="0.5" fill="rgba(255,255,255,0.1)"/><circle cx="90" cy="30" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .card-header h3 {
            font-weight: 700;
            font-size: 1.75rem;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1;
        }
        
        .card-header h3 i {
            background: rgba(255,255,255,0.2);
            padding: 12px;
            border-radius: 50%;
            font-size: 1.2rem;
        }
        
        .card-body {
            padding: 2.5rem;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 12px;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-control {
            border-radius: 16px;
            padding: 18px 24px;
            border: 2px solid rgba(102, 126, 234, 0.1);
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 1rem;
            resize: none;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
            background: white;
            outline: none;
        }
        
        .form-control::placeholder {
            color: rgba(44, 62, 80, 0.5);
            font-style: italic;
        }
        
        textarea.form-control {
            min-height: 140px;
            line-height: 1.6;
        }
        
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            padding: 14px 28px;
            border-radius: 50px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .btn-action::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-action:hover::before {
            left: 100%;
        }
        
        .btn-save {
            background: var(--gradient-success);
            color: white;
            box-shadow: 0 8px 25px rgba(78, 205, 196, 0.4);
        }
        
        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(78, 205, 196, 0.5);
            color: white;
        }
        
        .btn-edit {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-edit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
            color: white;
        }
        
        .btn-delete {
            background: var(--gradient-accent);
            color: white;
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
        }
        
        .btn-delete:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(255, 107, 107, 0.5);
            color: white;
        }
        
        .btn-update {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
            color: white;
        }
        
        .edit-form-container {
            background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(248,249,250,0.9) 100%);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 2.5rem;
            margin-top: 2rem;
            border: 1px solid rgba(255,255,255,0.3);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }
        
        .edit-form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }
        
        .edit-form-container h4 {
            color: var(--dark-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        
        .table-custom {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            background: white;
            border: none;
        }
        
        .table-custom thead {
            background: var(--gradient-primary);
        }
        
        .table-custom th {
            font-weight: 700;
            padding: 20px;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
            border: none;
        }
        
        .table-custom td {
            vertical-align: middle;
            padding: 20px;
            border: none;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            color: var(--dark-color);
            font-weight: 500;
        }
        
        .table-custom tbody tr {
            transition: all 0.3s ease;
        }
        
        .table-custom tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
            transform: scale(1.01);
        }
        
        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .floating-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            animation: float 6s ease-in-out infinite;
        }
        
        .floating-circle:nth-child(1) {
            width: 60px;
            height: 60px;
            top: 20%;
            left: 10%;
            animation-delay: -1s;
        }
        
        .floating-circle:nth-child(2) {
            width: 40px;
            height: 40px;
            top: 60%;
            right: 15%;
            animation-delay: -3s;
        }
        
        .floating-circle:nth-child(3) {
            width: 80px;
            height: 80px;
            bottom: 20%;
            left: 20%;
            animation-delay: -2s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        
        @media (max-width: 768px) {
            .diagnostico-container {
                margin-top: 80px;
                padding: 0 10px;
            }
            
            .card-header {
                padding: 1.5rem;
            }
            
            .card-header h3 {
                font-size: 1.5rem;
            }
            
            .card-body {
                padding: 1.5rem;
            }
            
            .edit-form-container {
                padding: 1.5rem;
            }
            
            .btn-action {
                width: 100%;
                justify-content: center;
                margin-bottom: 10px;
                padding: 16px 24px;
            }
            
            .table-responsive {
                border-radius: 16px;
                margin: 0 -10px;
            }
            
            .table-custom th,
            .table-custom td {
                padding: 15px 10px;
                font-size: 0.9rem;
            }
        }
        
        .fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="floating-elements">
        <div class="floating-circle"></div>
        <div class="floating-circle"></div>
        <div class="floating-circle"></div>
    </div>
    
    <div class="container diagnostico-container">
        <div class="card diagnostico-card fade-in">
            <div class="card-header">
                <h3><i class="fas fa-stethoscope"></i> Diagnóstico Médico</h3>
            </div>
            <div class="card-body">
                <?php if (!$diagnostico): ?>
                    <form method="POST" action="index.php?accion=guardar_diagnostico">
                        <input type="hidden" name="id_cita" value="<?= htmlspecialchars($_GET['id']) ?>">

                        <div class="mb-4">
                            <label class="form-label">Descripción del Diagnóstico:</label>
                            <textarea name="descripcion" class="form-control" rows="4" required placeholder="Describa los síntomas, hallazgos y diagnóstico..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Receta Médica:</label>
                            <textarea name="receta" class="form-control" rows="4" required placeholder="Indique medicamentos, dosis y recomendaciones..."></textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn-action btn-save">
                                <i class="fas fa-save"></i> Guardar Diagnóstico
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="table-responsive mb-4">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Descripción</th>
                                    <th>Receta</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?= htmlspecialchars($diagnostico['descripcion']) ?></td>
                                    <td><?= htmlspecialchars($diagnostico['receta']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($diagnostico['fecha'])) ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button class="btn-action btn-edit" onclick="document.getElementById('form-editar').style.display='block'; window.scrollTo({top: document.getElementById('form-editar').offsetTop - 20, behavior: 'smooth'});">
                                                <i class="fas fa-edit"></i> Editar
                                            </button>
                                            <a href="index.php?accion=eliminar_diagnostico&id=<?= $diagnostico['id_diagnostico'] ?>&id_cita=<?= $diagnostico['id_cita'] ?>" class="btn-action btn-delete" onclick="return confirm('¿Está seguro que desea eliminar este diagnóstico? Esta acción no se puede deshacer.')">
                                                <i class="fas fa-trash-alt"></i> Eliminar
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="form-editar" class="edit-form-container" style="display:none;">
                        <h4 class="mb-4"><i class="fas fa-edit me-2"></i>Editar Diagnóstico</h4>
                        <form method="POST" action="index.php?accion=actualizar_diagnostico">
                            <input type="hidden" name="id_diagnostico" value="<?= $diagnostico['id_diagnostico'] ?>">
                            <input type="hidden" name="id_cita" value="<?= $diagnostico['id_cita'] ?>">

                            <div class="mb-4">
                                <label class="form-label">Descripción del Diagnóstico:</label>
                                <textarea name="descripcion" class="form-control" rows="4" required><?= htmlspecialchars($diagnostico['descripcion']) ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Receta Médica:</label>
                                <textarea name="receta" class="form-control" rows="4" required><?= htmlspecialchars($diagnostico['receta']) ?></textarea>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn-action btn-edit" onclick="document.getElementById('form-editar').style.display='none'">
                                    <i class="fas fa-times"></i> Cancelar
                                </button>
                                <button type="submit" class="btn-action btn-update">
                                    <i class="fas fa-save"></i> Actualizar
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validación del formulario
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const descripcion = this.querySelector('textarea[name="descripcion"]').value.trim();
                const receta = this.querySelector('textarea[name="receta"]').value.trim();
                
                if (descripcion === '' || receta === '') {
                    e.preventDefault();
                    alert('Por favor complete todos los campos requeridos');
                } else if (descripcion.length < 10 || receta.length < 10) {
                    e.preventDefault();
                    alert('Los campos deben contener al menos 10 caracteres');
                }
            });
        });
    </script>
</body>
</html>