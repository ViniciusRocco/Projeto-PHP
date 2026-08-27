<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class View
{
    public static function render(string $view, array $data = []): void
    {
        $viewFile = ROOT_PATH . '/app/Views/' . $view . '.php';
        if (!is_file($viewFile)) {
            
            throw new RuntimeException("View não encontrada: {$view}");
        }

        $data['flashMessages'] = Flash::pull();
        $data['authUser'] = Auth::user();
        extract($data, EXTR_SKIP);

        require ROOT_PATH . '/app/Views/layouts/header.php';
        require $viewFile;
        require ROOT_PATH . '/app/Views/layouts/footer.php';
    }
}
