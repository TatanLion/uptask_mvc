<?php 

namespace Controllers;

use Model\Proyecto;
use Model\Tarea;

class TareaController {

    public static function index(){
        
        session_start();
        isAuth();

        $proyectoId = $_GET['id'];
        if(!$proyectoId) header('Location: /dashboard');

        $proyecto = Proyecto::where('url', $proyectoId);
        if(!$proyecto || $proyecto->propietarioId !== $_SESSION['id']) header('Location: /404');
        
        $tareas = Tarea::belongsTo('proyectoId', $proyecto->id);
         
        $respuesta = [
            'tareas' => $tareas
        ];

        echo json_encode($respuesta);
    }

    public static function crear(){
        session_start();

        isAuth();

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $proyectoId = $_POST['proyectoId'];

            $proyecto = Proyecto::where('url', $proyectoId);

            if(!$proyecto || $proyecto->propietarioId !== $_SESSION['id']){
                $respuesta = [
                    'tipo' => 'error',
                    'mensaje' => 'Hubo un error al guardar la tarea'
                ];
                // Enviamos una respuesta que pueda leer js para el usuario
                echo json_encode($respuesta);
                return;
            }
            // Instancia y creadición de tarea
            $tarea = new Tarea($_POST);
            $tarea->proyectoId = $proyecto->id;
            $resultado = $tarea->guardar();
            $respuesta = [
                'id' => $resultado['id'],
                'tipo' => 'exito',
                'mensaje' => 'Tarea creada correctamente',
                'proyectoId' => $proyecto->id,
            ];
            echo json_encode($respuesta);
        }
    }

    public static function actualizar(){
        session_start();
        isAuth();
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            
            $proyectoId = $_POST['proyectoId'];

            $proyecto = Proyecto::where('url', $proyectoId);

            if(!$proyecto || $proyecto->propietarioId !== $_SESSION['id']){
                $respuesta = [
                    'tipo' => 'error',
                    'mensaje' => 'Hubo un error al actualizar el estado de la tarea'
                ];
                echo json_encode($respuesta);
                return;
            }

            $tarea = new Tarea($_POST);
            $tarea->proyectoId = $proyecto->id;
            $resultado = $tarea->guardar();
            if($resultado){
                $respuesta = [
                    'tipo' => 'exito',
                    'id' => $tarea->id,
                    'proyectoId' => $proyecto->id,
                    'mensaje' => 'Tarea actualizada correctamente',
                ];
                echo json_encode($respuesta);
            }

        }
    }

    public static function eliminar(){
        session_start();
        isAuth();

        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $proyectoId = $_POST['proyectoId'];

            $proyecto = Proyecto::where('url', $proyectoId);

            if(!$proyecto || $proyecto->propietarioId !== $_SESSION['id']){
                $respuesta = [
                    'tipo' => 'error',
                    'mensaje' => 'Hubo un error al actualizar el estado de la tarea'
                ];
                echo json_encode($respuesta);
                return;
            }

            $tarea = new Tarea($_POST);
            $resultado = $tarea->eliminar();
            if($resultado){
                $respuesta = [
                    'tipo' => 'exito',
                    'mensaje' => 'Tarea eliminada correctamente',
                ];
                echo json_encode($respuesta);
            } else {
                $respuesta = [
                    'tipo' => 'error',
                    'mensaje' => 'Hubo un error al eliminar la tarea'
                ];
                echo json_encode($respuesta);
            }

        }
    }

}