<?php include 'views/masters/Menu.php'; ?>
<?php $id_perfil = $_SESSION['usuario']['id_perfil']; ?>

<style>
    :root {
        --primary-color: #5a67d8;
        --secondary-color: #4c51bf;
        --success-color: #48bb78;
        --warning-color: #ed8936;
        --light-bg: #f8fafc;
        --card-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        --hover-transition: all 0.2s ease;
    }
    
    .compact-card {
        background: white;
        border-radius: 10px;
        box-shadow: var(--card-shadow);
        border: 1px solid #e2e8f0;
    }
    
    .table-compact {
        --bs-table-bg: transparent;
        --bs-table-striped-bg: rgba(226, 232, 240, 0.3);
        font-size: 0.9rem;
        margin-bottom: 0;
    }
    
    .table-compact thead th {
        background-color: var(--primary-color);
        color: white;
        border: none;
        font-weight: 500;
        padding: 10px 12px;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .table-compact tbody tr {
        transition: var(--hover-transition);
    }
    
    .table-compact tbody tr:hover {
        background-color: rgba(90, 103, 216, 0.05);
    }
    
    .table-compact td {
        padding: 12px;
        vertical-align: middle;
        border-top: 1px solid #edf2f7;
    }
    
    .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .btn-sm-icon {
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .action-buttons {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    
    /* Modal Compacto */
    .compact-modal .modal-content {
        border: none;
        border-radius: 10px;
    }
    
    .compact-modal .modal-header {
        background-color: var(--primary-color);
        color: white;
        border-bottom: none;
        padding: 15px 20px;
    }
    
    .compact-modal .modal-body {
        padding: 20px;
    }
    
    .compact-modal .form-control {
        border-radius: 6px;
        border: 1px solid #134990ff;
        padding: 8px 12px;
        font-size: 0.9rem;
    }
    
    .compact-modal .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.2);
    }
    
    .compact-modal .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.8;
    }
    /* Estilos para filtros */
.filter-card {
    background-color: var(--light-bg);
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
}

.filter-card .form-label {
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
    color: #000000ff;
}

.filter-card .form-control,
.filter-card .form-select {
    font-size: 0.85rem;
    padding: 0.35rem 0.75rem;
    height: calc(1.5em + 0.5rem + 2px);
}

/* Estilo para filas filtradas */
tr.filtered-row {
    display: none;
}

/* Contador de resultados */
.filter-results {
    font-size: 0.85rem;
    color: #000000ff;
    margin-left: 10px;
}
</style>

<div class="container py-4">
    
    <div class="compact-card">
        
        <div class="p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 style="color: black;" class="h5 mb-0 fw-semibold text-gray-800">
                    <i class="fas fa-calendar-alt me-2"></i>Gestión de Citas Médicas
                </h2>
                
                <div class="text-muted small">Total: <?= count($citas) ?> citas</div>
            </div>
            <div class="compact-card mb-3">
    <div class="p-3">
        <h5 style="color: black;" class="fw-semibold mb-3"><i class="fas fa-filter me-2"></i>Filtrar Citas</h5>
        <form id="filtroCitasForm" class="row g-3">
            <div class="col-md-3">
                <label  style="color: black;"for="filtroPaciente" class="form-label small">Paciente</label>
                <input type="text" class="form-control form-control-sm" id="filtroPaciente" placeholder="Nombre del paciente">
            </div>
            <div class="col-md-2">
                <label style="color: black;" for="filtroFechaInicio" class="form-label small">Desde</label>
                <input type="date" class="form-control form-control-sm" id="filtroFechaInicio">
            </div>
            <div class="col-md-2">
                <label  style="color: black;" for="filtroFechaFin" class="form-label small">Hasta</label>
                <input type="date" class="form-control form-control-sm" id="filtroFechaFin">
            </div>
            <div class="col-md-2">
                <label style="color: black;" for="filtroEstado" class="form-label small">Estado</label>
                <select class="form-select form-select-sm" id="filtroEstado">
                    <option value="">Todos</option>
                    <option value="Programada">Programada</option>
                    <option value="Finalizada">Finalizada</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="button" id="btnAplicarFiltros" class="btn btn-sm btn-primary me-2">
                    <i class="fas fa-search me-1"></i> Buscar
                </button>
                <button type="button" id="btnLimpiarFiltros" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-broom me-1"></i> Limpiar
                </button>
            </div>
        </form>
    </div>
