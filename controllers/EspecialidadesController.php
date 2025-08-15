<?php
require_once 'models/Especialidades.php';

class EspecialidadesController{
    private $model;

    public function __construct() {
        $this->model = new Especialidades();
    }

    public function index() {
        $especialidades = $this->model->getEspecialidad();
        require_once 'views/especialidad/inicio_especialidad.php';
    }

    public function crear() {
        require_once 'views/especialidad/crear_especialidad.php';
    }

    public function guardar(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $nombre = $_POST['nombre'];
            $this->model->create($nombre);
            header('Location: index.php?accion=especialidades');
            exit;
        }
    }

    public function editar(){
        $id = $_GET['id'];
        $especialidad = $this->model->getEspecialidadById($id);
        require_once 'views/especialidad/editar_especialidad.php';
    }

    public function actualizar(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $id = $_POST['id'];
            $nombre = $_POST['nombre'];
            $this->model->update($id, ['nombre' => $nombre]);
            header('Location: index.php?accion=especialidades');
            exit;
        }
    }

    public function eliminar(){
        $id = $_GET['id'];

        if ($this->model->delete($id)){
            header('Location: index.php?accion=especialidades');
        } else {
            echo "Error al eliminar la especialidad.";
        }
    }
}
?>