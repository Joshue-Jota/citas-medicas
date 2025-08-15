<?php

    require_once 'config/Database.php';

    class Menu{

        private $conn;

        private $tableusu = "usuario";
        private $tablerecu = "recuperar_contrasena";
        private $tableperm = "permiso";
        private $tableperf = "perfil";
        private $tableacc = "acciones";
        private $tablecita = "cita";
        private $tablediag = "diagnostico";
        private $tabledisp = "disponibilidad";
        private $tableesp = "especialidad";
        private $tablehis = "historial_clinico";
        private $tablemees = "medico_especialidad";
        private $tablemen = "menu";
        private $tablesub = "sub_menu";
        private $tablesubacc = "sub_menu_accion";
        private $tabletrata = "tratamiento";
        private $tabletri = "triaje";

    }

?>