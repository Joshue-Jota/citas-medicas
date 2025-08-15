<?php include 'views/masters/Menu.php'; ?>

<div class="treatment-wrapper">
  <div class="treatment-content">
    <h1 class="treatment-main-title"><?= !$tratamiento ? 'Crear Tratamiento' : 'Detalles del Tratamiento' ?></h1>
    
    <?php if (!$tratamiento): ?>
      <!-- Formulario para nuevo tratamiento -->
      <form method="POST" action="index.php?accion=guardar_tratamiento" class="modern-form">
        <input type="hidden" name="id_cita" value="<?= htmlspecialchars($_GET['id']) ?>">
        
        <div class="form-section">
          <h3 class="form-section-title">Información Básica</h3>
          <div class="form-row">
            <div class="form-group">
              <label for="nombre" class="form-label">Nombre del Tratamiento*</label>
              <input type="text" id="nombre" name="nombre" class="form-control" required>
            </div>
            <div class="form-group">
              <label for="duracion" class="form-label">Duración estimada</label>
              <input type="text" id="duracion" name="duracion" class="form-control" placeholder="Ej: 30 minutos">
            </div>
          </div>
          
          <div class="form-group">
            <label for="descripcion" class="form-label">Descripción*</label>
            <textarea id="descripcion" name="descripcion" class="form-control" rows="3" required></textarea>
          </div>
        </div>
        
        <div class="form-section">
          <h3 class="form-section-title">Fechas del Tratamiento</h3>
          <div class="form-row">
            <div class="form-group">
              <label for="fecha_inicio" class="form-label">Fecha de inicio</label>
              <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control">
            </div>
            <div class="form-group">
              <label for="fecha_fin" class="form-label">Fecha de finalización</label>
              <input type="date" id="fecha_fin" name="fecha_fin" class="form-control">
            </div>
          </div>
        </div>
        
        <div class="form-section">
          <div class="form-group">
            <label for="observaciones" class="form-label">Observaciones adicionales</label>
            <textarea id="observaciones" name="observaciones" class="form-control" rows="2"></textarea>
          </div>
        </div>
        
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Guardar Tratamiento</button>
        </div>
      </form>
      
    <?php else: ?>
      <!-- Vista de detalles del tratamiento -->
      <div class="treatment-details-card">
        <div class="treatment-header">
          <div>
            <h2 class="treatment-name"><?= htmlspecialchars($tratamiento['nombre']) ?></h2>
            <div class="treatment-meta">
              <span class="meta-item"><i class="icon icon-calendar"></i> <?= $tratamiento['fecha_inicio'] ?> a <?= $tratamiento['fecha_fin'] ?></span>
              <span class="meta-item"><i class="icon icon-clock"></i> <?= htmlspecialchars($tratamiento['duracion']) ?></span>
            </div>
          </div>
          <div class="treatment-actions">
            <button onclick="showEditForm()" class="btn btn-edit">
              <i class="icon icon-edit"></i> Editar
            </button>
            <a href="index.php?accion=eliminar_tratamiento&id=<?= $tratamiento['id_tratamiento'] ?>&id_cita=<?= $tratamiento['id_cita'] ?>" 
               onclick="return confirm('¿Estás seguro de eliminar este tratamiento?')" 
               class="btn btn-delete">
              <i class="icon icon-trash"></i> Eliminar
            </a>
          </div>
        </div>
        
        <div class="treatment-body">
          <div class="detail-group">
            <h4 class="detail-title">Descripción</h4>
            <p class="detail-content"><?= htmlspecialchars($tratamiento['descripcion']) ?></p>
          </div>
          
          <div class="detail-group">
            <h4 class="detail-title">Observaciones</h4>
            <p class="detail-content"><?= htmlspecialchars($tratamiento['observaciones']) ?></p>
          </div>
        </div>
      </div>
      
      <!-- Formulario de edición (modal) -->
      <div id="editModal" class="modal">
        <div class="modal-content">
          <div class="modal-header">
            <h3>Editar Tratamiento</h3>
            <span class="modal-close" onclick="hideEditForm()">&times;</span>
          </div>
          
          <form method="POST" action="index.php?accion=actualizar_tratamiento" class="modern-form">
            <input type="hidden" name="id_tratamiento" value="<?= $tratamiento['id_tratamiento'] ?>">
            <input type="hidden" name="id_cita" value="<?= $tratamiento['id_cita'] ?>">
            
            <div class="form-section">
              <h3 class="form-section-title">Información Básica</h3>
              <div class="form-row">
                <div class="form-group">
                  <label for="edit_nombre" class="form-label">Nombre del Tratamiento*</label>
                  <input type="text" id="edit_nombre" name="nombre" class="form-control" value="<?= htmlspecialchars($tratamiento['nombre']) ?>" required>
                </div>
                <div class="form-group">
                  <label for="edit_duracion" class="form-label">Duración estimada</label>
                  <input type="text" id="edit_duracion" name="duracion" class="form-control" value="<?= htmlspecialchars($tratamiento['duracion']) ?>">
                </div>
              </div>
              
              <div class="form-group">
                <label for="edit_descripcion" class="form-label">Descripción*</label>
                <textarea id="edit_descripcion" name="descripcion" class="form-control" rows="3" required><?= htmlspecialchars($tratamiento['descripcion']) ?></textarea>
              </div>
            </div>
            
            <div class="form-section">
              <h3 class="form-section-title">Fechas del Tratamiento</h3>
              <div class="form-row">
                <div class="form-group">
                  <label for="edit_fecha_inicio" class="form-label">Fecha de inicio</label>
                  <input type="date" id="edit_fecha_inicio" name="fecha_inicio" class="form-control" value="<?= $tratamiento['fecha_inicio'] ?>">
                </div>
                <div class="form-group">
                  <label for="edit_fecha_fin" class="form-label">Fecha de finalización</label>
                  <input type="date" id="edit_fecha_fin" name="fecha_fin" class="form-control" value="<?= $tratamiento['fecha_fin'] ?>">
                </div>
              </div>
            </div>
            
            <div class="form-section">
              <div class="form-group">
                <label for="edit_observaciones" class="form-label">Observaciones adicionales</label>
                <textarea id="edit_observaciones" name="observaciones" class="form-control" rows="2"><?= htmlspecialchars($tratamiento['observaciones']) ?></textarea>
              </div>
            </div>
            
            <div class="form-actions">
              <button type="button" class="btn btn-secondary" onclick="hideEditForm()">Cancelar</button>
              <button type="submit" class="btn btn-primary">Actualizar Tratamiento</button>
            </div>
          </form>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<style>
  /* Variables de color actualizadas */
  :root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    --neutral-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    --dark-color: #2c3e50;
    --light-color: #ffffff;
    --glass-bg: rgba(255, 255, 255, 0.25);
    --glass-border: rgba(255, 255, 255, 0.18);
    --text-muted: #6c757d;
    --border-radius: 16px;
    --border-radius-lg: 24px;
    --shadow-soft: 0 8px 32px rgba(31, 38, 135, 0.37);
    --shadow-hover: 0 12px 40px rgba(31, 38, 135, 0.45);
    --transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
  }
  
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }
  
  body {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    line-height: 1.6;
    color: var(--dark-color);
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
    background-attachment: fixed;
    min-height: 100vh;
  }
  
  /* Estructura principal */
  .treatment-wrapper {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  
  .treatment-content {
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid var(--glass-border);
    border-radius: var(--border-radius-lg);
    box-shadow: var(--shadow-soft);
    padding: 3rem;
    width: 100%;
    animation: fadeInUp 0.8s ease-out;
  }
  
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
  
  .treatment-main-title {
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 2.5rem;
    font-weight: 700;
    text-align: center;
    font-size: 2.5rem;
    letter-spacing: -0.5px;
  }
  
  /* Estilos del formulario */
  .modern-form {
    display: flex;
    flex-direction: column;
    gap: 2rem;
  }
  
  .form-section {
    background: var(--glass-bg);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid var(--glass-border);
    border-radius: var(--border-radius);
    padding: 2rem;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
  }
  
  .form-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--primary-gradient);
    opacity: 0;
    transition: var(--transition);
  }
  
  .form-section:hover::before {
    opacity: 1;
  }
  
  .form-section:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-hover);
  }
  
  .form-section-title {
    background: var(--secondary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1.5rem;
    font-size: 1.3rem;
    font-weight: 600;
  }
  
  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 1.5rem;
  }
  
  .form-group {
    position: relative;
  }
  
  .form-label {
    display: block;
    margin-bottom: 0.75rem;
    font-weight: 600;
    color: var(--dark-color);
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  
  .form-control {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid transparent;
    border-radius: var(--border-radius);
    font-size: 1rem;
    transition: var(--transition);
    background: var(--light-color);
    color: var(--dark-color);
    position: relative;
    z-index: 1;
  }
  
  .form-control::placeholder {
    color: var(--text-muted);
  }
  
  .form-control:focus {
    outline: none;
    border-image: var(--primary-gradient) 1;
    border-image-slice: 1;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    transform: translateY(-1px);
  }
  
  textarea.form-control {
    min-height: 120px;
    resize: vertical;
  }
  
  .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    margin-top: 2rem;
  }
  
  /* Botones modernos */
  .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 1rem 2rem;
    border-radius: var(--border-radius);
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    border: none;
    gap: 0.75rem;
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: relative;
    overflow: hidden;
  }
  
  .btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
  }
  
  .btn:hover::before {
    left: 100%;
  }
  
  .btn-primary {
    background: var(--primary-gradient);
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
  }
  
  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
  }
  
  .btn-secondary {
    background: var(--neutral-gradient);
    color: var(--dark-color);
    box-shadow: 0 4px 15px rgba(168, 237, 234, 0.4);
  }
  
  .btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(168, 237, 234, 0.6);
  }
  
  .btn-edit {
    background: var(--success-gradient);
    color: white;
    box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4);
  }
  
  .btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(79, 172, 254, 0.6);
  }
  
  .btn-delete {
    background: var(--danger-gradient);
    color: white;
    box-shadow: 0 4px 15px rgba(250, 112, 154, 0.4);
  }
  
  .btn-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(250, 112, 154, 0.6);
  }
  
  /* Tarjeta de detalles */
  .treatment-details-card {
    background: var(--glass-bg);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid var(--glass-border);
    border-radius: var(--border-radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-soft);
    transition: var(--transition);
  }
  
  .treatment-details-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
  }
  
  .treatment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 2rem;
    background: var(--glass-bg);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1px solid var(--glass-border);
    position: relative;
  }
  
  .treatment-header::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--primary-gradient);
  }
  
  .treatment-name {
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1rem;
    font-size: 1.8rem;
    font-weight: 700;
  }
  
  .treatment-meta {
    display: flex;
    gap: 2rem;
    color: var(--text-muted);
    font-size: 0.95rem;
  }
  
  .meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: var(--border-radius);
    border: 1px solid var(--glass-border);
  }
  
  .treatment-actions {
    display: flex;
    gap: 1rem;
  }
  
  .treatment-body {
    padding: 2rem;
  }
  
  .detail-group {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: var(--border-radius);
    border: 1px solid var(--glass-border);
    transition: var(--transition);
  }
  
  .detail-group:hover {
    transform: translateX(5px);
    box-shadow: 0 4px 20px rgba(31, 38, 135, 0.2);
  }
  
  .detail-title {
    background: var(--secondary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1rem;
    font-size: 1.2rem;
    font-weight: 600;
  }
  
  .detail-content {
    color: var(--dark-color);
    line-height: 1.7;
    font-size: 1.05rem;
  }
  
  /* Modal mejorado */
  .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease-out;
  }
  
  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }
  
  .modal-content {
    background: var(--glass-bg);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border);
    border-radius: var(--border-radius-lg);
    width: 90%;
    max-width: 900px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: var(--shadow-soft);
    animation: slideIn 0.4s ease-out;
  }
  
  @keyframes slideIn {
    from {
      transform: translateY(-50px);
      opacity: 0;
    }
    to {
      transform: translateY(0);
      opacity: 1;
    }
  }
  
  .modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 2rem;
    border-bottom: 1px solid var(--glass-border);
    background: var(--glass-bg);
    backdrop-filter: blur(25px);
    -webkit-backdrop-filter: blur(25px);
  }
  
  .modal-header h3 {
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-size: 1.5rem;
    font-weight: 700;
  }
  
  .modal-close {
    font-size: 2rem;
    cursor: pointer;
    color: var(--text-muted);
    transition: var(--transition);
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
  }
  
  .modal-close:hover {
    color: var(--dark-color);
    transform: rotate(90deg);
    background: rgba(255, 255, 255, 0.5);
  }
  
  /* Responsive */
  @media (max-width: 768px) {
    .treatment-wrapper {
      padding: 1rem;
    }
    
    .treatment-content {
      padding: 2rem;
    }
    
    .treatment-main-title {
      font-size: 2rem;
    }
    
    .form-row {
      grid-template-columns: 1fr;
      gap: 1rem;
    }
    
    .treatment-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 1.5rem;
    }
    
    .treatment-meta {
      flex-direction: column;
      gap: 1rem;
    }
    
    .treatment-actions {
      flex-direction: column;
      width: 100%;
    }
    
    .btn {
      width: 100%;
    }
  }
  
  @media (max-width: 480px) {
    .treatment-content {
      padding: 1.5rem;
    }
    
    .form-section {
      padding: 1.5rem;
    }
    
    .btn {
      padding: 0.75rem 1.5rem;
    }
  }
</style>

<script>
  function showEditForm() {
    document.getElementById('editModal').style.display = 'flex';
  }
  
  function hideEditForm() {
    document.getElementById('editModal').style.display = 'none';
  }
  
  // Cerrar modal al hacer clic fuera del contenido
  window.onclick = function(event) {
    const modal = document.getElementById('editModal');
    if (event.target == modal) {
      hideEditForm();
    }
  }
</script>