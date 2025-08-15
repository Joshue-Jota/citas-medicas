<?php 

    session_start();
     $accion = $_GET['accion'] ?? 'index'; // si no existe la variable accion, se le asigna el valor index   

    // Permitir ciertas acciones sin estar logueado
    $acciones_publicas = ['recuperar', 'procesar_recuperacion', 'cambiar_password_forzado'];

    if (!isset($_SESSION['usuario'])) {
        header('Location: /CitasMedicas/login.php');
        exit;
    }


    require_once 'controllers/UsuarioController.php';
    require_once 'controllers/RolController.php';
    require_once 'controllers/CitaController.php';
    require_once 'controllers/UsuarioController.php';
    require_once 'controllers/MenuController.php';
    require_once 'controllers/HistorialController.php';


    require_once 'controllers/EspecialidadesController.php';
    require_once 'controllers/TriajeController.php';
    require_once 'controllers/CitaController1.php';
    require_once 'controllers/DiagnosticoController.php';
    require_once 'controllers/TratamientoController.php';

    $controlleru = new UsuarioController();
    $controllerr = new RolController();
    $controllerc = new CitaController();
    $controllerm = new MenuController();
    $controllerd = new MenuController();
    $controllesp = new EspecialidadesController();
    $controlltria = new TriajeController();
    $controllcita1 = new CitaController1();
    $controlldiag = new DiagnosticoController();
    $controlltrat = new TratamientoController();
    //$controllerl = new LoginController();
    $historialController = new HistorialController(); // Añade esta línea


    $accion = $_GET['accion'] ?? 'index'; // si no existe la variable accion, se le asigna el valor index   

    switch ($accion){
        case 'index' :
            $controllerm->index(); // se llama el metodo index() de la clase MenuController
            break;
        case 'roles' :
            $controllerr->index(); // se llama el metodo index() de la clase RolController
            break;
        case 'rol' :
            $controllerr->index(); // se llama el metodo index() de la clase RolController
            break;
        case 'crear_rol' :
            $controllerr->crear(); // se llama el metodo crear() de la clase RolController
            break;
        case 'guardar_rol' :
            $controllerr->guardar(); // se llama el metodo guardar() de la clase RolController
            break;
        case 'editar_rol' :
            $controllerr->editar(); // se llama el metodo editar() de la clase RolController
            break;
        case 'actualizar_rol' :
            $controllerr->actualizar(); // se llama el metodo actualizar() de la clase RolController
            break;
        case 'eliminar_rol' :
            $controllerr->eliminar(); // se llama el metodo eliminar() de la clase RolController
            break;
        case 'inicio' :
            $controllerm->ventanaPrincipal(); // se llama el metodo ventanaPrincipal() de la clase MenuController
            break;

        // Usuarios
        case 'usuarios' :
            $controlleru->index(); // se llama el metodo index() de la clase UsuarioController
            break;
        case 'crear_usuario' :
            $controlleru->crearUsu(); // se llama el metodo index() de la clase UsuarioController
            break;
        case 'guardar_usuario' :
            $controlleru->guardar_usuario($_POST); // se llama el metodo index() de la clase UsuarioController
            break;
        case 'editar_usuario' :
            $controlleru->editarUsu($_GET['id']); // se llama el metodo editarUsu() de la clase UsuarioController
            break;
        case 'update_usuario' :
            $controlleru->updateUsuario($_GET['id'] ,$_POST); // se llama el metodo updateUsuario() de la clase UsuarioController
            break;
        case 'eliminar_usuario' :
            $controlleru->eliminarUsuario($_GET['id']); // se llama el metodo eliminarUsu() de la clase UsuarioController
            break;
        case 'update_clave':
            //$controlleru->update_clave($_GET['id_usuario'], $_POST);
            break;
        case 'usuarios':
            $controlleru->index(); // este método debe listar los usuarios
            break;

        //citas medicas
        case 'citas':
            $controllerc->index();
            break;
        case 'getCitasJson':
            $controllerc->getCitasJson();
            break;
        case 'editarcita':
            $controllerc->actualizarCita();
            break;
        case 'crearcita':
            $controllerc->crearcita();
            break;
        case 'getMedicosJson':
            $controllerc->getMedicosJson();
            break;
        case 'getHorariosJson':
            $controllerc->getHorariosJson();
            break;


        //citas ricardo
        // En el switch case del index.php, añade:
        case 'get_citas_json':
            $controllerCita->get_citas_json();
            break;
        case 'get_cita_json':
            $controllerCita->get_cita_json();
            break;
        case 'create_cita':
            $controllerCita->create_cita();
            break;
        case 'update_cita':
            $controllerCita->update_cita();
            break;
        case 'delete_cita':
            $controllerCita->delete_cita();
            break;

         //Cambiar contraseña
        case 'cambiar_password_forzado':
            //$controlleru->cambiar_password_forzado();
            break;
        case 'procesar_cambio_forzado':
            //$controlleru->procesar_cambio_forzado();
            break;
        case 'recuperar':
            //$controlleru->recuperar();
            break;
        case 'procesar_recuperacion':
            //$controlleru->procesar_recuperacion();
            break;


        //Especialidades
        case 'especialidades':
            $controllesp->index(); // se llama el metodo index() de la clase EspecialidadesController
            break;
        case 'crear_especialidad':
            $controllesp->crear(); // se llama el metodo crear() de la clase EspecialidadesController
            break;
        case 'guardar_especialidad':
            $controllesp->guardar(); // se llama el metodo guardar() de la clase EspecialidadesController
            break;
        case 'editar_especialidad':
            $controllesp->editar(); // se llama el metodo editar() de la clase EspecialidadesController
            break;
        case 'actualizar_especialidad':
            $controllesp->actualizar(); // se llama el metodo actualizar() de la clase
            break;
        case 'eliminar_especialidad':
            $controllesp->eliminar(); // se llama el metodo eliminar() de la clase EspecialidadesController
            break;

        //Triaje
        case 'triaje':
            $controlltria->index();
            break;
        case 'crear_triaje':
            $controlltria->crear();
            break;
        case 'guardar_triaje':
            $controlltria->guardar();
            break;
        case 'editar_triaje':
            $controlltria->editar();
            break;
        case 'actualizar_triaje':
            $controlltria->actualizar();
            break;
        case 'eliminar_triaje':
            $controlltria->eliminar();
            break;
        
        //Tabla Citas
        case 'ver_citas':
            $controllcita1->index();
            break;

        case 'finalizar_cita':
            $controllcita1->finalizar();
            break;

        // Diagnóstico
        case 'inicio_diagnostico':
            $controlldiag->inicio();
            break;

        case 'guardar_diagnostico':
            $controlldiag->guardar();
            break;

        case 'actualizar_diagnostico':
            $controlldiag->actualizar();
            break;

        case 'eliminar_diagnostico':
            $controlldiag->eliminar();
            break;

        // Tratamiento
        case 'inicio_tratamiento':
            $controlltrat->inicio();
            break;

        case 'guardar_tratamiento':
            $controlltrat->guardar();
            break;

        case 'actualizar_tratamiento':
            $controlltrat->actualizar();
            break;

        case 'eliminar_tratamiento':
            $controlltrat->eliminar();
            break;

       // Historial Clínico
// Luego modifica los cases:
case 'ver_historial':
    $historialController->index();
    break;
case 'generar_pdf_individual':
    $historialController->generarPDFIndividual();
    break;


    // Agrega este nuevo case
        case 'buscarPacientePorCedula':
            $controllerc->buscarPacientePorCedula();
            break;
        case 'crear_paciente_desde_agenda':
            $controlleru->crearPacienteDesdeAgenda();
            break;
        case 'guardar_paciente_desde_agenda':
            $controlleru->guardarPacienteDesdeAgenda($_POST);
            break;
            case 'generar_pdf_cita':
    $controller = new CitaController1();
    $controller->generarPDFCita();
    break;
}

?>