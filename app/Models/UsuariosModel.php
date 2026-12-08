<?php
namespace App\Models;
use CodeIgniter\Model;

class UsuariosModel extends Model {
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    // fecha_baja tiene que estar permitida: recuperar un registro es update(['fecha_baja' => null])
    protected $allowedFields = ['denominacion', 'email', 'password', 'fecha_baja'];
    protected $dateFormat = 'datetime';
    protected $useTimestamps = true;
    protected $createdField = 'fecha_alta';
    protected $updatedField = 'fecha_edicion';
    protected $deletedField = 'fecha_baja';
}