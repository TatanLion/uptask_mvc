<?php


namespace Controllers;

use Classes\Email;
use Model\Usuario;
use MVC\Router;

class LoginController
{

    // NOTE - Metodo Login
    public static function login(Router $router)
    {

        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = new Usuario($_POST);
            $alertas = $usuario->validarLogin();

            if (empty($alertas)) {
                $usuario = Usuario::where('email', $usuario->email);

                if (!$usuario || !$usuario->confirmado) {
                    Usuario::setAlerta('error', 'El usuario no existe o no esta confirmado');
                } else {
                    // Contraseñas coinciden
                    if (password_verify($_POST['password'], $usuario->password)) {
                        // debuguear('Correcto');
                        session_start();
                        $_SESSION['id'] = $usuario->id;
                        $_SESSION['nombre'] = $usuario->nombre;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true;

                        header('Location: /dashboard');
                    } else {
                        // debuguear('Incorrecto');
                        Usuario::setAlerta('error', 'Contraseña incorrecta');
                    }
                }
            }
        }

        $alertas = Usuario::getAlertas();

        $router->render('auth/login', [
            'title' => 'Iniciar Sesión',
            'alertas' => $alertas
        ]);
    }

    // NOTE - Metodo Logout
    public static function logout()
    {
        session_start();
        $_SESSION = [];
        header('Location: /');
    }

    // NOTE - Metodo Crear Cuenta
    public static function crear(Router $router)
    {

        $usuario = new Usuario();
        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario->sincronizar($_POST);
            $alertas = $usuario->validarNuevaCuenta();

            if (empty($alertas)) {
                $existeUsuario = Usuario::where('email', $usuario->email);

                if ($existeUsuario) {
                    Usuario::setAlerta('error', 'El usuario ya se encuentra registrado');
                    $alertas = Usuario::getAlertas();
                } else {
                    // Hash Password
                    $usuario->hashPassword();

                    // Eliminar password2
                    unset($usuario->password2);

                    // Generar Token
                    $usuario->generarToken();

                    // Crear un usuario
                    $resultado = $usuario->guardar();

                    // Enviar email 
                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
                    $email->enviarConfirmacion();

                    if ($resultado) {
                        header('Location: /mensaje');
                    }
                }
            }
        }

        $router->render('auth/crear', [
            'title' => 'Crea tu cuenta',
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }

    // NOTE - Metodo Olvide Contraseña
    public static function olvide(Router $router)
    {

        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuario = new Usuario($_POST);
            $alertas = $usuario->validarEmail();

            if (empty($alertas)) {
                $usuario = Usuario::where('email', $usuario->email);

                if ($usuario && $usuario->confirmado === "1") {
                    // Eliminar password2
                    unset($usuario->password2);

                    // Generar Token
                    $usuario->generarToken();

                    // Actualizar usuario
                    $usuario->guardar();

                    // Enviar Email
                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
                    $email->enviarInstrucciones();

                    // Alerta Exito
                    Usuario::setAlerta('exito', 'Hemos enviado las instrucciones a tu correo electronico.');
                } else {
                    Usuario::setAlerta('error', 'El usuario no existe o no esta confirmado.');
                }
            }
        }

        $alertas = Usuario::getAlertas();

        $router->render('auth/olvide', [
            'title' => 'Olvide mi contraseña',
            'alertas' => $alertas
        ]);
    }

    // NOTE - Metodo Restablecer Contraseña
    public static function restablecer(Router $router)
    {

        $token = s($_GET['token']);
        $showInput = true;

        if (!$token) header('Location: /');

        $alertas = [];

        $usuario = Usuario::where('token', $token);

        if (empty($usuario)) {
            Usuario::setAlerta('error', 'Token no válido');
            $showInput = false;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Añadir nueva contraseña
            $usuario->sincronizar($_POST);

            $alertas = $usuario->validarPassword();

            if (empty($alertas)) {
                // Hash Password
                $usuario->hashPassword();

                // Eliminar password2
                unset($usuario->password2);

                // Eliminamos el token
                $usuario->token = null;

                $resultado = $usuario->guardar();

                if ($resultado) {
                    header('Location: /');
                }
            }
        }

        $alertas = Usuario::getAlertas();

        $router->render('auth/restablecer', [
            'title' => 'Reestablecer contraseña',
            'alertas' => $alertas,
            'showInput' => $showInput
        ]);
    }

    // NOTE - Metodo Mensaje
    public static function mensaje(Router $router)
    {
        $router->render('auth/mensaje', [
            'title' => 'Cuenta Creada'
        ]);
    }

    // NOTE - Metodo Confirmación
    public static function confirmar(Router $router)
    {

        $token = s($_GET['token']);

        if (!$token) header('Location: /');

        // Encontrar al usuario con el token
        $usuario = Usuario::where('token', $token);

        if (empty($usuario)) {
            Usuario::setAlerta('error', 'Token no valido');
        } else {
            // Cambiamos el estado a confirmado
            $usuario->confirmado = 1;
            // Eliminamos password2 del active record
            unset($usuario->password2);
            // Eliminamos el token
            $usuario->token = '';

            $usuario->guardar();

            Usuario::setAlerta('exito', 'Usuario confirmado correctamente');
        }

        $alertas = Usuario::getAlertas();

        $router->render('auth/confirmar', [
            'title' => 'Confirmar Cuenta',
            'alertas' => $alertas
        ]);
    }
}
