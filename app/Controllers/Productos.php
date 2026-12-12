<?php
namespace App\Controllers;

use App\Models\CategoriasModel;
use App\Models\MovimientosStockModel;
use App\Models\ProductosModel;

class Productos extends BaseController {

    protected $productos;
    protected $categorias;
    protected $movimientos;

    public function __construct() {
        $this->productos = new ProductosModel();
        $this->categorias = new CategoriasModel();
        $this->movimientos = new MovimientosStockModel();
    }

    // Lee y valida los campos comunes del formulario. Devuelve [datos, error].
    private function leerDatos(): array {
        $codigo = trim((string) $this->request->getPost('codigo_barras'));
        $denominacion = trim((string) $this->request->getPost('denominacion'));
        $idCategoria = (string) $this->request->getPost('id_categoria');
        $precio = str_replace(',', '.', trim((string) $this->request->getPost('precio')));
        $stockMinimo = filter_var($this->request->getPost('stock_minimo'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

        if (!preg_match('/^[A-Za-z0-9\-]{1,30}$/', $codigo)) {
            return [null, 'El código de barras admite letras, números y guiones (hasta 30)'];
        }
        if ($denominacion === '' || mb_strlen($denominacion) > 100) {
            return [null, 'Ingresá una denominación de hasta 100 caracteres'];
        }
        if (!ctype_digit($idCategoria) || empty($this->categorias->find($idCategoria))) {
            return [null, 'Elegí una categoría válida'];
        }
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $precio) || (float) $precio <= 0) {
            return [null, 'Ingresá un precio válido, mayor a 0'];
        }
        if ($stockMinimo === false) {
            return [null, 'El stock mínimo debe ser un número entero mayor o igual a 0'];
        }
        return [[
            'codigo_barras' => $codigo,
            'denominacion'  => $denominacion,
            'id_categoria'  => (int) $idCategoria,
            'precio'        => $precio,
            'stock_minimo'  => $stockMinimo,
        ], null];
    }

    // Busca un producto por código de barras, también entre los borrados
    private function buscarCodigo(string $codigo, ?int $excluirId = null) {
        $consulta = $this->productos->where('codigo_barras', $codigo);
        if ($excluirId !== null) {
            $consulta->where('id !=', $excluirId);
        }
        return $consulta->withDeleted()->first();
    }

    private function respuestaDuplicado(array $existente) {
        $enPapelera = !empty($existente['fecha_baja']);
        return $this->response->setJSON([
            'exito' => false,
            'papelera' => $enPapelera,
            'mensaje' => $enPapelera ? 'Ese código está en la papelera, recupérelo' : 'Ya existe un producto con ese código'
        ]);
    }

    private function categoriasActivas(): array {
        return $this->categorias->orderBy('denominacion', 'ASC')->findAll();
    }

    // ---------- Pantallas ----------

    public function index() {
        echo view('header', ['titulo' => 'Productos']);
        echo view('productos/listado');
        echo view('footer');
    }

    public function nuevo() {
        echo view('header', ['titulo' => 'Nuevo producto']);
        echo view('productos/nuevo', ['categorias' => $this->categoriasActivas()]);
        echo view('footer');
    }

    public function editar($id) {
        $producto = $this->productos->find($id);
        if (empty($producto)) {
            return redirect()->to(base_url('productos'));
        }
        echo view('header', ['titulo' => 'Editar producto']);
        echo view('productos/editar', ['producto' => $producto, 'categorias' => $this->categoriasActivas()]);
        echo view('footer');
    }

    public function papelera() {
        echo view('header', ['titulo' => 'Productos borrados']);
        echo view('productos/papelera');
        echo view('footer');
    }

    // ---------- AJAX (responden JSON) ----------

    public function insertar() {
        [$datos, $error] = $this->leerDatos();
        $stock = filter_var($this->request->getPost('stock'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if (!$error && $stock === false) {
            $error = 'El stock inicial debe ser un número entero mayor o igual a 0';
        }
        if ($error) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => $error]);
        }

        $existente = $this->buscarCodigo($datos['codigo_barras']);
        if ($existente) {
            return $this->respuestaDuplicado($existente);
        }

        $idProducto = 0;
        $ok = $this->enTransaccion(function () use ($datos, $stock, &$idProducto) {
            $idProducto = (int) $this->productos->insert($datos + ['stock' => $stock], true);
            if (!$idProducto) {
                return false;
            }
            // Trazabilidad: si arranca con stock, queda registrado quién lo cargó
            return $stock === 0
                || $this->movimientos->registrar($idProducto, (int) session()->get('id'), 'alta', $stock, 0, 'Stock inicial');
        });

