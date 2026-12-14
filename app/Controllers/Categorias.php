<?php

namespace App\Controllers;

use App\Models\CategoriasModel;
use App\Models\ProductosModel;

class Categorias extends BaseController
{
    protected $categorias;
    protected $productos;

    public function __construct()
    {
        $this->categorias = new CategoriasModel();
        $this->productos = new ProductosModel();
    }

////// Lee y normaliza la denominación del POST (minúscula, sin espacios de más)
        private function leerDenominacion(): string
        {
            return mb_strtolower(trim((string) $this->request->getPost('denominacion')));
        }

///// Devuelve el mensaje de error, o null si la denominación es válida
        private function validarDenominacion(string $denominacion): ?string
        {
            if ($denominacion === '') {
                return 'Ingresá una denominación';
            }
            if (mb_strlen($denominacion) > 50) {
                return 'La denominación puede tener hasta 50 caracteres';
            }
            return null;
        }

        // ---------- Pantallas ----------

        public function index()
        {
            echo view('header', ['titulo' => 'Categorías']);
            echo view('categorias/listado');
            echo view('footer');
        }

        public function nuevo()
        {
            echo view('header', ['titulo' => 'Nueva categoría']);
            echo view('categorias/nuevo');
            echo view('footer');
        }

        public function editar($id)
        {
            $categoria = $this->categorias->find($id);
            if (empty($categoria)) {
                return redirect()->to(base_url('categorias'));
            }
            echo view('header', ['titulo' => 'Editar categoría']);
            echo view('categorias/editar', ['categoria' => $categoria]);
            echo view('footer');
        }

        public function papelera()
        {
            echo view('header', ['titulo' => 'Categorías borradas']);
            echo view('categorias/papelera');
            echo view('footer');
        }

        // ---------- AJAX (responden JSON) ----------

       //funcion insertar
        public function insertar()
        {
//////validación            
            $denominacion = $this->leerDenominacion();
            $error = $this->validarDenominacion($denominacion);
            if ($error) {
                return $this->response->setJSON(['exito' => false, 'mensaje' => $error]);
            }

            // Buscamos también entre las borradas: la denominación es única en toda la tabla
            $existente = $this->categorias->where('denominacion', $denominacion)->withDeleted()->first();
            if ($existente) {
                $enPapelera = !empty($existente['fecha_baja']);
                return $this->response->setJSON([
                    'exito' => false,
                    'papelera' => $enPapelera,
                    'mensaje' => $enPapelera ? 'La categoría está en la papelera, recupérela' : 'La categoría ya existe'
                ]);
            }
//////guardado
            $id = $this->categorias->insert([
                'denominacion' => $denominacion,
                'id_usuario' => session()->get('id')
            ], true);
            return $this->response->setJSON(['exito' => true, 'id' => $id, 'mensaje' => 'Categoría guardada con éxito']);
        }
    //funcion actualizar
        public function actualizar($id)
        {
            if (empty($this->categorias->find($id))) {
                return $this->response->setJSON(['exito' => false, 'mensaje' => 'La categoría no existe']);
            }
//////validacion
            $denominacion = $this->leerDenominacion();
            $error = $this->validarDenominacion($denominacion);
            if ($error) {
                return $this->response->setJSON(['exito' => false, 'mensaje' => $error]);
            }

            // Hay OTRA categoría (id distinto) con ese nombre, activa o borrada?
            $otra = $this->categorias->where('denominacion', $denominacion)->where('id !=', $id)->withDeleted()->first();
            if ($otra) {
                $enPapelera = !empty($otra['fecha_baja']);
                return $this->response->setJSON([
                    'exito' => false,
                    'papelera' => $enPapelera,
                    'mensaje' => $enPapelera ? 'Ya existe en la papelera, recupérela' : 'La categoría ya existe'
                ]);
            }
//////update
            $this->categorias->update($id, ['denominacion' => $denominacion]);
            return $this->response->setJSON(['exito' => true, 'id' => $id, 'mensaje' => 'Categoría actualizada con éxito']);
        }

        public function borrar($id)
        {
            if (empty($this->categorias->find($id))) {
                return $this->response->setJSON(['exito' => false, 'mensaje' => 'La categoría no existe']);
            }
            // Regla de negocio: no se borra una categoría que todavía tiene productos activos
            if ($this->productos->where('id_categoria', $id)->countAllResults() > 0) {
                return $this->response->setJSON(['exito' => false, 'mensaje' => 'No se puede borrar: tiene productos activos']);
            }
            $this->categorias->delete($id);   // soft delete: solo completa fecha_baja
            return $this->response->setJSON(['exito' => true, 'mensaje' => 'Categoría eliminada correctamente']);
        }

        public function recuperacion($id)
        {
            $categoria = $this->categorias->withDeleted()->find($id);
            if (empty($categoria)) {
                return $this->response->setJSON(['exito' => false, 'mensaje' => 'La categoría no existe']);
            }
            // Si ya hay una activa con el mismo nombre, no se puede recuperar
            if ($this->categorias->where('denominacion', $categoria['denominacion'])->first()) {
                return $this->response->setJSON(['exito' => false, 'mensaje' => 'Ya hay una categoría activa con ese nombre']);
            }
            $this->categorias->update($id, ['fecha_baja' => null]);
            return $this->response->setJSON(['exito' => true, 'id' => $id, 'mensaje' => 'Categoría recuperada correctamente']);
        }

        // ---------- API de datos para las tablas ----------
/////listado categorias
        public function api_categorias()
        {
            $filas = $this->categorias->select('id, denominacion, fecha_alta')->orderBy('id', 'DESC')->findAll();
            return $this->response->setJSON(['categorias' => $this->formatearFechas($filas, 'fecha_alta')]);
        }

        public function api_categorias_borradas()
        {
            $filas = $this->categorias->select('id, denominacion, fecha_baja')->onlyDeleted()->orderBy('id', 'DESC')->findAll();
            return $this->response->setJSON(['categorias' => $this->formatearFechas($filas, 'fecha_baja')]);
        }
    }