<?php
namespace App\Models;
use CodeIgniter\Model;

class VentasModel extends Model {
    protected $table = 'ventas';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;   // las ventas no se borran
    protected $allowedFields = ['id_usuario', 'subtotal', 'descuento_porcentaje', 'total', 'paga_con', 'vuelto'];
    protected $dateFormat = 'datetime';
    protected $useTimestamps = true;
    protected $createdField = 'fecha';
    protected $updatedField = '';        // no hay fecha de edición
}