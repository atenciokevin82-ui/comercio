<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface {
    public function before(RequestInterface $request, $arguments = null) {
        if (session()->has('id')) {
            return;
        }
        // Las peticiones AJAX reciben JSON; el resto, redirección al login
        if ($request->isAJAX()) {
            return service('response')->setStatusCode(401)
                ->setJSON(['exito' => false, 'mensaje' => 'Sesión vencida, iniciá sesión nuevamente']);
        }
        return redirect()->to(base_url('registro'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}