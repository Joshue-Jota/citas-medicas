<?php include 'views/masters/Menu.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Triaje</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color:rgb(67, 238, 215);
            --secondary-color:rgb(8, 210, 224);
            --accent-color: #4cc9f0;
            --danger-color: #e63946;
            --success-color: #2a9d8f;
            --warning-color: #f4a261;
            --light-bg: #f8f9fa;
        }
        
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .form-container {
            max-width: 900px;
            margin: 2rem auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            border-top: 4px solid var(--primary-color);
        }
        
        .form-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #eee;
            display: flex;
            align-items: center;
        }
        
        .form-title i {
            margin-right: 10px;
            font-size: 1.5rem;
        }
        
        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.15);
        }
        
        textarea.form-control {
            min-height: 120px;
        }
        
        .btn-submit {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            color: white;
            transition: all 0.3s;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
        }
        
        .btn-cancel {
            background: white;
            border: 1px solid #dc3545;
            color: #dc3545;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-cancel:hover {
            background: #dc3545;
            color: white;
        }
        
        .vital-signs-card {
            background: var(--light-bg);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary-color);
        }
        
        .vital-signs-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }
        
        .vital-signs-title i {
            margin-right: 8px;
            color: var(--secondary-color);
        }
        
        @media (max-width: 768px) {
            .form-container {
                padding: 1.5rem;
                margin: 1rem;
            }
            
            .row {
                flex-direction: column;
            }
            
            .col {
                width: 100%;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2 class="form-title">
                <i class="fas fa-edit"></i>Editar Triaje Médico
            </h2>

            <form action="index.php?accion=actualizar_triaje" method="POST">
                <input type="hidden" name="id_triaje" value="<?= htmlspecialchars($triaje['id_triaje']) ?>">

                <!-- Información del Paciente -->
                <div class="mb-4">
                    <label for="id_paciente" class="form-label">Paciente:</label>
                    <select name="id_paciente" id="id_paciente" class="form-select" required>
                        <option value="">-- Seleccione un paciente --</option>
                        <?php foreach ($pacientes as $p): ?>
                            <option value="<?= $p['id_usuario'] ?>" <?= $p['id_usuario'] == $triaje['id_paciente'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Signos Vitales -->
                <div class="vital-signs-card">
                    <h5 class="vital-signs-title">
                        <i class="fas fa-heartbeat"></i>Signos Vitales
                    </h5>
                    
                    <div class="row mb-3">
                        <div class="col">
                            <label for="frecuencia_cardiaca" class="form-label">
                                <i class="fas fa-heart me-2"></i>Frecuencia Cardíaca (lpm):
                            </label>
                            <input type="number" name="frecuencia_cardiaca" id="frecuencia_cardiaca" class="form-control"
                                   value="<?= htmlspecialchars($triaje['frecuencia_cardiaca']) ?>" required>
                        </div>
                        <div class="col">
                            <label for="presion_arterial" class="form-label">
                                <i class="fas fa-tachometer-alt me-2"></i>Presión Arterial:
                            </label>
                            <input type="text" name="presion_arterial" id="presion_arterial" class="form-control"
                                   value="<?= htmlspecialchars($triaje['presion_arterial']) ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <label for="frecuencia_respiratoria" class="form-label">
                                <i class="fas fa-lungs me-2"></i>Frecuencia Respiratoria (rpm):
                            </label>
                            <input type="number" name="frecuencia_respiratoria" id="frecuencia_respiratoria" class="form-control"
                                   value="<?= htmlspecialchars($triaje['frecuencia_respiratoria']) ?>" required>
                        </div>
                        <div class="col">
                            <label for="saturacion_oxigeno" class="form-label">
                                <i class="fas fa-procedures me-2"></i>Saturación de Oxígeno (%):
                            </label>
                            <input type="number" name="saturacion_oxigeno" id="saturacion_oxigeno" class="form-control"
                                   value="<?= htmlspecialchars($triaje['saturacion_oxigeno']) ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Clasificación y Observaciones -->
                <div class="mb-4">
                    <label for="clasificacion" class="form-label">Clasificación:</label>
                    <select name="clasificacion" id="clasificacion" class="form-select" required>
                        <option value="">-- Seleccione --</option>
                        <option value="Emergente" <?= $triaje['clasificacion'] == 'Emergente' ? 'selected' : '' ?>>Emergente</option>
                        <option value="Urgente" <?= $triaje['clasificacion'] == 'Urgente' ? 'selected' : '' ?>>Urgente</option>
                        <option value="No Urgente" <?= $triaje['clasificacion'] == 'No Urgente' ? 'selected' : '' ?>>No Urgente</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="observaciones" class="form-label">Observaciones:</label>
                    <textarea name="observaciones" id="observaciones" rows="4" class="form-control" required><?= htmlspecialchars($triaje['observaciones']) ?></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php?accion=triaje" class="btn btn-cancel">
                        <i class="fas fa-times me-2"></i>Cancelar
                    </a>
                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-save me-2"></i>Actualizar Triaje
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>