<?php
require_once 'models/Diagnostico.php';

class DiagnosticoController {
    private $model;

    public function __construct() {
        $this->model = new Diagnostico();
    }

    public function inicio() {
        $id_cita = $_GET['id'];
        $diagnostico = $this->model->getByCita($id_cita);
        require_once 'views/diagnostico/inicio_diagnostico.php';
    }

    public function guardar() {
        $data = [
            'id_cita' => $_POST['id_cita'],
            'descripcion' => $_POST['descripcion'],
            'receta' => $_POST['receta']
        ];
        $this->model->create($data);
        header("Location: index.php?accion=inicio_diagnostico&id={$data['id_cita']}");
    }

    public function actualizar() {
        $id = $_POST['id_diagnostico'];
        $data = [
            'descripcion' => $_POST['descripcion'],
            'receta' => $_POST['receta']
        ];
        $this->model->update($id, $data);
        header("Location: index.php?accion=inicio_diagnostico&id={$_POST['id_cita']}");
    }

    public function eliminar() {
        $id = $_GET['id'];
        $id_cita = $_GET['id_cita'];
        $this->model->delete($id);
        header("Location: index.php?accion=inicio_diagnostico&id={$id_cita}");
    }
}
