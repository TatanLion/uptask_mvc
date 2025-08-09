<?php

namespace Controllers;

use Model\Proyecto;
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

    public static function perfil(Router $router)
    {

        session_start();
        isAuth();

        $alertas = [];

        $router->render('dashboard/perfil', [
            'title' => 'Perfil',
        ]);
    }
}