</div>
            
            <div class="table-responsive">
                <table class="table table-compact">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Paciente</th>
                            <th>Médico</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Motivo</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($citas as $cita): ?>
                            <tr>
                                <td class="fw-medium">#<?= htmlspecialchars($cita['id_cita']) ?></td>
                                <td><?= htmlspecialchars($cita['nombre_paciente']) ?></td>
                                <td><?= htmlspecialchars($cita['nombre_medico']) ?></td>
                                <td><?= htmlspecialchars($cita['fecha']) ?></td>
                                <td><?= htmlspecialchars($cita['hora']) ?></td>
                                <td><?= htmlspecialchars($cita['motivo']) ?></td>
                                <td>
                                    <?php if ($cita['estado'] == 'Finalizado'): ?>
                                        <span class="status-badge bg-gray-100 text-gray-600">Finalizada</span>
                                    <?php else: ?>
                                        <span class="status-badge bg-blue-100 text-blue-800"><?= htmlspecialchars($cita['estado']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="index.php?accion=inicio_diagnostico&id=<?= $cita['id_cita'] ?>" 
                                           class="btn btn-sm-icon btn-primary">
                                            <i class="fas fa-notes-medical"></i>
                                            <span class="d-none d-md-inline">Diagnóstico</span>
                                        </a>
                                        <a href="index.php?accion=inicio_tratamiento&id=<?= $cita['id_cita'] ?>" 
                                           class="btn btn-sm-icon btn-warning">
                                            <i class="fas fa-prescription"></i>
                                            <span class="d-none d-md-inline">Tratamiento</span>
                                        </a>
                                        <?php if ($id_perfil == 1 || $id_perfil == 7): ?>
                                            <?php if ($cita['estado'] != 'Finalizado'): ?>
                                                <a href="#" class="btn btn-sm-icon btn-success btn-finalizar" 
                                                   data-id="<?= $cita['id_cita'] ?>">
                                                    <i class="fas fa-check-circle"></i>
                                                    <span class="d-none d-md-inline">Finalizar</span>
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <a href="index.php?accion=generar_pdf_cita&id=<?= $cita['id_cita'] ?>" 
   class="btn btn-sm-icon btn-danger" target="_blank">
    <i class="fas fa-file-pdf"></i>
    <span class="d-none d-md-inline">PDF</span>
</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Finalizar Cita -->
<div class="modal fade compact-modal" id="modalFinalizar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-6">
                    <i class="fas fa-check-circle me-2"></i>Finalizar Cita
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?accion=finalizar_cita" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id_cita" id="id_cita_finalizar">
                    <div class="mb-3">
                        <label for="descripcion_historial" class="form-label fw-medium mb-1 small">
                            <i class="fas fa-file-medical me-1"></i>Informe Final
                        </label>
                        <textarea class="form-control" id="descripcion_historial" name="descripcion" rows="4"
                                  placeholder="Describa el estado del paciente, diagnóstico, tratamiento aplicado y recomendaciones..."
                                  style="min-height: 120px;" required></textarea>
                        <div class="form-text mt-1 small">Este informe se agregará al historial médico del paciente.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-3 pb-3">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-save me-1"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejar el clic en botones de finalizar
    document.querySelectorAll('.btn-finalizar').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('id_cita_finalizar').value = this.getAttribute('data-id');
            new bootstrap.Modal(document.getElementById('modalFinalizar')).show();
        });
    });

    // Variables para almacenar los filtros actuales
    let currentFilters = {
        paciente: '',
        fechaInicio: '',
        fechaFin: '',
        estado: ''
    };

    // Función para aplicar filtros
    function applyFilters() {
        currentFilters = {
            paciente: document.getElementById('filtroPaciente').value.trim().toLowerCase(),
            fechaInicio: document.getElementById('filtroFechaInicio').value,
            fechaFin: document.getElementById('filtroFechaFin').value,
            estado: document.getElementById('filtroEstado').value
        };

        // Validar fechas
        if (currentFilters.fechaInicio && currentFilters.fechaFin && 
            currentFilters.fechaInicio > currentFilters.fechaFin) {
            alert('La fecha de inicio no puede ser mayor a la fecha fin');
            return;
        }

        filterTable();
    }

    // Función para limpiar filtros
    function clearFilters() {
        document.getElementById('filtroPaciente').value = '';
        document.getElementById('filtroFechaInicio').value = '';
        document.getElementById('filtroFechaFin').value = '';
        document.getElementById('filtroEstado').value = '';
        
        currentFilters = {
            paciente: '',
            fechaInicio: '',
            fechaFin: '',
            estado: ''
        };

        filterTable();
    }

    // Función para filtrar la tabla
    function filterTable() {
        const rows = document.querySelectorAll('tbody tr');
        let visibleCount = 0;

        rows.forEach(row => {
            const paciente = row.cells[1].textContent.toLowerCase();
            const fecha = row.cells[3].textContent;
            const estado = row.cells[6].querySelector('.status-badge').textContent.trim();
            
            let showRow = true;

            // Filtro por paciente
            if (currentFilters.paciente && !paciente.includes(currentFilters.paciente)) {
                showRow = false;
            }

            // Filtro por rango de fechas
            if (currentFilters.fechaInicio && fecha < currentFilters.fechaInicio) {
                showRow = false;
            }
            if (currentFilters.fechaFin && fecha > currentFilters.fechaFin) {
                showRow = false;
            }

            // Filtro por estado
            if (currentFilters.estado && estado !== currentFilters.estado) {
                showRow = false;
            }

            // Mostrar/ocultar fila
            if (showRow) {
                row.classList.remove('filtered-row');
                visibleCount++;
            } else {
                row.classList.add('filtered-row');
            }
        });

        // Actualizar contador
        const counter = document.querySelector('.filter-results') || document.createElement('span');
        counter.className = 'filter-results';
        counter.textContent = `Mostrando ${visibleCount} de ${rows.length} citas`;
        
        const title = document.querySelector('.d-flex.justify-content-between.align-items-center.mb-3');
        if (title && !title.querySelector('.filter-results')) {
            title.appendChild(counter);
        }
    }

    // Event listeners para los botones de filtro
    document.getElementById('btnAplicarFiltros').addEventListener('click', applyFilters);
    document.getElementById('btnLimpiarFiltros').addEventListener('click', clearFilters);

    // Aplicar filtros al cambiar fechas (opcional)
    document.getElementById('filtroFechaInicio').addEventListener('change', function() {
        if (this.value && document.getElementById('filtroFechaFin').value) {
            applyFilters();
        }
    });

    document.getElementById('filtroFechaFin').addEventListener('change', function() {
        if (this.value && document.getElementById('filtroFechaInicio').value) {
            applyFilters();
        }
    });

    // Aplicar filtro de paciente mientras se escribe (con retraso)
    let searchTimeout;
    document.getElementById('filtroPaciente').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(applyFilters, 300);
    });
});

</script>