        if (!$ok) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => 'No se pudo guardar el producto']);
        }
        return $this->response->setJSON(['exito' => true, 'id' => $idProducto, 'mensaje' => 'Producto guardado con éxito']);
    }

    // Actualiza los datos del producto, pero NO el stock (el stock solo cambia por ajuste o venta)
    public function actualizar($id) {
        if (empty($this->productos->find($id))) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => 'El producto no existe']);
        }
        [$datos, $error] = $this->leerDatos();
        if ($error) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => $error]);
        }
        $otro = $this->buscarCodigo($datos['codigo_barras'], (int) $id);
        if ($otro) {
            return $this->respuestaDuplicado($otro);
        }
        $this->productos->update($id, $datos);
        return $this->response->setJSON(['exito' => true, 'id' => $id, 'mensaje' => 'Producto actualizado con éxito']);
    }

    // Cambia el stock con motivo obligatorio y deja el movimiento registrado
    public function ajustarStock($id) {
        $nuevo = filter_var($this->request->getPost('stock_nuevo'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        $motivo = trim((string) $this->request->getPost('motivo'));
        if ($nuevo === false) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => 'El stock debe ser un número entero mayor o igual a 0']);
        }
        if ($motivo === '' || mb_strlen($motivo) > 150) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => 'Ingresá el motivo (hasta 150 caracteres)']);
        }

        $mensaje = null;
        $ok = $this->enTransaccion(function () use ($id, $nuevo, $motivo, &$mensaje) {
            // FOR UPDATE bloquea la fila: una venta simultánea espera a que terminemos
            $fila = \Config\Database::connect()
                ->query('SELECT stock FROM productos WHERE id = ? AND fecha_baja IS NULL FOR UPDATE', [(int) $id])
                ->getRowArray();
            if (!$fila) {
                $mensaje = 'El producto no existe';
                return false;
            }
            $anterior = (int) $fila['stock'];
            if ($nuevo === $anterior) {
                $mensaje = 'El stock nuevo es igual al actual';
                return false;
            }
            $this->productos->update($id, ['stock' => $nuevo]);
            return $this->movimientos->registrar((int) $id, (int) session()->get('id'), 'ajuste', $nuevo - $anterior, $anterior, $motivo);
        });

        if (!$ok) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => $mensaje ?? 'No se pudo ajustar el stock']);
        }
        return $this->response->setJSON(['exito' => true, 'mensaje' => 'Stock actualizado']);
    }

    // Registra una venta (salida de stock) de un producto: descuenta el stock y deja el movimiento con el precio del momento
    public function registrarVenta($id) {
        $cantidad = filter_var($this->request->getPost('cantidad'), FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 9999]]);
        if ($cantidad === false) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => 'La cantidad debe ser un entero entre 1 y 9999']);
        }

        $mensaje = null;
        $ok = $this->enTransaccion(function () use ($id, $cantidad, &$mensaje) {
            // FOR UPDATE bloquea la fila: dos ventas simultáneas del mismo producto se hacen una después de la otra
            $fila = \Config\Database::connect()
                ->query('SELECT stock, precio FROM productos WHERE id = ? AND fecha_baja IS NULL FOR UPDATE', [(int) $id])
                ->getRowArray();
            if (!$fila) {
                $mensaje = 'El producto no existe';
                return false;
            }
            $anterior = (int) $fila['stock'];
            if ($cantidad > $anterior) {
                $mensaje = 'Stock insuficiente (disponible: ' . $anterior . ')';
                return false;
            }
            $this->productos->update($id, ['stock' => $anterior - $cantidad]);
            // El precio sale de la base, no del navegador
            return $this->movimientos->registrar((int) $id, (int) session()->get('id'), 'venta',
                -$cantidad, $anterior, 'Venta', $fila['precio']);
        });

        if (!$ok) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => $mensaje ?? 'No se pudo registrar la venta']);
        }
        return $this->response->setJSON(['exito' => true, 'mensaje' => 'Venta registrada']);
    }

    public function borrar($id) {
        if (empty($this->productos->find($id))) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => 'El producto no existe']);
        }
        $this->productos->delete($id);   // soft delete
        return $this->response->setJSON(['exito' => true, 'mensaje' => 'Producto eliminado correctamente']);
    }

    public function recuperacion($id) {
        $producto = $this->productos->withDeleted()->find($id);
        if (empty($producto)) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => 'El producto no existe']);
        }
        if ($this->productos->where('codigo_barras', $producto['codigo_barras'])->first()) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => 'Ya hay un producto activo con ese código']);
        }
        // La categoría tiene que seguir activa (find() ignora las borradas)
        if (empty($this->categorias->find($producto['id_categoria']))) {
            return $this->response->setJSON(['exito' => false, 'mensaje' => 'Su categoría está borrada, recupérela primero']);
        }
        $this->productos->update($id, ['fecha_baja' => null]);
        return $this->response->setJSON(['exito' => true, 'id' => $id, 'mensaje' => 'Producto recuperado correctamente']);
    }

    // ---------- API de datos para las tablas ----------

    public function api_productos() {
        $filas = $this->productos
            ->select('productos.id, productos.codigo_barras, productos.denominacion, productos.precio,
                      productos.stock, productos.stock_minimo, categorias.denominacion AS categoria')
            ->join('categorias', 'categorias.id = productos.id_categoria')
            ->orderBy('productos.id', 'DESC')
            ->findAll();
        return $this->response->setJSON(['productos' => $filas]);
    }

    public function api_productos_borrados() {
        $filas = $this->productos
            ->select('productos.id, productos.codigo_barras, productos.denominacion, productos.fecha_baja,
                      categorias.denominacion AS categoria')
            ->join('categorias', 'categorias.id = productos.id_categoria')
            ->onlyDeleted()
            ->orderBy('productos.id', 'DESC')
            ->findAll();
        return $this->response->setJSON(['productos' => $this->formatearFechas($filas, 'fecha_baja')]);
    }
}