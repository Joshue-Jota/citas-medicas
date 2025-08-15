<?php include 'views/masters/Menu.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Usuario | Sistema Médico</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #2563eb;
      --primary-light: #3b82f6;
      --secondary: #64748b;
      --success: #10b981;
      --danger: #ef4444;
      --warning: #f59e0b;
      --light: #f8fafc;
      --dark: #1e293b;
      --gray: #94a3b8;
      --white: #ffffff;
      --border-radius: 6px;
      --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
      --transition: all 0.15s ease-in-out;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--light);
      color: var(--dark);
      line-height: 1.5;
      padding: 2rem;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
    }

    .card {
      background: var(--white);
      border-radius: var(--border-radius);
      box-shadow: var(--shadow-sm);
      overflow: hidden;
      border: 1px solid #e2e8f0;
    }

    .card-header {
      padding: 1.5rem;
      border-bottom: 1px solid #e2e8f0;
    }

    .card-header h4 {
      font-size: 1.25rem;
      font-weight: 600;
      color: var(--dark);
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .card-body {
      padding: 1.5rem;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 1.5rem;
      margin-bottom: 1.5rem;
    }

    .form-group {
      margin-bottom: 1.25rem;
    }

    label {
      display: block;
      margin-bottom: 0.5rem;
      font-size: 0.875rem;
      font-weight: 500;
      color: var(--dark);
    }

    .form-control, .form-select {
      width: 100%;
      padding: 0.75rem 1rem;
      font-size: 0.875rem;
      border: 1px solid #e2e8f0;
      border-radius: var(--border-radius);
      background-color: var(--white);
      transition: var(--transition);
      font-family: 'Inter', sans-serif;
    }

    .form-control:focus, .form-select:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-select {
      appearance: none;
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 0.75rem center;
      background-size: 1rem;
    }

    select[multiple].form-select {
      height: auto;
      background-image: none;
      padding: 0.5rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.75rem 1.5rem;
      font-size: 0.875rem;
      font-weight: 500;
      border-radius: var(--border-radius);
      cursor: pointer;
      transition: var(--transition);
      border: none;
      text-decoration: none;
      gap: 0.5rem;
    }

    .btn-primary {
      background-color: var(--primary);
      color: var(--white);
    }

    .btn-primary:hover {
      background-color: var(--primary-light);
    }

    .btn-secondary {
      background-color: var(--secondary);
      color: var(--white);
    }

    .btn-secondary:hover {
      background-color: #475569;
    }

    .btn-danger {
      background-color: var(--danger);
      color: var(--white);
    }

    .btn-group {
      display: flex;
      gap: 1rem;
      margin-top: 2rem;
      justify-content: flex-end;
    }

    .specialty-block {
      background: rgba(245, 158, 11, 0.05);
      border-radius: var(--border-radius);
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      border: 1px dashed rgba(245, 158, 11, 0.3);
    }

    .doctor-section {
      margin-top: 2rem;
      padding-top: 1.5rem;
      border-top: 1px solid #e2e8f0;
    }

    .doctor-section h3 {
      font-size: 1.125rem;
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .input-otra-especialidad {
      margin-top: 0.75rem;
    }

    .icon {
      width: 1.25rem;
      height: 1.25rem;
    }

    .small-text {
      font-size: 0.75rem;
      color: var(--gray);
      margin-top: 0.25rem;
    }

    @media (max-width: 768px) {
      body {
        padding: 1rem;
      }
      
      .btn-group {
        flex-direction: column;
      }
      
      .btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>
<div class="container">
  <div class="card">
    <div class="card-header">
      <h4><i class="fas fa-user-edit icon"></i> Editar Usuario</h4>
    </div>
    <div class="card-body">
      <form action="index.php?accion=update_usuario&id=<?= $usuario['id_usuario'] ?>" method="POST">
        <div class="form-grid">
          <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($usuario["nombre"]) ?>" class="form-control" required>
          </div>
          
          <div class="form-group">
            <label>Cédula</label>
            <input type="text" name="cedula" value="<?= htmlspecialchars($usuario["cedula"]) ?>" class="form-control" required>
          </div>
          
          <div class="form-group">
            <label>Correo Electrónico</label>
            <input type="email" name="correo" value="<?= htmlspecialchars($usuario["correo"]) ?>" class="form-control" required>
          </div>
          
          <div class="form-group">
            <label>Contraseña</label>
            <input type="password" name="clave" value="<?= htmlspecialchars($usuario["clave"]) ?>" class="form-control" readonly>
            <span class="small-text">La contraseña está encriptada</span>
          </div>
          
          <div class="form-group">
            <label>Perfil</label>
            <select name="id_perfil" class="form-select" required>
              <option value="">Seleccione un perfil</option>
              <?php foreach ($perfiles as $perfil): ?>
                <option value="<?= $perfil['id_perfil'] ?>" <?= $usuario['id_perfil'] == $perfil['id_perfil'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($perfil['nombre']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="form-group">
            <label>Estado</label>
            <select name="estado" class="form-select" required>
              <option value="A" <?= $usuario['estado'] == 'A' ? 'selected' : '' ?>>Activo</option>
              <option value="I" <?= $usuario['estado'] == 'I' ? 'selected' : '' ?>>Inactivo</option>
            </select>
          </div>
          
          <div class="form-group">
            <label>¿Requiere cambio de contraseña?</label>
            <select name="requiere_cambio" class="form-select" required>
              <option value="1" <?= $usuario['requiere_cambio'] == 1 ? 'selected' : '' ?>>Sí</option>
              <option value="0" <?= $usuario['requiere_cambio'] == 0 ? 'selected' : '' ?>>No</option>
            </select>
          </div>
          
          <div class="form-group">
            <label>Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" value="<?= htmlspecialchars($usuario["fecha_nacimiento"]) ?>" class="form-control" required>
          </div>
          
          <div class="form-group">
            <label>Género</label>
            <select name="genero" class="form-select" required>
              <option value="Masculino" <?= $usuario['genero'] == 'Masculino' ? 'selected' : '' ?>>Masculino</option>
              <option value="Femenino" <?= $usuario['genero'] == 'Femenino' ? 'selected' : '' ?>>Femenino</option>
            </select>
          </div>
          
          <div class="form-group">
            <label>Teléfono</label>
            <input type="text" name="telefono" value="<?= htmlspecialchars($usuario["telefono"]) ?>" class="form-control" required>
          </div>
          
          <div class="form-group">
            <label>Dirección</label>
            <input type="text" name="direccion" value="<?= htmlspecialchars($usuario["direccion"]) ?>" class="form-control" required>
          </div>
        </div>

        <!-- Sección médico -->
        <div id="seccion_medico" class="doctor-section" style="display: <?= ($usuario['id_perfil'] == 7) ? 'block' : 'none' ?>;">
          <h3><i class="fas fa-user-md icon"></i> Datos del Médico</h3>
          <div id="medico_container"></div>
          <button type="button" class="btn btn-primary" onclick="agregarBloque()">
            <i class="fas fa-plus icon"></i> Agregar especialidad
          </button>
        </div>

        <div class="btn-group">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save icon"></i> Guardar Cambios
          </button>
          <button type="button" class="btn btn-secondary" onclick="cancelarEdicion()">
            <i class="fas fa-times icon"></i> Cancelar
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    const especialidades = <?= json_encode($especialidades) ?>;
    let cont = 0;
    const medContainer = document.getElementById('medico_container');

    // Función para crear un bloque
    function crearBloque(selectedId='', diasSel=[], horaIni='', horaFin='') {
      const div = document.createElement('div');
      div.classList.add('specialty-block');
      div.dataset.idx = cont;

      let opts = `<option value="">Seleccione una especialidad</option>`;
      especialidades.forEach(e => {
        opts += `<option value="${e.id_especialidad}" ${e.id_especialidad==selectedId?'selected':''}>
                  ${e.nombre}</option>`;
      });
      opts += '<option value="otra">Otra...</option>';

      div.innerHTML = `
        <div class="form-group">
          <label>Especialidad</label>
          <select name="especialidad_fila[]" class="form-select" onchange="verOpcion(this)">
            ${opts}
          </select>
          <input type="text" name="nueva_especialidad[]" class="form-control input-otra-especialidad" 
                 style="display:none;" placeholder="Especificar especialidad">
        </div>
        
        <div class="form-grid">
          <div class="form-group">
            <label>Días (Ctrl + clic para múltiple selección)</label>
            <select name="dias_fila_${cont}[]" class="form-select" multiple>
              ${['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'].map(d =>
                `<option value="${d}" ${diasSel.includes(d)?'selected':''}>${d}</option>`
              ).join('')}
            </select>
          </div>
          
          <div class="form-group">
            <label>Hora inicio</label>
            <input type="time" name="hora_inicio_fila[]" value="${horaIni}" class="form-control">
          </div>
          
          <div class="form-group">
            <label>Hora fin</label>
            <input type="time" name="hora_fin_fila[]" value="${horaFin}" class="form-control">
          </div>
        </div>
        
        <button type="button" class="btn btn-danger" onclick="this.closest('.specialty-block').remove()">
          <i class="fas fa-trash icon"></i> Eliminar
        </button>
      `;
      medContainer.appendChild(div);
      cont++;
    }

    // Mostrar bloques existentes
    <?php
    foreach ($esp_medico as $index => $e) {
      $bloqueDias = array_filter($disp_medico, fn($d)=>$d['dia_semana'] && true && $d['id_medico']==$usuario['id_usuario']);
      $dias = [];
      $hi = $hf = '';
      foreach ($disp_medico as $d) {
        if ($d['id_medico']==$usuario['id_usuario']) {
          $dias[] = $d['dia_semana'];
          $hi = $d['hora_inicio'];
          $hf = $d['hora_fin'];
        }
      }
      echo "crearBloque('{$e['id_especialidad']}',".json_encode($dias).",'{$hi}','{$hf}');";
    }
    ?>
    
    document.querySelector('select[name="id_perfil"]').addEventListener('change', e => {
      document.getElementById('seccion_medico').style.display = (e.target.value=='7')?'block':'none';
    });

    function agregarBloque() {
      crearBloque();
    }
    
    function verOpcion(select) {
      const input = select.parentElement.querySelector('.input-otra-especialidad');
      if (select.value === "otra") {
        input.style.display = 'block';
        input.required = true;
      } else {
        input.style.display = 'none';
        input.required = false;
        input.value = '';
      }
    }

    function cancelarEdicion() {
      if (confirm("¿Estás seguro de que deseas cancelar los cambios? Se perderán todos los datos no guardados.")) {
        window.location.href = 'index.php?accion=usuarios';
      }
    }
</script>
</body>
</html>