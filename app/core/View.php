<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $template, array $data = [], string $layout = 'layouts/main'): void
    {
        $content = self::fetch($template, $data);
        echo self::fetch($layout, $data + ['content' => $content]);
    }

    public static function fetch(string $template, array $data = []): string
    {
        $file = VIEWS . '/' . $template . '.php';
        if (!is_file($file)) throw new \RuntimeException("Vista no encontrada: $template");
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string)ob_get_clean();
    }
}
