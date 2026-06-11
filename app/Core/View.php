<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        extract($data);
        $viewPath = dirname(__DIR__) . '/Views/' . str_replace('.', '/', $view) . '.php';
        if (!file_exists($viewPath)) {
            throw new \RuntimeException("View {$view} not found");
        }

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        if ($layout) {
            $layoutPath = dirname(__DIR__) . '/Views/' . str_replace('.', '/', $layout) . '.php';
            if (file_exists($layoutPath)) {
                require $layoutPath;
                return;
            }
        }
        echo $content;
    }

    public static function partial(string $partial, array $data = []): void
    {
        extract($data);
        require dirname(__DIR__) . '/Views/partials/' . $partial . '.php';
    }
}
