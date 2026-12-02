<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path), true, 303);
        exit;
    }

    protected function notFound(string $msg = 'Página no encontrada'): never
    {
        http_response_code(404);
        View::render('errors/404', ['mensaje' => $msg, 'titulo' => 'No encontrado', 'activo' => '']);
        exit;
    }
}
