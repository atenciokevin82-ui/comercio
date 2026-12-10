<?php
namespace App\Controllers;

use App\Models\ProductosModel;

class Reportes extends BaseController {

    protected $productos;

    public function __construct() {
        $this->productos = new ProductosModel();
    }

    public function stockBajo() {
        echo view('header', ['titulo' => 'Reporte: stock bajo']);
        echo view('reportes/stock_bajo');
        echo view('footer');
    }

    // API: productos activos con stock <= stock mínimo, los de menos stock primero.
    // El soft delete del modelo ya excluye los productos borrados.
    public function api_stockBajo() {
        $filas = $this->productos
            ->select('productos.id, productos.codigo_barras, productos.denominacion, productos.stock,
                      productos.stock_minimo, categorias.denominacion AS categoria')
            ->join('categorias', 'categorias.id = productos.id_categoria')
            ->where('productos.stock <= productos.stock_minimo', null, false)   // compara dos columnas, sin escapar
            ->orderBy('productos.stock', 'ASC')
            ->orderBy('productos.denominacion', 'ASC')
            ->findAll();
        return $this->response->setJSON(['productos' => $filas]);
    }
}