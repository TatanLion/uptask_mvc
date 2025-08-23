<?php

namespace Controllers;

use Model\Proyecto;
use Model\Usuario;
use MVC\Router;

class DashboardController
{

    public static function index(Router $router)
    {
        session_start();
        isAuth();

        // Obtener proyectos segun propietarioId
        $id = $_SESSION['id'];
        $proyectos = Proyecto::belongsTo('propietarioId', $id);

        $router->render('dashboard/index', [
            'title' => 'Proyectos',
            'proyectos' => $proyectos,
        ]);
    }

    public static function crear_proyecto(Router $router)
    {

        session_start();
        isAuth();

        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $proyecto = new Proyecto($_POST);

            $alertas = $proyecto->validarProyecto();

            if (empty($alertas)) {

                // Generar una URL unica
                $proyecto->url = md5(uniqid());

                // Propietario del proyecto
                $proyecto->propietarioId = $_SESSION['id'];

                // Guardar info en BD
                $proyecto->guardar();

                // Redireccionar al proyecto creado
                header('Location: /proyecto?id=' . $proyecto->url);
            }
        }

        $router->render('dashboard/crear-proyecto', [
            'title' => 'Crear Proyecto',
            'alertas' => $alertas
        ]);
    }

    public static function proyecto(Router $router)
    {

        session_start();
        isAuth();

        // Validar que el creador del proyecto vea sus proyectos unicamente
        $url = s($_GET['id']);
        if (!$url) header('Location: /dashboard');
        $proyecto = Proyecto::where('url', $url);
        if (!$proyecto || $proyecto->propietarioId !== ($_SESSION['id'] ?? null)) {
            header('Location: /dashboard');
            exit;
        }


        $router->render('dashboard/proyecto', [
            'title' => $proyecto->proyecto,
        ]);
    }

    public static function cambiar_nombre_proyecto()
    {
        session_start();
        isAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $proyectoId = $_POST['id'];
            $proyecto = Proyecto::find($proyectoId);

            if (!$proyecto || $proyecto->propietarioId !== ($_SESSION['id'] ?? null)) {
                header('Location: /dashboard');
                exit;
            }

            $proyecto->sincronizar($_POST);

            $resultado = $proyecto->guardar();
            if ($resultado) {
                $respuesta = [
                    'tipo' => 'exito',
                    'mensaje' => 'Proyecto actualizado correctamente',
                ];
                echo json_encode($respuesta);
            } else {
                $respuesta = [
                    'tipo' => 'error',
                    'mensaje' => 'Hubo un error al editar el proyecto'
                ];
                echo json_encode($respuesta);
            }
        }
    }

    public static function eliminar_proyecto()
    {
        session_start();
        isAuth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $proyectoId = $_POST['id'];
            $proyecto = Proyecto::find($proyectoId);

            if (!$proyecto || $proyecto->propietarioId !== ($_SESSION['id'] ?? null)) {
                header('Location: /dashboard');
                exit;
            }

            $resultado = $proyecto->eliminar();
            if ($resultado) {
                $respuesta = [
                    'tipo' => 'exito',
                    'mensaje' => 'Proyecto eliminado correctamente',
                ];
                echo json_encode($respuesta);
            } else {
                $respuesta = [
                    'tipo' => 'error',
                    'mensaje' => 'Hubo un error al eliminar el proyecto'
                ];
                echo json_encode($respuesta);
            }
        }
    }

    public static function perfil(Router $router)
    {

        session_start();
        isAuth();

        $alertas = [];

        $usuario = Usuario::find($_SESSION['id']);
        if (!$usuario) {
            header('Location: /dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Sincronizar los datos del usuario
            $usuario->sincronizar($_POST);
            // Validar los datos
            $alertas = $usuario->validarPerfil();

            if (empty($alertas)) {

                // Verificar que el email no exista
                $existeUsuario = Usuario::where('email', $usuario->email);
                if ($existeUsuario && $existeUsuario->id !== $usuario->id) {
                    // Mensaje de error
                    Usuario::setAlerta('error', 'El email ingresado ya pertenece a otro usuario');
                    $alertas = $usuario->getAlertas();
                } else {
                    // Guardar los cambios
                    $usuario->guardar();

                    Usuario::setAlerta('exito', 'Datos Guardados Correctamente');
                    $alertas = $usuario->getAlertas();
                    // Asignar a la sesión el nuevo nombre
                    $_SESSION['nombre'] = $usuario->nombre;
                }
            }
        }

        $router->render('dashboard/perfil', [
            'title' => 'Perfil',
            'alertas' => $alertas,
            'usuario' => $usuario
        ]);
    }


    public static function cambiar_password(Router $router)
    {

        session_start();
        isAuth();

        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = Usuario::find($_SESSION['id']);

            if (!$usuario) {
                header('Location: /dashboard');
                exit;
            }

            // Sincronizar los datos del usuario
            $usuario->sincronizar($_POST);

            $alertas = $usuario->validarNuevoPassword();

            if (empty($alertas)) {
                // Verificar que la contraseña actual sea correcta
                if (!password_verify($usuario->password_actual, $usuario->password)) {
                    Usuario::setAlerta('error', 'La contraseña actual es incorrecta');
                    $alertas = $usuario->getAlertas();
                } else {
                    // Quitar propiedades que no se guardan
                    unset($usuario->password_actual);
                    unset($usuario->password_nuevo);

                    // Asignar la nueva contraseña
                    $usuario->password = $usuario->password_nuevo;
                    $usuario->hashPassword();

                    // Guardar los cambios
                    $resultado = $usuario->guardar();
                    if ($resultado) {
                        Usuario::setAlerta('exito', 'Contraseña cambiada correctamente');
                        $alertas = $usuario->getAlertas();
                    }
                }
            }
        }

        $router->render('dashboard/cambiar_password', [
            'title' => 'Cambiar Password',
            'alertas' => $alertas
        ]);
    }
}
