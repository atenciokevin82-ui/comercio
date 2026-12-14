<?php
namespace App\Models;
use CodeIgniter\Model;

class ProductosModel extends Model {
    protected $table = 'productos';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['codigo_barras', 'denominacion', 'id_categoria', 'precio',
                                'stock', 'stock_minimo', 'fecha_baja','id_usuario'];
    protected $dateFormat = 'datetime';
    protected $useTimestamps = true;
    protected $createdField = 'fecha_alta';
    protected $updatedField = 'fecha_edicion';
    protected $deletedField = 'fecha_baja';
}