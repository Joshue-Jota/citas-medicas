<?php include 'views/masters/Menu.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Médica | Sistema de Gestión</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #f8961e;
            --info: #4895ef;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --white: #ffffff;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
            --calendar-bg: #ffffff;
            --today-bg: #fff8e1;
            --event-bg: #e3f2fd;
            --event-hover: #bbdefb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            color: var(--primary);
            text-align: center;
            margin: 20px 0 30px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        /* Controles de vista */
        .view-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .calendar-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        /* Botones */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            border: none;
            text-decoration: none;
            gap: 8px;
        }

        .btn i {
            font-size: 16px;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background-color: var(--gray);
            color: var(--white);
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-outline-primary {
            background-color: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline-primary:hover {
            background-color: rgba(67, 97, 238, 0.1);
        }

        .btn-success {
            background-color: var(--success);
            color: var(--white);
        }

        .btn-success:hover {
            background-color: #3ab7d8;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: var(--danger);
            color: var(--white);
        }

        .btn-danger:hover {
            background-color: #e1176e;
            transform: translateY(-2px);
        }

        .btn-warning {
            background-color: var(--warning);
            color: var(--dark);
        }

        .btn-warning:hover {
            background-color: #e68a19;
            color: var(--white);
        }

        /* Calendario */
        #calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 12px;
            max-width: 1200px;
            margin: 0 auto;
        }

        #weekView, #dayView {
            display: none;
            max-width: 1200px;
            margin: 0 auto;
        }

        .day-name {
            font-weight: 600;
            text-align: center;
            color: var(--primary);
            padding: 10px;
            background-color: rgba(67, 97, 238, 0.1);
            border-radius: var(--border-radius);
        }

        .day {
            background-color: var(--calendar-bg);
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: var(--border-radius);
            padding: 12px;
            min-height: 120px;
            transition: var(--transition);
            box-shadow: var(--box-shadow);
            display: flex;
            flex-direction: column;
        }

        .day:hover {
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .day-header {
            font-weight: 600;
            margin-bottom: 8px;
            text-align: right;
        }

        .day.today .day-header {
            color: var(--primary);
            font-weight: 700;
        }

        .day.today {
            background-color: var(--today-bg);
            border: 2px solid var(--warning);
        }

        .day-events {
            flex-grow: 1;
            overflow-y: auto;
            margin-top: 5px;
        }

        .event {
            font-size: 0.8rem;
            margin-bottom: 5px;
            padding: 6px 8px;
            border-radius: 4px;
            background-color: var(--event-bg);
            cursor: pointer;
            transition: var(--transition);
            border-left: 3px solid var(--primary);
        }

        .event:hover {
            background-color: var(--event-hover);
        }

        .event-time {
            font-weight: 500;
            color: var(--primary);
        }

        .event-patient {
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Vista Semanal */
        .week-day {
            margin-bottom: 20px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: var(--border-radius);
            padding: 15px;
            background-color: var(--white);
            box-shadow: var(--box-shadow);
        }

        .week-day-header {
            font-weight: 600;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            color: var(--primary);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .week-day-date {
            font-size: 0.9em;
            color: var(--gray);
        }

        /* Vista Diaria */
        .day-view-container {
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: var(--border-radius);
            padding: 20px;
            background-color: var(--white);
            box-shadow: var(--box-shadow);
        }

        .day-view-header {
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--primary);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .day-view-events {
            min-height: 300px;
        }

        .time-slot {
            margin-bottom: 15px;
            padding: 12px;
            border-radius: var(--border-radius);
            background-color: var(--light);
            border-left: 4px solid var(--primary);
            transition: var(--transition);
        }

        .time-slot:hover {
            background-color: #e9ecef;
        }

        .time-slot-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .time-slot-time {
            font-weight: 600;
            color: var(--primary);
        }

        .time-slot-doctor {
            font-size: 0.9em;
            color: var(--gray);
        }

        .time-slot-details {
            margin-top: 8px;
        }

        .time-slot-details p {
            margin-bottom: 5px;
        }

        .time-slot-label {
            font-weight: 500;
            color: var(--dark);
        }

        /* Formularios y controles */
        .form-control, .form-select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: var(--border-radius);
            background-color: var(--white);
            transition: var(--transition);
            font-family: 'Poppins', sans-serif;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
        }

        select[multiple].form-select {
            height: auto;
            background-image: none;
            padding: 10px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-text {
            font-size: 0.85em;
            color: var(--gray);
            margin-top: -10px;
            margin-bottom: 15px;
        }

        .form-section {
            margin-bottom: 25px;
            padding: 20px;
            background-color: var(--light);
            border-radius: var(--border-radius);
        }

        .section-title {
            color: var(--primary);
            margin-bottom: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Modales */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(3px);
        }

        .modal-content {
            background-color: var(--white);
            margin: 5% auto;
            padding: 30px;
            border-radius: var(--border-radius);
            width: 90%;
            max-width: 700px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            animation: modalFadeIn 0.3s;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .modal-title {
            font-weight: 600;
            color: var(--primary);
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .close {
            color: var(--gray);
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition);
        }

        .close:hover {
            color: var(--dark);
            transform: rotate(90deg);
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }

        /* Sección médico */
        .seccion-medico {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }

        .bloque-especialidad {
            background: rgba(248, 150, 30, 0.05);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
            border: 1px dashed rgba(248, 150, 30, 0.3);
        }

        .bloque-especialidad h4 {
            color: var(--warning);
            margin-bottom: 15px;
            font-size: 1rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            #calendar {
                grid-template-columns: repeat(5, 1fr);
            }
            
            .day-name:nth-child(6), .day-name:nth-child(7),
            .day:nth-child(6), .day:nth-child(7) {
                display: none;
            }
        }

        @media (max-width: 768px) {
            #calendar {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .day-name:nth-child(4), .day-name:nth-child(5),
            .day:nth-child(4), .day:nth-child(5) {
                display: none;
            }
            
            .view-controls, .calendar-controls {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
            
            .modal-content {
                width: 95%;
                margin: 10% auto;
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            #calendar {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .day-name:nth-child(3), .day:nth-child(3) {
                display: none;
            }
        }

        /* Notificaciones */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: var(--border-radius);
            color: white;
            font-weight: 500;
            box-shadow: var(--box-shadow);
            z-index: 2000;
            animation: slideIn 0.3s, fadeOut 0.5s 2.5s forwards;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notification-success {
            background-color: var(--success);
        }

        .notification-error {
            background-color: var(--danger);
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }







        /* Estilos para los filtros */
.filter-section {
    background-color: #f8f9fa;
    border-radius: var(--border-radius);
    padding: 15px;
    margin-bottom: 20px;
    box-shadow: var(--box-shadow);
}

.filter-section .form-label {
    font-size: 0.85rem;
    margin-bottom: 5px;
    color: var(--gray);
}

.filter-section .form-control,
.filter-section .form-select {
    font-size: 0.9rem;
    padding: 8px 12px;
}

/* Estilo para días con citas filtradas */
.day.filtered {
    opacity: 0.6;
}

.day.filtered .event {
    background-color: #e9ecef;
    border-left-color: var(--gray);
}

/* Estilo para días con citas que coinciden con filtros */
.day.has-filtered-events {
    background-color: #e8f4fd;
    border-color: var(--info);
}
    </style>
</head>

<body>
    <div class="container">
        <h1><i class="fas fa-calendar-alt"></i> Agenda Médica</h1>

        <div class="view-controls">
            <button class="btn btn-primary" id="monthViewBtn">
                <i class="fas fa-calendar"></i> Vista Mensual
            </button>
            <button class="btn btn-secondary" id="weekViewBtn">
                <i class="fas fa-calendar-week"></i> Vista Semanal
            </button>
            <button class="btn btn-secondary" id="dayViewBtn">
                <i class="fas fa-calendar-day"></i> Vista Diaria
            </button>
        </div>
        <!-- Agrega esto después de <div class="calendar-controls"> -->
<div class="form-section">
    <h4 class="section-title"><i class="fas fa-filter"></i> Filtros de Citas</h4>
    <div class="row">
        <!-- Cédula -->
        <div class="col-md-3 mb-3">
            <label for="filterCedula" class="form-label">
                <i class="fas fa-id-card"></i> Cédula del Paciente
            </label>
            <input type="text" id="filterCedula" class="form-control" placeholder="Buscar por cédula">
        </div>
        
        <!-- Rango de fechas -->
        <div class="col-md-2 mb-3">
            <label for="filterFechaInicio" class="form-label">
                <i class="fas fa-calendar"></i> Desde
            </label>
            <input type="date" id="filterFechaInicio" class="form-control">
        </div>
        
        <div class="col-md-2 mb-3">
            <label for="filterFechaFin" class="form-label">
                <i class="fas fa-calendar"></i> Hasta
            </label>
            <input type="date" id="filterFechaFin" class="form-control">
        </div>
        
        <!-- Especialidad -->
        <div class="col-md-2 mb-3">
            <label for="filterEspecialidad" class="form-label">
                <i class="fas fa-stethoscope"></i> Especialidad
            </label>
            <select id="filterEspecialidad" class="form-control">
                <option value="">Todas</option>
                <?php foreach ($especialidades as $especialidad): ?>
                    <option value="<?= $especialidad['id_especialidad'] ?>">
                        <?= htmlspecialchars($especialidad['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <!-- Doctor -->
        <div class="col-md-3 mb-3">
            <label for="filterDoctor" class="form-label">
                <i class="fas fa-user-md"></i> Médico
            </label>
            <select id="filterDoctor" class="form-control">
                <option value="">Todos</option>
                <?php foreach ($medicos as $medico): ?>
                    <option value="<?= $medico['id_usuario'] ?>">
                        <?= htmlspecialchars($medico['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    
    <div class="text-right">
        <button id="btnAplicarFiltros" class="btn btn-primary">
            <i class="fas fa-filter"></i> Aplicar Filtros
        </button>
        <button id="btnLimpiarFiltros" class="btn btn-secondary">
            <i class="fas fa-broom"></i> Limpiar
        </button>
    </div>
</div>

        <div class="calendar-controls">
            <select id="monthSelect" class="form-select"></select>
            <select id="yearSelect" class="form-select"></select>
            <input type="week" id="weekSelect" class="form-select" style="display: none;">
            <input type="date" id="daySelect" class="form-select" style="display: none;">
        </div>

        <div id="calendar"></div>
        <div id="weekView"></div>
        <div id="dayView"></div>

        <!-- Modal para detalles de cita -->
        <div id="eventModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title"><i class="fas fa-calendar-check"></i> Detalles de la Cita</h3>
                    <span class="close">&times;</span>
                </div>
                <div id="eventDetails"></div>
                <div class="modal-footer">
                    <button class="btn btn-primary" id="editAppointmentBtn">
                        <i class="fas fa-edit"></i> Editar
                    </button>
                    <button class="btn btn-secondary" id="closeModalBtn">
                        <i class="fas fa-times"></i> Cerrar
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal para agregar/editar cita -->
        <div id="appointmentModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="appointmentModalLabel">
                        <i class="fas fa-calendar-plus"></i> Agregar/Editar Cita Médica
                    </h3>
                    <span class="close">&times;</span>
                </div>
                <form id="appointmentForm" method="POST" action="index.php?accion=crearcita">
                    <input type="hidden" id="appointmentDate">
                    <input type="hidden" id="isEditMode" value="false">
                    <input type="hidden" id="appointmentId" name="id_cita">

                    <div class="form-section">
                        <div class="row">
                            <!-- Modificación para que el paciente se busque por cédula -->
                            <div class="col-md-6 mb-3">
                                <label for="patientSearch" class="form-label">
                                    <i class="fas fa-user"></i> Buscar Paciente por Cédula*
                                </label>
                                <div class="input-group">
                                    <input type="text" id="patientSearch" class="form-control" placeholder="Ingrese la cédula del paciente">
                                    <button class="btn btn-outline-secondary" type="button" id="searchPatientBtn">
                                        <i class="fas fa-search"></i> Buscar
                                    </button>
                                </div>
                                <input type="hidden" id="id_paciente" name="id_paciente">
                                <div id="patientSearchResults" class="mt-2"></div> <!-- Cambiado a patientSearchResults -->
                                <label id="patientNameLabel" class="form-label text-success mt-2" style="display: none;"></label>
                            </div>
                            

                            <!-- Especialidad -->
                            <div class="col-md-6 mb-3">
                                <label for="especialidadSelect" class="form-label">
                                    <i class="fas fa-stethoscope"></i> Especialidad*
                                </label>
                                <select id="especialidadSelect" class="form-control" required>
                                    <option value="">Seleccione una especialidad</option>
                                    <?php foreach ($especialidades as $especialidad): ?>
                                        <option value="<?= $especialidad['id_especialidad'] ?>">
                                            <?= htmlspecialchars($especialidad['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- Médico -->
                            <div class="col-md-6 mb-3">
                                <label for="doctorSelect" class="form-label">
                                    <i class="fas fa-user-md"></i> Médico*
                                </label>
                                <select id="doctorSelect" name="id_medico" class="form-control" required disabled>
                                    <option value="">Primero seleccione una especialidad</option>
                                </select>
                            </div>
                            
                            <!-- Fecha -->
                            <div class="col-md-6 mb-3">
                                <label for="appointmentDateInput" class="form-label">
                                    <i class="fas fa-calendar-day"></i> Fecha*
                                </label>
                                <input type="date" id="appointmentDateInput" name="fecha" class="form-control" required min="<?= date('Y-m-d') ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- Hora -->
                            <div class="col-md-6 mb-3">
                                <label for="appointmentTime" class="form-label">
                                    <i class="fas fa-clock"></i> Hora*
                                </label>
                                <select id="appointmentTime" name="hora" class="form-control" required disabled>
                                    <option value="">Seleccione médico y fecha primero</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="appointmentReason" name="motivo" class="form-label">
                                <i class="fas fa-comment-medical"></i> Motivo de la consulta*
                            </label>
                            <textarea class="form-control" name="motivo" id="appointmentReason" rows="3" required></textarea>
                        </div>
                        
                        
                        <div class="mb-3">
                            <label for="appointmentStatus" class="form-label">
                                <i class="fas fa-info-circle"></i> Estado
                            </label>
                            <select class="form-control" name="estado" id="appointmentStatus" required>
                                <option value="Programada" selected>Programada</option>
                                <?php 
                                // Solo mostrar otras opciones si el usuario tiene permiso para editarlas
                                if(in_array($_SESSION['id_perfil'], [1, 7, 9])): ?>
                                    <option value="En proceso">En proceso</option>
                                    <option value="Cancelada">Cancelada</option>
                                    <option value="Completada">Completada</option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                </form>
                <div class="modal-footer">
                    <button class="btn btn-danger" id="deleteAppointmentBtn" style="display: none;">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                    <button class="btn btn-secondary" id="cancelAppointmentBtn">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button class="btn btn-success" type="submit" id="saveAppointmentBtn">
                        <i class="fas fa-save"></i> Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
<!-- Modal para crear nuevo paciente -->
    <div id="createPatientModal" class="modal fade" tabindex="-1" aria-labelledby="createPatientModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createPatientModalLabel">
                        <i class="fas fa-user-plus"></i> Crear Nuevo Paciente
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="createPatientForm">
                        <div class="mb-3">
                            <label for="newPatientCedula" class="form-label">Cédula*</label>
                            <input type="text" class="form-control" id="newPatientCedula" required readonly>
                        </div>
                        <div class="mb-3">
                            <label for="newPatientName" class="form-label">Nombre Completo*</label>
                            <input type="text" class="form-control" id="newPatientName" required>
                        </div>
                        <div class="mb-3">
                            <label for="newPatientPhone" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="newPatientPhone">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button type="button" class="btn btn-primary" id="savePatientBtn">
                        <i class="fas fa-save"></i> Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function () {
    const especialidadSelect = document.getElementById('especialidadSelect');
    const doctorSelect = document.getElementById('doctorSelect');
    const fechaInput = document.getElementById('appointmentDateInput');
    const horaSelect = document.getElementById('appointmentTime');
     document.getElementById("deleteAppointmentBtn").addEventListener("click", deleteAppointment);

    // Bloquear fechas pasadas
    fechaInput.min = new Date().toISOString().split('T')[0];

    // Cargar médicos al seleccionar especialidad
    especialidadSelect.addEventListener('change', function () {
        const especialidadId = this.value;

        doctorSelect.innerHTML = '<option value="">Cargando médicos...</option>';
        doctorSelect.disabled = true;

        if (!especialidadId) {
            doctorSelect.innerHTML = '<option value="">Seleccione una especialidad</option>';
            return;
        }

        fetch(`index.php?accion=getMedicosJson&id_especialidad=${especialidadId}`)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.medicos.length) {
                    doctorSelect.innerHTML = '<option value="">Seleccione un médico</option>';
                    data.medicos.forEach(medico => {
                        const option = document.createElement('option');
                        option.value = medico.id_usuario;
                        option.textContent = medico.nombre;
                        doctorSelect.appendChild(option);
                    });
                    doctorSelect.disabled = false;
                } else {
                    doctorSelect.innerHTML = '<option value="">No hay médicos disponibles</option>';
                }
            })
            .catch(() => {
                doctorSelect.innerHTML = '<option value="">Error al cargar médicos</option>';
            });
    });

    // Cargar horarios disponibles al seleccionar doctor y fecha
    function cargarHorarios() {
        const idMedico = doctorSelect.value;
        const fecha = fechaInput.value;

        if (!idMedico || !fecha) {
            horaSelect.innerHTML = '<option value="">Seleccione médico y fecha</option>';
            horaSelect.disabled = true;
            return;
        }

        // Validar que la fecha no sea en el pasado
        const hoy = new Date().toISOString().split('T')[0];
        if (fecha < hoy) {
            horaSelect.innerHTML = '<option value="">Fecha inválida</option>';
            horaSelect.disabled = true;
            return;
        }

        horaSelect.innerHTML = '<option value="">Cargando horarios...</option>';
        horaSelect.disabled = true;

        fetch(`index.php?accion=getHorariosJson&id_medico=${idMedico}&fecha=${fecha}`)
            .then(res => res.json())
            .then(data => {
                if (data.success && data.horarios.length) {
                    horaSelect.innerHTML = '<option value="">Seleccione un horario</option>';
                    data.horarios.forEach(hora => {
                        const option = document.createElement('option');
                        option.value = hora;
                        option.textContent = hora;
                        horaSelect.appendChild(option);
                    });
                    horaSelect.disabled = false;
                } else {
                    horaSelect.innerHTML = `<option value="">${data.message || 'No hay horarios disponibles'}</option>`;
                }
            })
            .catch(() => {
                horaSelect.innerHTML = '<option value="">Error al cargar horarios</option>';
            });
    }

    doctorSelect.addEventListener('change', cargarHorarios);
    fechaInput.addEventListener('change', cargarHorarios);
});


                    document.addEventListener('DOMContentLoaded', function() {
    // Cargar médicos cuando se selecciona especialidad
    document.getElementById('especialidadSelect').addEventListener('change', function() {
        const especialidadId = this.value;
        const doctorSelect = document.getElementById('doctorSelect');
        
        if (!especialidadId) {
            doctorSelect.innerHTML = '<option value="">Primero seleccione una especialidad</option>';
            doctorSelect.disabled = true;
            return;
        }
        
        doctorSelect.innerHTML = '<option value="">Cargando médicos...</option>';
        
        fetch(`index.php?accion=getMedicosJson&id_especialidad=${especialidadId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.medicos.length) {
                    doctorSelect.innerHTML = '<option value="">Seleccione un médico</option>';
                    data.medicos.forEach(medico => {
                        const option = document.createElement('option');
                        option.value = medico.id_usuario;
                        option.textContent = medico.nombre;
                        doctorSelect.appendChild(option);
                    });
                    doctorSelect.disabled = false;
                } else {
                    doctorSelect.innerHTML = '<option value="">No hay médicos disponibles</option>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                doctorSelect.innerHTML = '<option value="">Error al cargar médicos</option>';
            });
    });
    
 
    
   // Configura estos listeners después de que el DOM esté cargado
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('doctorSelect').addEventListener('change', cargarHorarios);
    document.getElementById('appointmentDateInput').addEventListener('change', cargarHorarios);
});
    
    // Validar que la fecha no sea en el pasado
    document.getElementById('appointmentDateInput').min = new Date().toISOString().split('T')[0];
});


       // Función para cargar médicos
document.getElementById('especialidadSelect').addEventListener('change', function() {
    const especialidadId = this.value;
    const doctorSelect = document.getElementById('doctorSelect');
    
    if (!especialidadId) {
        doctorSelect.innerHTML = '<option value="">Seleccione una especialidad</option>';
        doctorSelect.disabled = true;
        return;
    }
    
    doctorSelect.innerHTML = '<option value="">Cargando médicos...</option>';
    doctorSelect.disabled = true;
    
    fetch(`index.php?accion=getMedicosJson&id_especialidad=${encodeURIComponent(especialidadId)}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return response.json();
        })
        .then(data => {
            if (!data || typeof data.success === 'undefined') {
                throw new Error('Respuesta inválida del servidor');
            }
            
            if (data.success) {
                doctorSelect.innerHTML = '<option value="">Seleccione un médico</option>';
                if (data.medicos && data.medicos.length) {
                    data.medicos.forEach(medico => {
                        const option = document.createElement('option');
                        option.value = medico.id_usuario;
                        option.textContent = medico.nombre;
                        doctorSelect.appendChild(option);
                    });
                }
                doctorSelect.disabled = false;
            } else {
                doctorSelect.innerHTML = `<option value="">${data.message || 'No hay médicos disponibles'}</option>`;
                console.error('Error del servidor:', data.message);
            }
        })
        .catch(error => {
            console.error('Error al cargar médicos:', error);
            doctorSelect.innerHTML = '<option value="">Error al cargar médicos</option>';
        });
});



// Manejar cambio de médico o fecha
function actualizarHorariosDisponibles() {
    const idMedico = document.getElementById('doctorSelect').value;
    const fecha = document.getElementById('appointmentDateInput').value;
    const horaSelect = document.getElementById('appointmentTime');
    
    if (!idMedico || !fecha) {
        horaSelect.innerHTML = '<option value="">Primero seleccione médico y fecha</option>';
        horaSelect.disabled = true;
        return;
    }
    
    // Validar que la fecha no sea en el pasado
    const hoy = new Date().toISOString().split('T')[0];
    if (fecha < hoy) {
        horaSelect.innerHTML = '<option value="">No se pueden agendar citas en fechas pasadas</option>';
        horaSelect.disabled = true;
        return;
    }
    
    // Mostrar loading
    horaSelect.innerHTML = '<option value="">Cargando horarios...</option>';
    horaSelect.disabled = true;
    
    // Obtener horarios disponibles
    fetch(`index.php?accion=getHorariosJson&id_medico=${id_medico}&fecha=${fecha}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.horarios && data.horarios.length) {
                horaSelect.innerHTML = '<option value="">Seleccione un horario</option>';
                data.horarios.forEach(hora => {
                    const option = document.createElement('option');
                    option.value = hora;
                    option.textContent = hora;
                    horaSelect.appendChild(option);
                });
                horaSelect.disabled = false;
                
                // Mostrar mensaje de éxito si existe
                if (data.mensaje) {
                    console.log(data.mensaje);
                }
            } else {
                horaSelect.innerHTML = `<option value="">${data.message || 'No hay horarios disponibles'}</option>`;
            }
        })
        .catch(error => {
            console.error('Error al cargar horarios:', error);
            horaSelect.innerHTML = '<option value="">Error al cargar horarios</option>';
        });
}

// Escuchar cambios en médico y fecha
document.getElementById('doctorSelect').addEventListener('change', actualizarHorariosDisponibles);
document.getElementById('appointmentDateInput').addEventListener('change', actualizarHorariosDisponibles);




// Y luego lo envías como parte de tu formulario o request

        // Estructura de datos para almacenar las citas
        // Con esto:
let citas = {};

// Función para cargar citas desde el servidor
async function loadAppointments() {
    try {
        console.log('Cargando citas...');
        const response = await fetch('index.php?accion=getCitasJson');
        
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        
        const data = await response.json();
        console.log('Datos recibidos:', data);
        
        if (data.success) {
            citas = {};
            
            data.citas.forEach(cita => {
                // Extraer solo la parte de la fecha (sin la hora)
                const fecha = cita.fecha.split(' ')[0]; 
                
                if (!citas[fecha]) {
                    citas[fecha] = [];
                }
                
                citas[fecha].push({
                    id: cita.id_cita.toString(),
                    paciente: cita.nombre_paciente,
                    medico: cita.nombre_medico,
                    fecha: fecha,
                    hora: cita.hora,
                    motivo: cita.motivo,
                    estado: cita.estado || "Programada"
                });
            });
            
            console.log('Citas organizadas:', citas);
            refreshCurrentView();
        } else {
            console.error('Error del servidor:', data.message);
        }
    } catch (error) {
        console.error('Error al cargar citas:', error);
    }
}
// Llamar a esta función al inicializar
document.addEventListener("DOMContentLoaded", function() {
    initControls();
    loadAppointments(); // <-- Añade esta línea
    showMonthView();
    // ... resto del código
});

        // Variables globales
        const calendar = document.getElementById("calendar");
        const weekView = document.getElementById("weekView");
        const dayView = document.getElementById("dayView");
        const monthSelect = document.getElementById("monthSelect");
        const yearSelect = document.getElementById("yearSelect");
        const weekSelect = document.getElementById("weekSelect");
        const daySelect = document.getElementById("daySelect");
        let currentEditingDate = null;
        let currentEditingAppointmentId = null;
        let currentView = 'month'; // month, week, day

        // Configuración inicial
        const meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
            "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
        ];
        const diasSemana = ["Dom", "Lun", "Mar", "Mié", "Jue", "Vie", "Sáb"];
        const diasSemanaCompletos = ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];

        // Inicializar controles
        function initControls() {
            // Llenar select de meses
            meses.forEach((mes, i) => {
                let opt = document.createElement("option");
                opt.value = i;
                opt.innerText = mes;
                monthSelect.appendChild(opt);
            });

            // Llenar select de años
            const anioActual = new Date().getFullYear();
            for (let y = anioActual - 5; y <= anioActual + 5; y++) {
                let opt = document.createElement("option");
                opt.value = y;
                opt.innerText = y;
                yearSelect.appendChild(opt);
            }

            // Configurar fecha actual en controles
            const hoy = new Date();
            monthSelect.value = hoy.getMonth();
            yearSelect.value = hoy.getFullYear();
            
            // Configurar semana actual
            const weekStart = getWeekStartDate(hoy);
            weekSelect.value = formatDateForWeekInput(weekStart);
            
            // Configurar día actual
            daySelect.value = formatDateForInput(hoy);
        }

        // Funciones de utilidad
        function formatDateForInput(date) {
            return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, "0")}-${String(date.getDate()).padStart(2, "0")}`;
        }

        function formatDateForWeekInput(date) {
            return `${date.getFullYear()}-W${String(getWeekNumber(date)).padStart(2, "0")}`;
        }

        function getWeekNumber(date) {
            const firstDayOfYear = new Date(date.getFullYear(), 0, 1);
            const pastDaysOfYear = (date - firstDayOfYear) / 86400000;
            return Math.ceil((pastDaysOfYear + firstDayOfYear.getDay() + 1) / 7);
        }

        function getWeekStartDate(date) {
            const day = date.getDay();
            const diff = date.getDate() - day + (day === 0 ? -6 : 1); // Ajustar para que la semana empiece en lunes
            return new Date(date.setDate(diff));
        }

        function getWeekDates(startDate) {
            const dates = [];
            for (let i = 0; i < 7; i++) {
                const date = new Date(startDate);
                date.setDate(startDate.getDate() + i);
                dates.push(date);
            }
            return dates;
        }

        // Funciones de visualización
        function showMonthView() {
            currentView = 'month';
            document.getElementById('monthViewBtn').classList.remove('btn-secondary');
            document.getElementById('monthViewBtn').classList.add('btn-primary');
            document.getElementById('weekViewBtn').classList.remove('btn-primary');
            document.getElementById('weekViewBtn').classList.add('btn-secondary');
            document.getElementById('dayViewBtn').classList.remove('btn-primary');
            document.getElementById('dayViewBtn').classList.add('btn-secondary');
            
            monthSelect.style.display = 'block';
            yearSelect.style.display = 'block';
            weekSelect.style.display = 'none';
            daySelect.style.display = 'none';
            
            calendar.style.display = 'grid';
            weekView.style.display = 'none';
            dayView.style.display = 'none';
            
            renderCalendar(Number(monthSelect.value), Number(yearSelect.value));
        }

        function showWeekView() {
            currentView = 'week';
            document.getElementById('monthViewBtn').classList.remove('btn-primary');
            document.getElementById('monthViewBtn').classList.add('btn-secondary');
            document.getElementById('weekViewBtn').classList.remove('btn-secondary');
            document.getElementById('weekViewBtn').classList.add('btn-primary');
            document.getElementById('dayViewBtn').classList.remove('btn-primary');
            document.getElementById('dayViewBtn').classList.add('btn-secondary');
            
            monthSelect.style.display = 'none';
            yearSelect.style.display = 'none';
            weekSelect.style.display = 'block';
            daySelect.style.display = 'none';
            
            calendar.style.display = 'none';
            weekView.style.display = 'block';
            dayView.style.display = 'none';
            
            renderWeekView();
        }

        function showDayView() {
            currentView = 'day';
            document.getElementById('monthViewBtn').classList.remove('btn-primary');
            document.getElementById('monthViewBtn').classList.add('btn-secondary');
            document.getElementById('weekViewBtn').classList.remove('btn-primary');
            document.getElementById('weekViewBtn').classList.add('btn-secondary');
            document.getElementById('dayViewBtn').classList.remove('btn-secondary');
            document.getElementById('dayViewBtn').classList.add('btn-primary');
            
            monthSelect.style.display = 'none';
            yearSelect.style.display = 'none';
            weekSelect.style.display = 'none';
            daySelect.style.display = 'block';
            
            calendar.style.display = 'none';
            weekView.style.display = 'none';
            dayView.style.display = 'block';
            
            renderDayView();
        }

        function mostrarDiasSemana() {
            calendar.innerHTML = "";
            diasSemana.forEach(d => {
                const div = document.createElement("div");
                div.className = "day-name";
                div.innerText = d;
                calendar.appendChild(div);
            });
        }

        function renderCalendar(mes, anio) {
            mostrarDiasSemana();

            const primerDia = new Date(anio, mes, 1).getDay();
            const totalDias = new Date(anio, mes + 1, 0).getDate();
            const hoy = new Date();
            const esMesActual = (mes === hoy.getMonth() && anio === hoy.getFullYear());
            const hoyStr = formatDateForInput(hoy);

            for (let i = 0; i < primerDia; i++) {
                const emptyDiv = document.createElement("div");
                calendar.appendChild(emptyDiv);
            }

            for (let dia = 1; dia <= totalDias; dia++) {
        const fechaStr = `${anio}-${String(mes + 1).padStart(2, "0")}-${String(dia).padStart(2, "0")}`;
        const div = document.createElement("div");
        div.className = "day";
        div.dataset.fecha = fechaStr;

                // Verificar si es el día actual
                if (esMesActual && dia === hoy.getDate()) {
                    div.classList.add("today");
                }

                div.innerHTML = `<div><strong>${dia}</strong></div>`;
                
                // Agregar eventos para este día
        if (citas[fechaStr] && citas[fechaStr].length > 0) {
            console.log(`Citas para ${fechaStr}:`, citas[fechaStr]); // Depuración
            
            citas[fechaStr].forEach(cita => {
                const eventDiv = document.createElement("div");
                eventDiv.className = "event-title";
                eventDiv.innerText = `${cita.hora} - ${cita.paciente}`;
                eventDiv.dataset.id = cita.id;
                eventDiv.dataset.fecha = fechaStr;
                eventDiv.draggable = true;
                eventDiv.addEventListener("dragstart", drag);
                eventDiv.addEventListener("click", (e) => {
                    showAppointmentDetails(fechaStr, cita.id);
                });
                div.appendChild(eventDiv);
            });
        }

                // Agregar evento de clic para abrir formulario de nueva cita
                div.addEventListener("click", (e) => {
                    if (e.target === div || e.target.tagName === 'STRONG') {
                        prepareNewAppointmentForm(fechaStr);
                    }
                });

                div.addEventListener("dragover", ev => ev.preventDefault());
                div.addEventListener("drop", drop);
                calendar.appendChild(div);
            }
        }

        function renderWeekView() {
            const weekValue = weekSelect.value;
            const [year, week] = weekValue.split('-W').map(Number);
            const startDate = getDateFromWeek(year, week);
            const weekDates = getWeekDates(startDate);
            
            weekView.innerHTML = '';
            
            weekDates.forEach(date => {
                const fechaStr = formatDateForInput(date);
                const dayContainer = document.createElement("div");
                dayContainer.className = "week-day";
                
                const dayHeader = document.createElement("div");
                dayHeader.className = "week-day-header";
                dayHeader.innerHTML = `<strong>${diasSemanaCompletos[date.getDay()]} ${date.getDate()} ${meses[date.getMonth()]}</strong>`;
                
                dayContainer.appendChild(dayHeader);
                
                // Agregar eventos para este día
                if (citas[fechaStr]) {
                    citas[fechaStr].sort((a, b) => a.hora.localeCompare(b.hora)).forEach(cita => {
                        const eventDiv = document.createElement("div");
                        eventDiv.className = `event-title`;
                        eventDiv.innerText = `${cita.hora} - ${cita.paciente} (${cita.medico})`;
                        eventDiv.dataset.id = cita.id;
                        eventDiv.dataset.fecha = fechaStr;
                        eventDiv.addEventListener("click", () => {
                            showAppointmentDetails(fechaStr, cita.id);
                        });
                        dayContainer.appendChild(eventDiv);
                    });
                } else {
                    const noEvents = document.createElement("div");
                    noEvents.innerText = "No hay citas programadas";
                    noEvents.style.color = "#6c757d";
                    noEvents.style.fontStyle = "italic";
                    dayContainer.appendChild(noEvents);
                }
                
                // Agregar botón para nueva cita
                const addBtn = document.createElement("button");
                addBtn.className = "btn btn-outline-primary mt-2";
                addBtn.innerText = "Agregar Cita";
                addBtn.addEventListener("click", () => {
                    prepareNewAppointmentForm(fechaStr);
                });
                dayContainer.appendChild(addBtn);
                
                weekView.appendChild(dayContainer);
            });
        }

        function renderDayView() {
            const fechaStr = daySelect.value;
            const date = new Date(fechaStr);
            
            dayView.innerHTML = `
                <div class="day-view-container">
                    <div class="day-view-header">
                        ${diasSemanaCompletos[date.getDay()]} ${date.getDate()} de ${meses[date.getMonth()]} de ${date.getFullYear()}
                    </div>
                    <div class="day-view-events" id="dayEvents"></div>
                    <button class="btn btn-primary mt-3" id="addDayAppointmentBtn">Agregar Nueva Cita</button>
                </div>
            `;
            
            const dayEvents = document.getElementById("dayEvents");
            const addBtn = document.getElementById("addDayAppointmentBtn");
            
            addBtn.addEventListener("click", () => {
                prepareNewAppointmentForm(fechaStr);
            });
            
            // Mostrar citas para este día
            if (citas[fechaStr]) {
                // Ordenar citas por hora
                citas[fechaStr].sort((a, b) => a.hora.localeCompare(b.hora)).forEach(cita => {
                    const timeSlot = document.createElement("div");
                    timeSlot.className = `time-slot`;
                    timeSlot.innerHTML = `
                        <strong>${cita.hora}</strong> - ${cita.paciente} (${cita.medico})
                        <p><strong>Motivo:</strong> ${cita.motivo}</p>
                        <p><strong>Estado:</strong> ${cita.estado}</p>
                        <button class="btn btn-outline-secondary details-btn" data-fecha="${fechaStr}" data-id="${cita.id}">Ver detalles</button>
                    `;
                    dayEvents.appendChild(timeSlot);
                });
                
                // Agregar eventos a los botones de detalles
                document.querySelectorAll(".details-btn").forEach(btn => {
                    btn.addEventListener("click", () => {
                        const fecha = btn.dataset.fecha;
                        const id = btn.dataset.id;
                        showAppointmentDetails(fecha, id);
                    });
                });
            } else {
                const noEvents = document.createElement("div");
                noEvents.innerText = "No hay citas programadas para este día";
                noEvents.style.color = "#6c757d";
                noEvents.style.fontStyle = "italic";
                dayEvents.appendChild(noEvents);
            }
        }

        function getDateFromWeek(year, week) {
            const date = new Date(year, 0, 1);
            const dayOffset = date.getDay(); // Día de la semana del 1 de enero
            const daysToAdd = (week - 1) * 7 + (dayOffset <= 4 ? 1 - dayOffset : 8 - dayOffset);
            date.setDate(date.getDate() + daysToAdd);
            return date;
        }

        // Funciones para manejar citas
        function showAppointmentDetails(fechaStr, id) {
            const cita = citas[fechaStr].find(a => a.id === id);
            document.getElementById("eventDetails").innerHTML = `
                <div class="form-section">
                    <h6>Información de la Cita</h6>
                    <p><strong>Paciente:</strong> ${cita.paciente}</p>
                    <p><strong>Médico:</strong> ${cita.medico}</p>
                    <p><strong>Fecha:</strong> ${fechaStr}</p>
                    <p><strong>Hora:</strong> ${cita.hora}</p>
                    <p><strong>Motivo:</strong> ${cita.motivo}</p>
                    <p><strong>Estado:</strong> ${cita.estado}</p>
                </div>`;

            // Obtener el perfil del usuario desde PHP
                const userProfile = <?= $_SESSION['usuario']['id_perfil'] ?? 0 ?>;
                
                // Configurar el botón de edición solo si no es perfil 8
                const editBtn = document.getElementById('editAppointmentBtn');
                if (userProfile != 8) {
                    editBtn.style.display = 'inline-block';
                    editBtn.onclick = function() {
                        prepareEditAppointmentForm(fechaStr, id);
                    };
                } else {
                    editBtn.style.display = 'none';
                }

            document.getElementById('eventModal').style.display = 'block';
        }

        function prepareNewAppointmentForm(fechaStr) {
            document.getElementById("appointmentDate").value = fechaStr;
            document.getElementById("appointmentDateInput").value = fechaStr;
            document.getElementById("isEditMode").value = "false";
            document.getElementById("appointmentId").value = Date.now().toString(); // ID único
            document.getElementById("appointmentModalLabel").textContent = "Agregar Nueva Cita Médica";
            document.getElementById("appointmentForm").reset();
            document.getElementById("deleteAppointmentBtn").style.display = "none";
            
            // Establecer hora por defecto (próxima hora en punto)
            const now = new Date();
            const nextHour = new Date(now.getTime() + 60 * 60 * 1000);
            document.getElementById("appointmentTime").value = `${String(nextHour.getHours()).padStart(2, '0')}:00`;
            
            document.getElementById('appointmentModal').style.display = 'block';
        }

        function prepareEditAppointmentForm(fechaStr, id) {
    const cita = citas[fechaStr].find(a => a.id === id);
    if (!cita) return;

    currentEditingDate = fechaStr;
    currentEditingAppointmentId = id;

    // Cerrar el modal de detalles
    document.getElementById('eventModal').style.display = 'none';

    // Configurar el modal de edición
    document.getElementById("appointmentDate").value = fechaStr;
    document.getElementById("appointmentDateInput").value = fechaStr;
    document.getElementById("isEditMode").value = "true";
    document.getElementById("appointmentId").value = id;
    document.getElementById("appointmentModalLabel").textContent = "Editar Cita Médica";

    // Llenar el formulario con los datos existentes
    document.getElementById("patientSelect").value = cita.id_paciente || "";
    document.getElementById("especialidadSelect").value = cita.id_especialidad || "";
    document.getElementById("doctorSelect").value = cita.id_medico || "";
    document.getElementById("appointmentTime").value = cita.hora || "";
    document.getElementById("appointmentReason").value = cita.motivo || "";
    document.getElementById("appointmentStatus").value = cita.estado || "";

    // Habilitar selects si es necesario
    document.getElementById("doctorSelect").disabled = false;
    document.getElementById("appointmentTime").disabled = false;

    // Mostrar el botón de eliminar
    document.getElementById("deleteAppointmentBtn").style.display = "block";

    // Mostrar el modal de edición
    document.getElementById('appointmentModal').style.display = 'block';
}

      function saveAppointment() {
    // Validación mejorada
    const requiredFields = [
        'especialidadSelect', 
        'doctorSelect', 
        'appointmentDateInput',
        'appointmentTime',
        'appointmentReason',
        'id_paciente'
    ];
    
    let isValid = true;
    requiredFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (!field || !field.value) {
            isValid = false;
            field.style.borderColor = 'red';
        } else {
            field.style.borderColor = '';
        }
    });
    
    if (!isValid) {
        alert('Por favor complete todos los campos obligatorios (*)');
        return;
    }

    // Mostrar carga
    const saveBtn = document.getElementById('saveAppointmentBtn');
    const originalBtnText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
    saveBtn.disabled = true;

    // Enviar formulario
    const formData = new FormData(document.getElementById('appointmentForm'));
    
    fetch(document.getElementById('appointmentForm').action, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // Primero verificar el tipo de contenido
        const contentType = response.headers.get('content-type');
        
        if (!contentType || !contentType.includes('application/json')) {
            // Si no es JSON, leer como texto para diagnóstico
            return response.text().then(text => {
                // Mostrar parte del error en consola
                console.error('Respuesta no JSON del servidor:', text.substring(0, 500));
                throw new Error('El servidor respondió con un formato inesperado. Por favor revise la consola para más detalles.');
            });
        }
        
        return response.json();
    })
    .then(data => {
        if (!data || typeof data.success === 'undefined') {
            throw new Error('Respuesta inválida del servidor');
        }
        
        if (data.success) {
            // Mostrar notificación bonita en lugar de alert
            showNotification('success', 'Cita guardada exitosamente');
            
            // Recargar después de 1.5 segundos para que se vea la notificación
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            throw new Error(data.message || 'Error al guardar cita');
        }
    })
    .catch(error => {
        console.error('Error completo:', error);
        
        // Mostrar mensaje de error más amigable
        let errorMessage = error.message;
        
        // Si es error de red
        if (error instanceof TypeError && error.message.includes('Failed to fetch')) {
            errorMessage = 'Error de conexión. Verifique su conexión a internet.';
        }
        
        showNotification('danger', errorMessage);
    })
    .finally(() => {
        saveBtn.innerHTML = originalBtnText;
        saveBtn.disabled = false;
    });
}


      function deleteAppointment() {
    if (!currentEditingAppointmentId) {
        alert('No se ha seleccionado ninguna cita para eliminar');
        return;
    }

    if (confirm("¿Está seguro que desea eliminar esta cita?")) {
        // Mostrar indicador de carga
        const deleteBtn = document.getElementById('deleteAppointmentBtn');
        deleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Eliminando...';
        deleteBtn.disabled = true;

        fetch('index.php?accion=eliminarCita', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id_cita=${encodeURIComponent(currentEditingAppointmentId)}`
        })
        .then(async response => {
            // Verificar si la respuesta está vacía
            const text = await response.text();
            if (!text) {
                throw new Error('Respuesta vacía del servidor');
            }
            
            // Intentar parsear como JSON
            try {
                return JSON.parse(text);
            } catch (e) {
                throw new Error('Respuesta no es JSON válido');
            }
        })
        .then(data => {
            if (!data || typeof data.success === 'undefined') {
                throw new Error('Respuesta inválida del servidor');
            }
            
            if (data.success) {
                // Eliminar la cita del objeto local
                if (citas[currentEditingDate]) {
                    const index = citas[currentEditingDate].findIndex(a => a.id === currentEditingAppointmentId.toString());
                    if (index !== -1) {
                        citas[currentEditingDate].splice(index, 1);
                        
                        if (citas[currentEditingDate].length === 0) {
                            delete citas[currentEditingDate];
                        }
                    }
                }
                
                // Cerrar modales
                document.getElementById('appointmentModal').style.display = 'none';
                document.getElementById('eventModal').style.display = 'none';
                
                // Actualizar vista
                refreshCurrentView();
                
                // Mostrar notificación de éxito
                showNotification('success', 'Cita eliminada correctamente');
            } else {
                throw new Error(data.message || 'Error al eliminar la cita');
            }
        })
        .catch(error => {
            console.error('Error al eliminar:', error);
            showNotification('danger', error.message || 'Error al eliminar la cita');
        })
        .finally(() => {
            // Restaurar estado del botón
            deleteBtn.innerHTML = 'Eliminar';
            deleteBtn.disabled = false;
        });
    }
}

// Función auxiliar para mostrar notificaciones
function showNotification(type, message) {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} fixed-top mx-auto mt-3`;
    notification.style.maxWidth = '500px';
    notification.style.zIndex = '2000';
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}
        function refreshCurrentView() {
            switch (currentView) {
                case 'month':
                    renderCalendar(Number(monthSelect.value), Number(yearSelect.value));
                    break;
                case 'week':
                    renderWeekView();
                    break;
                case 'day':
                    renderDayView();
                    break;
            }
        }

        // Funciones para drag and drop
        function drag(ev) {
            ev.dataTransfer.setData("text", JSON.stringify({
                id: ev.target.dataset.id,
                fecha: ev.target.dataset.fecha
            }));
        }

        function drop(ev) {
            ev.preventDefault();
            const data = JSON.parse(ev.dataTransfer.getData("text"));
            const draggedId = data.id;
            const draggedFecha = data.fecha;
            const targetFecha = ev.target.closest('.day').dataset.fecha;

            if (!targetFecha || targetFecha === draggedFecha) return;

            // Encontrar la cita a mover
            const citaIndex = citas[draggedFecha].findIndex(a => a.id === draggedId);
            if (citaIndex === -1) return;

            const citaData = citas[draggedFecha][citaIndex];

            // Mover datos
            citas[draggedFecha].splice(citaIndex, 1);
            
            // Si no hay más citas para esa fecha, eliminar la fecha
            if (citas[draggedFecha].length === 0) {
                delete citas[draggedFecha];
            }
            
            // Agregar a la nueva fecha
            if (!citas[targetFecha]) {
                citas[targetFecha] = [];
            }
            
            // Actualizar la fecha en los datos de la cita
            citaData.fecha = targetFecha;
            citas[targetFecha].push(citaData);

            // Volver a renderizar
            refreshCurrentView();
        }

        // Inicialización
        document.addEventListener("DOMContentLoaded", function() {
            initControls();
            showMonthView();
            
            // Event Listeners
            document.getElementById("saveAppointmentBtn").addEventListener("click", saveAppointment);
            document.getElementById("deleteAppointmentBtn").addEventListener("click", deleteAppointment);
            
            // Eventos para controles de vista
            document.getElementById("monthViewBtn").addEventListener("click", showMonthView);
            document.getElementById("weekViewBtn").addEventListener("click", showWeekView);
            document.getElementById("dayViewBtn").addEventListener("click", showDayView);
            
            // Eventos para controles del calendario
            monthSelect.addEventListener("change", () => {
                renderCalendar(Number(monthSelect.value), Number(yearSelect.value));
            });
            
            yearSelect.addEventListener("change", () => {
                renderCalendar(Number(monthSelect.value), Number(yearSelect.value));
            });
            
            weekSelect.addEventListener("change", renderWeekView);
            daySelect.addEventListener("change", renderDayView);
            
            // Cerrar modales
            document.querySelectorAll('.close').forEach(closeBtn => {
                closeBtn.addEventListener('click', function() {
                    this.closest('.modal').style.display = 'none';
                });
            });
            
            document.getElementById('closeModalBtn').addEventListener('click', function() {
                document.getElementById('eventModal').style.display = 'none';
            });
            
            document.getElementById('cancelAppointmentBtn').addEventListener('click', function() {
                document.getElementById('appointmentModal').style.display = 'none';
            });
            
            // Cerrar modal al hacer clic fuera de él
            window.addEventListener('click', function(event) {
                if (event.target.className === 'modal') {
                    event.target.style.display = 'none';
                }
            });
        });


        //editar 
// Variables para almacenar los filtros actuales
let currentFilters = {
    cedula: '',
    fechaInicio: '',
    fechaFin: '',
    especialidad: '',
    doctor: ''
};

// Modifica la función loadAppointments para usar filtros
async function loadAppointments() {
    try {
        // Construir parámetros de consulta
        const params = new URLSearchParams();
        if (currentFilters.cedula) params.append('cedula', currentFilters.cedula);
        if (currentFilters.fechaInicio) params.append('fecha_inicio', currentFilters.fechaInicio);
        if (currentFilters.fechaFin) params.append('fecha_fin', currentFilters.fechaFin);
        if (currentFilters.especialidad) params.append('especialidad', currentFilters.especialidad);
        if (currentFilters.doctor) params.append('doctor', currentFilters.doctor);
        
        const response = await fetch(`index.php?accion=getCitasJson&${params.toString()}`);
        
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        
        const data = await response.json();
        
        if (data.success) {
            citas = {};
            
            data.citas.forEach(cita => {
                const fecha = cita.fecha.split(' ')[0]; // Extraer solo la parte de la fecha
                
                if (!citas[fecha]) {
                    citas[fecha] = [];
                }
                
                citas[fecha].push({
                    id: cita.id_cita.toString(),
                    paciente: cita.nombre_paciente,
                    medico: cita.nombre_medico,
                    especialidad: cita.nombre_especialidad || '',
                    cedula: cita.cedula_paciente || '',
                    fecha: fecha,
                    hora: cita.hora,
                    motivo: cita.motivo,
                    estado: cita.estado || "Programada"
                });
            });
            
            refreshCurrentView();
        } else {
            console.error('Error del servidor:', data.message);
        }
    } catch (error) {
        console.error('Error al cargar citas:', error);
    }
}

// Función para aplicar los filtros
function applyFilters() {
    currentFilters = {
        cedula: document.getElementById('filterCedula').value.trim(),
        fechaInicio: document.getElementById('filterFechaInicio').value,
        fechaFin: document.getElementById('filterFechaFin').value,
        especialidad: document.getElementById('filterEspecialidad').value,
        doctor: document.getElementById('filterDoctor').value
    };
    
    // Validar fechas
    if (currentFilters.fechaInicio && currentFilters.fechaFin && 
        currentFilters.fechaInicio > currentFilters.fechaFin) {
        alert('La fecha de inicio no puede ser mayor a la fecha fin');
        return;
    }
    
    loadAppointments();
}

// Función para limpiar los filtros
function clearFilters() {
    document.getElementById('filterCedula').value = '';
    document.getElementById('filterFechaInicio').value = '';
    document.getElementById('filterFechaFin').value = '';
    document.getElementById('filterEspecialidad').value = '';
    document.getElementById('filterDoctor').value = '';
    
    currentFilters = {
        cedula: '',
        fechaInicio: '',
        fechaFin: '',
        especialidad: '',
        doctor: ''
    };
    
    loadAppointments();
}

// Event listeners para los botones de filtro
document.getElementById('btnAplicarFiltros').addEventListener('click', applyFilters);
document.getElementById('btnLimpiarFiltros').addEventListener('click', clearFilters);

// Actualizar lista de doctores cuando cambia la especialidad
document.getElementById('filterEspecialidad').addEventListener('change', function() {
    const especialidadId = this.value;
    const doctorSelect = document.getElementById('filterDoctor');
    
    if (!especialidadId) {
        // Mostrar todos los doctores si no hay especialidad seleccionada
        fetch('index.php?accion=getAllMedicosJson')
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateDoctorDropdown(data.medicos);
                }
            });
        return;
    }
    
    // Filtrar doctores por especialidad
    fetch(`index.php?accion=getMedicosJson&id_especialidad=${especialidadId}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                updateDoctorDropdown(data.medicos);
            }
        });
});

function updateDoctorDropdown(medicos) {
    const doctorSelect = document.getElementById('filterDoctor');
    doctorSelect.innerHTML = '<option value="">Todos</option>';
    
    medicos.forEach(medico => {
        const option = document.createElement('option');
        option.value = medico.id_usuario;
        option.textContent = medico.nombre;
        doctorSelect.appendChild(option);
    });
    
    // Mantener el valor seleccionado si aún está disponible
    if (currentFilters.doctor) {
        const doctorExists = medicos.some(m => m.id_usuario == currentFilters.doctor);
        if (doctorExists) {
            doctorSelect.value = currentFilters.doctor;
        } else {
            currentFilters.doctor = '';
        }
    }

}


        



         //Nuevas funciones
        let patientModal = null;

        function showCreatePatientForm() {
            const cedula = document.getElementById('patientSearch').value.trim();
            
            if (!cedula) {
                alert('Por favor ingrese la cédula del paciente primero');
                return;
            }
            
            window.location.href = `index.php?accion=crear_paciente_desde_agenda&cedula=${encodeURIComponent(cedula)}`;
        }

        // Evento para guardar paciente
        document.getElementById('savePatientBtn').addEventListener('click', function() {
            const cedula = document.getElementById('newPatientCedula').value.trim();
            const nombre = document.getElementById('newPatientName').value.trim();
            const telefono = document.getElementById('newPatientPhone').value.trim();
            
            // Validación básica
            if (!cedula || !nombre) {
                alert('Cédula y Nombre son campos obligatorios');
                return;
            }
            
            // Cerrar el modal de creación de paciente
            if (patientModal) patientModal.hide();
            
            // Redirigir a la página de creación de usuario con los parámetros
            window.location.href = `index.php?accion=crear_usuario&cedula=${encodeURIComponent(cedula)}&nombre=${encodeURIComponent(nombre)}&telefono=${encodeURIComponent(telefono)}`;
        });

        //funcion para manejar la búsqueda de pacientes por cédula
        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Buscar paciente por cédula
            document.getElementById('searchPatientBtn').addEventListener('click', searchPatientByCedula);
            
            // También permitir búsqueda al presionar Enter
            document.getElementById('patientSearch').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchPatientByCedula();
                }
            });
            
            // Manejar el guardado del nuevo paciente
            // document.getElementById('savePatientBtn').addEventListener('click', function() {
            //     const btn = this;
            //     const formData = {
            //         cedula: document.getElementById('newPatientCedula').value.trim(),
            //         nombre: document.getElementById('newPatientName').value.trim(),
            //         telefono: document.getElementById('newPatientPhone').value.trim()
            //     };
                
            //     // Validaciones básicas
            //     if (!formData.cedula || !formData.nombre) {
            //         alert('Cédula y Nombre son campos obligatorios');
            //         return;
            //     }
                
            //     btn.disabled = true;
            //     btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Guardando...';
                
            //     fetch('index.php?accion=crearPaciente', {
            //         method: 'POST',
            //         headers: {
            //             'Content-Type': 'application/x-www-form-urlencoded',
            //         },
            //         body: `cedula=${encodeURIComponent(formData.cedula)}&nombre=${encodeURIComponent(formData.nombre)}&telefono=${encodeURIComponent(formData.telefono)}`
            //     })
            //     .then(response => {
            //         if (!response.ok) {
            //             throw new Error('Error en la respuesta del servidor');
            //         }
            //         return response.json();
            //     })
            //     .then(data => {
            //         if (data.success) {
            //             // Cerrar el modal
            //             bootstrap.Modal.getInstance(document.getElementById('createPatientModal')).hide();
                        
            //             // Mostrar el paciente creado
            //             const resultDiv = document.getElementById('patientSearchResults');
            //             const nameLabel = document.getElementById('patientNameLabel');
                        
            //             nameLabel.textContent = `Paciente: ${data.paciente.nombre}`;
            //             nameLabel.style.display = 'block';
            //             resultDiv.innerHTML = '';
                        
            //             // Establecer el ID del paciente
            //             document.getElementById('id_paciente').value = data.paciente.id_usuario;
            //         } else {
            //             throw new Error(data.message || 'Error al crear paciente');
            //         }
            //     })
            //     .catch(error => {
            //         console.error('Error:', error);
            //         alert(error.message);
            //     })
            //     .finally(() => {
            //         btn.disabled = false;
            //         btn.innerHTML = 'Guardar';
            //     });
            // });
        });

        function searchPatientByCedula() {
            const cedula = document.getElementById('patientSearch').value.trim();
            const resultDiv = document.getElementById('patientSearchResults'); // Asegúrate que coincide con el HTML
            const nameLabel = document.getElementById('patientNameLabel');
            
            if (!cedula) {
                resultDiv.innerHTML = '<div class="alert alert-warning">Por favor ingrese una cédula</div>';
                nameLabel.style.display = 'none';
                return;
            }
            
            resultDiv.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Buscando paciente...</div>';
            nameLabel.style.display = 'none';
            
            fetch(`index.php?accion=buscarPacientePorCedula&cedula=${encodeURIComponent(cedula)}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Respuesta del servidor:', data); // Para depuración
                    
                    if (data.success && data.paciente) {
                        const paciente = data.paciente;
                        
                        // Mostrar nombre del paciente en el label
                        nameLabel.textContent = `Paciente: ${paciente.nombre}`;
                        nameLabel.style.display = 'block';
                        
                        // Limpiar resultados de búsqueda
                        resultDiv.innerHTML = '';
                        
                        // Establecer el ID del paciente en el campo oculto
                        document.getElementById('id_paciente').value = paciente.id_usuario;
                    } else {
                        // Mostrar mensaje de no encontrado con opción para crear
                        resultDiv.innerHTML = `
                            <div class="alert alert-danger">
                                ${data.message || 'Paciente no encontrado'}
                                <button class="btn btn-sm btn-primary mt-2" id="createPatientBtn">
                                    <i class="fas fa-user-plus"></i> Crear nuevo paciente
                                </button>
                            </div>
                        `;
                        
                        // Agregar evento al botón de creación
                        document.getElementById('createPatientBtn').addEventListener('click', showCreatePatientForm);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    resultDiv.innerHTML = '<div class="alert alert-danger">Error al buscar paciente</div>';
                });
        }
        //fin de la función para manejar la búsqueda de pacientes por cédula
    </script>
</body>
</html>