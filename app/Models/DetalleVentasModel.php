<?php
namespace App\Models;
use CodeIgniter\Model;

class DetalleVentasModel extends Model {
    protected $table = 'detalleVentas';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['id_venta', 'id_producto', 'cantidad', 'precio_unitario', 'subtotal'];
}