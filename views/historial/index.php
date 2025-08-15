<?php include 'views/masters/Menu.php'; ?>

<div class="container-fluid mt-4">
    <div class="medical-dashboard">
        <div class="dashboard-header">
            <div class="header-content">
                <div class="header-icon">
                    <i class="fas fa-file-medical-alt"></i>
                </div>
                <div class="header-text">
                    <h2>Historial Clínico</h2>
                    <p>Sistema de gestión médica integral</p>
                </div>
            </div>
        </div>
        
        <div class="dashboard-body">
            <!-- Filtro de pacientes -->
            <div class="search-section">
                <form method="GET" action="index.php" class="search-form">
                    <input type="hidden" name="accion" value="ver_historial">
                    <div class="search-container">
                        <div class="search-input-wrapper">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" class="search-input" name="cedula" 
                                placeholder="Buscar por número de cédula del paciente"
                                value="<?= isset($_GET['cedula']) ? htmlspecialchars($_GET['cedula']) : '' ?>"
                                required>
                        </div>
                        <button type="submit" class="search-btn">
                            <i class="fas fa-search"></i>
                            <span>Buscar</span>
                        </button>
                    </div>
                </form>
                
                <?php if (isset($mensajeError)): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span><?= $mensajeError ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($historial)): ?>
                <div class="patient-header">
                    <div class="patient-info">
                        <div class="patient-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <div class="patient-details">
                            <h3><?= htmlspecialchars($historial[0]['nombre_paciente']) ?></h3>
                            <p>Historial médico completo</p>
                        </div>
                    </div>
                </div>

                <!-- Listado de historial -->
                <div class="timeline-container">
                   <?php foreach ($historial as $index => $registro): ?>
    <div class="timeline-item">
        <div class="timeline-marker">
            <div class="timeline-dot"></div>
            <div class="timeline-line"></div>
        </div>
        
        <div class="timeline-content">
            <div class="timeline-header" data-bs-toggle="collapse" 
                 data-bs-target="#collapse<?= $registro['id_historial'] ?>" 
                 aria-expanded="false">
                <div class="timeline-date">
                    <i class="fas fa-calendar-day"></i>
                    <span><?= date('d/m/Y', strtotime($registro['fecha_historial'])) ?></span>
                    <small><?= date('H:i', strtotime($registro['fecha_historial'])) ?></small>
                </div>
                <div class="timeline-preview">
                    <h4><?= substr($registro['descripcion_historial'], 0, 50) ?>...</h4>
                </div>
                <div class="timeline-actions">
                    <!-- Botón de PDF para este registro específico -->
                    <form method="POST" action="index.php?accion=generar_pdf_individual" target="_blank">
                        <input type="hidden" name="id_historial" value="<?= $registro['id_historial'] ?>">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-file-pdf"></i>
                            <span>PDF</span>
                        </button>
                    </form>
                </div>
                <div class="timeline-expand">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
                                
                                <div id="collapse<?= $registro['id_historial'] ?>" class="timeline-details collapse">
                                    <!-- Información General -->
                                    <div class="info-card general-info">
                                        <div class="info-header">
                                            <i class="fas fa-info-circle"></i>
                                            <h5>Información General</h5>
                                        </div>
                                        <div class="info-content">
                                            <p><?= nl2br(htmlspecialchars($registro['motivo_cita'])) ?></p>
                                            <?php if ($registro['fecha_cita']): ?>
                                                <div class="info-meta">
                                                    <strong>Fecha de Cita:</strong> <?= date('d/m/Y H:i', strtotime($registro['fecha_cita'])) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Triaje -->
                                    <?php if (!empty($registro['id_triaje'])): ?>
                                        <div class="info-card triaje-info">
                                            <div class="info-header">
                                                <i class="fas fa-heartbeat"></i>
                                                <h5>Signos Vitales</h5>
                                            </div>
                                            <div class="info-content">
                                                <div class="vitals-grid">
                                                    <div class="vital-item">
                                                        <div class="vital-icon">
                                                            <i class="fas fa-tachometer-alt"></i>
                                                        </div>
                                                        <div class="vital-data">
                                                            <span class="vital-label">Presión Arterial</span>
                                                            <span class="vital-value"><?= htmlspecialchars($registro['presion_arterial'] ?? 'N/A') ?></span>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="vital-item">
                                                        <div class="vital-icon">
                                                            <i class="fas fa-lungs"></i>
                                                        </div>
                                                        <div class="vital-data">
                                                            <span class="vital-label">Freq. Respiratoria</span>
                                                            <span class="vital-value"><?= htmlspecialchars($registro['frecuencia_respiratoria'] ?? 'N/A') ?> rpm</span>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="vital-item">
                                                        <div class="vital-icon">
                                                            <i class="fas fa-lungs-virus"></i>
                                                        </div>
                                                        <div class="vital-data">
                                                            <span class="vital-label">Saturación O2</span>
                                                            <span class="vital-value"><?= htmlspecialchars($registro['saturacion_oxigeno'] ?? 'N/A') ?> %</span>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="vital-item">
                                                        <div class="vital-icon">
                                                            <i class="fas fa-heartbeat"></i>
                                                        </div>
                                                        <div class="vital-data">
                                                            <span class="vital-label">Freq. Cardiaca</span>
                                                            <span class="vital-value"><?= htmlspecialchars($registro['frecuencia_cardiaca'] ?? 'N/A') ?> bpm</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <?php if (!empty($registro['observaciones_triaje'])): ?>
                                                    <div class="observations">
                                                        <h6>Observaciones</h6>
                                                        <p><?= nl2br(htmlspecialchars($registro['observaciones_triaje'])) ?></p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Diagnóstico -->
                                    <?php if (!empty($registro['id_diagnostico'])): ?>
                                        <div class="info-card diagnostico-info">
                                            <div class="info-header">
                                                <i class="fas fa-diagnoses"></i>
                                                <h5>Diagnóstico Médico</h5>
                                            </div>
                                            <div class="info-content">
                                                <div class="diagnostic-content">
                                                    <p><?= nl2br(htmlspecialchars($registro['descripcion_diagnostico'] ?? 'N/A')) ?></p>
                                                </div>
                                                <?php if (!empty($registro['observaciones_diagnostico'])): ?>
                                                    <div class="observations">
                                                        <h6>Observaciones del Diagnóstico</h6>
                                                        <p><?= nl2br(htmlspecialchars($registro['observaciones_diagnostico'])) ?></p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Tratamiento -->
                                    <?php if (!empty($registro['id_tratamiento'])): ?>
                                        <div class="info-card tratamiento-info">
                                            <div class="info-header">
                                                <i class="fas fa-prescription-bottle-alt"></i>
                                                <h5>Plan de Tratamiento</h5>
                                            </div>
                                            <div class="info-content">
                                                <div class="treatment-grid">
                                                    <div class="treatment-item">
                                                        <div class="treatment-label">
                                                            <i class="fas fa-tag"></i>
                                                            <span>Tratamiento</span>
                                                        </div>
                                                        <div class="treatment-value">
                                                            <?= htmlspecialchars($registro['nombre_tratamiento'] ?? 'No especificado') ?>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="treatment-item">
                                                        <div class="treatment-label">
                                                            <i class="fas fa-clock"></i>
                                                            <span>Duración</span>
                                                        </div>
                                                        <div class="treatment-value">
                                                            <?= htmlspecialchars($registro['duracion'] ?? 'No especificada') ?>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="treatment-item">
                                                        <div class="treatment-label">
                                                            <i class="fas fa-calendar-plus"></i>
                                                            <span>Inicio</span>
                                                        </div>
                                                        <div class="treatment-value">
                                                            <?= !empty($registro['fecha_inicio']) ? date('d/m/Y', strtotime($registro['fecha_inicio'])) : 'No especificada' ?>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="treatment-item">
                                                        <div class="treatment-label">
                                                            <i class="fas fa-calendar-minus"></i>
                                                            <span>Fin</span>
                                                        </div>
                                                        <div class="treatment-value">
                                                            <?= !empty($registro['fecha_fin']) ? date('d/m/Y', strtotime($registro['fecha_fin'])) : 'No especificada' ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="treatment-description">
                                                    <h6>Descripción del Tratamiento</h6>
                                                    <p><?= nl2br(htmlspecialchars($registro['descripcion_tratamiento'] ?? 'No especificada')) ?></p>
                                                </div>
                                                
                                                <?php if (!empty($registro['observaciones'])): ?>
                                                    <div class="observations">
                                                        <h6>Observaciones Médicas</h6>
                                                        <div class="observations-content">
                                                            <?= nl2br(htmlspecialchars($registro['observaciones'])) ?>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php elseif (isset($_GET['id_paciente'])): ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>No se encontró historial</h3>
                    <p>No hay registros médicos disponibles para este paciente.</p>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>Buscar Historial Clínico</h3>
                    <p>Ingrese el número de cédula del paciente para consultar su historial médico.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Variables CSS */
    :root {
        --primary-color: #3a7bd5;
        --primary-light: #00d2ff;
        --secondary-color: #11998e;
        --accent-color: #38ef7d;
        --success-color: #1a936f;
        --warning-color: #ff9e00;
        --error-color: #e63946;
        --info-color: #457b9d;
        --dark-color: #1d3557;
        --light-color: #f1faee;
        --border-radius: 12px;
        --shadow: 0 8px 30px rgba(0,0,0,0.12);
        --shadow-hover: 0 15px 50px rgba(0,0,0,0.15);
    }

    /* Reset y base */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        color: black;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    /* Dashboard principal */
    .medical-dashboard {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        margin: 20px;
    }

    /* Header del dashboard */
    .dashboard-header {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: white;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 4s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }

    .header-content {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .header-icon {
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        backdrop-filter: blur(10px);
    }

    .header-text h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .header-text p {
        opacity: 0.9;
        font-size: 1.1rem;
    }

    /* Cuerpo del dashboard */
    .dashboard-body {
        padding: 2rem;
    }

    /* Sección de búsqueda */
    .search-section {
        margin-bottom: 2rem;
    }

    .search-form {
        max-width: 600px;
        margin: 0 auto;
    }

    .search-container {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .search-input-wrapper {
        flex: 1;
        position: relative;
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--primary-color);
        font-size: 1.1rem;
    }

    .search-input {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid #e1e8ed;
        border-radius: var(--border-radius);
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(58, 123, 213, 0.1);
    }

    .search-btn {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: var(--border-radius);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-hover);
    }

    .error-message {
        background: #fee;
        color: var(--error-color);
        padding: 1rem;
        border-radius: var(--border-radius);
        margin-top: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Header del paciente */
    .patient-header {
        background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
        color: white;
        padding: 2rem;
        border-radius: var(--border-radius);
        margin-bottom: 2rem;
    }

    .patient-info {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .patient-avatar {
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        backdrop-filter: blur(10px);
    }

    .patient-details h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .patient-details p {
        opacity: 0.9;
        font-size: 1.1rem;
    }

    /* Timeline */
    .timeline-container {
        position: relative;
    }

    .timeline-item {
        display: flex;
        margin-bottom: 2rem;
        position: relative;
    }

    .timeline-marker {
        position: relative;
        margin-right: 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .timeline-dot {
        width: 16px;
        height: 16px;
        background: var(--primary-color);
        border-radius: 50%;
        border: 4px solid white;
        box-shadow: 0 0 0 4px var(--primary-color);
        z-index: 2;
    }

    .timeline-line {
        width: 2px;
        height: 100px;
        background: linear-gradient(to bottom, var(--primary-color), transparent);
        margin-top: 1rem;
    }

    .timeline-item:last-child .timeline-line {
        display: none;
    }

    .timeline-content {
        flex: 1;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .timeline-content:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .timeline-header {
        padding: 1.5rem;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.3s ease;
    }

    .timeline-header:hover {
        background: linear-gradient(135deg, #e9ecef, #dee2e6);
    }

    .timeline-date {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--primary-color);
        font-weight: 600;
        min-width: 150px;
    }

    .timeline-date small {
        font-size: 0.8rem;
        opacity: 0.7;
    }

    .timeline-preview {
        flex: 1;
    }

    .timeline-preview h4 {
        color: var(--dark-color);
        font-size: 1.1rem;
        font-weight: 600;
    }

    .timeline-expand {
        color: var(--primary-color);
        font-size: 1.2rem;
        transition: transform 0.3s ease;
    }

    .timeline-header[aria-expanded="true"] .timeline-expand {
        transform: rotate(180deg);
    }

    .timeline-details {
        padding: 0 1.5rem 1.5rem;
    }

    /* Cards de información */
    .info-card {
        background: white;
        border-radius: var(--border-radius);
        margin-bottom: 1.5rem;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border-left: 4px solid;
    }

    .info-card.general-info {
        border-left-color: var(--info-color);
    }

    .info-card.triaje-info {
        border-left-color: var(--accent-color);
    }

    .info-card.diagnostico-info {
        border-left-color: var(--warning-color);
    }

    .info-card.tratamiento-info {
        border-left-color: var(--success-color);
    }

    .info-header {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        border-bottom: 1px solid #e9ecef;
    }

    .info-header i {
        font-size: 1.2rem;
        opacity: 0.8;
    }

    .info-header h5 {
        margin: 0;
        font-weight: 600;
        color: var(--dark-color);
    }

    .info-content {
        padding: 1.5rem;
    }

    /* Grilla de signos vitales */
    .vitals-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .vital-item {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 1rem;
        border-radius: var(--border-radius);
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .vital-icon {
        width: 50px;
        height: 50px;
        background: var(--accent-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .vital-data {
        flex: 1;
    }

    .vital-label {
        display: block;
        font-size: 0.9rem;
        color: #666;
        margin-bottom: 0.25rem;
    }

    .vital-value {
        display: block;
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--dark-color);
    }

    /* Grilla de tratamiento */
    .treatment-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .treatment-item {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 1rem;
        border-radius: var(--border-radius);
    }

    .treatment-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        color: #666;
    }

    .treatment-value {
        font-weight: 600;
        color: var(--dark-color);
    }

    .treatment-description {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        padding: 1rem;
        border-radius: var(--border-radius);
        margin-bottom: 1rem;
    }

    .treatment-description h6 {
        margin-bottom: 0.5rem;
        color: var(--dark-color);
    }

    /* Observaciones */
    .observations {
        background: linear-gradient(135deg, #fff5f5, #fed7e2);
        padding: 1rem;
        border-radius: var(--border-radius);
        margin-top: 1rem;
    }

    .observations h6 {
        margin-bottom: 0.5rem;
        color: var(--dark-color);
    }

    .observations-content {
        background: white;
        padding: 1rem;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .diagnostic-content {
        background: linear-gradient(135deg, #fff8e1, #ffecb3);
        padding: 1rem;
        border-radius: var(--border-radius);
        margin-bottom: 1rem;
    }

    /* Estado vacío */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #666;
    }

    .empty-icon {
        font-size: 4rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
        color: var(--dark-color);
    }

    .empty-state p {
        font-size: 1.1rem;
        opacity: 0.8;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .medical-dashboard {
            margin: 10px;
        }
        
        .header-content {
            flex-direction: column;
            text-align: center;
        }
        
        .search-container {
            flex-direction: column;
        }
        
        .search-btn {
            width: 100%;
            justify-content: center;
        }
        
        .timeline-item {
            flex-direction: column;
        }
        
        .timeline-marker {
            margin-right: 0;
            margin-bottom: 1rem;
        }
        
        .timeline-line {
            display: none;
        }
        
        .vitals-grid,
        .treatment-grid {
            grid-template-columns: 1fr;
        }
    }
</style>