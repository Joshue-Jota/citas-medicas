<?php 
require_once __DIR__ . '/../models/MenuModel.php';

class MenuController 
{ 
    public function construirMenu($idPerfil) 
    { 
        $modelo = new MenuModel(); 
        $datos = $modelo->obtenerMenuPorPerfil($idPerfil); 
        $menuData = []; 
        foreach ($datos as $fila) 
        { 
            $menuData[$fila['menu']][] = [ 'nombre' => $fila['submenu'], 'id_sub_menu' => $fila['id_sub_menu'] ];
        } 
        return $menuData; 
    } 
    public function accionesPorSubmenu($idPerfil, $idSubmenu) 
    { 
        $modelo = new MenuModel(); 
        return $modelo->obtenerAccionesPorSubmenu($idPerfil, $idSubmenu); 
    } 

    public function index()
    {
        require_once 'Login.php';
    }

    public function ventanaPrincipal()
    {
        require_once 'Inicio.php';
    }

} 
?>