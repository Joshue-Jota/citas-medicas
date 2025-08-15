<?php
require_once 'models/Tratamiento.php';

class TratamientoController {
    private $model;

    public function __construct() {
        $this->model = new Tratamiento();
    }

    public function inicio() {
        $id_cita = $_GET['id'];
        $tratamiento = $this->model->getByCita($id_cita);
        require_once 'views/tratamiento/inicio_tratamiento.php';
    }

    public function guardar() {
        $data = $_POST;
        $this->model->create($data);
        header("Location: index.php?accion=inicio_tratamiento&id={$data['id_cita']}");
    }

    public function actualizar() {
        $id = $_POST['id_tratamiento'];
        $this->model->update($id, $_POST);
        header("Location: index.php?accion=inicio_tratamiento&id={$_POST['id_cita']}");
    }

    public function eliminar() {
        $id = $_GET['id'];
        $id_cita = $_GET['id_cita'];
        $this->model->delete($id);
        header("Location: index.php?accion=inicio_tratamiento&id={$id_cita}");
    }
}
