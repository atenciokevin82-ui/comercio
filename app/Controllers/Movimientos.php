<?php
namespace App\Controllers;

use App\Models\MovimientosStockModel;
use App\Models\UsuariosModel;

class Movimientos extends BaseController {

    protected $movimientos;
    protected $usuarios;

    public function __construct() {
        $this->movimientos = new MovimientosStockModel();
        $this->usuarios = new UsuariosModel();
    }

    public function index() {
        // withDeleted: también los usuarios dados de baja, porque pueden tener movimientos viejos
        $usuarios = $this->usuarios->select('id, denominacion')->withDeleted()
            ->orderBy('denominacion', 'ASC')->findAll();

        echo view('header', ['titulo' => 'Movimientos de stock']);
        echo view('movimientos/listado', ['usuarios' => $usuarios]);
        echo view('footer');
    }

    // true si $valor es una fecha real con formato aaaa-mm-dd
    private function fechaValida(string $valor): bool {
        $fecha = \DateTime::createFromFormat('Y-m-d', $valor);
        return $fecha && $fecha->format('Y-m-d') === $valor;
    }

    private function error(string $mensaje) {
        return $this->response->setStatusCode(400)->setJSON(['exito' => false, 'mensaje' => $mensaje]);
    }

    // API: devuelve los movimientos (máx. 300), más nuevos primero, aplicando los filtros recibidos por GET
    public function api_movimientos() {
        $desde     = trim((string) $this->request->getGet('desde'));
        $hasta     = trim((string) $this->request->getGet('hasta'));
        $tipo      = trim((string) $this->request->getGet('tipo'));
        $idUsuario = trim((string) $this->request->getGet('id_usuario'));
        $producto  = trim((string) $this->request->getGet('producto'));

        // Validamos todo lo que llega: el JS no es una barrera, cualquiera puede armar la URL a mano
        if (($desde !== '' && !$this->fechaValida($desde)) || ($hasta !== '' && !$this->fechaValida($hasta))) {
            return $this->error('Ingresá fechas válidas');
        }
        if ($desde !== '' && $hasta !== '' && $desde > $hasta) {
            return $this->error('La fecha "desde" no puede ser posterior a "hasta"');
        }
        if ($tipo !== '' && !in_array($tipo, ['alta', 'venta', 'ajuste'], true)) {
            return $this->error('Tipo de movimiento no válido');
        }
        if ($idUsuario !== '' && !ctype_digit($idUsuario)) {
            return $this->error('Usuario no válido');
        }
        if (mb_strlen($producto) > 50) {
            return $this->error('La búsqueda de producto admite hasta 50 caracteres');
        }

        // Los join no filtran por soft delete: los movimientos de productos o usuarios borrados siguen apareciendo
        $consulta = $this->movimientos
            ->select('movimientosStock.id, movimientosStock.fecha, movimientosStock.tipo, movimientosStock.cantidad,
                      movimientosStock.stock_anterior, movimientosStock.stock_nuevo, movimientosStock.motivo,
                      movimientosStock.id_venta, productos.denominacion AS producto, productos.codigo_barras,
                      usuarios.denominacion AS usuario')
            ->join('productos', 'productos.id = movimientosStock.id_producto')
            ->join('usuarios', 'usuarios.id = movimientosStock.id_usuario')
            ->orderBy('movimientosStock.id', 'DESC');

        if ($desde !== '')     $consulta->where('movimientosStock.fecha >=', $desde . ' 00:00:00');
        if ($hasta !== '')     $consulta->where('movimientosStock.fecha <=', $hasta . ' 23:59:59');
        if ($tipo !== '')      $consulta->where('movimientosStock.tipo', $tipo);
        if ($idUsuario !== '') $consulta->where('movimientosStock.id_usuario', (int) $idUsuario);
        if ($producto !== '') {
            $consulta->groupStart()
                ->like('productos.denominacion', $producto)
                ->orLike('productos.codigo_barras', $producto)
                ->groupEnd();
        }

        $filas = $consulta->findAll(300);

        // fecha_iso sirve para ordenar la tabla; fecha queda con formato legible
        foreach ($filas as $i => $fila) {
            $filas[$i]['fecha_iso'] = $fila['fecha'];
        }
        return $this->response->setJSON(['movimientos' => $this->formatearFechas($filas, 'fecha')]);
    }
}