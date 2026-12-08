<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = service('session');
    }

    /**
     * Ejecuta $accion dentro de una transacción. Si devuelve true se confirma (commit);
     * si devuelve false o lanza una excepción, se deshace todo (rollback).
     */
    protected function enTransaccion(callable $accion): bool
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            if (!$accion() || $db->transStatus() === false) {
                $db->transRollback();
                return false;
            }

            $db->transCommit();
            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', $e->getMessage());
            return false;
        }
    }

    /**
     * Convierte el campo de fecha de cada fila a dd/mm/aaaa hh:mm.
     */
    protected function formatearFechas(array $filas, string $campo): array
    {
        foreach ($filas as $i => $fila) {
            $filas[$i][$campo] = !empty($fila[$campo])
                ? date('d/m/Y H:i', strtotime($fila[$campo]))
                : '';
        }

        return $filas;
    }
}