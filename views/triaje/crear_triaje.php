<?php include 'views/masters/Menu.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Nuevo Triaje</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #ff6b6b;
            --secondary-color: #4ecdc4;
            --accent-color: #45b7d1;
            --success-color: #96ceb4;
            --danger-color: #ff8a80;
            --dark-bg: #1a1a2e;
            --card-bg: #16213e;
            --surface-bg: #0f3460;
            --text-primary: #ffffff;
            --text-secondary: #b8c5d1;
            --border-color: #2d3748;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            color: var(--text-primary);
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 107, 107, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(78, 205, 196, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(69, 183, 209, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        .triaje-card {
            max-width: 950px;
            margin: 2rem auto;
            background: rgba(22, 33, 62, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 
                0 25px 50px -12px rgba(0, 0, 0, 0.25),
                0 0 0 1px rgba(255, 255, 255, 0.05);
            padding: 3rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .triaje-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color), var(--accent-color));
        }
        
        .triaje-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(255, 107, 107, 0.03), transparent);
            animation: rotate 20s linear infinite;
            pointer-events: none;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .form-title {
            color: var(--text-primary);
            font-weight: 700;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            font-size: 2.2rem;
            position: relative;
            z-index: 1;
        }
        
        .form-title i {
            margin-right: 15px;
            font-size: 2rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-label i {
            margin-right: 10px;
            color: var(--primary-color);
            font-size: 1.2rem;
            width: 20px;
            text-align: center;
        }
        
        .form-control, .form-select {
            background: rgba(15, 52, 96, 0.8);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            color: var(--text-primary);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 1rem;
            backdrop-filter: blur(10px);
        }
        
        .form-control:focus, .form-select:focus {
            background: rgba(15, 52, 96, 0.9);
            border-color: var(--primary-color);
            box-shadow: 
                0 0 0 4px rgba(255, 107, 107, 0.1),
                0 10px 25px -5px rgba(255, 107, 107, 0.1);
            color: var(--text-primary);
        }
        
        .form-control::placeholder {
            color: rgba(184, 197, 209, 0.6);
        }
        
        .form-select option {
            background: var(--card-bg);
            color: var(--text-primary);
        }
        
        .vital-signs-section {
            background: rgba(15, 52, 96, 0.4);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .vital-signs-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 107, 107, 0.05), rgba(78, 205, 196, 0.05));
            pointer-events: none;
        }
        
        .section-title {
            color: var(--text-primary);
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            font-size: 1.4rem;
            position: relative;
            z-index: 1;
        }
        
        .section-title i {
            margin-right: 12px;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .btn-save {
            background: linear-gradient(135deg, var(--success-color), #7fb069);
            border: none;
            border-radius: 12px;
            padding: 1rem 2.5rem;
            font-weight: 600;
            color: var(--dark-bg);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 1.1rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(150, 206, 180, 0.3);
        }
        
        .btn-save::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px -10px rgba(150, 206, 180, 0.4);
            color: var(--dark-bg);
        }
        
        .btn-save:hover::before {
            left: 100%;
        }
        
        .btn-cancel {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: var(--text-secondary);
            border-radius: 12px;
            padding: 1rem 2.5rem;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 1.1rem;
            backdrop-filter: blur(10px);
        }
        
        .btn-cancel:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.3);
            color: var(--text-primary);
            transform: translateY(-2px);
        }
        
        /* Animaciones de entrada */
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
        
        .triaje-card {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .form-control, .form-select {
            animation: fadeInUp 0.6s ease-out;
        }
        
        /* Efectos de hover en inputs */
        .form-control:hover, .form-select:hover {
            border-color: rgba(255, 107, 107, 0.3);
            transform: translateY(-1px);
        }
        
        /* Textarea personalizado */
        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .triaje-card {
                padding: 2rem 1.5rem;
                margin: 1rem;
                border-radius: 20px;
            }
            
            .form-title {
                font-size: 1.8rem;
                margin-bottom: 2rem;
            }
            
            .vital-signs-section {
                padding: 1.5rem;
            }
            
            .btn-save, .btn-cancel {
                width: 100%;
                margin-bottom: 1rem;
            }
            
            .d-flex.justify-content-between {
                flex-direction: column-reverse;
            }
        }
        
        /* Efectos adicionales */
        .row {
            position: relative;
        }
        
        .col-md-6 {
            position: relative;
        }
        
        .mb-4 {
            position: relative;
        }
        
        /* Glow effect en focus */
        .form-control:focus, .form-select:focus {
            animation: glow 2s ease-in-out infinite alternate;
        }
        
        @keyframes glow {
            from {
                box-shadow: 
                    0 0 0 4px rgba(255, 107, 107, 0.1),
                    0 10px 25px -5px rgba(255, 107, 107, 0.1);
            }
            to {
                box-shadow: 
                    0 0 0 4px rgba(255, 107, 107, 0.2),
                    0 10px 25px -5px rgba(255, 107, 107, 0.2);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="triaje-card">
            <h2 class="form-title">
                <i class="fas fa-clipboard-check"></i>Registrar Nuevo Triaje
            </h2>

            <form action="index.php?accion=guardar_triaje" method="POST">
                <!-- Información del Paciente -->
                <div class="mb-4">
                    <label for="id_paciente" class="form-label">
                        <i class="fas fa-user-injured"></i>Paciente:
                    </label>
                    <select name="id_paciente" id="id_paciente" class="form-select" required>
                        <option value="">-- Seleccione un paciente --</option>
                        <?php foreach ($pacientes as $p): ?>
                            <option value="<?= $p['id_usuario'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Signos Vitales -->
                <div class="vital-signs-section">
                    <h5 class="section-title">
                        <i class="fas fa-heartbeat"></i>Signos Vitales
                    </h5>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="frecuencia_cardiaca" class="form-label">
                                <i class="fas fa-heart"></i>Frecuencia Cardíaca (lpm):
                            </label>
                            <input type="number" name="frecuencia_cardiaca" id="frecuencia_cardiaca" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="presion_arterial" class="form-label">
                                <i class="fas fa-tachometer-alt"></i>Presión Arterial (ej. 120/80):
                            </label>
                            <input type="text" name="presion_arterial" id="presion_arterial" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="frecuencia_respiratoria" class="form-label">
                                <i class="fas fa-lungs"></i>Frecuencia Respiratoria (rpm):
                            </label>
                            <input type="number" name="frecuencia_respiratoria" id="frecuencia_respiratoria" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="saturacion_oxigeno" class="form-label">
                                <i class="fas fa-procedures"></i>Saturación de Oxígeno (%):
                            </label>
                            <input type="number" name="saturacion_oxigeno" id="saturacion_oxigeno" class="form-control" required>
                        </div>
                    </div>
                </div>

                <!-- Clasificación y Observaciones -->
                <div class="mb-4">
                    <label for="clasificacion" class="form-label">
                        <i class="fas fa-exclamation-triangle"></i>Clasificación:
                    </label>
                    <select name="clasificacion" id="clasificacion" class="form-select" required>
                        <option value="">-- Seleccione --</option>
                        <option value="Emergente">Emergente</option>
                        <option value="Urgente">Urgente</option>
                        <option value="No Urgente">No Urgente</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="observaciones" class="form-label">
                        <i class="fas fa-notes-medical"></i>Observaciones:
                    </label>
                    <textarea name="observaciones" id="observaciones" rows="4" class="form-control" required></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php?accion=triaje" class="btn btn-cancel">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-save">
                        <i class="fas fa-save"></i> Guardar Triaje
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>