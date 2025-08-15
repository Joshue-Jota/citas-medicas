<?php
include 'views/masters/Menu.php';

// Mostrar mensajes de éxito/error
if (isset($_GET['mensaje'])) {
    echo "<div class='notification success'>" . htmlspecialchars($_GET['mensaje']) . "</div>";
}
if (isset($_GET['error'])) {
    echo "<div class='notification error'>" . htmlspecialchars($_GET['error']) . "</div>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Crear Usuario | Sistema Médico</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #050505;
            --secondary: #333;
            --accent: #0066ff;
            --light: #f9f9f9;
            --white: #ffffff;
            --border: 1px solid #e0e0e0;
            --radius: 0;
            --space-sm: 12px;
            --space-md: 24px;
            --space-lg: 48px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background-color: var(--white);
            color: var(--primary);
            line-height: 1.6;
            padding: var(--space-lg);
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .form-wrapper {
            background: var(--white);
            border: var(--border);
            padding: var(--space-lg);
        }

        .form-header {
            margin-bottom: var(--space-lg);
            padding-bottom: var(--space-md);
            border-bottom: var(--border);
        }

        .form-header h1 {
            font-size: 28px;
            font-weight: 500;
            letter-spacing: -0.5px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: var(--space-md);
            margin-bottom: var(--space-md);
        }

        .form-group {
            margin-bottom: var(--space-md);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--secondary);
        }

        .form-control {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: var(--border);
            background-color: var(--white);
            transition: all 0.2s ease;
            font-family: 'Space Grotesk', sans-serif;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
        }

        .form-text {
            font-size: 12px;
            color: var(--secondary);
            margin-top: 4px;
            font-style: italic;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 28px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: var(--border);
            background: var(--white);
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .btn i {
            margin-right: 8px;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .notification {
            padding: var(--space-md);
            margin-bottom: var(--space-md);
            font-size: 14px;
            display: flex;
            align-items: center;
        }

        .notification i {
            margin-right: var(--space-sm);
        }

        .success {
            background-color: #f0f9f0;
            border-left: 4px solid #4CAF50;
        }

        .error {
            background-color: #fff0f0;
            border-left: 4px solid #f44336;
        }

        .specialty-section {
            margin-top: var(--space-lg);
            padding-top: var(--space-md);
            border-top: var(--border);
        }

        .specialty-block {
            margin-bottom: var(--space-md);
            padding: var(--space-md);
            border: var(--border);
        }

        .btn-add {
            margin-bottom: var(--space-md);
            background: transparent;
            border: 1px dashed var(--secondary);
        }

        .btn-group {
            display: flex;
            gap: var(--space-sm);
            margin-top: var(--space-lg);
        }

        @media (max-width: 768px) {
            body {
                padding: var(--space-md);
            }
            
            .form-wrapper {
                padding: var(--space-md);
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
        <div class="form-wrapper">
            <div class="form-header">
                <h1>Crear nuevo usuario</h1>
            </div>
            
            <?php if (isset($_GET['mensaje'])): ?>
                <div class="notification success">
                    <i class="fas fa-check"></i> <?= htmlspecialchars($_GET['mensaje']) ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="notification error">
                    <i class="fas fa-exclamation"></i> <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>
            
            <form action="index.php?accion=guardar_usuario" method="POST" onsubmit="return validarFormulario();">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" class="form-control" name="nombre" id="nombre" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cedula">Cédula</label>
                        <input type="text" class="form-control" name="cedula" id="cedula" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="correo">Correo electrónico</label>
                        <input type="email" class="form-control" name="correo" id="correo" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="clave">Contraseña</label>
                        <input type="password" class="form-control" name="clave" id="clave" required>
                        <small class="form-text">Mínimo 8 caracteres</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="id_perfil">Perfil</label>
                        <select class="form-control" name="id_perfil" id="id_perfil" required>
                            <option value="">Seleccionar perfil</option>
                            <?php foreach ($perfiles as $perfil): ?>
                                <option value="<?= htmlspecialchars($perfil['id_perfil']) ?>"><?= htmlspecialchars($perfil['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select class="form-control" name="estado" id="estado" required>
                            <option value="A">Activo</option>
                            <option value="I">Inactivo</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="requiere_cambio">Cambio de contraseña</label>
                        <select class="form-control" name="requiere_cambio" id="requiere_cambio" required>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="fecha_nacimiento">Fecha de nacimiento</label>
                        <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="genero">Género</label>
                        <select class="form-control" name="genero" id="genero" required>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="text" class="form-control" name="telefono" id="telefono" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" class="form-control" name="direccion" id="direccion" required>
                </div>
                
                <div id="seccion_medico" class="specialty-section" style="display: none;">
                    <h3>Datos del médico</h3>
                    <h4>Disponibilidad por especialidad</h4>
                    
                    <div id="disponibilidad_container">
                        <div class="specialty-block">
                            <div class="form-group">
                                <label>Especialidad</label>
                                <select name="especialidad_fila[]" class="form-control select-especialidad" onchange="verificarOtraEspecialidad(this)">
                                    <option value="">Seleccionar especialidad</option>
                                    <?php foreach ($especialidades as $esp): ?>
                                        <option value="<?= htmlspecialchars($esp['id_especialidad']) ?>"><?= htmlspecialchars($esp['nombre']) ?></option>
                                    <?php endforeach; ?>
                                    <option value="otra">Otra...</option>
                                </select>
                                
                                <input type="text" name="nueva_especialidad[]" class="form-control input-otra-especialidad" placeholder="Especificar especialidad" style="display: none; margin-top: 12px;">
                            </div>
                            
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Días (selección múltiple)</label>
                                    <select name="dia_semana_fila_0[]" class="form-control" multiple>
                                        <option value="Lunes">Lunes</option>
                                        <option value="Martes">Martes</option>
                                        <option value="Miércoles">Miércoles</option>
                                        <option value="Jueves">Jueves</option>
                                        <option value="Viernes">Viernes</option>
                                        <option value="Sábado">Sábado</option>
                                        <option value="Domingo">Domingo</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Hora inicio</label>
                                    <input type="time" class="form-control" name="hora_inicio_fila[]">
                                </div>
                                
                                <div class="form-group">
                                    <label>Hora fin</label>
                                    <input type="time" class="form-control" name="hora_fin_fila[]">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-add" onclick="agregarBloqueEspecialidad()">
                        <i class="fas fa-plus"></i> Agregar especialidad
                    </button>
                </div>
                
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Guardar
                    </button>
                    <button type="button" class="btn btn-danger"  onclick="cancelarEdicion()">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Mantener exactamente los mismos scripts que en el original
    function validarFormulario() {
        const clave = document.getElementById('clave').value;
        if (clave.length < 8) {
            alert('La contraseña debe tener al menos 8 caracteres');
            return false;
        }
        return true;
    }

    document.getElementById('id_perfil').addEventListener('change', function () {
        document.getElementById('seccion_medico').style.display = (this.value === '7') ? 'block' : 'none';
    });

    let contadorEspecialidad = 1;

    function agregarBloqueEspecialidad() {
        const especialidades = <?= json_encode($especialidades) ?>;
        const container = document.getElementById('disponibilidad_container');

        const bloque = document.createElement('div');
        bloque.classList.add('specialty-block');

        // Crear opciones de especialidad
        let opciones = '<option value="">Seleccionar especialidad</option>';
        especialidades.forEach(e => {
            opciones += `<option value="${e.id_especialidad}">${e.nombre}</option>`;
        });

        bloque.innerHTML = `
            <div class="form-group">
                <label>Especialidad</label>
                <select name="especialidad_fila[]" class="form-control select-especialidad" onchange="verificarOtraEspecialidad(this)">
                    ${opciones}
                    <option value="otra">Otra...</option>
                </select>
                
                <input type="text" name="nueva_especialidad[]" class="form-control input-otra-especialidad" placeholder="Especificar especialidad" style="display: none; margin-top: 12px;">
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Días (selección múltiple)</label>
                    <select name="dia_semana_fila_${contadorEspecialidad}[]" class="form-control" multiple>
                        <option value="Lunes">Lunes</option>
                        <option value="Martes">Martes</option>
                        <option value="Miércoles">Miércoles</option>
                        <option value="Jueves">Jueves</option>
                        <option value="Viernes">Viernes</option>
                        <option value="Sábado">Sábado</option>
                        <option value="Domingo">Domingo</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Hora inicio</label>
                    <input type="time" class="form-control" name="hora_inicio_fila[]">
                </div>
                
                <div class="form-group">
                    <label>Hora fin</label>
                    <input type="time" class="form-control" name="hora_fin_fila[]">
                </div>
            </div>
        `;

        container.appendChild(bloque);
        contadorEspecialidad++;
    }

    function verificarOtraEspecialidad(select) {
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
        if (confirm("¿Estás seguro de que deseas cancelar? Se perderán todos los datos no guardados.")) {
            window.location.href = 'index.php?accion=usuarios';
        }
    }
    </script>
</body>
</html>