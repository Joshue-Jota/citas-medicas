<?php
include 'views/masters/Menu.php';
?>

<style>
    .patient-container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    .patient-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }

    .patient-card-inner {
        background: white;
        border-radius: 18px;
        padding: 0;
        overflow: hidden;
    }

    .patient-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        text-align: center;
        position: relative;
    }

    .patient-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        opacity: 0.3;
    }

    .patient-header h1 {
        margin: 0;
        font-size: 2.5rem;
        font-weight: 300;
        position: relative;
        z-index: 1;
    }

    .patient-header h1 i {
        background: rgba(255,255,255,0.2);
        padding: 0.8rem;
        border-radius: 50%;
        margin-right: 1rem;
        font-size: 1.8rem;
    }

    .alert-modern {
        margin: 1.5rem 2rem;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        border: none;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .alert-modern.alert-success {
        background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
        color: #2d5a27;
    }

    .alert-modern.alert-error {
        background: linear-gradient(135deg, #fc466b 0%, #3f5efb 100%);
        color: white;
    }

    .patient-form {
        padding: 2rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .form-group-modern {
        margin-bottom: 1.5rem;
    }

    .form-label-modern {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 0.8rem;
        font-size: 0.95rem;
    }

    .form-label-modern i {
        color: #667eea;
        font-size: 1.1rem;
    }

    .form-input-modern {
        width: 100%;
        padding: 0.9rem 1.2rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .form-input-modern:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .form-input-modern:hover {
        border-color: #cbd5e0;
        background: white;
    }

    .form-select-modern {
        width: 100%;
        padding: 0.9rem 1.2rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .form-select-modern:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .form-row-full {
        grid-column: 1 / -1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    .btn-group-modern {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid #e2e8f0;
    }

    .btn-modern {
        padding: 0.9rem 2rem;
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 160px;
        justify-content: center;
    }

    .btn-primary-modern {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-primary-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    .btn-secondary-modern {
        background: #e2e8f0;
        color: #4a5568;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-secondary-modern:hover {
        background: #cbd5e0;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .floating-icons {
        position: absolute;
        top: 20px;
        right: 30px;
        opacity: 0.1;
        font-size: 3rem;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        .form-row-full {
            grid-template-columns: 1fr;
        }
        
        .btn-group-modern {
            flex-direction: column;
            align-items: center;
        }
        
        .patient-header h1 {
            font-size: 2rem;
        }
    }
</style>

<div class="patient-container">
    <div class="patient-card">
        <div class="patient-card-inner">
            <div class="patient-header">
                <h1><i class="fas fa-user-plus"></i> Crear Nuevo Paciente</h1>
                <div class="floating-icons">
                    <i class="fas fa-heartbeat"></i>
                </div>
            </div>
            
            <?php if (isset($_GET['mensaje'])): ?>
                <div class="alert-modern alert-success">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_GET['mensaje']) ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert-modern alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']) ?>
                </div>
            <?php endif; ?>
            
            <form action="index.php?accion=guardar_paciente_desde_agenda" method="POST" class="patient-form">
                <div class="form-grid">
                    <div class="form-group-modern">
                        <label for="nombre" class="form-label-modern">
                            <i class="fas fa-user"></i> Nombre:
                        </label>
                        <input type="text" class="form-input-modern" name="nombre" id="nombre" required>
                    </div>
                    
                    <div class="form-group-modern">
                        <label for="cedula" class="form-label-modern">
                            <i class="fas fa-id-card"></i> Cédula:
                        </label>
                        <input type="text" class="form-input-modern" name="cedula" id="cedula" 
                               value="<?= htmlspecialchars($cedula) ?>" required>
                    </div>
                    
                    <div class="form-group-modern">
                        <label for="correo" class="form-label-modern">
                            <i class="fas fa-envelope"></i> Correo Electrónico:
                        </label>
                        <input type="email" class="form-input-modern" name="correo" id="correo" required>
                    </div>
                    
                    <div class="form-group-modern">
                        <label for="fecha_nacimiento" class="form-label-modern">
                            <i class="fas fa-birthday-cake"></i> Fecha de nacimiento:
                        </label>
                        <input type="date" class="form-input-modern" name="fecha_nacimiento" id="fecha_nacimiento" required>
                    </div>
                    
                    <div class="form-group-modern">
                        <label for="genero" class="form-label-modern">
                            <i class="fas fa-venus-mars"></i> Género:
                        </label>
                        <select class="form-select-modern" name="genero" id="genero" required>
                            <option value="Masculino">Masculino</option>
                            <option value="Femenino">Femenino</option>
                        </select>
                    </div>
                    
                    <div class="form-group-modern">
                        <label for="telefono" class="form-label-modern">
                            <i class="fas fa-phone"></i> Teléfono:
                        </label>
                        <input type="text" class="form-input-modern" name="telefono" id="telefono" required>
                    </div>
                    
                    <div class="form-row-full">
                        <div class="form-group-modern">
                            <label for="direccion" class="form-label-modern">
                                <i class="fas fa-map-marker-alt"></i> Dirección:
                            </label>
                            <input type="text" class="form-input-modern" name="direccion" id="direccion" required>
                        </div>
                    </div>
                </div>
                
                <input type="hidden" name="id_perfil" value="8">
                <input type="hidden" name="estado" value="A">
                <input type="hidden" name="requiere_cambio" value="1">
                
                <div class="btn-group-modern">
                    <button type="submit" class="btn-modern btn-primary-modern">
                        <i class="fas fa-save"></i> Guardar Paciente
                    </button>
                    <a href="javascript:history.back()" class="btn-modern btn-secondary-modern">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>