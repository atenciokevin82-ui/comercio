<?php
namespace App\Controllers;

use App\Models\UsuariosModel;

class Usuarios extends BaseController {

    protected $usuarios;

    public function __construct() {
        $this->usuarios = new UsuariosModel();
    }

    private function fallo(string $mensaje) {
        return $this->response->setJSON(['exito' => false, 'mensaje' => $mensaje]);
    }

    public function nuevo() {
        echo view('header', ['titulo' => 'Nuevo usuario']);
        echo view('usuarios/nuevo');
        echo view('footer');
    }

    // AJAX: valida y guarda el usuario nuevo
    public function insertar() {
        $denominacion = mb_strtolower(trim((string) $this->request->getPost('denominacion')));
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');   // sin trim: el login compara el texto tal cual

        if (!preg_match('/^[a-z0-9._-]{3,50}$/', $denominacion)) {
            return $this->fallo('El usuario admite letras sin tildes, números, punto, guion y guion bajo (3 a 50 caracteres)');
        }
        if ($email === '' || mb_strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->fallo('Ingresá un email válido');
        }
        if (strlen($password) < 8) {
            return $this->fallo('La contraseña debe tener al menos 8 caracteres');
        }
        if (strlen($password) > 72) {   // bcrypt solo usa los primeros 72 bytes
            return $this->fallo('La contraseña admite hasta 72 caracteres');
        }
        if (!preg_match('/[#!*@$%&?¿]/u', $password)) {
            return $this->fallo('La contraseña debe tener al menos un carácter especial (# ! * @ $ % & ? ¿)');
        }

        // withDeleted: el nombre es único en toda la tabla, incluso entre los dados de baja
        if ($this->usuarios->where('denominacion', $denominacion)->withDeleted()->first()) {
            return $this->fallo('Ya existe un usuario con ese nombre');
        }

        $id = $this->usuarios->insert([
            'denominacion' => $denominacion,
            'email'        => $email,
            'password'     => password_hash($password, PASSWORD_DEFAULT),
        ], true);

        return $this->response->setJSON(['exito' => true, 'id' => $id, 'mensaje' => 'Usuario "' . $denominacion . '" creado con éxito']);
    }
}