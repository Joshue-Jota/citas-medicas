<?php
require_once 'models/Triaje.php';
require_once 'models/Usuario.php'; // Para cargar pacientes

class TriajeController {
    private $model;

    public function __construct() {
        $this->model = new Triaje();
    }

    public function index() {
        $triajes = $this->model->getTriajes();
        require_once 'views/triaje/inicio_triaje.php';
    }

    public function crear() {
        $usuariosModel = new Usuario(); // Asumimos que tienes este modelo
        $pacientes = $usuariosModel->getPacientes(); // Solo los perfil de paciente
        require_once 'views/triaje/crear_triaje.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
            header("Location: index.php?accion=triaje");
            exit;
        }
    }

    public function editar() {
        $id = $_GET['id'];
        $triaje = $this->model->getById($id);

        $usuariosModel = new Usuario();
        $pacientes = $usuariosModel->getPacientes();

        require_once 'views/triaje/editar_triaje.php';
    }

    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id_triaje'];
            $this->model->update($id, $_POST);
            header("Location: index.php?accion=triaje");
            exit;
        }
    }

    public function eliminar() {
        $id = $_GET['id'];
        $this->model->delete($id);
        header("Location: index.php?accion=triaje");
        exit;
    }
}
?>