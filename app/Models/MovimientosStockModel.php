<?php
namespace App\Models;
use CodeIgniter\Model;

class MovimientosStockModel extends Model {
    protected $table = 'movimientosStock';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['id_producto', 'id_usuario', 'id_venta', 'tipo', 'cantidad',
                                'stock_anterior', 'stock_nuevo', 'motivo'];
    protected $dateFormat = 'datetime';
    protected $useTimestamps = true;
    protected $createdField = 'fecha';
    protected $updatedField = '';

    // Único punto por donde se registra un cambio de stock.
    // $cantidad lleva signo: -3 en una venta, +10 en un ingreso.
    public function registrar(int $idProducto, int $idUsuario, string $tipo, int $cantidad,
                              int $stockAnterior, string $motivo, ?int $idVenta = null): bool {
        return (bool) $this->insert([
            'id_producto'    => $idProducto,
            'id_usuario'     => $idUsuario,
            'id_venta'       => $idVenta,
            'tipo'           => $tipo,
            'cantidad'       => $cantidad,
            'stock_anterior' => $stockAnterior,
            'stock_nuevo'    => $stockAnterior + $cantidad,
            'motivo'         => $motivo,
        ]);
    }
}