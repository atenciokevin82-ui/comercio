<?php
namespace App\Controllers;

use App\Models\DetalleVentasModel;
use App\Models\MovimientosStockModel;
use App\Models\ProductosModel;
use App\Models\VentasModel;

class Ventas extends BaseController {

    protected $productos;
    protected $ventas;
    protected $detalles;
    protected $movimientos;

    public function __construct() {
        $this->productos = new ProductosModel();
        $this->ventas = new VentasModel();
        $this->detalles = new DetalleVentasModel();
        $this->movimientos = new MovimientosStockModel();
    }

    private function fallo(string $mensaje) {
        return $this->response->setJSON(['exito' => false, 'mensaje' => $mensaje]);
    }

    // "123.45" -> 12345 (trabajamos en centavos enteros para no arrastrar errores de decimales)
    private function aCentavos(string $valor): int {
        return (int) round(((float) $valor) * 100);
    }

    // 12345 -> "123.45"
    private function deCentavos(int $centavos): string {
        return number_format($centavos / 100, 2, '.', '');
    }

    public function index() {
        echo view('header', ['titulo' => 'Venta']);
        echo view('ventas/nueva');
        echo view('footer');
    }

    // GET ventas/producto/<codigo>: datos del producto activo para sumarlo al carrito
    public function buscarProducto($codigo) {
        $codigo = trim((string) $codigo);
        if (!preg_match('/^[A-Za-z0-9\-]{1,30}$/', $codigo)) {
            return $this->fallo('Código no válido');
        }
        $producto = $this->productos
            ->select('id, codigo_barras, denominacion, precio, stock')
            ->where('codigo_barras', $codigo)
            ->first();   // first() ya excluye los productos borrados
        if (!$producto) {
            return $this->fallo('No existe un producto con ese código');
        }
        return $this->response->setJSON(['exito' => true, 'producto' => $producto]);
    }

    // POST ventas/confirmar (el cuerpo viaja como JSON)
    public function confirmar() {
        $datos = json_decode((string) $this->request->getBody(), true);
        if (!is_array($datos)) {
            return $this->fallo('Datos de venta no válidos');
        }

        // ---------- 1. Validar todo lo que llega ----------
        $items = $datos['items'] ?? null;
        if (!is_array($items) || count($items) === 0 || count($items) > 100) {
            return $this->fallo('El carrito está vacío');
        }
        $cantidades = [];   // id_producto => cantidad total (si un producto viene repetido, se suma)
        foreach ($items as $item) {
            $id = filter_var($item['id_producto'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $cantidad = filter_var($item['cantidad'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 9999]]);
            if ($id === false || $cantidad === false) {
                return $this->fallo('Hay un producto con datos no válidos');
            }
            $cantidades[$id] = ($cantidades[$id] ?? 0) + $cantidad;
        }
        ksort($cantidades);   // siempre bloqueamos en el mismo orden: evita bloqueos cruzados entre ventas

        $descuento = str_replace(',', '.', trim((string) ($datos['descuento'] ?? '0')));
        if ($descuento === '') {
            $descuento = '0';
        }
        if (!preg_match('/^\d{1,3}(\.\d{1,2})?$/', $descuento) || (float) $descuento > 100) {
            return $this->fallo('El descuento debe estar entre 0 y 100');
        }

        $pagaCon = str_replace(',', '.', trim((string) ($datos['paga_con'] ?? '')));
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $pagaCon)) {
            return $this->fallo('Ingresá con cuánto paga el cliente');
        }
        $pagaCent = $this->aCentavos($pagaCon);

        // ---------- 2. Transacción: todo o nada ----------
        $db = \Config\Database::connect();
        $idUsuario = (int) session()->get('id');
        $mensaje = null;
        $idVenta = 0;
        $totalCent = 0;
        $vueltoCent = 0;

        $ok = $this->enTransaccion(function () use ($db, $cantidades, $descuento, $pagaCent, $idUsuario, &$mensaje, &$idVenta, &$totalCent, &$vueltoCent) {

            // 2.a. Bloquear y leer cada producto con sus datos REALES (precio y stock de la base)
            $lineas = [];
            $subtotalCent = 0;
            foreach ($cantidades as $idProducto => $cantidad) {
                $fila = $db->query(
                    'SELECT id, denominacion, precio, stock FROM productos WHERE id = ? AND fecha_baja IS NULL FOR UPDATE',
                    [$idProducto]
                )->getRowArray();
                if (!$fila) {
                    $mensaje = 'Un producto del carrito ya no está disponible';
                    return false;
                }
                if ((int) $fila['stock'] < $cantidad) {
                    $mensaje = 'Stock insuficiente de "' . $fila['denominacion'] . '" (disponible: ' . $fila['stock'] . ')';
                    return false;
                }
                $precioCent = $this->aCentavos((string) $fila['precio']);
                $lineas[] = [
                    'id' => (int) $fila['id'],
                    'cantidad' => $cantidad,
                    'precio_cent' => $precioCent,
                    'stock_anterior' => (int) $fila['stock'],
                ];
                $subtotalCent += $precioCent * $cantidad;
            }

            // 2.b. Totales (los calcula el servidor, nunca el navegador)
            $descuentoCent = (int) round($subtotalCent * (float) $descuento / 100);
            $totalCent = $subtotalCent - $descuentoCent;
            if ($pagaCent < $totalCent) {
                $mensaje = 'El pago no alcanza para cubrir el total';
                return false;
            }
            $vueltoCent = $pagaCent - $totalCent;

            // 2.c. Cabecera de la venta
            $idVenta = (int) $this->ventas->insert([
                'id_usuario' => $idUsuario,
                'subtotal' => $this->deCentavos($subtotalCent),
                'descuento_porcentaje' => $descuento,
                'total' => $this->deCentavos($totalCent),
                'paga_con' => $this->deCentavos($pagaCent),
                'vuelto' => $this->deCentavos($vueltoCent),
            ], true);
            if (!$idVenta) {
                return false;
            }

            // 2.d. Detalle + descuento de stock + movimiento (trazabilidad) por cada producto
            foreach ($lineas as $linea) {
                $guardado = $this->detalles->insert([
                    'id_venta' => $idVenta,
                    'id_producto' => $linea['id'],
                    'cantidad' => $linea['cantidad'],
                    'precio_unitario' => $this->deCentavos($linea['precio_cent']),   // precio de ESTE momento
                    'subtotal' => $this->deCentavos($linea['precio_cent'] * $linea['cantidad']),
                ]);
                if (!$guardado) {
                    return false;
                }
                // Query directa: así no se toca fecha_edicion (que es la de los datos del producto)
                $db->query('UPDATE productos SET stock = stock - ? WHERE id = ?', [$linea['cantidad'], $linea['id']]);

                $registrado = $this->movimientos->registrar(
                    $linea['id'], $idUsuario, 'venta', -$linea['cantidad'],
                    $linea['stock_anterior'], 'Venta #' . $idVenta, $idVenta
                );
                if (!$registrado) {
                    return false;
                }
            }
            return true;
        });

        if (!$ok) {
            return $this->fallo($mensaje ?? 'No se pudo registrar la venta');
        }
        return $this->response->setJSON([
            'exito' => true,
            'id_venta' => $idVenta,
            'total' => $this->deCentavos($totalCent),
            'vuelto' => $this->deCentavos($vueltoCent),
            'mensaje' => 'Venta registrada',
        ]);
    }
}