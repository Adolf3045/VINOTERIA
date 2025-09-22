<?php
require_once __DIR__ . '/../Modelo/Model.php';
require_once __DIR__ . '/controllerHome.php';

$controller = new controllerHome();
$idc = $_REQUEST['idc'] ?? null;

switch ($idc) {
    case "CONTACTO":
        $controller->contacto();
        break;
    case "GUARDAR":
        $controller->guardar();
        break;
    case "CRUD":
        $controller->crud();
        break;
    case "INICIOSESION":
        $controller->inicioSesion();
        break;
    case "CERRARSESION":
        $controller->cerrarsesion();
        break;
    case "INICIO":
        $controller->inicio();
        break;
    case "AUTENTIFICA":
        $controller->autentificacion($_REQUEST);
        break;
    case "INICIOADMIN":
        $controller->incioadmin();
        break;
    case "ADMINISTRADOR":
        $controller->admin();
        break;
    case "REGISTROPRODUCTO":
        $controller->registroproducto();
        break;
    case "GUARDARPRODUCTO":
        $controller->guardarproducto($_REQUEST, $_FILES);
        break;
    case "LISTARPRODUCTO":
        $controller->listarproducto();
        break;
    case "EDITARPRODUCTO":
        $controller->editarproducto($_REQUEST, $_FILES);
        break;
    case "ELIMINARPRODUCTO":
        $controller->eliminarproducto($_REQUEST['id']);
        break;
    case "VERPRODUCTO":
        $controller->verproducto((int) $_REQUEST['id']);
        break;
    case "VINOS":
        $filtro = $_REQUEST['filter'] ?? null;
        if ($filtro) {
            $controller->mostrarPorCategoria($filtro);
        } else {
            $controller->inicio();
        }
        break;
        case "ANADIRCAR":
            $controller->anaCar((int)($_REQUEST['id'] ?? 0), (int)($_REQUEST['qty'] ?? 1));
            break;
        
        case "VERCAR":
            $controller->verCar();
            break;
        
        case "ACTCAR":
            $controller->actCar($_REQUEST['quantities'] ?? []);
            break;
        
        case "QUITARCAR":
            $controller->quitarCart((int)($_REQUEST['id'] ?? 0));
            break;

        case "COMPRAR":
                $controller->comprarCarrito();
                break;
        case "REGISTROUSUARIO":
                    $controller->registrousuario();
                    break;        
        case "GUARDARUSUARIO":
                        $controller->guardarusuario($_REQUEST);
                        break;       
        case "LISTARUSUARIO":
                $controller->listarusuario();
                            break;   
        case "EDITARUSUARIO":
               $controller->editarusuario($_REQUEST);
                                break;   
        case "BUSQUEDAUSUARIO":
         $controller->busquedausuario($_REQUEST['id'] ?? 0);
                                    break;           
         case "ELIMINARUSUARIO":
        $controller->eliminarusuario($_REQUEST['id'] ?? 0);
        break;                         
    default:
        $controller->inicio();
        break;
}
?>