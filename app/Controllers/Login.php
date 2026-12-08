<?php
namespace App\Controllers;
use App\Models\UsuariosModel;

class Login extends BaseController {
    protected $usuarios;

    public function __construct() {
        $this->usuarios = new UsuariosModel();
    }

    public function index() {
        // Si ya hay sesión, no tiene sentido mostrar el login
        if (session()->has('id')) {
            return redirect()->to(base_url('categorias'));
        }
        echo view('header', ['titulo' => 'Ingreso']);   // antes: logueo/header
        echo view('logueo/registro');                   // el formulario (paso 2)
        echo view('footer');                            // antes: logueo/footer
    }

    // AJAX: valida credenciales y responde JSON
    public function validacion() {
        $denominacion = mb_strtolower(trim((string) $this->request->getPost('denominacion')));
        $password = (string) $this->request->getPost('password');

        if ($denominacion === '' || $password === '') {
            return $this->response->setJSON(['exito' => false, 'mensaje' => 'Faltan datos']);
        }

        // first() ya excluye a los usuarios dados de baja (soft delete)
        $usuario = $this->usuarios->where('denominacion', $denominacion)->first();

        // Mismo mensaje para "no existe" y "clave mala"
        if (!$usuario || !password_verify($password, $usuario['password'])) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => 'Usuario o contraseña incorrectos']);
        }

        $sesion = session();
        $sesion->regenerate();
        $sesion->set(['id' => $usuario['id'], 'denominacion' => $usuario['denominacion']]);

        return $this->response->setJSON([
            'exito' => true,
            'mensaje' => 'Bienvenido',
            'redirigir' => base_url('categorias')
        ]);
    }

    public function salir() {
        session()->destroy();
        return redirect()->to(base_url('registro'));
    }
}