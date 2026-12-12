<?php
namespace App\Controllers;

use App\Models\MovimientosStockModel;

class Movimientos extends BaseController {

    protected $movimientos;

    public function __construct() {
        $this->movimientos = new MovimientosStockModel();
    }

    public function index() {
        echo view('header', ['titulo' => 'Movimientos de stock']);
        echo view('movimientos/listado');
        echo view('footer');
    }

    // API: últimos 1000 movimientos, los más nuevos primero.
    // Los join no filtran por soft delete: los movimientos de productos o usuarios borrados siguen apareciendo.
    public function api_movimientos() {
        $filas = $this->movimientos
            ->select('movimientosStock.id, movimientosStock.fecha, movimientosStock.tipo, movimientosStock.cantidad,
                      movimientosStock.stock_anterior, movimientosStock.stock_nuevo, movimientosStock.motivo,
                      movimientosStock.precio_unitario, productos.denominacion AS producto, productos.codigo_barras,
                      usuarios.denominacion AS usuario')
            ->join('productos', 'productos.id = movimientosStock.id_producto')
            ->join('usuarios', 'usuarios.id = movimientosStock.id_usuario')
            ->orderBy('movimientosStock.id', 'DESC')
            ->findAll(1000);

        // fecha_iso sirve para ordenar la tabla; fecha queda con formato legible
        foreach ($filas as $i => $fila) {
            $filas[$i]['fecha_iso'] = $fila['fecha'];
        }
        return $this->response->setJSON(['movimientos' => $this->formatearFechas($filas, 'fecha')]);
    }
}